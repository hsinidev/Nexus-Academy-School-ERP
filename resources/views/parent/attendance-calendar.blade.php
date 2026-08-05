<x-app-layout>
    <x-slot name="header">
        {{ __('Attendance Calendar') }}
    </x-slot>

    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Absenteeism & Attendance Log</h1>
            <p class="text-xs text-gray-500 mt-1">Review monthly presence grids for your children, showing excused or unexcused demerit markings.</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6 space-y-4">
            <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">June 2026 Register Calendar</h2>
            
            <div class="grid grid-cols-7 gap-2 text-center text-xs pt-3 font-semibold">
                <span class="text-gray-400">Mon</span>
                <span class="text-gray-400">Tue</span>
                <span class="text-gray-400">Wed</span>
                <span class="text-gray-400">Thu</span>
                <span class="text-gray-400">Fri</span>
                <span class="text-gray-400">Sat</span>
                <span class="text-gray-400">Sun</span>

                <!-- Days mock -->
                <div class="p-3 bg-green-50 text-green-800 rounded-lg font-bold border border-green-200">1</div>
                <div class="p-3 bg-green-50 text-green-800 rounded-lg font-bold border border-green-200">2</div>
                <div class="p-3 bg-green-50 text-green-800 rounded-lg font-bold border border-green-200">3</div>
                <div class="p-3 bg-green-50 text-green-800 rounded-lg font-bold border border-green-200">4</div>
                <div class="p-3 bg-green-50 text-green-800 rounded-lg font-bold border border-green-200">5</div>
                <div class="p-3 bg-gray-100 text-gray-400 rounded-lg">6</div>
                <div class="p-3 bg-gray-100 text-gray-400 rounded-lg">7</div>
            </div>
        </div>
    </div>
</x-app-layout>
