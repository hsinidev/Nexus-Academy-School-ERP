<x-app-layout>
    <x-slot name="header">
        {{ __('Assignments Submission') }}
    </x-slot>

    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Assignments & Homeworks</h1>
            <p class="text-xs text-gray-500 mt-1">Submit digital deliverables, download worksheets, and check grade feedback.</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6 space-y-4">
            <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">Active Homework Tasks</h2>

            <div class="space-y-4 pt-3 text-xs">
                <!-- Task 1 -->
                <div class="p-4 bg-gray-50 border border-gray-100 rounded-xl flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <div class="font-bold text-gray-800 text-sm">Physics Lab report</div>
                        <p class="text-gray-500 mt-1">Instructor: Teacher Lead | Deadline: June 30, 2026</p>
                    </div>
                    <div class="flex items-center space-x-2">
                        <button class="px-3 py-1.5 bg-[#8a33fd] text-white font-bold rounded-lg hover:bg-primary-600 transition" onclick="alert('File uploader initialized.')">
                            Upload Submission
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
