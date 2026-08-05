<x-app-layout>
    <x-slot name="header">
        {{ __('Announcements & Circulars') }}
    </x-slot>

    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Broadcast Global Circulars</h1>
            <p class="text-xs text-gray-500 mt-1">Publish circulars directly to student, parent, or teacher portals.</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-150 p-6 max-w-2xl space-y-4">
            <h2 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">Draft Announcement</h2>
            
            <div class="space-y-3 text-xs">
                <div>
                    <label class="block font-bold text-gray-500 mb-1">Announcement Title</label>
                    <input type="text" placeholder="e.g. Summer Camp Subscriptions" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-primary-500" />
                </div>
                <div>
                    <label class="block font-bold text-gray-500 mb-1">Target Audiences</label>
                    <div class="flex space-x-4 pt-1">
                        <label class="flex items-center space-x-1.5"><input type="checkbox" checked /> <span>Parents</span></label>
                        <label class="flex items-center space-x-1.5"><input type="checkbox" /> <span>Teachers</span></label>
                        <label class="flex items-center space-x-1.5"><input type="checkbox" /> <span>Students</span></label>
                    </div>
                </div>
                <div>
                    <label class="block font-bold text-gray-500 mb-1">Message Content</label>
                    <textarea rows="4" placeholder="Enter announcement body text here..." class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-primary-500"></textarea>
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button class="px-4 py-2 bg-primary-500 text-white rounded-lg text-xs font-bold hover:bg-primary-600 transition" onclick="alert('Circular broadcasted successfully.')">Broadcast Message</button>
            </div>
        </div>
    </div>
</x-app-layout>
