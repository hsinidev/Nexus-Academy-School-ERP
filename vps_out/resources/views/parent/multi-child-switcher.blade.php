<x-app-layout>
    <x-slot name="header">
        {{ __('Multi-Child Switcher') }}
    </x-slot>

    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Configure Active Child Focus</h1>
            <p class="text-xs text-gray-500 mt-1">Switch dashboard telemetry between siblings enrolled in campuses.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl">
            <!-- Child 1 Card -->
            <div class="bg-white rounded-xl shadow-sm border-2 border-primary-500 p-6 flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start">
                        <h3 class="text-base font-bold text-gray-800">Yassine Learner</h3>
                        <span class="px-2 py-0.5 bg-primary-100 text-primary-800 text-[10px] font-bold rounded">ACTIVE FOCUS</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Grade 10 - Section A | Roll: #10245A</p>
                    <div class="border-t border-gray-100 pt-3 mt-4 space-y-2 text-xs">
                        <div class="flex justify-between"><span>GPA average:</span> <span class="font-bold">16.8 / 20</span></div>
                        <div class="flex justify-between"><span>Attendance rate:</span> <span class="font-bold text-green-500">98.2%</span></div>
                    </div>
                </div>
                <button class="w-full py-2 bg-primary-500 text-white text-xs font-bold rounded-lg hover:bg-primary-600 mt-6" onclick="alert('Focus locked on Yassine.')">Maintain Focus</button>
            </div>

            <!-- Child 2 Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6 flex flex-col justify-between opacity-80 hover:opacity-100 transition">
                <div>
                    <div class="flex justify-between items-start">
                        <h3 class="text-base font-bold text-gray-800">Amina Learner</h3>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Grade 7 - Section B | Roll: #72401B</p>
                    <div class="border-t border-gray-100 pt-3 mt-4 space-y-2 text-xs">
                        <div class="flex justify-between"><span>GPA average:</span> <span class="font-bold">15.4 / 20</span></div>
                        <div class="flex justify-between"><span>Attendance rate:</span> <span class="font-bold text-green-500">97.8%</span></div>
                    </div>
                </div>
                <button class="w-full py-2 border border-gray-300 text-xs font-bold rounded-lg hover:bg-gray-100 mt-6" onclick="alert('Active focus switched to Amina.')">Switch Focus</button>
            </div>
        </div>
    </div>
</x-app-layout>
