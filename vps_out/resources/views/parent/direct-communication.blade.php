<x-app-layout>
    <x-slot name="header">
        {{ __('Direct Communication') }}
    </x-slot>

    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Direct Teacher Messaging</h1>
            <p class="text-xs text-gray-500 mt-1">Open chats with subject teachers, grade monitors, or administrative HODs directly.</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-150 overflow-hidden grid grid-cols-1 lg:grid-cols-3 h-[450px]">
            <!-- Sidebar contacts -->
            <div class="border-r border-gray-100 flex flex-col">
                <div class="p-4 border-b border-gray-100">
                    <input type="text" placeholder="Search chats..." class="w-full px-3 py-1.5 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-primary-500" />
                </div>
                <div class="flex-1 overflow-y-auto divide-y divide-gray-100 text-xs">
                    <div class="p-4 bg-gray-50 border-l-4 border-primary-500 cursor-pointer">
                        <div class="font-bold text-gray-800">Teacher Lead</div>
                        <div class="text-[10px] text-gray-400 mt-1">Class monitor - Mathematics HOD</div>
                    </div>
                </div>
            </div>

            <!-- Chat screen -->
            <div class="lg:col-span-2 flex flex-col justify-between">
                <!-- Header -->
                <div class="p-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                    <div class="text-xs font-bold text-gray-800">Teacher Lead</div>
                    <span class="text-[10px] text-green-500 font-semibold">• Online</span>
                </div>

                <!-- Messages -->
                <div class="flex-1 overflow-y-auto p-4 space-y-4 text-xs">
                    <!-- Received -->
                    <div class="flex flex-col items-start max-w-sm">
                        <span class="text-[10px] text-gray-400 font-bold mb-1">Teacher Lead</span>
                        <div class="bg-gray-100 text-gray-800 p-3 rounded-2xl rounded-tl-none">
                            Hello Parent, Yassine had an excellent geometry class presentation today!
                        </div>
                    </div>
                </div>

                <!-- Input -->
                <div class="p-4 border-t border-gray-100 flex space-x-2">
                    <input type="text" placeholder="Type a message to Teacher Lead..." class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-primary-500" />
                    <button class="px-4 py-2 bg-primary-500 text-white text-xs font-bold rounded-lg hover:bg-primary-600 transition" onclick="alert('Message sent.')">Send</button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
