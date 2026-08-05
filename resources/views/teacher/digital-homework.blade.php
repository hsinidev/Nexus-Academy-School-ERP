<x-app-layout>
    <x-slot name="header">
        {{ __('Digital Homework Planner') }}
    </x-slot>

    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Digital Homework Assignments</h1>
            <p class="text-xs text-gray-500 mt-1">Publish new homework task briefs, attach resource files, and specify class deadlines.</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6 max-w-2xl space-y-4">
            <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">Create New Assignment</h2>
            
            <div class="space-y-3 text-xs">
                <div>
                    <label class="block font-bold text-gray-500 mb-1">Assignment Title</label>
                    <input type="text" placeholder="e.g. Physics Lab Report" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-primary-500" />
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-gray-500 mb-1">Target Class</label>
                        <select class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-primary-500 bg-white">
                            <option>Grade 10 - Section A</option>
                            <option>Grade 11 - Section B</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-gray-500 mb-1">Due Date</label>
                        <input type="date" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-primary-500" />
                    </div>
                </div>
                <div>
                    <label class="block font-bold text-gray-500 mb-1">Instructions / Description</label>
                    <textarea rows="4" placeholder="Detail class guidelines, grading criteria..." class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-primary-500"></textarea>
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button class="px-4 py-2 bg-primary-500 text-white rounded-lg text-xs font-bold hover:bg-primary-600 transition" onclick="alert('Homework published to student logs.')">Publish Assignment</button>
            </div>
        </div>
    </div>
</x-app-layout>
