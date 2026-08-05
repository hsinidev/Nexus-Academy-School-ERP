<x-app-layout>
    <x-slot name="header">
        {{ __('Online Fee Payment') }}
    </x-slot>

    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Secure Tuition Settlement</h1>
            <p class="text-xs text-gray-500 mt-1">Settle outstanding invoices securely online via credit card integration.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Payment Form -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6 lg:col-span-2 space-y-4">
                <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">Credit Card Payment</h2>
                
                <div class="space-y-3 text-xs">
                    <div>
                        <label class="block font-bold text-gray-500 mb-1">Cardholder Name</label>
                        <input type="text" placeholder="e.g. Yassine Parent" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-primary-500" />
                    </div>
                    <div>
                        <label class="block font-bold text-gray-500 mb-1">Card Details</label>
                        <div class="flex space-x-2">
                            <input type="text" placeholder="Card number (xxxx-xxxx-xxxx-xxxx)" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-primary-500" />
                            <input type="text" placeholder="MM/YY" class="w-20 px-3 py-2 border border-gray-300 rounded-lg text-xs text-center focus:outline-none focus:border-primary-500" />
                            <input type="text" placeholder="CVC" class="w-16 px-3 py-2 border border-gray-300 rounded-lg text-xs text-center focus:outline-none focus:border-primary-500" />
                        </div>
                    </div>
                </div>

                <div class="pt-4 flex justify-end">
                    <button class="px-4 py-2 bg-green-600 text-white rounded-lg text-xs font-bold hover:bg-green-700 transition" onclick="alert('Transaction processed successfully. Reference ID: TXN-50402')">
                        Pay $240.00 Securely
                    </button>
                </div>
            </div>

            <!-- Invoices breakdown -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6 space-y-4">
                <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">Invoice Details</h2>
                <div class="space-y-3 text-xs">
                    <div class="flex justify-between">
                        <span>Summer Camp Fee 2026</span>
                        <span class="font-bold text-gray-800">$240.00</span>
                    </div>
                    <div class="flex justify-between border-t border-gray-100 pt-2 font-bold text-sm">
                        <span>Total Due</span>
                        <span class="text-red-500">$240.00</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
