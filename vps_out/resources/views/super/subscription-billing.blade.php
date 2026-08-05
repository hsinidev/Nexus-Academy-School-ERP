<x-app-layout>
    <x-slot name="header">
        {{ __('Subscription & Billing Control') }}
    </x-slot>

    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Subscription Plans & Revenue</h1>
            <p class="text-xs text-gray-500 mt-1">Configure subscription pricing plans, view invoice histories, and track monthly recurring revenue (MRR).</p>
        </div>

        <!-- SaaS Tiers Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Basic Plan -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6 flex flex-col justify-between">
                <div>
                    <h3 class="text-sm font-bold text-gray-400 uppercase">Starter Campuses</h3>
                    <div class="text-3xl font-extrabold text-gray-900 mt-2">$99<span class="text-xs text-gray-400 font-normal">/month</span></div>
                    <p class="text-xs text-gray-500 mt-3">Up to 250 students, standard support SLA. 4 active campuses.</p>
                </div>
                <button class="w-full py-2 border border-gray-200 text-xs font-bold rounded-lg hover:bg-gray-50 mt-6">Edit Pricing</button>
            </div>

            <!-- Professional Plan -->
            <div class="bg-white rounded-xl shadow-sm border-2 border-primary-500 p-6 flex flex-col justify-between relative">
                <span class="absolute top-0 right-6 transform -translate-y-1/2 px-2 py-0.5 bg-primary-500 text-white text-[10px] font-bold rounded-full">POPULAR</span>
                <div>
                    <h3 class="text-sm font-bold text-gray-400 uppercase">Growth Campuses</h3>
                    <div class="text-3xl font-extrabold text-gray-900 mt-2">$249<span class="text-xs text-gray-400 font-normal">/month</span></div>
                    <p class="text-xs text-gray-500 mt-3">Up to 1,000 students, automated SMS gateways, priority SLA. 6 active campuses.</p>
                </div>
                <button class="w-full py-2 bg-primary-500 text-white text-xs font-bold rounded-lg hover:bg-primary-600 mt-6">Edit Pricing</button>
            </div>

            <!-- Custom Plan -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6 flex flex-col justify-between">
                <div>
                    <h3 class="text-sm font-bold text-gray-400 uppercase">Enterprise Elite</h3>
                    <div class="text-3xl font-extrabold text-gray-900 mt-2">Custom</div>
                    <p class="text-xs text-gray-500 mt-3">Unlimited students, dedicated database cluster instance, API endpoints access.</p>
                </div>
                <button class="w-full py-2 border border-gray-200 text-xs font-bold rounded-lg hover:bg-gray-50 mt-6">Contact Sales</button>
            </div>
        </div>

        <!-- Invoices List -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-150 overflow-hidden">
            <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 p-6">Recent Settlement Register</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-xs font-bold text-gray-500 border-b border-gray-150">
                            <th class="p-4">Invoice ID</th>
                            <th class="p-4">Campus Tenant</th>
                            <th class="p-4">Billing Date</th>
                            <th class="p-4">Total Settled</th>
                            <th class="p-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        <tr>
                            <td class="p-4 font-mono text-xs text-gray-600">INV-2026-0045</td>
                            <td class="p-4 font-bold text-gray-800">Casablanca International School</td>
                            <td class="p-4 text-xs text-gray-500">June 28, 2026</td>
                            <td class="p-4 font-bold">$249.00</td>
                            <td class="p-4"><span class="px-2 py-0.5 bg-green-100 text-green-800 text-xs rounded-full font-medium">Settled</span></td>
                        </tr>
                        <tr>
                            <td class="p-4 font-mono text-xs text-gray-600">INV-2026-0044</td>
                            <td class="p-4 font-bold text-gray-800">Rabat Academy</td>
                            <td class="p-4 text-xs text-gray-500">June 27, 2026</td>
                            <td class="p-4 font-bold">$99.00</td>
                            <td class="p-4"><span class="px-2 py-0.5 bg-green-100 text-green-800 text-xs rounded-full font-medium">Settled</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
