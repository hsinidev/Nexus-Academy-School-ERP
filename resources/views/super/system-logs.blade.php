<x-app-layout>
    <x-slot name="header">
        {{ __('System Logs Viewer') }}
    </x-slot>

    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">System Logs & Auditing</h1>
            <p class="text-xs text-gray-500 mt-1">Real-time log aggregation from all 12 isolated tenant instances.</p>
        </div>

        <!-- Terminal Console -->
        <div class="bg-gray-900 text-green-400 font-mono text-xs rounded-xl shadow-lg border border-gray-800 overflow-hidden flex flex-col h-96">
            <!-- Header bar -->
            <div class="bg-gray-800 px-4 py-2 border-b border-gray-700 flex justify-between items-center text-gray-400">
                <div class="flex space-x-2 items-center">
                    <span class="w-3 h-3 rounded-full bg-red-500"></span>
                    <span class="w-3 h-3 rounded-full bg-yellow-500"></span>
                    <span class="w-3 h-3 rounded-full bg-green-500"></span>
                    <span class="ml-2">stdout / stderr console output</span>
                </div>
                <div class="flex space-x-3 text-[10px]">
                    <span class="cursor-pointer hover:text-white">Clear console</span>
                    <span>|</span>
                    <span class="cursor-pointer hover:text-white">Auto scroll [ON]</span>
                </div>
            </div>

            <!-- Terminal rows -->
            <div class="p-4 flex-1 overflow-y-auto space-y-2">
                <div>[2026-06-28 14:00:02] <span class="text-blue-400">INFO:</span> Spatie tenant connection manager boot successful. database=nexus_tenant_casablanca</div>
                <div>[2026-06-28 14:02:14] <span class="text-blue-400">INFO:</span> Horizon queue worker "default" spawned successfully. pid=14012</div>
                <div>[2026-06-28 14:15:30] <span class="text-yellow-400">WARN:</span> PgBouncer transaction pooling threshold reached 80% capacity. scaling up connection poolers...</div>
                <div>[2026-06-28 14:24:12] <span class="text-red-400">ERROR:</span> Rabat Academy Massar API connection timeout. circuit breaker active. retrying in 300s...</div>
                <div>[2026-06-28 14:32:05] <span class="text-blue-400">INFO:</span> Cron job: "attendance:iot-sync" finished. processed 420 pings in 1.45s.</div>
                <div>[2026-06-28 14:48:50] <span class="text-blue-400">INFO:</span> User general@nexus.edu authenticated successfully. IP=127.0.0.1</div>
                <div>[2026-06-28 14:50:30] <span class="text-blue-400">INFO:</span> CSS & JS build compiled successfully via @tailwindcss/vite.</div>
            </div>
        </div>
    </div>
</x-app-layout>
