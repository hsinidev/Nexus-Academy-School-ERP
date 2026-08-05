<x-app-layout>
    <x-slot name="header">
        {{ __('Academics Master Setup') }}
    </x-slot>

    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Academic Structure</h1>
            <p class="text-xs text-gray-500 mt-1">Configure active school years, semesters, classroom units, and subjects.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Classes and Sections Builder -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6 lg:col-span-2 space-y-4">
                <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                    <h2 class="text-sm font-bold text-gray-900">Configured Grades & Section Allocations</h2>
                    <button class="px-3 py-1.5 bg-[#8a33fd] text-white text-xs font-bold rounded hover:bg-primary-600" onclick="alert('Initializing new grade configuration form...')">+ Add Grade</button>
                </div>
                
                <div class="space-y-3">
                    <div class="p-4 bg-gray-50 rounded-xl border border-gray-100 flex justify-between items-center">
                        <div>
                            <div class="font-bold text-gray-800">Grade 10</div>
                            <div class="text-xs text-gray-500">Sections: Section A, Section B | 4 subjects assigned</div>
                        </div>
                        <div class="flex space-x-2">
                            <button class="px-2.5 py-1 text-xs bg-white border border-gray-300 rounded font-semibold text-gray-700 hover:bg-gray-150">Configure</button>
                        </div>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-xl border border-gray-100 flex justify-between items-center">
                        <div>
                            <div class="font-bold text-gray-800">Grade 11</div>
                            <div class="text-xs text-gray-500">Sections: Section A, Section B, Section C | 6 subjects assigned</div>
                        </div>
                        <div class="flex space-x-2">
                            <button class="px-2.5 py-1 text-xs bg-white border border-gray-300 rounded font-semibold text-gray-700 hover:bg-gray-150">Configure</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- School Year Settings -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6 space-y-4">
                <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">Session Configuration</h2>
                <div class="space-y-3 text-xs">
                    <div>
                        <span class="text-gray-400 block font-semibold uppercase">Active School Year</span>
                        <span class="font-bold text-gray-800 text-sm">2025 - 2026 Academic Session</span>
                    </div>
                    <div>
                        <span class="text-gray-400 block font-semibold uppercase">Active Term</span>
                        <span class="font-bold text-gray-800 text-sm">Term 2 (Mid-term evaluation closed)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
