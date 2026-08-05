<x-app-layout>
    <x-slot name="header">
        {{ __('Complaints Tracker') }}
    </x-slot>

    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Parent Grievance Mediation</h1>
            <p class="text-xs text-gray-500 mt-1">Review hot tickets submitted by parents that need mediation or director intervention.</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-150 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gray-50">
                <span class="text-xs font-bold text-gray-500">Active grievance tickets</span>
            </div>
            
            <div class="divide-y divide-gray-100 text-xs">
                <div class="p-6 flex justify-between items-center">
                    <div>
                        <span class="px-2 py-0.5 bg-red-100 text-red-800 rounded font-medium text-[9px] uppercase">High Priority</span>
                        <div class="font-bold text-sm text-gray-800 mt-1">Inaccurate grade entry in term report card</div>
                        <p class="text-gray-550 mt-1 text-[11px]">Submitted by: Parent Guardian | Child: Yassine Learner | Status: Open</p>
                    </div>
                    <button class="px-3 py-1.5 bg-[#8a33fd] text-white font-bold rounded-lg hover:bg-primary-600 transition" onclick="alert('Mediation chat initiated.')">Initiate Mediation</button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
