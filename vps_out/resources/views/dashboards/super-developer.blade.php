<div class="space-y-6 text-slate-100">
    <!-- Top Greeting and Status -->
    <div class="bg-slate-900/80 rounded-xl shadow-xl border border-emerald-500/20 p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 backdrop-blur-md">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-white flex items-center gap-2">
                <span class="inline-block w-3 h-3 rounded-full bg-emerald-500 animate-ping"></span>
                <span>System Architect Console</span>
            </h1>
            <p class="text-slate-450 text-sm mt-1">Nexus Multi-Tenant Gateway telemetry. Global operations console.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/30">
                ● Telemetry Stream Active
            </span>
            <span class="text-xs text-slate-500">Port 6001 Node</span>
        </div>
    </div>

    <!-- Telemetry Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5 hover:border-emerald-500/30 transition-all duration-200">
            <div class="flex justify-between items-start">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Server CPU Load</span>
                <span class="text-xs text-emerald-400 font-bold bg-emerald-500/10 px-1.5 py-0.5 rounded">Safe</span>
            </div>
            <div class="text-3xl font-black text-white mt-2 font-mono">24.5%</div>
            <div class="w-full bg-slate-800 rounded-full h-1.5 mt-3 overflow-hidden">
                <div class="bg-emerald-500 h-1.5 rounded-full" style="width: 24.5%"></div>
            </div>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5 hover:border-emerald-500/30 transition-all duration-200">
            <div class="flex justify-between items-start">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Memory Alloc</span>
                <span class="text-xs text-emerald-400 font-bold bg-emerald-500/10 px-1.5 py-0.5 rounded">Stable</span>
            </div>
            <div class="text-3xl font-black text-white mt-2 font-mono">6.2 GB <span class="text-xs text-slate-500 font-normal">/ 16 GB</span></div>
            <div class="w-full bg-slate-800 rounded-full h-1.5 mt-3 overflow-hidden">
                <div class="bg-emerald-400 h-1.5 rounded-full" style="width: 38.7%"></div>
            </div>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5 hover:border-emerald-500/30 transition-all duration-200">
            <div class="flex justify-between items-start">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Active Pools</span>
                <span class="text-xs text-emerald-400 font-bold bg-emerald-500/10 px-1.5 py-0.5 rounded">PgBouncer</span>
            </div>
            <div class="text-3xl font-black text-white mt-2 font-mono">142 <span class="text-xs text-slate-500 font-normal">conns</span></div>
            <div class="w-full bg-slate-800 rounded-full h-1.5 mt-3 overflow-hidden">
                <div class="bg-emerald-500 h-1.5 rounded-full" style="width: 15%"></div>
            </div>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5 hover:border-emerald-500/30 transition-all duration-200">
            <div class="flex justify-between items-start">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Tenant Databases</span>
                <span class="text-xs text-emerald-400 font-bold bg-emerald-500/10 px-1.5 py-0.5 rounded">Isolated</span>
            </div>
            <div class="text-3xl font-black text-white mt-2 font-mono">12 <span class="text-xs text-slate-500 font-normal">schools</span></div>
            <div class="w-full bg-slate-800 rounded-full h-1.5 mt-3 overflow-hidden">
                <div class="bg-emerald-400 h-1.5 rounded-full" style="width: 60%"></div>
            </div>
        </div>
    </div>

    <!-- Server Telemetry Charts & Logs -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Telemetry Graphs -->
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 lg:col-span-2">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-base font-bold text-white tracking-wide">Request Throughput (Sub-10ms latency)</h2>
                <span class="text-xs text-slate-450 font-mono">Real-time Stream</span>
            </div>
            <!-- Mock SVG Graph with glowing filter -->
            <div class="h-64 w-full bg-slate-950 rounded-lg border border-slate-800/80 flex items-end p-4 relative overflow-hidden">
                <div class="absolute inset-0 bg-grid-pattern opacity-5"></div>
                <svg class="w-full h-full text-emerald-500/10" viewBox="0 0 100 100" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="emeraldGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#10b981" stop-opacity="0.3"></stop>
                            <stop offset="100%" stop-color="#10b981" stop-opacity="0.0"></stop>
                        </linearGradient>
                    </defs>
                    <path d="M 0 80 Q 20 40 40 75 T 80 25 T 100 35 L 100 100 L 0 100 Z" fill="url(#emeraldGrad)"></path>
                    <path d="M 0 80 Q 20 40 40 75 T 80 25 T 100 35" fill="none" stroke="#10b981" stroke-width="2" filter="drop-shadow(0 0 8px rgba(16, 185, 129, 0.5))"></path>
                </svg>
                <div class="absolute top-4 left-4 text-xs font-semibold text-slate-400 bg-slate-900/90 border border-slate-800 px-2 py-1 rounded">
                    Avg rate: <span class="font-mono text-emerald-450">1,450 req/sec</span>
                </div>
            </div>
        </div>

        <!-- System Alerts Panel -->
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">
            <h2 class="text-base font-bold text-white mb-4">Subscription Alerts</h2>
            <div class="space-y-4">
                <div class="flex items-start space-x-3 p-3 bg-red-950/20 border border-red-900/30 rounded-lg">
                    <span class="w-2.5 h-2.5 rounded-full bg-red-500 mt-1 animate-pulse"></span>
                    <div>
                        <div class="text-xs font-bold text-red-200">Rabat Academy Limit Exceeded</div>
                        <div class="text-[10px] text-red-400 mt-0.5">SMS gateway threshold reached (10,000 pings).</div>
                    </div>
                </div>
                <div class="flex items-start space-x-3 p-3 bg-amber-950/20 border border-amber-900/30 rounded-lg">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 mt-1"></span>
                    <div>
                        <div class="text-xs font-bold text-amber-200">Renewal Pending</div>
                        <div class="text-[10px] text-amber-400 mt-0.5">Casablanca High due in 4 days. Plan: Enterprise.</div>
                    </div>
                </div>
                <div class="flex items-start space-x-3 p-3 bg-slate-950 border border-slate-800 rounded-lg">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 mt-1"></span>
                    <div>
                        <div class="text-xs font-bold text-slate-200">Database Backup Successful</div>
                        <div class="text-[10px] text-slate-400 mt-0.5">S3 backup completed for all 12 tenants.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Tenants Grid -->
    <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden shadow-2xl">
        <div class="p-6 border-b border-slate-800 flex justify-between items-center bg-slate-950/40">
            <h2 class="text-base font-bold text-white">Active Tenant Instances</h2>
            <a href="{{ route('super.tenant-management') }}" class="text-xs font-bold text-emerald-450 hover:text-emerald-400 transition-colors">Manage All Tenants &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-950/50 text-xs font-bold text-slate-400 border-b border-slate-800 uppercase tracking-wider">
                        <th class="p-4">School Subdomain</th>
                        <th class="p-4">Active Database</th>
                        <th class="p-4">Staff Count</th>
                        <th class="p-4">Students Limit</th>
                        <th class="p-4 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 text-sm">
                    <tr class="hover:bg-slate-950/30 transition-colors">
                        <td class="p-4 font-semibold text-white">casablanca.nexus.edu</td>
                        <td class="p-4 font-mono text-xs text-emerald-400">nexus_tenant_casablanca</td>
                        <td class="p-4 text-slate-300">84 staff</td>
                        <td class="p-4 text-slate-300">1,420 / 2,000</td>
                        <td class="p-4 text-right"><span class="px-2 py-0.5 bg-emerald-500/10 text-emerald-400 text-xs rounded-full font-medium border border-emerald-500/20">Active</span></td>
                    </tr>
                    <tr class="hover:bg-slate-950/30 transition-colors">
                        <td class="p-4 font-semibold text-white">rabat.nexus.edu</td>
                        <td class="p-4 font-mono text-xs text-emerald-400">nexus_tenant_rabat</td>
                        <td class="p-4 text-slate-300">52 staff</td>
                        <td class="p-4 text-slate-300">912 / 1,000</td>
                        <td class="p-4 text-right"><span class="px-2 py-0.5 bg-emerald-500/10 text-emerald-400 text-xs rounded-full font-medium border border-emerald-500/20">Active</span></td>
                    </tr>
                    <tr class="hover:bg-slate-950/30 transition-colors">
                        <td class="p-4 font-semibold text-white">marrakech.nexus.edu</td>
                        <td class="p-4 font-mono text-xs text-emerald-400">nexus_tenant_marrakech</td>
                        <td class="p-4 text-slate-300">32 staff</td>
                        <td class="p-4 text-slate-300">421 / 500</td>
                        <td class="p-4 text-right"><span class="px-2 py-0.5 bg-emerald-500/10 text-emerald-400 text-xs rounded-full font-medium border border-emerald-500/20">Active</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
