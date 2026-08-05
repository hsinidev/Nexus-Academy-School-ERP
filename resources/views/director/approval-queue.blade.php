<x-app-layout>
    <x-slot name="header">
        {{ __('Approval Queue') }}
    </x-slot>

    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Executive Approvals Queue</h1>
            <p class="text-xs text-gray-500 mt-1">Review operational requests, leave plans, and budgetary expense records.</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-150 overflow-hidden">
            <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 p-6 bg-gray-50">Pending System Approvals</h2>
            
            <div class="divide-y divide-gray-100 text-xs">
                <!-- Request Item 1 -->
                <div class="p-6 flex justify-between items-center">
                    <div>
                        <span class="px-2 py-0.5 bg-yellow-100 text-yellow-800 rounded font-medium text-[9px] uppercase">Staff Leave Extension</span>
                        <div class="font-bold text-sm text-gray-800 mt-1">Fatima Zohra (Physics Faculty)</div>
                        <p class="text-gray-550 mt-1 text-[11px]">Requesting 5 days maternity extension starting July 1, 2026.</p>
                    </div>
                    <div class="flex space-x-2">
                        <button class="px-3 py-1.5 bg-[#8a33fd] text-white font-bold rounded-lg hover:bg-primary-600 transition" onclick="alert('Leave request approved.')">Approve</button>
                        <button class="px-3 py-1.5 border border-gray-300 font-bold rounded-lg text-gray-700 hover:bg-gray-50 transition" onclick="alert('Leave request rejected.')">Reject</button>
                    </div>
                </div>

                <!-- Request Item 2 -->
                <div class="p-6 flex justify-between items-center">
                    <div>
                        <span class="px-2 py-0.5 bg-red-100 text-red-800 rounded font-medium text-[9px] uppercase">Capital Expenditure Voucher</span>
                        <div class="font-bold text-sm text-gray-800 mt-1">Chemistry Laboratory reactives acquisition</div>
                        <p class="text-gray-550 mt-1 text-[11px]">Total voucher value: $1,250.00 | Requester: Head of Science Department</p>
                    </div>
                    <div class="flex space-x-2">
                        <button class="px-3 py-1.5 bg-[#8a33fd] text-white font-bold rounded-lg hover:bg-primary-600 transition" onclick="alert('Expense voucher approved.')">Approve</button>
                        <button class="px-3 py-1.5 border border-gray-300 font-bold rounded-lg text-gray-700 hover:bg-gray-50 transition" onclick="alert('Expense voucher rejected.')">Reject</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
