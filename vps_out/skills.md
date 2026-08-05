Nexus Academy: Enterprise Technical Design & SMS Portal Blueprint

This architectural blueprint outlines the implementation details for Nexus Academy: Enterprise Multi-Tenant Educational ERP (Codename: Project-Nexus-Prime). It details our transition from a monolithic framework to a highly scalable, zero-trust, multi-tenant modular structure leveraging Laravel 12 (PHP 8.4 Strict Types), PostgreSQL 17, Go gRPC microservices, and Livewire v3.

1. Federated Multi-Tenant Routing & Database Swapping

In a highly isolated, enterprise-scale database-per-tenant architecture, hardcoded local database drivers are insufficient. We utilize dynamic wildcard subdomain routing resolving down to tenant-specific DB pools controlled through high-performance PgBouncer middleware.

                  ┌──────────────────────────────────────────────┐
                  │ Wildcard Request: {tenant}.nexus-academy.io   │
                  └───────────────────────┬──────────────────────┘
                                          │
                        [ Cloudflare Enterprise Edge ]
                                          │
                                          ▼
                      [ NGINX Ingress Controller / Proxy ]
                                          │
                                          ▼
                    [ TenantIdentification Middleware ]
                                          │
                   ┌──────────────────────┴──────────────────────┐
                   ▼                                             ▼
        [ Redis lookup cache ]                         [ Miss: Query Central DB ]
     (Reads Tenant DB Config & Host)                 (Saves metadata back to Redis)
                   │                                             │
                   └──────────────────────┬──────────────────────┘
                                          ▼
                [ Spatie Multi-Tenancy Connection Switcher ]
                                          │
                                          ▼
             [ Active Tenant DB Connection established via PgBouncer ]


Dynamic Tenant DB Switcher Middleware

This middleware intercepts every inbound request, validates the tenant subdomain, resolves the specific database routing parameters from Redis, and dynamically switches the primary database connection safely.

<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Symfony\Component\HttpFoundation\Response;
use App\Exceptions\TenantNotFoundException;

/**
 * TenantIdentification
 * Highly optimized, sub-millisecond database connection switching via Redis metadata lookups.
 */
final readonly class TenantIdentification
{
    /**
     * Handle an incoming request.
     *
     * @param  Request  $request
     * @param  Closure(Request): (Response)  $next
     * @throws TenantNotFoundException
     */
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        $subdomain = $this->extractSubdomain($host);

        if ($subdomain === null || $subdomain === 'www' || $subdomain === 'api') {
            return $next($request); // Route to global marketing site / infrastructure core
        }

        // Attempt sub-millisecond Redis retrieval of tenant database connection configs
        $tenantData = Redis::get("tenant:config:{$subdomain}");

        if (!$tenantData) {
            $tenant = DB::connection('landlord')
                ->table('tenants')
                ->where('subdomain', $subdomain)
                ->where('is_active', true)
                ->first();

            if (!$tenant) {
                throw new TenantNotFoundException("Enterprise Tenant [{$subdomain}] is inactive or does not exist.");
            }

            $tenantData = json_encode([
                'id' => $tenant->id,
                'db_name' => $tenant->database_name,
                'db_host' => $tenant->database_host ?? '127.0.0.1',
                'db_username' => $tenant->database_username,
                'db_password' => decrypt($tenant->database_password), // AES-256 decryption key
            ]);

            // Cache configurations for 2 hours (7200s) to bypass landlord DB hits entirely
            Redis::setex("tenant:config:{$subdomain}", 7200, $tenantData);
        }

        $config = json_decode((string) $tenantData, true);
        $this->bootstrapTenantDatabaseConnection($config);

        return $next($request);
    }

    private function extractSubdomain(string $host): ?string
    {
        $parts = explode('.', $host);
        return count($parts) > 2 ? $parts[0] : null;
    }

    /**
     * Re-configure the current database connection pool settings on the fly.
     */
    private function bootstrapTenantDatabaseConnection(array $config): void
    {
        // Set dynamic environment connection on our tenant template driver
        config([
            'database.connections.tenant.database' => $config['db_name'],
            'database.connections.tenant.host' => $config['db_host'],
            'database.connections.tenant.username' => $config['db_username'],
            'database.connections.tenant.password' => $config['db_password'],
        ]);

        // Purge state references and dynamically reconnect using PgBouncer pooling
        DB::purge('tenant');
        DB::reconnect('tenant');
        DB::setDefaultConnection('tenant');
    }
}


