<x-app-layout>
    <x-slot name="header">
        {{ __('Classroom Attendance Tracker') }}
    </x-slot>

    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Attendance Roll Call</h1>
                <p class="text-xs text-gray-500 mt-1">Class: Grade 10 - Section A | Subject: Mathematics</p>
            </div>
            <button class="px-4 py-2 bg-primary-500 text-white rounded-lg text-xs font-bold hover:bg-primary-600 shadow transition" onclick="alert('Attendance registry saved.')">
                Save Register
            </button>
        </div>

        <!-- Student Attendance List -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-150 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-xs font-bold text-gray-500 border-b border-gray-150">
                            <th class="p-4">Roll ID</th>
                            <th class="p-4">Student Name</th>
                            <th class="p-4 text-center">Present</th>
                            <th class="p-4 text-center">Absent</th>
                            <th class="p-4 text-center">Late</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        <tr>
                            <td class="p-4 font-mono text-xs text-gray-400">#10245A</td>
                            <td class="p-4 font-bold text-gray-800">Yassine Learner</td>
                            <td class="p-4 text-center"><input type="radio" name="att_1" checked /></td>
                            <td class="p-4 text-center"><input type="radio" name="att_1" /></td>
                            <td class="p-4 text-center"><input type="radio" name="att_1" /></td>
                        </tr>
                        <tr>
                            <td class="p-4 font-mono text-xs text-gray-400">#10246A</td>
                            <td class="p-4 font-bold text-gray-800">Amina Learner</td>
                            <td class="p-4 text-center"><input type="radio" name="att_2" checked /></td>
                            <td class="p-4 text-center"><input type="radio" name="att_2" /></td>
                            <td class="p-4 text-center"><input type="radio" name="att_2" /></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
