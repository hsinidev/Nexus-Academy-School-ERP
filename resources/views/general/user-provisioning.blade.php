<x-app-layout>
    <x-slot name="header">
        {{ __('User Provisioning & Registrar') }}
    </x-slot>

    <div class="space-y-6" x-data="{ showImport: false }">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Registrar Directory</h1>
                <p class="text-xs text-gray-500 mt-1">Review student admissions, parent bindings, and teacher profile logs.</p>
            </div>
            <button @click="showImport = true" class="px-4 py-2 bg-primary-500 text-white rounded-lg text-xs font-bold hover:bg-primary-600 shadow transition">
                Bulk Import (CSV)
            </button>
        </div>

        <!-- Registry List Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-150 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row justify-between gap-4">
                <input type="text" placeholder="Search by name, email, or roll number..." class="px-3 py-1.5 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-primary-500 w-72" />
                <div class="flex space-x-2">
                    <select class="px-3 py-1.5 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-primary-500 bg-white">
                        <option>All Roles</option>
                        <option>Student</option>
                        <option>Teacher</option>
                        <option>Parent</option>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-xs font-bold text-gray-500 border-b border-gray-150">
                            <th class="p-4">Name / ID</th>
                            <th class="p-4">System Email</th>
                            <th class="p-4">Assigned Spatie Role</th>
                            <th class="p-4">Campus Registry</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        <tr>
                            <td class="p-4">
                                <div class="font-bold text-gray-800">Yassine Learner</div>
                                <div class="text-[10px] text-gray-400">Roll: #10245A</div>
                            </td>
                            <td class="p-4 text-xs font-mono text-gray-500">student@nexus.edu</td>
                            <td class="p-4"><span class="px-2 py-0.5 bg-green-100 text-green-800 text-xs rounded font-medium">Student</span></td>
                            <td class="p-4 text-gray-600 text-xs font-semibold">Casablanca Branch</td>
                            <td class="p-4"><span class="px-2 py-0.5 bg-green-100 text-green-800 text-xs rounded-full font-medium">Active</span></td>
                            <td class="p-4">
                                <button class="text-xs font-bold text-primary-500 hover:underline">Edit Profile</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="p-4">
                                <div class="font-bold text-gray-800">Teacher Lead</div>
                                <div class="text-[10px] text-gray-400">ID: #T8804</div>
                            </td>
                            <td class="p-4 text-xs font-mono text-gray-500">teacher@nexus.edu</td>
                            <td class="p-4"><span class="px-2 py-0.5 bg-purple-100 text-purple-800 text-xs rounded font-medium">Teacher</span></td>
                            <td class="p-4 text-gray-600 text-xs font-semibold">Casablanca Branch</td>
                            <td class="p-4"><span class="px-2 py-0.5 bg-green-100 text-green-800 text-xs rounded-full font-medium">Active</span></td>
                            <td class="p-4">
                                <button class="text-xs font-bold text-primary-500 hover:underline">Edit Profile</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Import Modal Mockup -->
        <div x-show="showImport" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 p-4" x-cloak>
            <div class="bg-white rounded-xl shadow-xl border border-gray-200 max-w-md w-full p-6 space-y-4">
                <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                    <h3 class="text-base font-bold text-gray-900">Upload CSV registrar sheet</h3>
                    <button @click="showImport = false" class="text-gray-400 hover:text-gray-600">&times;</button>
                </div>
                <div class="border-2 border-dashed border-gray-200 rounded-lg p-8 text-center text-xs text-gray-450 hover:bg-gray-50 transition cursor-pointer" onclick="alert('CSV parser simulation started.')">
                    Drag and drop file here, or click to browse
                </div>
                <div class="flex justify-end space-x-2 pt-4">
                    <button @click="showImport = false" class="px-3 py-1.5 border border-gray-300 text-xs font-bold rounded-lg hover:bg-gray-50">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
