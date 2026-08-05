<x-app-layout>
    <x-slot name="header">
        {{ __('School Feed') }}
    </x-slot>

    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Student & Campus Notice Board</h1>
            <p class="text-xs text-gray-500 mt-1">Stay up to date with official global announcements, school sports schedules, and club bulletins.</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6 space-y-4">
            <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">Active Campus Announcements</h2>
            
            <div class="space-y-4 pt-3 text-xs">
                <div class="border-l-4 border-[#fe4a55] pl-3 py-1.5">
                    <div class="font-bold text-sm text-gray-800">Final Term Exams Schedule published</div>
                    <p class="text-gray-500 mt-1">Please review the exam schedule under "Exams & Quizzes" tab. Reach out to your subject teachers for guidelines.</p>
                    <span class="text-[9px] text-gray-400 block mt-2">Published 2 days ago by Director</span>
                </div>

                <div class="border-l-4 border-primary-500 pl-3 py-1.5">
                    <div class="font-bold text-sm text-gray-800">Summer Camp Registrations Open</div>
                    <p class="text-gray-500 mt-1">Register for summer clubs, coding camps, or football teams starting June 28. Space is limited!</p>
                    <span class="text-[9px] text-gray-400 block mt-2">Published 1 week ago by General Admin</span>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
