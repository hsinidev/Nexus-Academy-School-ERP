<div class="space-y-6">
    <!-- Header Greeting -->
    <div class="bg-gradient-to-r from-primary-500 to-indigo-600 rounded-2xl shadow-md p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 text-white">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Student Backpack Workspace</h1>
            <p class="text-indigo-100 text-xs mt-1">Check today's class schedule, submit homework, and view exam calendars.</p>
        </div>
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/10 text-white border border-white/20">
            Grade 10 - Section A
        </span>
    </div>

    <!-- Student Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-5 hover:-translate-y-1 hover:shadow-md transition-all duration-300 cursor-pointer">
            <div class="flex justify-between items-start">
                <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Attendance Rate</div>
                <span class="text-emerald-500 font-bold text-xs">98.2%</span>
            </div>
            <div class="text-3xl font-extrabold text-gray-900 mt-2">98.2%</div>
            <!-- Progress Bar -->
            <div class="w-full bg-gray-100 h-1.5 rounded-full mt-4 overflow-hidden">
                <div class="bg-emerald-500 h-full rounded-full" style="width: 98%"></div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-5 hover:-translate-y-1 hover:shadow-md transition-all duration-300 cursor-pointer">
            <div class="flex justify-between items-start">
                <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Current GPA</div>
                <span class="text-primary-500 font-bold text-xs">Rank 3rd</span>
            </div>
            <div class="text-3xl font-extrabold text-gray-900 mt-2">16.8 <span class="text-xs text-gray-400 font-normal">/ 20</span></div>
            <!-- Progress Bar -->
            <div class="w-full bg-gray-100 h-1.5 rounded-full mt-4 overflow-hidden">
                <div class="bg-primary-500 h-full rounded-full" style="width: 84%"></div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-5 hover:-translate-y-1 hover:shadow-md transition-all duration-300 cursor-pointer">
            <div class="flex justify-between items-start">
                <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Assignments</div>
                <span class="text-amber-500 font-bold text-xs">4 Pending</span>
            </div>
            <div class="text-3xl font-extrabold text-gray-900 mt-2">24 <span class="text-xs text-gray-400 font-normal">/ 28</span></div>
            <!-- Progress Bar -->
            <div class="w-full bg-gray-100 h-1.5 rounded-full mt-4 overflow-hidden">
                <div class="bg-amber-500 h-full rounded-full" style="width: 85%"></div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-5 hover:-translate-y-1 hover:shadow-md transition-all duration-300 cursor-pointer">
            <div class="flex justify-between items-start">
                <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Upcoming Exams</div>
                <span class="text-red-500 font-bold text-xs">Starts Tomorrow</span>
            </div>
            <div class="text-3xl font-extrabold text-[#fe4a55] mt-2">3 tests</div>
            <!-- Progress Bar -->
            <div class="w-full bg-gray-100 h-1.5 rounded-full mt-4 overflow-hidden">
                <div class="bg-red-500 h-full rounded-full animate-pulse" style="width: 100%"></div>
            </div>
        </div>
    </div>

    <!-- Class schedule and pending tasks -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Timetable -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6 lg:col-span-2 space-y-4">
            <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">My Classes Today</h2>
            <div class="space-y-3">
                <div class="p-4 bg-gray-50 border border-gray-100 rounded-xl flex justify-between items-center hover:bg-gray-100/50 transition">
                    <div class="flex items-center space-x-4">
                        <span class="text-[10px] font-bold text-gray-450 bg-white border border-gray-150 px-2 py-1 rounded-lg">09:00 - 10:30</span>
                        <div>
                            <div class="font-bold text-xs text-gray-800">Advanced Mathematics</div>
                            <div class="text-[10px] text-gray-500">Instructor: Teacher Lead | Room 4B</div>
                        </div>
                    </div>
                    <span class="px-2.5 py-0.5 bg-emerald-50 text-emerald-700 text-[10px] rounded-full font-bold border border-emerald-250">Attended</span>
                </div>

                <div class="p-4 bg-gray-50 border border-gray-100 rounded-xl flex justify-between items-center hover:bg-gray-100/50 transition">
                    <div class="flex items-center space-x-4">
                        <span class="text-[10px] font-bold text-gray-450 bg-white border border-gray-150 px-2 py-1 rounded-lg">11:00 - 12:30</span>
                        <div>
                            <div class="font-bold text-xs text-gray-800">Physics Laboratory</div>
                            <div class="text-[10px] text-gray-500">Instructor: Teacher Lead | Science Lab 2</div>
                        </div>
                    </div>
                    <span class="px-2.5 py-0.5 bg-emerald-50 text-emerald-700 text-[10px] rounded-full font-bold border border-emerald-250">Attended</span>
                </div>
            </div>
        </div>

        <!-- Assignments list -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6 space-y-4">
            <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">Pending Deliverables</h2>
            <div class="space-y-3">
                <a href="{{ route('student.assignments-submission') }}" class="block p-4 bg-gray-50 hover:bg-primary-50 rounded-xl border border-gray-100 hover:border-primary-200 transition">
                    <div class="font-bold text-xs text-gray-800">Physics Lab report</div>
                    <div class="text-[9px] text-[#fe4a55] mt-1.5 font-bold">Due in 2 days</div>
                </a>
                <a href="{{ route('student.assignments-submission') }}" class="block p-4 bg-gray-50 hover:bg-primary-50 rounded-xl border border-gray-100 hover:border-primary-200 transition">
                    <div class="font-bold text-xs text-gray-800">History Term essay</div>
                    <div class="text-[9px] text-gray-400 mt-1.5">Due in 1 week</div>
                </a>
            </div>
        </div>
    </div>
</div>