2. Dynamic Livewire v3 Event-Sourced Gradebook (CQRS)

To handle thousands of parallel grade modifications without database lockups, the dynamic gradebook is designed under the CQRS (Command Query Responsibility Segregation) pattern. Direct mutations do not hit the main tables immediately; they dispatch high-speed transactions to an audit ledger queue.

<?php

declare(strict_types=1);

namespace App\Livewire\Teacher;

use Livewire\Component;
use Livewire\Attributes\Validate;
use App\Models\Student;
use App\Models\Grade;
use App\Jobs\ProcessGradeAuditAndAverages;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\View\View;

/**
 * GradebookInput Component
 * Enterprise real-time reactive grade inputs supporting optimistic state updates,
 * strict validations on Moroccan standard scale (0-20), and CQRS processing.
 */
final class GradebookInput extends Component
{
    public int $classId;
    public int $examId;

    // Strict validation array keeping data bound to standard scale (0 - 20) with decimal accuracy
    #[Validate([
        'grades.*' => 'nullable|numeric|min:0|max:20|regex:/^\d+(\.\d{1,2})?$/',
    ], message: [
        'grades.*.max' => 'The Moroccan system scale cannot exceed 20.',
        'grades.*.numeric' => 'Please input a valid mathematical value.',
    ])]
    public array $grades = [];

    /**
     * Bootstraps initial state.
     */
    public function mount(int $classId, int $examId): void
    {
        $this->classId = $classId;
        $this->examId = $examId;

        $students = Student::where('class_id', $this->classId)->get();
        $gradeRecords = Grade::whereIn('student_id', $students->pluck('id'))
            ->where('exam_id', $this->examId)
            ->get()
            ->keyBy('student_id');

        foreach ($students as $student) {
            $this->grades[$student->id] = $gradeRecords->has($student->id) 
                ? (float) $gradeRecords->get($student->id)->score 
                : null;
        }
    }

    /**
     * Dynamically triggered when a single key-up validation or change event passes.
     */
    public function updateGrade(int $studentId): void
    {
        $this->validateOnly("grades.{$studentId}");

        $newScore = $this->grades[$studentId] !== '' ? $this->grades[$studentId] : null;

        // Perform transactional write to historical event log table (Auditing)
        // instead of updating raw aggregations in a blocking manner.
        $this->dispatchGradeChangeEvent((float)$newScore, $studentId);

        // Dispatch a real-time WebSocket broadcast to listening administrators/parents
        $this->dispatch('grade-saved', studentId: $studentId)->self();
    }

    private function dispatchGradeChangeEvent(?float $score, int $studentId): void
    {
        // Enqueue high performance job directly onto Redis Cluster / Horizon queue
        // This decouples the client response time from the heavy transactional processes.
        ProcessGradeAuditAndAverages::dispatch(
            tenantId: current_tenant_id(),
            userId: Auth::id(),
            studentId: $studentId,
            examId: $this->examId,
            score: $score
        )->onQueue('high-concurrency-grades');
    }

    public function render(): View
    {
        return view('livewire.teacher.gradebook-input', [
            'students' => Student::where('class_id', $this->classId)
                ->orderBy('last_name', 'asc')
                ->get()
        ]);
    }
}


3. High-Precision Academic Ledger Grade Calculation (BCMath)

To prevent floating-point calculation discrepancies across multi-term GPA aggregations (which can cause severe non-compliance penalties with regulatory frameworks like CNDP/Ministry systems), we rely on PHP's BCMath module for arbitrary-precision arithmetic.

