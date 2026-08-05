<x-app-layout>
    <x-slot name="header">
        {{ __('Behavior Logger') }}
    </x-slot>

    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Incident & Merit Logger</h1>
            <p class="text-xs text-gray-500 mt-1">Register classroom discipline issues or award positive merits that alert Parents and the Director.</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6 max-w-2xl space-y-4">
            <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">File Incident Report</h2>
            
            <div class="space-y-3 text-xs">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-gray-500 mb-1">Target Student</label>
                        <select class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-primary-500 bg-white">
                            <option>Yassine Learner (Grade 10-A)</option>
                            <option>Amina Learner (Grade 7-B)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-gray-500 mb-1">Type of Log</label>
                        <select class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-primary-500 bg-white">
                            <option>Positive Merit (Good presentation)</option>
                            <option>Negative Incident (Disruptive behavior)</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block font-bold text-gray-500 mb-1">Report Details / Incident Log Notes</label>
                    <textarea rows="4" placeholder="Detail the incident, action taken, and recommendations..." class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-primary-500"></textarea>
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button class="px-4 py-2 bg-primary-500 text-white rounded-lg text-xs font-bold hover:bg-primary-600 transition" onclick="alert('Incident logged and notification sent.')">File Incident</button>
            </div>
        </div>
    </div>
</x-app-layout>
