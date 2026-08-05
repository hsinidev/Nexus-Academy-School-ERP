<x-app-layout>
    <x-slot name="header">
        {{ __('Transport & Hostel Management') }}
    </x-slot>

    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Logistics & Accommodation</h1>
            <p class="text-xs text-gray-500 mt-1">Manage school bus routes, driver rosters, hostel dorm occupancy, and room allocations.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Transport routes -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6 space-y-4">
                <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">Active Bus Routes</h2>
                <div class="space-y-3">
                    <div class="p-4 bg-gray-50 border border-gray-100 rounded-xl flex justify-between items-center text-xs">
                        <div>
                            <div class="font-bold text-gray-800 text-sm">Route Line A (North Suburbs)</div>
                            <div class="text-[10px] text-gray-500 mt-1">Driver: Ahmed Alami | Bus Plate: 12-A-5430</div>
                        </div>
                        <span class="px-2 py-0.5 bg-green-100 text-green-800 font-medium rounded">24/30 Seats Filled</span>
                    </div>
                </div>
            </div>

            <!-- Hostels -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6 space-y-4">
                <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">Hostel Occupancy Status</h2>
                <div class="space-y-3 text-xs">
                    <div class="p-4 bg-gray-50 border border-gray-100 rounded-xl flex justify-between items-center">
                        <div>
                            <div class="font-bold text-gray-800 text-sm">Newton Dorm (Boys)</div>
                            <div class="text-[10px] text-gray-500 mt-1">Warden: Coach Marcus | Room count: 20</div>
                        </div>
                        <span class="px-2 py-0.5 bg-purple-100 text-purple-800 font-medium rounded">85% Occupied</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
