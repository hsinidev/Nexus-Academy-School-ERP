<div class="space-y-6">
    <!-- Header Summary -->
    <div class="bg-gradient-to-r from-primary-500 to-indigo-600 rounded-2xl shadow-md p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 text-white">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Operational Manager Console</h1>
            <p class="text-indigo-100 text-xs mt-1">Campus data registers, finance books, and logistical scheduling controls.</p>
        </div>
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/10 text-white border border-white/20">
            Term: 2026-2027 Fall Phase
        </span>
    </div>

    <!-- Core Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-5 hover:-translate-y-1 hover:shadow-md transition-all duration-300 cursor-pointer">
            <div class="flex justify-between items-start">
                <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Active Students</div>
                <span class="text-emerald-500 font-bold text-xs">↑ 8%</span>
            </div>
            <div class="text-3xl font-extrabold text-gray-900 mt-2">1,240</div>
            <!-- Sparkline Chart -->
            <div class="h-8 mt-3">
                <svg class="w-full h-full" viewBox="0 0 100 30" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="studGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#10b981" stop-opacity="0.25"/>
                            <stop offset="100%" stop-color="#10b981" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <path d="M0,28 L20,24 L45,18 L70,22 L100,5 L100,30 L0,30 Z" fill="url(#studGrad)"/>
                    <path d="M0,28 L20,24 L45,18 L70,22 L100,5" fill="none" stroke="#10b981" stroke-width="2"/>
                </svg>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-5 hover:-translate-y-1 hover:shadow-md transition-all duration-300 cursor-pointer">
            <div class="flex justify-between items-start">
                <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Instructors</div>
                <span class="text-emerald-500 font-bold text-xs">Active</span>
            </div>
            <div class="text-3xl font-extrabold text-gray-900 mt-2">48</div>
            <!-- Progress Bar -->
            <div class="w-full bg-gray-100 h-1.5 rounded-full mt-5 overflow-hidden">
                <div class="bg-primary-500 h-full rounded-full" style="width: 100%"></div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-5 hover:-translate-y-1 hover:shadow-md transition-all duration-300 cursor-pointer">
            <div class="flex justify-between items-start">
                <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Tuition Collected</div>
                <span class="text-emerald-500 font-bold text-xs">92.4% Target</span>
            </div>
            <div class="text-3xl font-extrabold text-gray-900 mt-2">$285,450</div>
            <!-- Sparkline Chart -->
            <div class="h-8 mt-3">
                <svg class="w-full h-full" viewBox="0 0 100 30" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="tuiGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#3b82f6" stop-opacity="0.25"/>
                            <stop offset="100%" stop-color="#3b82f6" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <path d="M0,28 L30,22 L60,12 L80,15 L100,2 L100,30 L0,30 Z" fill="url(#tuiGrad)"/>
                    <path d="M0,28 L30,22 L60,12 L80,15 L100,2" fill="none" stroke="#3b82f6" stroke-width="2"/>
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-5 hover:-translate-y-1 hover:shadow-md transition-all duration-300 cursor-pointer">
            <div class="flex justify-between items-start">
                <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Attendance</div>
                <span class="text-emerald-500 font-bold text-xs">Synced</span>
            </div>
            <div class="text-3xl font-extrabold text-gray-900 mt-2">96.8%</div>
            <!-- Progress Bar -->
            <div class="w-full bg-gray-100 h-1.5 rounded-full mt-5 overflow-hidden">
                <div class="bg-emerald-500 h-full rounded-full" style="width: 96%"></div>
            </div>
        </div>
    </div>

    <!-- Quick Actions Panel -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6">
        <h2 class="text-sm font-bold text-gray-900 mb-4">Quick Administrative Tools</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <a href="{{ route('general.user-provisioning') }}" class="p-4 bg-gray-50 hover:bg-primary-50 hover:text-primary-700 rounded-xl text-center border border-gray-100 hover:border-primary-200 transition duration-200">
                <div class="text-xs font-bold">Add Student</div>
            </a>
            <a href="{{ route('general.fees-finance') }}" class="p-4 bg-gray-50 hover:bg-primary-50 hover:text-primary-700 rounded-xl text-center border border-gray-100 hover:border-primary-200 transition duration-200">
                <div class="text-xs font-bold">Collect Fee</div>
            </a>
            <a href="{{ route('general.timetable-generator') }}" class="p-4 bg-gray-50 hover:bg-primary-50 hover:text-primary-700 rounded-xl text-center border border-gray-100 hover:border-primary-200 transition duration-200">
                <div class="text-xs font-bold">Timetables</div>
            </a>
            <a href="{{ route('general.academics-setup') }}" class="p-4 bg-gray-50 hover:bg-primary-50 hover:text-primary-700 rounded-xl text-center border border-gray-100 hover:border-primary-200 transition duration-200">
                <div class="text-xs font-bold">Term Setup</div>
            </a>
            <a href="{{ route('general.hr-attendance') }}" class="p-4 bg-gray-50 hover:bg-primary-50 hover:text-primary-700 rounded-xl text-center border border-gray-100 hover:border-primary-200 transition duration-200">
                <div class="text-xs font-bold">Log Staff Leave</div>
            </a>
            <a href="{{ route('general.transport-hostel') }}" class="p-4 bg-gray-50 hover:bg-primary-50 hover:text-primary-700 rounded-xl text-center border border-gray-100 hover:border-primary-200 transition duration-200">
                <div class="text-xs font-bold">Logistics</div>
            </a>
        </div>
    </div>

    <!-- Receipts & Operations list -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Finance Receipts -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-150 overflow-hidden">
            <div class="p-5 border-b border-gray-100 flex justify-between items-center">
                <h3 class="text-sm font-bold text-gray-900">Recent Fee Settlements</h3>
                <span class="text-xs text-gray-400">Live feed</span>
            </div>
            <div class="divide-y divide-gray-100 text-xs">
                <div class="p-4 flex justify-between items-center hover:bg-gray-50/50 transition">
                    <div>
                        <div class="font-bold text-gray-800">Omar Alami (Grade 10)</div>
                        <div class="text-[10px] text-gray-400 mt-1">Payment ID: TXN-41250</div>
                    </div>
                    <div class="text-right">
                        <div class="font-extrabold text-gray-900">$1,200.00</div>
                        <span class="text-[9px] px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold border border-emerald-200 mt-1 inline-block">Cleared</span>
                    </div>
                </div>
                <div class="p-4 flex justify-between items-center hover:bg-gray-50/50 transition">
                    <div>
                        <div class="font-bold text-gray-800">Sofia Filali (Grade 7)</div>
                        <div class="text-[10px] text-gray-400 mt-1">Payment ID: TXN-41249</div>
                    </div>
                    <div class="text-right">
                        <div class="font-extrabold text-gray-900">$850.00</div>
                        <span class="text-[9px] px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold border border-emerald-200 mt-1 inline-block">Cleared</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent System Logs -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-150 overflow-hidden">
            <div class="p-5 border-b border-gray-100 flex justify-between items-center">
                <h3 class="text-sm font-bold text-gray-900">Campus Activity Logs</h3>
                <span class="text-xs text-gray-400">All Nodes</span>
            </div>
            <div class="divide-y divide-gray-100 text-xs">
                <div class="p-4 flex items-start space-x-3 hover:bg-gray-50/50 transition">
                    <span class="w-2 h-2 bg-primary-500 rounded-full mt-1.5 flex-shrink-0"></span>
                    <div>
                        <div class="font-semibold text-gray-700">General Admin imported 24 student records via CSV.</div>
                        <div class="text-[9px] text-gray-400 mt-1">Today at 10:42 AM</div>
                    </div>
                </div>
                <div class="p-4 flex items-start space-x-3 hover:bg-gray-50/50 transition">
                    <span class="w-2 h-2 bg-accent-500 rounded-full mt-1.5 flex-shrink-0"></span>
                    <div>
                        <div class="font-semibold text-gray-700">RFID device: GATE_01 synchronized attendance pings.</div>
                        <div class="text-[9px] text-gray-400 mt-1">Today at 08:00 AM</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
