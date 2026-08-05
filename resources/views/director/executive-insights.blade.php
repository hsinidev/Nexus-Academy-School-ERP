<x-app-layout>
    <x-slot name="header">
        {{ __('Executive Insights Dashboard') }}
    </x-slot>

    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Executive Insights</h1>
            <p class="text-xs text-gray-500 mt-1">High-level financial summaries, operational index numbers, and performance charts.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Revenue collection vs deficit -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6 lg:col-span-2 space-y-4">
                <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">Monthly Collections Overview</h2>
                <div class="h-48 flex items-end space-x-6 pt-6">
                    <div class="flex-1 flex flex-col items-center">
                        <div class="w-full bg-primary-100 rounded-t-lg h-24 relative">
                            <span class="absolute -top-6 left-1/2 transform -translate-x-1/2 text-[10px] font-bold text-gray-500">$12k</span>
                        </div>
                        <span class="text-[10px] text-gray-450 mt-2">April</span>
                    </div>
                    <div class="flex-1 flex flex-col items-center">
                        <div class="w-full bg-primary-350 rounded-t-lg h-36 relative">
                            <span class="absolute -top-6 left-1/2 transform -translate-x-1/2 text-[10px] font-bold text-gray-500">$18k</span>
                        </div>
                        <span class="text-[10px] text-gray-450 mt-2">May</span>
                    </div>
                    <div class="flex-1 flex flex-col items-center">
                        <div class="w-full bg-[#8a33fd] rounded-t-lg h-44 relative">
                            <span class="absolute -top-6 left-1/2 transform -translate-x-1/2 text-[10px] font-bold text-gray-500">$22k</span>
                        </div>
                        <span class="text-[10px] text-gray-450 mt-2">June</span>
                    </div>
                </div>
            </div>

            <!-- Operating statistics -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6 space-y-4">
                <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">Key Metrics</h2>
                <div class="space-y-4 text-xs">
                    <div>
                        <span class="text-gray-400 block font-semibold uppercase">Total Staff Payroll (YTD)</span>
                        <span class="font-bold text-gray-800 text-sm">$84,500.00</span>
                    </div>
                    <div>
                        <span class="text-gray-400 block font-semibold uppercase">Operating Margin</span>
                        <span class="font-bold text-green-500 text-sm">22.4%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
