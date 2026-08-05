<x-app-layout>
    <x-slot name="header">
        {{ __('Performance Analytics') }}
    </x-slot>

    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Institution Performance Analytics</h1>
            <p class="text-xs text-gray-500 mt-1">Review average class grades, tracking statistics, and subject distributions.</p>
        </div>

        <!-- Grade progression -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6">
            <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">Class average GPA comparison</h2>
            
            <div class="space-y-4 pt-4 text-xs">
                <div>
                    <div class="flex justify-between font-bold mb-1">
                        <span>Grade 10 - Section A (Mathematics)</span>
                        <span>16.8 / 20</span>
                    </div>
                    <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                        <div class="bg-[#8a33fd] h-full" style="width: 84%"></div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between font-bold mb-1">
                        <span>Grade 11 - Section B (Physics)</span>
                        <span>15.2 / 20</span>
                    </div>
                    <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                        <div class="bg-primary-400 h-full" style="width: 76%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
