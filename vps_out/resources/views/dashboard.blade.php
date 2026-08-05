<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                @if(auth()->check() && auth()->user()->hasRole('Super Developer Admin'))
                    @include('dashboards.super-developer')
                @elseif(auth()->check() && auth()->user()->hasRole('General School Admin'))
                    @include('dashboards.general-admin')
                @elseif(auth()->check() && auth()->user()->hasRole('Director Admin'))
                    @include('dashboards.director')
                @elseif(auth()->check() && auth()->user()->hasRole('Teachers Admin'))
                    @include('dashboards.teacher')
                @elseif(auth()->check() && auth()->user()->hasRole('Parent Admin'))
                    @include('dashboards.parent')
                @elseif(auth()->check() && auth()->user()->hasRole('Student Admin'))
                    @include('dashboards.student')
                @else
                    <div class="p-6 lg:p-8 bg-white border-b border-gray-200">
                        <h1 class="mt-8 text-2xl font-medium text-gray-900">
                            Welcome to your Dashboard!
                        </h1>
                        <p class="mt-6 text-gray-500 leading-relaxed">
                            Your account does not have a specific role assigned yet. Please contact the administrator.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
