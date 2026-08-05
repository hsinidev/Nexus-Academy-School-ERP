<div class="space-y-6">
    <!-- Header Greeting -->
    <div class="bg-white rounded-2xl shadow-sm border border-teal-100 p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-black text-teal-950 tracking-tight">Teacher's Operations Console</h1>
            <p class="text-teal-700/80 text-sm mt-1">Configure student marks, plan course lessons, and register behavior incidents.</p>
        </div>
        <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-100 animate-pulse">
            Next Class: Math in 15 mins
        </span>
    </div>

    <!-- Teacher Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl shadow-sm border border-teal-100 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-teal-600/80 uppercase tracking-wider">My Assigned Classes</span>
                <span class="p-1.5 bg-teal-50 rounded-lg text-teal-600">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                </span>
            </div>
            <div class="text-3xl font-black text-teal-950 mt-3">4 classes</div>
            <div class="text-xs text-teal-700 mt-2 flex items-center gap-1">
                <span>Total 124 students enrolled</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-teal-100 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-teal-600/80 uppercase tracking-wider">Marked Attendance</span>
                <span class="p-1.5 bg-emerald-50 rounded-lg text-emerald-600">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </span>
            </div>
            <div class="text-3xl font-black text-teal-950 mt-3">100%</div>
            <div class="text-xs text-emerald-650 font-bold mt-2 flex items-center gap-1">
                <span>● Today's register closed</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-teal-100 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-teal-600/80 uppercase tracking-wider">Pending Homeworks</span>
                <span class="p-1.5 bg-rose-50 rounded-lg text-rose-600">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                </span>
            </div>
            <div class="text-3xl font-black text-rose-700 mt-3">8 submissions</div>
            <div class="text-xs text-rose-600 font-bold mt-2">Review deadline tonight</div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-teal-100 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-teal-600/80 uppercase tracking-wider">Behavior Logged</span>
                <span class="p-1.5 bg-amber-50 rounded-lg text-amber-600">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                </span>
            </div>
            <div class="text-3xl font-black text-teal-950 mt-3">2 incidents</div>
            <div class="text-xs text-teal-700 mt-2">Required parent feedback</div>
        </div>
    </div>

    <!-- Today's Schedule & Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Schedule -->
        <div class="bg-white rounded-2xl shadow-sm border border-teal-100 p-6 lg:col-span-2 space-y-4">
            <h2 class="text-base font-bold text-teal-950 border-b border-teal-50 pb-3 flex items-center gap-2">
                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                <span>My Class Timetable Today</span>
            </h2>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-4 bg-teal-50/30 border border-teal-100/50 rounded-2xl hover:bg-teal-50/50 transition">
                    <div class="flex items-center space-x-4">
                        <span class="text-xs font-bold text-teal-700 bg-white border border-teal-100 px-3 py-1.5 rounded-xl shadow-xs">09:00 - 10:30</span>
                        <div>
                            <div class="font-bold text-teal-950">Advanced Mathematics</div>
                            <div class="text-xs text-teal-700/80">Grade 10 - Section A | Room 4B</div>
                        </div>
                    </div>
                    <a href="{{ route('teacher.classroom-attendance') }}" class="px-4 py-2 bg-teal-600 hover:bg-teal-750 text-white text-xs font-bold rounded-xl shadow-sm hover:shadow-md transition">
                        Register Attendance
                    </a>
                </div>

                <div class="flex items-center justify-between p-4 bg-teal-50/30 border border-teal-100/50 rounded-2xl hover:bg-teal-50/50 transition">
                    <div class="flex items-center space-x-4">
                        <span class="text-xs font-bold text-teal-700 bg-white border border-teal-100 px-3 py-1.5 rounded-xl shadow-xs">11:00 - 12:30</span>
                        <div>
                            <div class="font-bold text-teal-950">Physics Laboratory</div>
                            <div class="text-xs text-teal-700/80">Grade 11 - Section B | Science Lab 2</div>
                        </div>
                    </div>
                    <a href="{{ route('teacher.gradebook') }}" class="px-4 py-2 bg-white border border-teal-200 text-teal-700 hover:bg-teal-50 text-xs font-bold rounded-xl transition">
                        Gradebook
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick actions -->
        <div class="bg-white rounded-2xl shadow-sm border border-teal-100 p-6 space-y-4">
            <h2 class="text-base font-bold text-teal-950 border-b border-teal-50 pb-3 flex items-center gap-2">
                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                <span>Operational Shortcuts</span>
            </h2>
            <div class="flex flex-col space-y-3">
                <a href="{{ route('teacher.digital-homework') }}" class="w-full text-center py-3 border border-teal-200 hover:bg-teal-50 hover:text-teal-800 hover:border-teal-300 rounded-xl text-xs font-bold transition shadow-xs">
                    Publish Homework Assignment
                </a>
                <a href="{{ route('teacher.behavior-logger') }}" class="w-full text-center py-3 border border-teal-200 hover:bg-teal-50 hover:text-teal-800 hover:border-teal-300 rounded-xl text-xs font-bold transition shadow-xs">
                    File Student Behavior Log
                </a>
                <a href="{{ route('teacher.lesson-planner') }}" class="w-full text-center py-3 border border-teal-200 hover:bg-teal-50 hover:text-teal-800 hover:border-teal-300 rounded-xl text-xs font-bold transition shadow-xs">
                    Lesson Planner
                </a>
            </div>
        </div>
    </div>
</div>
