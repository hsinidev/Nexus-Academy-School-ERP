<x-app-layout>
    <x-slot name="header">
        {{ __('Tenant Management') }}
    </x-slot>

    <div class="space-y-6" x-data="{ showModal: false }">
        <!-- Actions & Header -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-xl font-bold text-gray-900">School Tenants</h1>
                <p class="text-xs text-gray-500 mt-1">Manage database isolation, wildcards, and subscriptions for campuses.</p>
            </div>
            <button @click="showModal = true" class="px-4 py-2 bg-primary-500 text-white rounded-lg text-xs font-bold hover:bg-primary-600 shadow transition">
                + Onboard School Branch
            </button>
        </div>

        <!-- Tenants Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-150 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row justify-between gap-4">
                <input type="text" placeholder="Search subdomains..." class="px-3 py-1.5 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-primary-500 w-64" />
                <div class="flex space-x-2">
                    <select class="px-3 py-1.5 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-primary-500 bg-white">
                        <option>All Tiers</option>
                        <option>Enterprise</option>
                        <option>Standard</option>
                    </select>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-xs font-bold text-gray-500 border-b border-gray-150">
                            <th class="p-4">Tenant Name</th>
                            <th class="p-4">Domain Subdomain</th>
                            <th class="p-4">DB Connection</th>
                            <th class="p-4">SLA Plan</th>
                            <th class="p-4">Uptime Status</th>
                            <th class="p-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        <tr>
                            <td class="p-4">
                                <div class="font-bold text-gray-800">Casablanca International School</div>
                                <div class="text-[10px] text-gray-400">Created: Jan 12, 2026</div>
                            </td>
                            <td class="p-4 font-mono text-xs text-primary-600">casablanca.nexus.edu</td>
                            <td class="p-4 font-mono text-xs text-gray-500">nexus_tenant_casablanca</td>
                            <td class="p-4"><span class="px-2 py-0.5 bg-purple-100 text-purple-750 text-xs rounded font-medium">Enterprise</span></td>
                            <td class="p-4"><span class="px-2 py-0.5 bg-green-100 text-green-800 text-xs rounded-full font-medium">Active</span></td>
                            <td class="p-4">
                                <button class="text-xs font-bold text-primary-500 hover:underline">Config</button>
                                <span class="text-gray-300 mx-1">|</span>
                                <button class="text-xs font-bold text-red-500 hover:underline">Suspend</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="p-4">
                                <div class="font-bold text-gray-800">Rabat Academy</div>
                                <div class="text-[10px] text-gray-400">Created: Feb 05, 2026</div>
                            </td>
                            <td class="p-4 font-mono text-xs text-primary-600">rabat.nexus.edu</td>
                            <td class="p-4 font-mono text-xs text-gray-500">nexus_tenant_rabat</td>
                            <td class="p-4"><span class="px-2 py-0.5 bg-blue-100 text-blue-750 text-xs rounded font-medium">Standard</span></td>
                            <td class="p-4"><span class="px-2 py-0.5 bg-green-100 text-green-800 text-xs rounded-full font-medium">Active</span></td>
                            <td class="p-4">
                                <button class="text-xs font-bold text-primary-500 hover:underline">Config</button>
                                <span class="text-gray-300 mx-1">|</span>
                                <button class="text-xs font-bold text-red-500 hover:underline">Suspend</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Onboarding Modal Mockup -->
        <div x-show="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 p-4" x-cloak>
            <div class="bg-white rounded-xl shadow-xl border border-gray-200 max-w-md w-full p-6 space-y-4">
                <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                    <h3 class="text-base font-bold text-gray-900">Provision New School Tenant</h3>
                    <button @click="showModal = false" class="text-gray-400 hover:text-gray-600">&times;</button>
                </div>
                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1">School Name</label>
                        <input type="text" placeholder="e.g. Marrakech Prep" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-primary-500" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1">Subdomain</label>
                        <input type="text" placeholder="e.g. marrakech" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-primary-500" />
                    </div>
                </div>
                <div class="flex justify-end space-x-2 pt-4">
                    <button @click="showModal = false" class="px-3 py-1.5 border border-gray-300 text-xs font-bold rounded-lg hover:bg-gray-50">Cancel</button>
                    <button @click="showModal = false; alert('Database creation initialized asynchronously.')" class="px-3 py-1.5 bg-[#8a33fd] text-white text-xs font-bold rounded-lg hover:bg-primary-600">Provision Now</button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
