<x-app-layout>
    <x-slot name="header">
        {{ __('Custom Role & Permission Builder') }}
    </x-slot>

    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Custom Role & Permissions Matrix</h1>
            <p class="text-xs text-gray-500 mt-1">Bind specific permissions to Spatie-backed user profiles across school branches globally.</p>
        </div>

        <!-- Permissions Matrix Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-150 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                <span class="text-xs font-bold text-gray-500">SYSTEM ROLES PERMISSION ACCESS INDEX</span>
                <button class="px-3.5 py-1.5 bg-[#8a33fd] text-white text-xs font-bold rounded-lg hover:bg-primary-600 transition" onclick="alert('Permissions mapped successfully.')">
                    Save Matrix Changes
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-xs font-bold text-gray-500 border-b border-gray-150">
                            <th class="p-4">Permission Name / Module</th>
                            <th class="p-4 text-center">Super Dev</th>
                            <th class="p-4 text-center">General Admin</th>
                            <th class="p-4 text-center">Director</th>
                            <th class="p-4 text-center">Teacher</th>
                            <th class="p-4 text-center">Parent</th>
                            <th class="p-4 text-center">Student</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        <tr>
                            <td class="p-4 font-bold text-gray-800">academics.timetable.edit</td>
                            <td class="p-4 text-center"><input type="checkbox" checked disabled /></td>
                            <td class="p-4 text-center"><input type="checkbox" checked /></td>
                            <td class="p-4 text-center"><input type="checkbox" checked /></td>
                            <td class="p-4 text-center"><input type="checkbox" /></td>
                            <td class="p-4 text-center"><input type="checkbox" disabled /></td>
                            <td class="p-4 text-center"><input type="checkbox" disabled /></td>
                        </tr>
                        <tr>
                            <td class="p-4 font-bold text-gray-800">finance.invoices.waive</td>
                            <td class="p-4 text-center"><input type="checkbox" checked disabled /></td>
                            <td class="p-4 text-center"><input type="checkbox" checked /></td>
                            <td class="p-4 text-center"><input type="checkbox" checked /></td>
                            <td class="p-4 text-center"><input type="checkbox" /></td>
                            <td class="p-4 text-center"><input type="checkbox" disabled /></td>
                            <td class="p-4 text-center"><input type="checkbox" disabled /></td>
                        </tr>
                        <tr>
                            <td class="p-4 font-bold text-gray-800">grades.input-marks</td>
                            <td class="p-4 text-center"><input type="checkbox" checked disabled /></td>
                            <td class="p-4 text-center"><input type="checkbox" checked /></td>
                            <td class="p-4 text-center"><input type="checkbox" /></td>
                            <td class="p-4 text-center"><input type="checkbox" checked /></td>
                            <td class="p-4 text-center"><input type="checkbox" disabled /></td>
                            <td class="p-4 text-center"><input type="checkbox" disabled /></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
