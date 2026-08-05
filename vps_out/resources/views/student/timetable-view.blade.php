<x-app-layout>
    <x-slot name="header">
        {{ __('Timetable View') }}
    </x-slot>

    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Weekly Class Timetable</h1>
            <p class="text-xs text-gray-500 mt-1">Review lecture slots, classrooms, and teacher allocations.</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6 space-y-4">
            <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">My Grade 10-A Timetable</h2>
            
            <div class="overflow-x-auto pt-3">
                <table class="w-full text-left border border-gray-200 rounded-lg text-xs">
                    <thead>
                        <tr class="bg-gray-100 text-gray-500 border-b border-gray-200">
                            <th class="p-3 border-r border-gray-200">Hour Slot</th>
                            <th class="p-3">Monday</th>
                            <th class="p-3">Tuesday</th>
                            <th class="p-3">Wednesday</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-gray-200">
                            <td class="p-3 border-r border-gray-200 bg-gray-50 font-bold">09:00 - 10:30</td>
                            <td class="p-3 bg-purple-50 text-primary-850 font-semibold border-r border-gray-100">Math (Room 4B)</td>
                            <td class="p-3 bg-blue-50 text-blue-850 font-semibold border-r border-gray-100">Physics (Lab 2)</td>
                            <td class="p-3 bg-purple-50 text-primary-850 font-semibold">Math (Room 4B)</td>
                        </tr>
                        <tr>
                            <td class="p-3 border-r border-gray-200 bg-gray-50 font-bold">11:00 - 12:30</td>
                            <td class="p-3 bg-red-50 text-red-805 font-semibold border-r border-gray-100">History (Room 2)</td>
                            <td class="p-3 bg-green-50 text-green-800 font-semibold border-r border-gray-100">English (Room 4B)</td>
                            <td class="p-3 bg-red-50 text-red-805 font-semibold">History (Room 2)</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