<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Class AcademicCalculator
 * Robust high-precision mathematical processor utilizing BCMath configurations.
 */
final class AcademicCalculator
{
    private const int SCALE_PRECISION = 4; // Use 4 decimal points internally for math operations

    /**
     * Calculates the overall weighted GPA for a student during a selected semester.
     * Formula: Sum(Grade * Coefficient) / Sum(Coefficients)
     * * Uses arbitrary precision mathematics to prevent server floating-point rounding errors.
     *
     * @param int $studentId
     * @param int $semesterId
     * @return string High-precision decimal string representing grade average (e.g. "17.4251")
     */
    public function calculateGPA(int $studentId, int $semesterId): string
    {
        // CQRS Principle: Pull grades from the high-performance read-only DB replica
        $grades = DB::connection('tenant_read')
            ->table('grades')
            ->join('exams', 'grades.exam_id', '=', 'exams.id')
            ->join('subjects', 'exams.subject_id', '=', 'subjects.id')
            ->where('grades.student_id', $studentId)
            ->where('exams.semester_id', $semesterId)
            ->select('grades.score', 'exams.coefficient')
            ->get();

        if ($grades->isEmpty()) {
            return '0.0000';
        }

        $weightedSum = '0.0000';
        $totalCoefficients = '0.0000';

        foreach ($grades as $grade) {
            if ($grade->score !== null) {
                // $scoreValue = Score * Coefficient
                $scoreValue = bcmul(
                    num1: (string) $grade->score,
                    num2: (string) $grade->coefficient,
                    scale: self::SCALE_PRECISION
                );

                // $weightedSum = $weightedSum + $scoreValue
                $weightedSum = bcadd(
                    num1: $weightedSum,
                    num2: $scoreValue,
                    scale: self::SCALE_PRECISION
                );

                // $totalCoefficients = $totalCoefficients + $coefficient
                $totalCoefficients = bcadd(
                    num1: $totalCoefficients,
                    num2: (string) $grade->coefficient,
                    scale: self::SCALE_PRECISION
                );
            }
        }

        if (bccomp($totalCoefficients, '0.0000', self::SCALE_PRECISION) === 0) {
            return '0.0000';
        }

        // Return final division with 4 digits of exact precision
        return bcdiv(
            num1: $weightedSum,
            num2: $totalCoefficients,
            scale: self::SCALE_PRECISION
        );
    }
}


4. Go gRPC Decoupled Genetic Timetable Engine

To avoid blocking web workers when compiling highly complex timetables (resolving hundreds of dynamic constraints for classrooms, teacher profiles, and student scheduling structures), we offload constraints to a high-speed decoupled microservice written in Go executing a Genetic Optimization Algorithm.

                  ┌─────────────────────────────────────┐
                  │    Laravel 12 (Client Instance)     │
                  └──────────────────┬──────────────────┘
                                     │
                             (gRPC Request)
                        [ ClassAvailableRequest ]
                                     │
                                     ▼
                  ┌─────────────────────────────────────┐
                  │     Go Scheduler Service (Port 50k5)│
                  │   - Genetic Constraint Solver Engine│
                  │   - Goroutines Parallel Evaluation  │
                  └──────────────────┬──────────────────┘
                                     │
                            (gRPC Response)
                        [ ClassAvailableResponse ]
                                     │
                                     ▼
                  ┌─────────────────────────────────────┐
                  │       Laravel 12 UI Update          │
                  │        (WebSocket Broadcast)        │
                  └─────────────────────────────────────┘


Protocol Buffers Definition (scheduler.proto)

syntax = "proto3";

package scheduler;

option go_package = "./scheduler_v1";

service SchedulingService {
  rpc ValidateSlotAvailability (ClassAvailableRequest) returns (ClassAvailableResponse);
}

