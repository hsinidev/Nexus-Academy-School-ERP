<x-app-layout>
    <x-slot name="header">
        {{ __('Timetable Generator') }}
    </x-slot>

    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Academic Schedule Scheduler</h1>
            <p class="text-xs text-gray-500 mt-1">Prevent double-booking teachers, allocate classrooms, and auto-generate class timetables.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Timetable configuration -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6 lg:col-span-2 space-y-4">
                <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">Mock Timetable Simulator (Grade 10-A)</h2>
                
                <div class="overflow-x-auto">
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
                                <td class="p-3 bg-red-50 text-red-800 font-semibold border-r border-gray-100">History (Room 2)</td>
                                <td class="p-3 bg-green-50 text-green-800 font-semibold border-r border-gray-100">English (Room 4B)</td>
                                <td class="p-3 bg-red-50 text-red-800 font-semibold">History (Room 2)</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Auto-schedule panel -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6 space-y-4 flex flex-col justify-between">
                <div>
                    <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3 mb-4">Auto-Scheduler Assistant</h2>
                    <p class="text-gray-500 text-xs leading-relaxed mb-4">Select target criteria to automatically generate conflict-free schedules using AI slotting algorithms.</p>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 mb-1">Target Grade</label>
                            <select class="w-full text-xs border border-gray-300 rounded px-2.5 py-1.5 focus:outline-none bg-white">
                                <option>Grade 10 - Section A</option>
                                <option>Grade 11 - Section B</option>
                            </select>
                        </div>
                    </div>
                </div>
                <button class="w-full py-2.5 bg-primary-500 text-white rounded-lg text-xs font-bold hover:bg-primary-600 transition mt-6" onclick="alert('Auto-generation completed with 0 teacher conflicts.')">
                    Auto-Generate Timetable
                </button>
            </div>
        </div>
    </div>
</x-app-layout>
