<x-app-layout>
    <x-slot name="header">
        {{ __('HR / Staff Attendance') }}
    </x-slot>

    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Human Resources & Staff Logs</h1>
            <p class="text-xs text-gray-500 mt-1">Monitor teacher login activity, log substitute requests, and calculate salary adjustments.</p>
        </div>

        <!-- HR staff list table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-150 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row justify-between gap-4">
                <input type="text" placeholder="Search faculty..." class="px-3 py-1.5 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-primary-500 w-64" />
                <button class="px-3 py-1.5 bg-[#8a33fd] text-white text-xs font-bold rounded hover:bg-primary-600">+ Add Staff Profile</button>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-xs font-bold text-gray-500 border-b border-gray-150">
                            <th class="p-4">Staff Member</th>
                            <th class="p-4">Designation</th>
                            <th class="p-4">Monthly Basic Salary</th>
                            <th class="p-4">Daily Attendance</th>
                            <th class="p-4">Uptime Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        <tr>
                            <td class="p-4">
                                <div class="font-bold text-gray-800">Teacher Lead</div>
                                <div class="text-[10px] text-gray-400">Join date: Jan 2024</div>
                            </td>
                            <td class="p-4 text-xs font-semibold text-gray-650">Mathematics HOD</td>
                            <td class="p-4 font-mono text-xs font-bold text-gray-600">$3,200.00</td>
                            <td class="p-4 text-xs text-gray-500">22 / 22 days present</td>
                            <td class="p-4"><span class="px-2.5 py-0.5 bg-green-105 text-green-800 text-[10px] font-bold rounded-full">Logged In</span></td>
                        </tr>
                        <tr>
                            <td class="p-4">
                                <div class="font-bold text-gray-800">Fatima Zohra</div>
                                <div class="text-[10px] text-gray-400">Join date: Aug 2025</div>
                            </td>
                            <td class="p-4 text-xs font-semibold text-gray-650">Physics Instructor</td>
                            <td class="p-4 font-mono text-xs font-bold text-gray-600">$2,800.00</td>
                            <td class="p-4 text-xs text-gray-500">17 / 22 days present</td>
                            <td class="p-4"><span class="px-2.5 py-0.5 bg-yellow-105 text-yellow-800 text-[10px] font-bold rounded-full">On Leave</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