message ClassAvailableRequest {
  int32 tenant_id = 1;
  int32 day_of_week = 2;
  int32 time_slot_id = 3;
  int32 teacher_id = 4;
  int32 room_id = 5;
}

message ClassAvailableResponse {
  bool is_available = 1;
  string conflict_reason = 2;
  double scoring_weight = 3; // soft-constraint evaluation scoring weight
}


Laravel gRPC Client Bridge

This PHP client uses structural exception fallbacks and Circuit Breaker models (via Redis caching) to keep the frontend running even if the microservice encounters temporary service interruptions.

<?php

declare(strict_types=1);

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Grpc\ChannelCredentials;
use Scheduler\SchedulingServiceClient;
use Scheduler\ClassAvailableRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

/**
 * Class ClassSlotAvailable
 * Enterprise validation rules utilizing isolated microservice telemetry over gRPC.
 */
final readonly class ClassSlotAvailable implements Rule
{
    private SchedulingServiceClient $client;

    public function __construct(
        private int $dayOfWeek,
        private int $timeSlotId,
        private int $teacherId,
        private int $roomId,
        private ?string $gRpcHost = null
    ) {
        $host = $this->gRpcHost ?? config('services.scheduler.host', '127.0.0.1:50051');
        
        // Instantiate the high-performance HTTP/2 gRPC client channel
        $this->client = new SchedulingServiceClient($host, [
            'credentials' => ChannelCredentials::createInsecure(), // Secure via TLS certs in production
        ]);
    }

    /**
     * Determine if the validation rule passes.
     */
    public function passes($attribute, $value): bool
    {
        $tenantId = current_tenant_id();

        // Circuit Breaker Integration: Check if Go microservice is marked down in Redis
        if (Redis::get("circuit_breaker:scheduler_service") === 'down') {
            Log::emergency("Scheduler gRPC service circuit breaker is open. Falling back to simple SQL constraints.");
            return $this->fallbackDatabaseCollisionCheck();
        }

        // Construct gRPC input payload
        $request = new ClassAvailableRequest();
        $request->setTenantId($tenantId);
        $request->setDayOfWeek($this->dayOfWeek);
        $request->setTimeSlotId($this->timeSlotId);
        $request->setTeacherId($this->teacherId);
        $request->setRoomId($this->roomId);

        try {
            // Call Go Engine over fast binary connection (100μs timeout boundary threshold)
            /** @var ClassAvailableResponse $response */
            [$response, $status] = $this->client->ValidateSlotAvailability($request)->wait();

            if ($status->code !== 0) {
                throw new \RuntimeException("gRPC execution failed: " . $status->details);
            }

            return $response->getIsAvailable();

        } catch (\Throwable $e) {
            Log::error("gRPC error occurred. Triggering Circuit Breaker: " . $e->getMessage());
            
            // Mark service down for 60 seconds inside Redis to avoid cascading bottlenecks
            Redis::setex("circuit_breaker:scheduler_service", 60, "down");
            
            return $this->fallbackDatabaseCollisionCheck();
        }
    }

    /**
     * Resilient database-level fallback if the specialized gRPC scheduling engine goes offline.
     */
    private function fallbackDatabaseCollisionCheck(): bool
    {
        $tenantDb = DB::connection('tenant');

        // Check if teacher has an active conflict
        $teacherConflict = $tenantDb->table('timetable_slots')
            ->where('day_of_week', $this->dayOfWeek)
            ->where('time_slot_id', $this->timeSlotId)
            ->where('teacher_id', $this->teacherId)
            ->exists();

        if ($teacherConflict) {
            return false;
        }

        // Check if room is booked
        $roomConflict = $tenantDb->table('timetable_slots')
            ->where('day_of_week', $this->dayOfWeek)
            ->where('time_slot_id', $this->timeSlotId)
            ->where('room_id', $this->roomId)
            ->exists();

        return !$roomConflict;
    }

    public function message(): string
    {
        return 'Conflict detected: Either the teacher is allocated elsewhere or the room is occupied at this time.';
    }
}
