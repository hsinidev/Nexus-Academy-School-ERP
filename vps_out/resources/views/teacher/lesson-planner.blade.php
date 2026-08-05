<x-app-layout>
    <x-slot name="header">
        {{ __('Lesson Planner') }}
    </x-slot>

    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Course Syllabus & Lesson Planner</h1>
            <p class="text-xs text-gray-500 mt-1">Map out weekly modules, track lesson plan progress, and align with academic curriculum timelines.</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6 space-y-4">
            <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                <h2 class="text-sm font-bold text-gray-900">Advanced Mathematics Syllabus Timeline</h2>
                <button class="px-2.5 py-1.5 bg-[#8a33fd] text-white text-xs font-bold rounded hover:bg-primary-600 transition" onclick="alert('Module planner editor opened.')">+ Add Module</button>
            </div>

            <div class="space-y-4 text-xs">
                <div class="p-4 bg-gray-50 border border-gray-100 rounded-xl flex justify-between items-center">
                    <div>
                        <div class="font-bold text-gray-800 text-sm">Week 1 - 2: Quadratic Equations & Complex Numbers</div>
                        <p class="text-gray-500 mt-1">Status: Completed | Assigned homeworks: Algebra Assignment 1, 2</p>
                    </div>
                    <span class="px-2 py-0.5 bg-green-105 text-green-800 font-bold rounded">Completed</span>
                </div>

                <div class="p-4 bg-gray-50 border border-gray-100 rounded-xl flex justify-between items-center">
                    <div>
                        <div class="font-bold text-gray-800 text-sm">Week 3 - 4: Trigonometric Functions & Identities</div>
                        <p class="text-gray-500 mt-1">Status: In Progress | Assigned homeworks: Trigonometry Worksheet</p>
                    </div>
                    <span class="px-2 py-0.5 bg-yellow-105 text-yellow-800 font-bold rounded">In Progress</span>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
