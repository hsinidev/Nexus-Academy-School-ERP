<x-app-layout>
    <x-slot name="header">
        {{ __('Fees & Finance Manager') }}
    </x-slot>

    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Tuition Fees & Payments</h1>
            <p class="text-xs text-gray-500 mt-1">Configure student invoices, create fee allocation templates, and monitor incoming bank clearances.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Active Fee Groups -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6 lg:col-span-2 space-y-4">
                <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                    <h2 class="text-sm font-bold text-gray-900">Active Fee Templates</h2>
                    <button class="px-3 py-1.5 bg-[#8a33fd] text-white text-xs font-bold rounded hover:bg-primary-600">+ Create Fee Structure</button>
                </div>

                <div class="space-y-3">
                    <div class="p-4 bg-gray-50 border border-gray-100 rounded-xl flex justify-between items-center">
                        <div>
                            <div class="font-bold text-gray-800">Summer Camp Fee 2026</div>
                            <div class="text-xs text-gray-500">Amount: $240.00 | Allocated to: Grade 10, Grade 11</div>
                        </div>
                        <span class="px-2 py-0.5 bg-green-100 text-green-800 text-xs font-medium rounded">Open</span>
                    </div>

                    <div class="p-4 bg-gray-50 border border-gray-100 rounded-xl flex justify-between items-center">
                        <div>
                            <div class="font-bold text-gray-800">Chemistry Laboratory Fee</div>
                            <div class="text-xs text-gray-500">Amount: $45.00 | Allocated to: Grade 11 Science Section</div>
                        </div>
                        <span class="px-2 py-0.5 bg-green-100 text-green-800 text-xs font-medium rounded">Open</span>
                    </div>
                </div>
            </div>

            <!-- Summary metrics -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6 space-y-4">
                <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">Revenue Collection Summary</h2>
                <div class="space-y-3 text-xs">
                    <div>
                        <span class="text-gray-400 block font-semibold uppercase">Total Invoiced (Term 2)</span>
                        <span class="font-bold text-gray-800 text-base">$45,280.00</span>
                    </div>
                    <div>
                        <span class="text-gray-400 block font-semibold uppercase">Total Collected</span>
                        <span class="font-bold text-green-500 text-base">$41,040.00</span>
                    </div>
                    <div>
                        <span class="text-gray-400 block font-semibold uppercase">Pending Balance</span>
                        <span class="font-bold text-red-500 text-base">$4,240.00</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
