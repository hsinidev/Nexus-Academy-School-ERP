<x-app-layout>
    <x-slot name="header">
        {{ __('Academic Tracker') }}
    </x-slot>

    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Academic Progress Tracker</h1>
            <p class="text-xs text-gray-500 mt-1">Review term evaluations, homework grades, and print officially signed school report cards.</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6 space-y-4">
            <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                <h2 class="text-sm font-bold text-gray-900">Yassine's Term 2 Evaluation Marks</h2>
                <button class="px-3 py-1.5 bg-[#8a33fd] text-white text-xs font-bold rounded hover:bg-primary-600 transition" onclick="alert('Downloading PDF report card...')">
                    Download Signed Report Card (PDF)
                </button>
            </div>

            <!-- Grades sheet -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-gray-50 text-gray-500 border-b border-gray-150">
                            <th class="p-3 font-bold">Subject Module</th>
                            <th class="p-3 font-bold">Quiz Average (10pts)</th>
                            <th class="p-3 font-bold">Exam Mark (20pts)</th>
                            <th class="p-3 font-bold">Grade status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr>
                            <td class="p-3 font-bold text-gray-800">Advanced Mathematics</td>
                            <td class="p-3">9 / 10</td>
                            <td class="p-3">18 / 20</td>
                            <td class="p-3"><span class="px-2 py-0.5 bg-green-100 text-green-800 font-medium rounded">Excellent</span></td>
                        </tr>
                        <tr>
                            <td class="p-3 font-bold text-gray-800">Physics Laboratory</td>
                            <td class="p-3">8 / 10</td>
                            <td class="p-3">16 / 20</td>
                            <td class="p-3"><span class="px-2 py-0.5 bg-green-100 text-green-800 font-medium rounded">Excellent</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
