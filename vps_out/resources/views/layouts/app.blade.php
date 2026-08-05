@php
    $theme = [
        'body_bg' => 'bg-[#f3f4f9]',
        'text_color' => 'text-gray-800',
        'sidebar_bg' => 'bg-[#1f1035]',
        'sidebar_header_bg' => 'bg-[#160a28]',
        'sidebar_profile_bg' => 'bg-[#1a0e2d]',
        'sidebar_border' => 'border-[#2d184f]',
        'sidebar_hover' => 'hover:bg-[#2d184f] hover:text-white',
        'sidebar_active' => 'bg-primary-500 text-white',
        'sidebar_active_link' => 'bg-[#2d184f] text-accent-400 font-semibold',
        'sidebar_hover_link' => 'text-gray-305 hover:bg-[#2d184f] hover:text-white',
        'accent_text' => 'text-accent-400',
        'brand_name' => 'Nexus Academy',
        'header_bg' => 'bg-white border-b border-gray-250',
        'header_text' => 'text-gray-900',
        'header_menu_btn' => 'text-[#1f1035] hover:text-primary-500',
        'header_term_badge' => 'bg-primary-50 text-primary-700 border-primary-100',
        'page_bg' => 'bg-[#f8fafc]',
        'logo_svg' => '<svg class="h-7 w-7 text-accent-500 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>',
    ];

    if (Auth::check()) {
        if (Auth::user()->hasRole('Super Developer Admin') || Auth::user()->hasRole('Super Developer')) {
            $theme = [
                'body_bg' => 'bg-[#0f172a]', // Dark Slate Mode
                'text_color' => 'text-slate-100',
                'sidebar_bg' => 'bg-[#020617]',
                'sidebar_header_bg' => 'bg-[#020617] border-b border-emerald-500/10',
                'sidebar_profile_bg' => 'bg-[#020617]/50',
                'sidebar_border' => 'border-emerald-500/10',
                'sidebar_hover' => 'hover:bg-emerald-950/40 hover:text-emerald-400',
                'sidebar_active' => 'bg-emerald-500/20 text-emerald-450 border-l-4 border-emerald-500',
                'sidebar_active_link' => 'bg-emerald-500/20 text-emerald-400 font-semibold border-l-2 border-emerald-500',
                'sidebar_hover_link' => 'text-slate-400 hover:bg-emerald-950/20 hover:text-emerald-450',
                'accent_text' => 'text-emerald-450',
                'brand_name' => 'DevOps Console',
                'header_bg' => 'bg-[#020617] border-b border-slate-800',
                'header_text' => 'text-white',
                'header_menu_btn' => 'text-slate-400 hover:text-emerald-400',
                'header_term_badge' => 'bg-emerald-950/50 text-emerald-400 border-emerald-800/30',
                'page_bg' => 'bg-[#090d16]',
                'logo_svg' => '<svg class="h-7 w-7 text-emerald-450" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>',
            ];
        } elseif (Auth::user()->hasRole('General School Admin') || Auth::user()->hasRole('General Admin')) {
            $theme = [
                'body_bg' => 'bg-[#f4f7fa]',
                'text_color' => 'text-slate-800',
                'sidebar_bg' => 'bg-[#0a192f]', // Blue Corporate Mode
                'sidebar_header_bg' => 'bg-[#020c1b] border-b border-blue-500/10',
                'sidebar_profile_bg' => 'bg-[#0a192f]/50',
                'sidebar_border' => 'border-blue-500/10',
                'sidebar_hover' => 'hover:bg-blue-950/40 hover:text-blue-400',
                'sidebar_active' => 'bg-blue-600 text-white',
                'sidebar_active_link' => 'bg-blue-500/20 text-blue-400 font-semibold border-l-2 border-blue-500',
                'sidebar_hover_link' => 'text-slate-350 hover:bg-blue-950/30 hover:text-blue-400',
                'accent_text' => 'text-blue-400',
                'brand_name' => 'Nexus Registry',
                'header_bg' => 'bg-white border-b border-slate-200',
                'header_text' => 'text-slate-900',
                'header_menu_btn' => 'text-slate-700 hover:text-blue-600',
                'header_term_badge' => 'bg-blue-50 text-blue-700 border-blue-100',
                'page_bg' => 'bg-[#f0f4f8]',
                'logo_svg' => '<svg class="h-7 w-7 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>',
            ];
        } elseif (Auth::user()->hasRole('Director Admin') || Auth::user()->hasRole('Director')) {
            $theme = [
                'body_bg' => 'bg-[#fafaf9]',
                'text_color' => 'text-[#292524]',
                'sidebar_bg' => 'bg-[#1c1917]', // Midnight Stone Gold Mode
                'sidebar_header_bg' => 'bg-[#0c0a09] border-b border-amber-500/10',
                'sidebar_profile_bg' => 'bg-[#1c1917]/50',
                'sidebar_border' => 'border-amber-500/10',
                'sidebar_hover' => 'hover:bg-amber-950/40 hover:text-amber-400',
                'sidebar_active' => 'bg-amber-600 text-white',
                'sidebar_active_link' => 'bg-amber-500/20 text-amber-500 font-semibold border-l-2 border-amber-500',
                'sidebar_hover_link' => 'text-stone-350 hover:bg-amber-950/30 hover:text-amber-400',
                'accent_text' => 'text-amber-450',
                'brand_name' => 'Director Suite',
                'header_bg' => 'bg-white border-b border-stone-200',
                'header_text' => 'text-stone-900',
                'header_menu_btn' => 'text-stone-700 hover:text-amber-600',
                'header_term_badge' => 'bg-amber-50 text-amber-800 border-amber-200',
                'page_bg' => 'bg-[#fbfbfb]',
                'logo_svg' => '<svg class="h-7 w-7 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" /></svg>',
            ];
        } elseif (Auth::user()->hasRole('Teachers Admin') || Auth::user()->hasRole('Teacher')) {
            $theme = [
                'body_bg' => 'bg-[#f0fdfa]',
                'text_color' => 'text-[#0f3d37]',
                'sidebar_bg' => 'bg-[#115e59]', // Teal Creative Mode
                'sidebar_header_bg' => 'bg-[#0f4d45] border-b border-teal-400/20',
                'sidebar_profile_bg' => 'bg-[#115e59]/50',
                'sidebar_border' => 'border-teal-400/20',
                'sidebar_hover' => 'hover:bg-[#0f4d45] hover:text-teal-200',
                'sidebar_active' => 'bg-teal-650 text-white',
                'sidebar_active_link' => 'bg-[#0f4d45] text-teal-350 font-semibold border-l-2 border-teal-400',
                'sidebar_hover_link' => 'text-teal-100 hover:bg-[#0f4d45] hover:text-teal-300',
                'accent_text' => 'text-teal-350',
                'brand_name' => 'Faculty Hall',
                'header_bg' => 'bg-white border-b border-teal-200',
                'header_text' => 'text-teal-900',
                'header_menu_btn' => 'text-teal-700 hover:text-teal-650',
                'header_term_badge' => 'bg-teal-50 text-teal-700 border-teal-100',
                'page_bg' => 'bg-[#f2faf8]',
                'logo_svg' => '<svg class="h-7 w-7 text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>',
            ];
        } elseif (Auth::user()->hasRole('Parent Admin') || Auth::user()->hasRole('Parent')) {
            $theme = [
                'body_bg' => 'bg-[#fffbeb]',
                'text_color' => 'text-[#451a03]',
                'sidebar_bg' => 'bg-[#78350f]', // Amber Mahogany Mode
                'sidebar_header_bg' => 'bg-[#451a03] border-b border-amber-400/20',
                'sidebar_profile_bg' => 'bg-[#78350f]/50',
                'sidebar_border' => 'border-amber-400/20',
                'sidebar_hover' => 'hover:bg-[#451a03] hover:text-amber-200',
                'sidebar_active' => 'bg-amber-500 text-white',
                'sidebar_active_link' => 'bg-[#451a03] text-amber-305 font-semibold border-l-2 border-amber-400',
                'sidebar_hover_link' => 'text-amber-100 hover:bg-[#451a03] hover:text-amber-300',
                'accent_text' => 'text-amber-305',
                'brand_name' => 'Guardian Hub',
                'header_bg' => 'bg-white border-b border-amber-200',
                'header_text' => 'text-amber-900',
                'header_menu_btn' => 'text-amber-700 hover:text-amber-600',
                'header_term_badge' => 'bg-amber-50 text-amber-700 border-amber-100',
                'page_bg' => 'bg-[#faf6eb]',
                'logo_svg' => '<svg class="h-7 w-7 text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>',
            ];
        } elseif (Auth::user()->hasRole('Student Admin') || Auth::user()->hasRole('Student')) {
            $theme = [
                'body_bg' => 'bg-[#faf5ff]',
                'text_color' => 'text-[#2e0b57]',
                'sidebar_bg' => 'bg-[#4c1d95]', // Violet Student Space
                'sidebar_header_bg' => 'bg-[#2e0b57] border-b border-[#6d28d9]/20',
                'sidebar_profile_bg' => 'bg-[#4c1d95]/50',
                'sidebar_border' => 'border-[#6d28d9]/20',
                'sidebar_hover' => 'hover:bg-[#2e0b57] hover:text-violet-250',
                'sidebar_active' => 'bg-[#7c3aed] text-white',
                'sidebar_active_link' => 'bg-[#2e0b57] text-violet-305 font-semibold border-l-2 border-[#7c3aed]',
                'sidebar_hover_link' => 'text-violet-100 hover:bg-[#2e0b57] hover:text-violet-300',
                'accent_text' => 'text-violet-305',
                'brand_name' => 'Backpack Space',
                'header_bg' => 'bg-white border-b border-violet-200',
                'header_text' => 'text-violet-900',
                'header_menu_btn' => 'text-violet-700 hover:text-violet-650',
                'header_term_badge' => 'bg-violet-50 text-violet-700 border-violet-100',
                'page_bg' => 'bg-[#fcf8ff]',
                'logo_svg' => '<svg class="h-7 w-7 text-violet-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" /></svg>',
            ];
        }
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Nexus Academy') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Livewire -->
        @livewireStyles
        <style>
            body {
                font-family: 'Outfit', sans-serif;
            }
        </style>
    </head>
    <body class="{{ $theme['body_bg'] }} {{ $theme['text_color'] }} antialiased" x-data="{ sidebarOpen: true }">
        <x-banner />

        <div class="min-h-screen flex">
            <!-- Sidebar Navigation -->
            <aside class="{{ $theme['sidebar_bg'] }} text-white w-64 flex-shrink-0 transition-all duration-300 ease-in-out z-30"
                   :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:w-0 lg:overflow-hidden'"
                   class="fixed inset-y-0 left-0 lg:relative lg:translate-x-0">
                
                <!-- Sidebar Header / Logo -->
                <div class="h-16 flex items-center justify-between px-6 {{ $theme['sidebar_header_bg'] }} border-b {{ $theme['sidebar_border'] }}">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
                        {!! $theme['logo_svg'] !!}
                        <span class="text-sm font-bold tracking-wider text-white">{{ $theme['brand_name'] }}</span>
                    </a>
                    <!-- Mobile Close -->
                    <button @click="sidebarOpen = false" class="lg:hidden text-gray-400 hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- User Profile Summary -->
                @auth
                <div class="px-6 py-5 {{ $theme['sidebar_profile_bg'] }} border-b {{ $theme['sidebar_border'] }} flex items-center space-x-4">
                    <img class="h-10 w-10 rounded-full border-2 border-primary-500 object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                    <div class="overflow-hidden">
                        <div class="font-bold text-sm text-gray-100 truncate w-36">{{ Auth::user()->name }}</div>
                        <div class="text-xs {{ $theme['accent_text'] }} font-semibold mt-0.5">
                            @if(Auth::user()->hasRole('Super Developer Admin') || Auth::user()->hasRole('Super Developer'))
                                Super Dev Admin
                            @elseif(Auth::user()->hasRole('General School Admin') || Auth::user()->hasRole('General Admin'))
                                General Admin
                            @elseif(Auth::user()->hasRole('Director Admin') || Auth::user()->hasRole('Director'))
                                Director Admin
                            @elseif(Auth::user()->hasRole('Teachers Admin') || Auth::user()->hasRole('Teacher'))
                                Teachers Admin
                            @elseif(Auth::user()->hasRole('Parent Admin') || Auth::user()->hasRole('Parent'))
                                Parent Admin
                            @elseif(Auth::user()->hasRole('Student Admin') || Auth::user()->hasRole('Student'))
                                Student Admin
                            @else
                                Member
                            @endif
                        </div>
                    </div>
                </div>
                @endauth

                <!-- Dynamic Navigation Links -->
                <nav class="mt-4 px-4 space-y-1">
                    @auth
                        <!-- Dashboard -->
                        <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition duration-150 {{ request()->routeIs('dashboard') ? $theme['sidebar_active'] . ' font-semibold' : $theme['sidebar_hover_link'] }}">
                            <svg class="mr-3 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                            Dashboard
                        </a>

                        @if(Auth::user()->hasRole('Super Developer Admin') || Auth::user()->hasRole('Super Developer'))
                            <div class="pt-4 pb-1 text-[11px] font-bold text-gray-500 uppercase tracking-widest px-4">Core Infrastructure</div>
                            <a href="{{ route('super.tenant-management') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('super.tenant-management') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5 text-gray-450" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                Tenant Setup
                            </a>
                            <a href="{{ route('super.subscription-billing') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('super.subscription-billing') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5 text-gray-450" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                Billing & Packages
                            </a>
                            <a href="{{ route('super.role-builder') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('super.role-builder') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5 text-gray-455" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                                Access Control
                            </a>
                            <a href="{{ route('super.system-logs') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('super.system-logs') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5 text-gray-455" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                System Logs
                            </a>
                        @endif

                        @if(Auth::user()->hasRole('General School Admin') || Auth::user()->hasRole('General Admin'))
                            <div class="pt-4 pb-1 text-[11px] font-bold text-gray-500 uppercase tracking-widest px-4">Administration</div>
                            <a href="{{ route('general.academics-setup') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('general.academics-setup') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5 text-gray-450" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                Academics Setup
                            </a>
                            <a href="{{ route('general.user-provisioning') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('general.user-provisioning') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                User Provisioning
                            </a>
                            <a href="{{ route('general.fees-finance') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('general.fees-finance') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5 text-gray-450" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Fees & Finance
                            </a>
                            <a href="{{ route('general.hr-attendance') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('general.hr-attendance') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                HR & Attendance
                            </a>
                            <a href="{{ route('general.timetable-generator') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('general.timetable-generator') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                Timetable Setup
                            </a>
                            <a href="{{ route('general.transport-hostel') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('general.transport-hostel') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                Transport & Hostel
                            </a>
                        @endif

                        @if(Auth::user()->hasRole('Director Admin') || Auth::user()->hasRole('Director'))
                            <div class="pt-4 pb-1 text-[11px] font-bold text-gray-500 uppercase tracking-widest px-4">Insights & Control</div>
                            <a href="{{ route('director.executive-insights') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('director.executive-insights') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012 2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                Executive Insights
                            </a>
                            <a href="{{ route('director.performance-analytics') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('director.performance-analytics') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                                Performance
                            </a>
                            <a href="{{ route('director.approval-queue') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('director.approval-queue') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                Approvals Queue
                            </a>
                            <a href="{{ route('director.complaints-tracker') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('director.complaints-tracker') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                Complaints Tracker
                            </a>
                            <a href="{{ route('director.announcements') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('director.announcements') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                                Announcements
                            </a>
                        @endif

                        @if(Auth::user()->hasRole('Teachers Admin') || Auth::user()->hasRole('Teacher'))
                            <div class="pt-4 pb-1 text-[11px] font-bold text-gray-500 uppercase tracking-widest px-4">Academic Operations</div>
                            <a href="{{ route('teacher.classroom-attendance') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('teacher.classroom-attendance') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                Class Attendance
                            </a>
                            <a href="{{ route('teacher.gradebook') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('teacher.gradebook') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>
                                Gradebook
                            </a>
                            <a href="{{ route('teacher.digital-homework') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('teacher.digital-homework') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                Assignments Planner
                            </a>
                            <a href="{{ route('teacher.behavior-logger') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('teacher.behavior-logger') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                Behavior Logger
                            </a>
                            <a href="{{ route('teacher.lesson-planner') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('teacher.lesson-planner') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                Lesson Planner
                            </a>
                        @endif

                        @if(Auth::user()->hasRole('Parent Admin'))
                            <div class="pt-4 pb-1 text-[11px] font-bold text-gray-500 uppercase tracking-widest px-4">Guardian Space</div>
                            <a href="{{ route('parent.multi-child-switcher') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('parent.multi-child-switcher') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                Children Switcher
                            </a>
                            <a href="{{ route('parent.academic-tracker') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('parent.academic-tracker') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                Academic Progress
                            </a>
                            <a href="{{ route('parent.attendance-calendar') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('parent.attendance-calendar') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                Attendance Record
                            </a>
                            <a href="{{ route('parent.fee-payment') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('parent.fee-payment') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                Online Fees Payment
                            </a>
                            <a href="{{ route('parent.direct-communication') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('parent.direct-communication') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                Teacher Messages
                            </a>
                        @endif

                        @if(Auth::user()->hasRole('Student Admin'))
                            <div class="pt-4 pb-1 text-[11px] font-bold text-gray-500 uppercase tracking-widest px-4">Student Area</div>
                            <a href="{{ route('student.timetable-view') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('student.timetable-view') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                My Timetable
                            </a>
                            <a href="{{ route('student.assignments-submission') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('student.assignments-submission') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                Assignments
                            </a>
                            <a href="{{ route('student.exams-schedule') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('student.exams-schedule') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                Exam Dates
                            </a>
                            <a href="{{ route('student.school-feed') }}" class="flex items-center px-4 py-2 rounded-lg text-sm transition duration-150 {{ request()->routeIs('student.school-feed') ? $theme['sidebar_active_link'] : $theme['sidebar_hover_link'] }}">
                                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 4a2 2 0 00-2-2m2 2a2 2 0 11-4 0 2 2 0 014 0zM19 10v12a2 2 0 002-2V12a2 2 0 00-2-2z"></path></svg>
                                School Bulletin
                            </a>
                        @endif
                    @endauth
                </nav>
            </aside>

            <!-- Main Workstation -->
            <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
                <!-- Top Header -->
                <header class="h-16 {{ $theme['header_bg'] }} flex items-center justify-between px-6 z-20">
                    <div class="flex items-center space-x-4">
                        <button @click="sidebarOpen = !sidebarOpen" class="{{ $theme['header_menu_btn'] }} focus:outline-none">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        </button>
                        
                        <!-- Dynamic Page Header -->
                        <div class="text-sm font-semibold text-gray-500 hidden md:flex items-center space-x-2">
                            <span>Portal Console</span>
                            <span>/</span>
                            <span class="{{ $theme['header_text'] }} font-bold">
                                @if (isset($header))
                                    {{ $header }}
                                @else
                                    Dashboard
                                @endif
                            </span>
                        </div>
                    </div>

                    <!-- Header Options -->
                    <div class="flex items-center space-x-6">
                        <!-- Quick Role Switching Alert -->
                        <div class="{{ $theme['header_term_badge'] }} text-xs px-3 py-1 rounded-full border font-medium">
                            Academic Term: 2026-2027 Active
                        </div>

                        <!-- Settings Menu (Jetstream custom) -->
                        <div class="relative">
                            @auth
                            <x-dropdown align="right" width="48">
                                <x-slot name="trigger">
                                    <button class="flex items-center text-sm font-medium text-gray-500 hover:opacity-85 focus:outline-none transition duration-150 ease-in-out">
                                        <div class="mr-2">{{ Auth::user()->name }}</div>
                                        <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                                    </button>
                                </x-slot>

                                <x-slot name="content">
                                    <x-dropdown-link href="{{ route('profile.show') }}">
                                        {{ __('Profile Settings') }}
                                    </x-dropdown-link>
                                    
                                    <div class="border-t border-gray-100"></div>

                                    <!-- Portal Quick Logins -->
                                    <div class="block px-4 py-2 text-xs text-gray-400">
                                        Switch Demo Role
                                    </div>
                                    <x-dropdown-link href="{{ route('demo-login', 'super') }}">Super Dev</x-dropdown-link>
                                    <x-dropdown-link href="{{ route('demo-login', 'general') }}">General Admin</x-dropdown-link>
                                    <x-dropdown-link href="{{ route('demo-login', 'director') }}">Director</x-dropdown-link>
                                    <x-dropdown-link href="{{ route('demo-login', 'teacher') }}">Teacher</x-dropdown-link>
                                    <x-dropdown-link href="{{ route('demo-login', 'parent') }}">Parent</x-dropdown-link>
                                    <x-dropdown-link href="{{ route('demo-login', 'student') }}">Student</x-dropdown-link>

                                    <div class="border-t border-gray-100"></div>

                                    <form method="POST" action="{{ route('logout') }}" x-data>
                                        @csrf
                                        <x-dropdown-link href="{{ route('logout') }}" @click.prevent="$root.submit();">
                                            {{ __('Log Out') }}
                                        </x-dropdown-link>
                                    </form>
                                </x-slot>
                            </x-dropdown>
                            @endauth
                        </div>
                    </div>
                </header>

                <!-- Page Content Area -->
                <main class="flex-1 overflow-x-hidden overflow-y-auto {{ $theme['page_bg'] }} p-6">
                    {{ $slot }}
                </main>
            </div>
        </div>

        @stack('modals')
        @livewireScripts
    </body>
</html>
