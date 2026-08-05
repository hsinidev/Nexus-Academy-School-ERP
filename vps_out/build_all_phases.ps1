$viewsPath = "resources\views"
$routesPath = "routes\web.php"

# Role Directories
$roles = @("super", "general", "director", "teacher", "parent", "student")
foreach ($role in $roles) {
    $path = "$viewsPath\$role"
    if (!(Test-Path $path)) {
        New-Item -ItemType Directory -Path $path | Out-Null
    }
}

# The files and their titles
$pages = @(
    # Phase 2
    @("super\tenant-management.blade.php", "Tenant Management"),
    @("super\system-logs.blade.php", "System Logs Viewer"),
    @("super\subscription-billing.blade.php", "Subscription & Billing Control"),
    @("super\role-builder.blade.php", "Custom Role & Permission Builder"),
    # Phase 3
    @("general\academics-setup.blade.php", "Academics Master Setup"),
    @("general\user-provisioning.blade.php", "User Provisioning"),
    @("general\fees-finance.blade.php", "Fees & Finance Manager"),
    @("general\hr-attendance.blade.php", "HR / Staff Attendance"),
    @("general\timetable-generator.blade.php", "Timetable Generator"),
    @("general\transport-hostel.blade.php", "Transport & Hostel Management"),
    # Phase 4
    @("director\executive-insights.blade.php", "Executive Insights Dashboard"),
    @("director\performance-analytics.blade.php", "Performance Analytics"),
    @("director\approval-queue.blade.php", "Approval Queue"),
    @("director\complaints-tracker.blade.php", "Complaints Tracker"),
    @("director\announcements.blade.php", "Announcements / Circulars"),
    # Phase 5
    @("teacher\classroom-attendance.blade.php", "Classroom Attendance Tracker"),
    @("teacher\gradebook.blade.php", "Gradebook & Marks Entry"),
    @("teacher\digital-homework.blade.php", "Digital Homework Planner"),
    @("teacher\behavior-logger.blade.php", "Behavior Logger"),
    @("teacher\lesson-planner.blade.php", "Lesson Planner"),
    # Phase 6
    @("parent\multi-child-switcher.blade.php", "Multi-Child Switcher"),
    @("parent\academic-tracker.blade.php", "Academic Tracker"),
    @("parent\attendance-calendar.blade.php", "Attendance Calendar"),
    @("parent\fee-payment.blade.php", "Online Fee Payment"),
    @("parent\direct-communication.blade.php", "Direct Communication"),
    # Phase 7
    @("student\timetable-view.blade.php", "Timetable View"),
    @("student\assignments-submission.blade.php", "Assignments Submission"),
    @("student\exams-schedule.blade.php", "Exams Schedule"),
    @("student\school-feed.blade.php", "School Feed")
)

$routesToAdd = "`n`n// Advanced Admin Portals Routes`nRoute::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {`n"

foreach ($page in $pages) {
    $filePath = "$viewsPath\$($page[0])"
    $title = $page[1]
    
    # Generate route URL from filename
    $routeUrl = $page[0].Replace('\', '/').Replace('.blade.php', '')
    $routeName = $routeUrl.Replace('/', '.')
    
    # Build barebones layout
    $content = @"
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-primary-800 leading-tight">
            {{ __('$title') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 lg:p-8 bg-white border-b border-gray-200">
                    <h1 class="text-2xl font-medium text-gray-900">
                        $title
                    </h1>
                    <p class="mt-6 text-gray-500 leading-relaxed">
                        This is the $title module. It is currently under construction.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
"@
    Set-Content -Path $filePath -Value $content
    
    # Append route string
    $viewPath = $routeUrl.Replace('/', '.')
    $routesToAdd += "    Route::get('/$routeUrl', function () { return view('$viewPath'); })->name('$routeName');`n"
}

$routesToAdd += "});`n"

# Append routes to web.php
Add-Content -Path $routesPath -Value $routesToAdd

Write-Output "Successfully scaffolded all 25+ views and routes for phases 2-7."
