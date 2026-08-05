<x-app-layout>
    <x-slot name="header">
        {{ __('Gradebook & Marks Entry') }}
    </x-slot>

    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Academic Gradebook</h1>
                <p class="text-xs text-gray-500 mt-1">Class: Grade 10 - Section A | Subject: Mathematics | Term 2</p>
            </div>
            <button class="px-4 py-2 bg-primary-500 text-white rounded-lg text-xs font-bold hover:bg-primary-600 shadow transition" onclick="alert('Grade changes successfully synchronized to student records.')">
                Sync Gradebook
            </button>
        </div>

        <!-- Gradebook Sheet Grid -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-150 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-xs font-bold text-gray-500 border-b border-gray-150">
                            <th class="p-4">Student</th>
                            <th class="p-4">Quiz 1 (10pts)</th>
                            <th class="p-4">Midterm (20pts)</th>
                            <th class="p-4">Final (20pts)</th>
                            <th class="p-4">Avg GPA (20pts)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        <tr>
                            <td class="p-4 font-bold text-gray-800">Yassine Learner</td>
                            <td class="p-4"><input type="number" class="w-16 px-2 py-1 border border-gray-300 rounded text-xs text-center" value="9" /></td>
                            <td class="p-4"><input type="number" class="w-16 px-2 py-1 border border-gray-300 rounded text-xs text-center" value="17" /></td>
                            <td class="p-4"><input type="number" class="w-16 px-2 py-1 border border-gray-300 rounded text-xs text-center" value="18" /></td>
                            <td class="p-4 font-bold text-green-600">18.2 <span class="text-[10px] text-gray-400 font-normal">/20</span></td>
                        </tr>
                        <tr>
                            <td class="p-4 font-bold text-gray-800">Amina Learner</td>
                            <td class="p-4"><input type="number" class="w-16 px-2 py-1 border border-gray-300 rounded text-xs text-center" value="8" /></td>
                            <td class="p-4"><input type="number" class="w-16 px-2 py-1 border border-gray-300 rounded text-xs text-center" value="15" /></td>
                            <td class="p-4"><input type="number" class="w-16 px-2 py-1 border border-gray-300 rounded text-xs text-center" value="16" /></td>
                            <td class="p-4 font-bold text-green-600">16.4 <span class="text-[10px] text-gray-400 font-normal">/20</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
