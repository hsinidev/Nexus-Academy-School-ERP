<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/demo-login/{role}', function ($role) {
    $emailMap = [
        'super' => 'super@nexus.edu',
        'general' => 'general@nexus.edu',
        'director' => 'director@nexus.edu',
        'teacher' => 'teacher@nexus.edu',
        'parent' => 'parent@nexus.edu',
        'student' => 'student@nexus.edu',
    ];

    $email = $emailMap[$role] ?? null;
    if ($email) {
        $user = \App\Models\User::where('email', $email)->first();
        if ($user) {
            \Illuminate\Support\Facades\Auth::guard('web')->login($user);
            return redirect()->route('dashboard');
        }
    }
    return redirect('/');
})->name('demo-login');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});


// Advanced Admin Portals Routes
Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {
    Route::get('/super/tenant-management', function () { return view('super.tenant-management'); })->name('super.tenant-management');
    Route::get('/super/system-logs', function () { return view('super.system-logs'); })->name('super.system-logs');
    Route::get('/super/subscription-billing', function () { return view('super.subscription-billing'); })->name('super.subscription-billing');
    Route::get('/super/role-builder', function () { return view('super.role-builder'); })->name('super.role-builder');
    Route::get('/general/academics-setup', function () { return view('general.academics-setup'); })->name('general.academics-setup');
    Route::get('/general/user-provisioning', function () { return view('general.user-provisioning'); })->name('general.user-provisioning');
    Route::get('/general/fees-finance', function () { return view('general.fees-finance'); })->name('general.fees-finance');
    Route::get('/general/hr-attendance', function () { return view('general.hr-attendance'); })->name('general.hr-attendance');
    Route::get('/general/timetable-generator', function () { return view('general.timetable-generator'); })->name('general.timetable-generator');
    Route::get('/general/transport-hostel', function () { return view('general.transport-hostel'); })->name('general.transport-hostel');
    Route::get('/director/executive-insights', function () { return view('director.executive-insights'); })->name('director.executive-insights');
    Route::get('/director/performance-analytics', function () { return view('director.performance-analytics'); })->name('director.performance-analytics');
    Route::get('/director/approval-queue', function () { return view('director.approval-queue'); })->name('director.approval-queue');
    Route::get('/director/complaints-tracker', function () { return view('director.complaints-tracker'); })->name('director.complaints-tracker');
    Route::get('/director/announcements', function () { return view('director.announcements'); })->name('director.announcements');
    Route::get('/teacher/classroom-attendance', function () { return view('teacher.classroom-attendance'); })->name('teacher.classroom-attendance');
    Route::get('/teacher/gradebook', function () { return view('teacher.gradebook'); })->name('teacher.gradebook');
    Route::get('/teacher/digital-homework', function () { return view('teacher.digital-homework'); })->name('teacher.digital-homework');
    Route::get('/teacher/behavior-logger', function () { return view('teacher.behavior-logger'); })->name('teacher.behavior-logger');
    Route::get('/teacher/lesson-planner', function () { return view('teacher.lesson-planner'); })->name('teacher.lesson-planner');
    Route::get('/parent/multi-child-switcher', function () { return view('parent.multi-child-switcher'); })->name('parent.multi-child-switcher');
    Route::get('/parent/academic-tracker', function () { return view('parent.academic-tracker'); })->name('parent.academic-tracker');
    Route::get('/parent/attendance-calendar', function () { return view('parent.attendance-calendar'); })->name('parent.attendance-calendar');
    Route::get('/parent/fee-payment', function () { return view('parent.fee-payment'); })->name('parent.fee-payment');
    Route::get('/parent/direct-communication', function () { return view('parent.direct-communication'); })->name('parent.direct-communication');
    Route::get('/student/timetable-view', function () { return view('student.timetable-view'); })->name('student.timetable-view');
    Route::get('/student/assignments-submission', function () { return view('student.assignments-submission'); })->name('student.assignments-submission');
    Route::get('/student/exams-schedule', function () { return view('student.exams-schedule'); })->name('student.exams-schedule');
    Route::get('/student/school-feed', function () { return view('student.school-feed'); })->name('student.school-feed');
});
