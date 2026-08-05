<div class="space-y-6">
    <!-- Child Selector Header -->
    <div class="bg-white rounded-2xl shadow-sm border border-amber-100 p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-black text-amber-950 tracking-tight">Parent Guardian Workspace</h1>
            <p class="text-amber-800/80 text-sm mt-1">Review academic progress, attendance logs, and process tuition fees.</p>
        </div>
        <div class="flex items-center space-x-3 bg-amber-50/50 border border-amber-100/50 px-4 py-2 rounded-2xl">
            <span class="text-xs text-amber-800 font-bold uppercase tracking-wider">Viewing Student:</span>
            <select class="text-sm font-black bg-white border border-amber-200 text-amber-950 rounded-xl px-3 py-1.5 focus:outline-none focus:border-amber-500 shadow-xs">
                <option>Yassine Learner (Grade 10-A)</option>
                <option>Amina Learner (Grade 7-B)</option>
            </select>
        </div>
    </div>

    <!-- Dependent Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl shadow-sm border border-amber-100 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-amber-700/80 uppercase tracking-wider">Child Attendance Rate</span>
                <span class="p-1.5 bg-emerald-50 rounded-lg text-emerald-600">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </span>
            </div>
            <div class="text-3xl font-black text-amber-950 mt-3 font-mono">98.2%</div>
            <div class="text-xs text-emerald-650 font-bold mt-2">Excellent (0 unexcused absences)</div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-amber-100 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-amber-700/80 uppercase tracking-wider">Child Average GPA</span>
                <span class="p-1.5 bg-amber-50 rounded-lg text-amber-600">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                </span>
            </div>
            <div class="text-3xl font-black text-amber-950 mt-3 font-mono">16.8 <span class="text-xs text-amber-600 font-normal">/ 20</span></div>
            <div class="text-xs text-amber-700 font-bold mt-2">Ranked 3rd in Class</div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-amber-100 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-amber-700/80 uppercase tracking-wider">Pending Invoices</span>
                <span class="p-1.5 bg-rose-50 rounded-lg text-rose-600">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </span>
            </div>
            <div class="text-3xl font-black text-rose-700 mt-3 font-mono">$240.00</div>
            <div class="text-xs text-rose-600 font-bold mt-2">Due date: July 5</div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-amber-100 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-amber-700/80 uppercase tracking-wider">Teacher Alerts</span>
                <span class="p-1.5 bg-blue-50 rounded-lg text-blue-600">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
                </span>
            </div>
            <div class="text-3xl font-black text-amber-950 mt-3">1 message</div>
            <div class="text-xs text-blue-700 font-bold mt-2">Unread from Teacher Lead</div>
        </div>
    </div>

    <!-- School Deliverables & Invoices -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Homework progress -->
        <div class="bg-white rounded-2xl shadow-sm border border-amber-100 p-6 lg:col-span-2 space-y-4">
            <h2 class="text-base font-bold text-amber-950 border-b border-amber-50 pb-3 flex items-center gap-2">
                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                <span>Yassine's Pending Homeworks</span>
            </h2>
            <div class="space-y-4">
                <div class="p-4 bg-amber-50/20 border border-amber-100/50 rounded-2xl flex justify-between items-center hover:bg-amber-50/40 transition">
                    <div>
                        <div class="font-bold text-amber-950">Physics Lab Report</div>
                        <div class="text-xs text-amber-800/80 mt-1">Instructor: Teacher Lead | Due in 2 days</div>
                    </div>
                    <span class="px-3 py-1 bg-amber-100 text-amber-850 text-xs font-semibold rounded-xl border border-amber-200">Pending Submission</span>
                </div>
                <div class="p-4 bg-amber-50/20 border border-amber-100/50 rounded-2xl flex justify-between items-center hover:bg-amber-50/40 transition">
                    <div>
                        <div class="font-bold text-amber-950">Algebra Assignment 4</div>
                        <div class="text-xs text-amber-800/80 mt-1">Instructor: Teacher Lead | Submitted today</div>
                    </div>
                    <span class="px-3 py-1 bg-emerald-50 text-emerald-800 text-xs font-semibold rounded-xl border border-emerald-100">Graded (18/20)</span>
                </div>
            </div>
        </div>

        <!-- Online Payment shortcut -->
        <div class="bg-white rounded-2xl shadow-sm border border-amber-100 p-6 flex flex-col justify-between hover:shadow-md transition-shadow">
            <div>
                <h2 class="text-base font-bold text-amber-950 border-b border-amber-50 pb-3 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
                    <span>Quick Fee Payment</span>
                </h2>
                <p class="text-amber-850/80 text-xs leading-relaxed mb-4">You have a pending invoice for the 2026 Summer Camp fee ($240.00).</p>
                <div class="bg-amber-50 border border-amber-250 rounded-2xl p-4 text-sm text-amber-950 font-bold mb-4 flex justify-between items-center">
                    <span>Summer Camp 2026</span>
                    <span class="text-rose-700 font-black font-mono">$240.00</span>
                </div>
            </div>
            <a href="{{ route('parent.fee-payment') }}" class="w-full text-center py-3 bg-amber-650 hover:bg-amber-700 text-white rounded-xl text-xs font-bold transition shadow-sm hover:shadow-md">
                Pay Securely via Stripe &rarr;
            </a>
        </div>
    </div>
</div>
