<x-app-layout>
    <x-slot name="header">
        {{ __('Exams Schedule') }}
    </x-slot>

    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Upcoming Examination Dates</h1>
            <p class="text-xs text-gray-500 mt-1">Review official term exams schedules, target study syllabi, and room allocations.</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6 space-y-4">
            <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">Final Term Exams - June 2026</h2>
            
            <div class="space-y-3 pt-3 text-xs">
                <div class="p-4 bg-gray-50 border border-gray-100 rounded-xl flex justify-between items-center">
                    <div>
                        <div class="font-bold text-gray-800 text-sm">Advanced Mathematics (Written)</div>
                        <p class="text-gray-500 mt-1">Date: June 29, 2026 | Time: 09:00 - 11:30 | Room: Gymnasium Hall</p>
                    </div>
                    <span class="px-2 py-0.5 bg-red-105 text-red-800 font-bold rounded">Tomorrow</span>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
