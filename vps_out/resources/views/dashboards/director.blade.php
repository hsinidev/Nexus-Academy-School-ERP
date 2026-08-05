<div class="space-y-6">
    <!-- Greeting and Status -->
    <div class="bg-gradient-to-r from-[#1c1917] to-[#292524] rounded-2xl shadow-lg border border-amber-500/20 p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 text-white">
        <div>
            <h1 class="text-2xl font-black tracking-tight text-white flex items-center gap-2">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-amber-500 animate-pulse"></span>
                <span>Director's Executive Suite</span>
            </h1>
            <p class="text-stone-300 text-xs mt-1">High-level institutional statistics, budget approvals, and PR risk monitoring.</p>
        </div>
        <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/25">
            ● Institution Rating: 4.8★ Excellent
        </span>
    </div>

    <!-- Executive Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl shadow-sm border border-stone-150 p-6 hover:-translate-y-1 hover:shadow-md transition-all duration-350 cursor-pointer group">
            <div class="flex justify-between items-start">
                <div class="text-xs font-bold text-stone-500 uppercase tracking-wider">Avg Grade GPA</div>
                <span class="text-emerald-600 font-bold text-xs">↑ 2.4%</span>
            </div>
            <div class="text-3xl font-black text-stone-900 mt-2 font-mono">15.4 <span class="text-xs text-stone-400 font-normal">/ 20</span></div>
            <!-- Sparkline Chart -->
            <div class="h-10 mt-4 overflow-hidden rounded-lg bg-stone-50/50 p-1">
                <svg class="w-full h-full text-emerald-500/10" viewBox="0 0 100 30" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="gpaGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#10b981" stop-opacity="0.25"/>
                            <stop offset="100%" stop-color="#10b981" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <path d="M0,25 Q15,20 30,15 T60,18 T90,5 L100,5 L100,30 L0,30 Z" fill="url(#gpaGrad)"/>
                    <path d="M0,25 Q15,20 30,15 T60,18 T90,5 L100,5" fill="none" stroke="#10b981" stroke-width="2"/>
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-stone-150 p-6 hover:-translate-y-1 hover:shadow-md transition-all duration-355 cursor-pointer group">
            <div class="flex justify-between items-start">
                <div class="text-xs font-bold text-stone-500 uppercase tracking-wider">Satisfaction</div>
                <span class="text-amber-600 font-bold text-xs">↑ 1.2%</span>
            </div>
            <div class="text-3xl font-black text-stone-900 mt-2 font-mono">94.8%</div>
            <!-- Sparkline Chart -->
            <div class="h-10 mt-4 overflow-hidden rounded-lg bg-stone-50/50 p-1">
                <svg class="w-full h-full text-amber-500/10" viewBox="0 0 100 30" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="satGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#d97706" stop-opacity="0.25"/>
                            <stop offset="100%" stop-color="#d97706" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <path d="M0,25 Q20,10 40,22 T80,12 T100,5 L100,30 L0,30 Z" fill="url(#satGrad)"/>
                    <path d="M0,25 Q20,10 40,22 T80,12 T100,5" fill="none" stroke="#d97706" stroke-width="2"/>
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-stone-150 p-6 hover:-translate-y-1 hover:shadow-md transition-all duration-360 cursor-pointer group">
            <div class="flex justify-between items-start">
                <div class="text-xs font-bold text-stone-500 uppercase tracking-wider">Revenue (YTD)</div>
                <span class="text-emerald-600 font-bold text-xs">+$14k</span>
            </div>
            <div class="text-3xl font-black text-stone-900 mt-2 font-mono">$342,500</div>
            <!-- Sparkline Chart -->
            <div class="h-10 mt-4 overflow-hidden rounded-lg bg-stone-50/50 p-1">
                <svg class="w-full h-full text-emerald-500/10" viewBox="0 0 100 30" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="revGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#10b981" stop-opacity="0.25"/>
                            <stop offset="100%" stop-color="#10b981" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <path d="M0,28 L20,25 L40,20 L60,12 L80,8 L100,3 L100,30 L0,30 Z" fill="url(#revGrad)"/>
                    <path d="M0,28 L20,25 L40,20 L60,12 L80,8 L100,3" fill="none" stroke="#10b981" stroke-width="2"/>
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-stone-150 p-6 hover:-translate-y-1 hover:shadow-md transition-all duration-365 cursor-pointer group">
            <div class="flex justify-between items-start">
                <div class="text-xs font-bold text-stone-500 uppercase tracking-wider">Budget Requests</div>
                <span class="text-rose-600 font-bold text-xs">2 Action</span>
            </div>
            <div class="text-3xl font-black text-rose-700 mt-2 font-mono">$4,250</div>
            <!-- Sparkline Chart -->
            <div class="h-10 mt-4 overflow-hidden rounded-lg bg-stone-50/50 p-1">
                <svg class="w-full h-full text-rose-500/10" viewBox="0 0 100 30" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="reqGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#f43f5e" stop-opacity="0.25"/>
                            <stop offset="100%" stop-color="#f43f5e" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <path d="M0,5 Q30,28 60,10 T100,25 L100,30 L0,30 Z" fill="url(#reqGrad)"/>
                    <path d="M0,5 Q30,28 60,10 T100,25" fill="none" stroke="#f43f5e" stroke-width="2"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Approvals & Feedback Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Budget & Leave approvals -->
        <div class="bg-white rounded-2xl shadow-sm border border-stone-150 p-6 lg:col-span-2 space-y-4">
            <div class="flex justify-between items-center border-b border-stone-50 pb-3">
                <h2 class="text-sm font-bold text-stone-900 flex items-center gap-2">
                    <svg class="w-4.5 h-4.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                    <span>Pending Approvals Queue</span>
                </h2>
                <a href="{{ route('director.approval-queue') }}" class="text-xs font-bold text-amber-600 hover:text-amber-700 transition">View All &rarr;</a>
            </div>
            
            <div class="space-y-4">
                <div class="p-4 bg-stone-50/40 rounded-2xl border border-stone-100/80 flex justify-between items-center hover:bg-stone-50/70 transition">
                    <div>
                        <span class="px-2.5 py-1 bg-amber-50 text-amber-800 text-[10px] rounded-xl font-bold border border-amber-200">Leave Request</span>
                        <div class="font-bold text-sm text-stone-900 mt-2">Fatima Zohra (Teacher)</div>
                        <div class="text-xs text-stone-500 mt-1">Maternity extension: 5 days starting July 1.</div>
                    </div>
                    <div class="flex space-x-2">
                        <button class="px-3.5 py-2 bg-amber-600 text-white text-xs font-bold rounded-xl hover:bg-amber-700 shadow-sm transition">Approve</button>
                        <button class="px-3.5 py-2 bg-white border border-stone-200 text-stone-700 text-xs font-bold rounded-xl hover:bg-stone-50 transition">Reject</button>
                    </div>
                </div>

                <div class="p-4 bg-stone-50/40 rounded-2xl border border-stone-100/80 flex justify-between items-center hover:bg-stone-50/70 transition">
                    <div>
                        <span class="px-2.5 py-1 bg-rose-50 text-rose-800 text-[10px] rounded-xl font-bold border border-rose-100">Expense Voucher</span>
                        <div class="font-bold text-sm text-stone-900 mt-2">Chemistry Lab Supplies</div>
                        <div class="text-xs text-stone-500 mt-1">Acquisition of lab reactives for term exams ($1,250).</div>
                    </div>
                    <div class="flex space-x-2">
                        <button class="px-3.5 py-2 bg-amber-600 text-white text-xs font-bold rounded-xl hover:bg-amber-700 shadow-sm transition">Approve</button>
                        <button class="px-3.5 py-2 bg-white border border-stone-200 text-stone-700 text-xs font-bold rounded-xl hover:bg-stone-50 transition">Reject</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Latest Circulars and announcements -->
        <div class="bg-white rounded-2xl shadow-sm border border-stone-150 p-6 space-y-4">
            <div class="flex justify-between items-center border-b border-stone-50 pb-3">
                <h2 class="text-sm font-bold text-stone-900 flex items-center gap-2">
                    <svg class="w-4.5 h-4.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" /></svg>
                    <span>Global Announcements</span>
                </h2>
                <a href="{{ route('director.announcements') }}" class="text-xs font-bold text-amber-600 hover:text-amber-700 transition">Write &rarr;</a>
            </div>
            
            <div class="space-y-4">
                <div class="border-l-4 border-amber-500 pl-4 py-1 hover:bg-stone-50/50 rounded-r-lg transition">
                    <div class="text-xs font-bold text-stone-900">Final Term Exams Schedule</div>
                    <div class="text-[10px] text-stone-400 mt-1">Published 2 days ago to Parents & Students</div>
                </div>
                <div class="border-l-4 border-amber-600 pl-4 py-1 hover:bg-stone-50/50 rounded-r-lg transition">
                    <div class="text-xs font-bold text-stone-900">Summer Camp Registrations</div>
                    <div class="text-[10px] text-stone-400 mt-1">Published 1 week ago to Parents</div>
                </div>
            </div>
        </div>
    </div>
</div>
