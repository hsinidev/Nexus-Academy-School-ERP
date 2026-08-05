<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nexus Academy - School Management System</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }
    </style>
</head>
<body class="antialiased bg-[#f8fafc] text-gray-900">
    
    <!-- Top Info Bar -->
    <div class="bg-[#160a28] text-gray-300 text-xs py-2.5 border-b border-[#2d184f] hidden md:block">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <div class="flex items-center space-x-6">
                <span class="flex items-center">
                    <svg class="w-4 h-4 text-accent-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    +1 234 567 890
                </span>
                <span class="flex items-center">
                    <svg class="w-4 h-4 text-accent-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    info@nexus.edu
                </span>
            </div>
            <div class="flex items-center space-x-4">
                <a href="#demo-portals" class="text-accent-400 font-semibold hover:underline">Quick Role Login &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <svg class="h-9 w-9 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    <span class="ml-3 text-2xl font-bold tracking-tight text-[#1f1035]">Nexus Academy</span>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#about" class="text-sm font-medium text-gray-600 hover:text-primary-500 transition">About Us</a>
                    <a href="#demo-portals" class="text-sm font-medium text-gray-600 hover:text-primary-500 transition">Demo Portals</a>
                    <a href="#features" class="text-sm font-medium text-gray-600 hover:text-primary-500 transition">ERP Engines</a>
                    <a href="#contact" class="text-sm font-medium text-gray-600 hover:text-primary-500 transition">Contact</a>
                </div>
                <div class="flex items-center">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center px-5 py-2.5 bg-primary-500 text-white rounded-lg text-sm font-semibold shadow hover:bg-primary-600 transition">
                                Go to Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-600 hover:text-primary-500 mr-4 transition">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-flex items-center px-5 py-2.5 bg-primary-500 text-white rounded-lg text-sm font-semibold shadow hover:bg-primary-600 transition">Get Started</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative bg-gradient-to-b from-[#f3e8ff] to-[#f8fafc] pt-20 pb-28 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col lg:flex-row items-center gap-12 relative">
            <div class="flex-1 text-center lg:text-left">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-primary-100 text-primary-700 mb-6">
                    🚀 Next-Gen School Management ERP
                </span>
                <h1 class="text-5xl lg:text-6xl font-extrabold text-[#1f1035] tracking-tight leading-none mb-6">
                    A Complete School <br class="hidden lg:block"/>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-500 to-[#e11d48]">ERP Suite</span>
                </h1>
                <p class="text-lg text-gray-600 mb-10 max-w-xl mx-auto lg:mx-0">
                    Modeled on the premium InfixEdu school management software. An integrated ecosystem for students, teachers, parents, and admins with physical IoT integration and GAAP ledger systems.
                </p>
                <div class="flex flex-col sm:flex-row justify-center lg:justify-start gap-4">
                    <a href="#demo-portals" class="inline-flex items-center justify-center px-8 py-4 bg-primary-500 border border-transparent rounded-lg font-bold text-base text-white shadow-lg hover:bg-primary-600 transition duration-150">
                        Try Demo Portals
                    </a>
                    <a href="#features" class="inline-flex items-center justify-center px-8 py-4 bg-white border border-gray-300 rounded-lg font-bold text-base text-gray-700 shadow-sm hover:bg-gray-50 transition duration-150">
                        Explore Features
                    </a>
                </div>
            </div>
            
            <!-- Graphic Illustration -->
            <div class="flex-1 relative w-full max-w-lg lg:max-w-none">
                <div class="absolute inset-0 bg-primary-300 rounded-full filter blur-3xl opacity-20 transform translate-x-12 translate-y-12"></div>
                <div class="relative bg-white rounded-2xl shadow-2xl border border-gray-100 p-6">
                    <!-- Dashboard Mock Header -->
                    <div class="flex justify-between items-center border-b border-gray-100 pb-4 mb-4">
                        <div class="flex space-x-2">
                            <span class="w-3 h-3 rounded-full bg-red-400"></span>
                            <span class="w-3 h-3 rounded-full bg-yellow-400"></span>
                            <span class="w-3 h-3 rounded-full bg-green-400"></span>
                        </div>
                        <span class="text-xs text-gray-400">Nexus Academy Portal v2.0</span>
                    </div>
                    <!-- Dashboard widgets mockup -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-gradient-to-r from-primary-500 to-indigo-600 p-4 rounded-xl text-white shadow-sm">
                            <div class="text-xs opacity-80 mb-1">Total Enrolled Students</div>
                            <div class="text-2xl font-bold">12,504</div>
                            <div class="text-[10px] mt-2 opacity-85">↑ 12% from last term</div>
                        </div>
                        <div class="bg-gradient-to-r from-[#e11d48] to-[#fe4a55] p-4 rounded-xl text-white shadow-sm">
                            <div class="text-xs opacity-80 mb-1">Tuition Settled</div>
                            <div class="text-2xl font-bold">94.8%</div>
                            <div class="text-[10px] mt-2 opacity-85">Online Stripe/Stripe integration</div>
                        </div>
                        <div class="bg-[#fcf8ff] border border-primary-100 p-4 rounded-xl col-span-2">
                            <div class="flex justify-between text-xs text-gray-500 mb-2">
                                <span>Recent Logins By Role</span>
                                <span class="text-primary-500 font-semibold">Active Now</span>
                            </div>
                            <div class="space-y-2">
                                <div class="flex justify-between items-center text-xs">
                                    <span class="font-medium text-gray-700">General Admin</span>
                                    <span class="px-2 py-0.5 rounded bg-green-100 text-green-700 text-[10px]">general@nexus.edu</span>
                                </div>
                                <div class="flex justify-between items-center text-xs">
                                    <span class="font-medium text-gray-700">Teacher Lead</span>
                                    <span class="px-2 py-0.5 rounded bg-green-100 text-green-700 text-[10px]">teacher@nexus.edu</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Statistics -->
    <div class="bg-white py-12 border-y border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-2 lg:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-4xl font-extrabold text-primary-500">12+</div>
                <div class="text-sm font-semibold text-gray-500 mt-2">Global Schools Onboarded</div>
            </div>
            <div>
                <div class="text-4xl font-extrabold text-accent-500">45k+</div>
                <div class="text-sm font-semibold text-gray-500 mt-2">Active Students</div>
            </div>
            <div>
                <div class="text-4xl font-extrabold text-primary-500">2.5k+</div>
                <div class="text-sm font-semibold text-gray-500 mt-2">Expert Instructors</div>
            </div>
            <div>
                <div class="text-4xl font-extrabold text-accent-500">99.99%</div>
                <div class="text-sm font-semibold text-gray-500 mt-2">Enterprise SLA Uptime</div>
            </div>
        </div>
    </div>

    <!-- Demo Portals Hub -->
    <div id="demo-portals" class="py-24 bg-[#160a28] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#2d184f] text-accent-400 mb-4">
                    🛠️ Hands-On Experience
                </span>
                <h2 class="text-3xl lg:text-4xl font-extrabold tracking-tight">One-Click Demo Portals</h2>
                <p class="mt-4 text-gray-400 max-w-xl mx-auto">
                    Experience all 6 administrative panels directly. Click any card to bypass the credentials form and log in instantly to see the custom-built sidebar interfaces.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Role 1 -->
                <div class="bg-[#1f1035] rounded-2xl p-8 border border-[#2d184f] hover:border-primary-500 transition duration-300 flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 bg-primary-500/10 rounded-lg flex items-center justify-center text-primary-400 mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2">Super Developer Admin</h3>
                        <p class="text-gray-400 text-sm mb-6">Root control for global school domains, server backups, system logs, subscription billing, and system database schema updates.</p>
                        <div class="bg-[#160a28] rounded-lg p-3 text-xs text-gray-300 mb-6 font-mono">
                            Email: super@nexus.edu <br/>
                            Pass: password123
                        </div>
                    </div>
                    <a href="{{ route('demo-login', 'super') }}" class="w-full text-center py-3 bg-primary-500 text-white rounded-lg font-bold text-sm hover:bg-primary-600 transition">
                        Access Super Dev
                    </a>
                </div>

                <!-- Role 2 -->
                <div class="bg-[#1f1035] rounded-2xl p-8 border border-[#2d184f] hover:border-accent-500 transition duration-300 flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 bg-accent-500/10 rounded-lg flex items-center justify-center text-accent-400 mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2">General School Admin</h3>
                        <p class="text-gray-400 text-sm mb-6">Manage local academics setup, department configurations, import student records, generate fee invoices, and build timetables.</p>
                        <div class="bg-[#160a28] rounded-lg p-3 text-xs text-gray-300 mb-6 font-mono">
                            Email: general@nexus.edu <br/>
                            Pass: password123
                        </div>
                    </div>
                    <a href="{{ route('demo-login', 'general') }}" class="w-full text-center py-3 bg-accent-500 text-white rounded-lg font-bold text-sm hover:bg-accent-600 transition">
                        Access General Admin
                    </a>
                </div>

                <!-- Role 3 -->
                <div class="bg-[#1f1035] rounded-2xl p-8 border border-[#2d184f] hover:border-primary-500 transition duration-300 flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 bg-primary-500/10 rounded-lg flex items-center justify-center text-primary-400 mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2">Director Admin</h3>
                        <p class="text-gray-400 text-sm mb-6">Access school-wide executive performance analytics, manage staff leave approval lists, resolve complaints, and post circular announcements.</p>
                        <div class="bg-[#160a28] rounded-lg p-3 text-xs text-gray-300 mb-6 font-mono">
                            Email: director@nexus.edu <br/>
                            Pass: password123
                        </div>
                    </div>
                    <a href="{{ route('demo-login', 'director') }}" class="w-full text-center py-3 bg-primary-500 text-white rounded-lg font-bold text-sm hover:bg-primary-600 transition">
                        Access Director Portal
                    </a>
                </div>

                <!-- Role 4 -->
                <div class="bg-[#1f1035] rounded-2xl p-8 border border-[#2d184f] hover:border-accent-500 transition duration-300 flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 bg-accent-500/10 rounded-lg flex items-center justify-center text-accent-400 mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2">Teacher Admin</h3>
                        <p class="text-gray-400 text-sm mb-6">Mark classroom attendance, key in term exam grades, distribute digital homework assignments, plan lessons, and record student behavior logs.</p>
                        <div class="bg-[#160a28] rounded-lg p-3 text-xs text-gray-300 mb-6 font-mono">
                            Email: teacher@nexus.edu <br/>
                            Pass: password123
                        </div>
                    </div>
                    <a href="{{ route('demo-login', 'teacher') }}" class="w-full text-center py-3 bg-accent-500 text-white rounded-lg font-bold text-sm hover:bg-accent-600 transition">
                        Access Teacher Portal
                    </a>
                </div>

                <!-- Role 5 -->
                <div class="bg-[#1f1035] rounded-2xl p-8 border border-[#2d184f] hover:border-primary-500 transition duration-300 flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 bg-primary-500/10 rounded-lg flex items-center justify-center text-primary-400 mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2">Parent Admin</h3>
                        <p class="text-gray-400 text-sm mb-6">Toggle between children to track grades, inspect calendar attendance, process online invoice payments, and open channels with class teachers.</p>
                        <div class="bg-[#160a28] rounded-lg p-3 text-xs text-gray-300 mb-6 font-mono">
                            Email: parent@nexus.edu <br/>
                            Pass: password123
                        </div>
                    </div>
                    <a href="{{ route('demo-login', 'parent') }}" class="w-full text-center py-3 bg-primary-500 text-white rounded-lg font-bold text-sm hover:bg-primary-600 transition">
                        Access Parent Portal
                    </a>
                </div>

                <!-- Role 6 -->
                <div class="bg-[#1f1035] rounded-2xl p-8 border border-[#2d184f] hover:border-accent-500 transition duration-300 flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 bg-accent-500/10 rounded-lg flex items-center justify-center text-accent-400 mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2">Student Admin</h3>
                        <p class="text-gray-400 text-sm mb-6">View individual weekly class timetables, check current assignments list, submit deliverables, and read the school news boards.</p>
                        <div class="bg-[#160a28] rounded-lg p-3 text-xs text-gray-300 mb-6 font-mono">
                            Email: student@nexus.edu <br/>
                            Pass: password123
                        </div>
                    </div>
                    <a href="{{ route('demo-login', 'student') }}" class="w-full text-center py-3 bg-accent-500 text-white rounded-lg font-bold text-sm hover:bg-accent-600 transition">
                        Access Student Portal
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Showcase -->
    <div id="features" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-primary-100 text-primary-700 mb-4">
                    ⚙️ Core ERP Modules
                </span>
                <h2 class="text-3xl lg:text-4xl font-extrabold text-[#1f1035] tracking-tight">Robust Integrated Engines</h2>
                <p class="mt-4 text-gray-500 max-w-xl mx-auto">
                    Nexus Academy comes fully integrated with mission-critical tools required to run modern educational institutions.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="p-6 rounded-xl border border-gray-150 shadow-sm bg-[#fafafa]">
                    <div class="text-primary-500 font-bold mb-2">Gradebook Analytics</div>
                    <p class="text-gray-600 text-sm">Includes dynamic formula parsers for complex multi-term GPA grading, curved test results, and automatic PDF report-card generation.</p>
                </div>
                <!-- Feature 2 -->
                <div class="p-6 rounded-xl border border-gray-150 shadow-sm bg-[#fafafa]">
                    <div class="text-accent-500 font-bold mb-2">IoT Attendance Matrix</div>
                    <p class="text-gray-600 text-sm">Integrates with RFID and NFC badge scanners. Pings are buffered via Redis streams to prevent DB lockups during peak morning check-ins.</p>
                </div>
                <!-- Feature 3 -->
                <div class="p-6 rounded-xl border border-gray-150 shadow-sm bg-[#fafafa]">
                    <div class="text-primary-500 font-bold mb-2">GAAP Double-Entry Ledger</div>
                    <p class="text-gray-600 text-sm">Tuition installment generators, manual payment tracking, stripe settlement sync, tax summaries, and secure ledger balance statements.</p>
                </div>
                <!-- Feature 4 -->
                <div class="p-6 rounded-xl border border-gray-150 shadow-sm bg-[#fafafa]">
                    <div class="text-accent-500 font-bold mb-2">AI Timetable Solver</div>
                    <p class="text-gray-600 text-sm">Computes clash-free timetables based on teacher availability, classroom sizes, department configurations, and student course load constraint models.</p>
                </div>
                <!-- Feature 5 -->
                <div class="p-6 rounded-xl border border-gray-150 shadow-sm bg-[#fafafa]">
                    <div class="text-primary-500 font-bold mb-2">Moroccan Massar Sync</div>
                    <p class="text-gray-600 text-sm">Bi-directional state sync with the Moroccan national Massar registry system. Synchronizes registers, grades, and schedules asynchronously.</p>
                </div>
                <!-- Feature 6 -->
                <div class="p-6 rounded-xl border border-gray-150 shadow-sm bg-[#fafafa]">
                    <div class="text-accent-500 font-bold mb-2">Cloud Infrastructure</div>
                    <p class="text-gray-600 text-sm">Configured with database-per-school isolation model using custom Spatie multi-tenancy drivers. Dynamic PgBouncer connection pooling.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Form Section -->
    <div id="contact" class="py-20 bg-gradient-to-t from-[#f3e8ff] to-[#f8fafc]">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-3xl font-extrabold text-[#1f1035] mb-4">Request a Customized School Demonstration</h2>
            <p class="text-gray-600 mb-8 max-w-lg mx-auto">
                Leave your institution details and domain requirements to set up a private, isolated tenant database instance for your faculty team.
            </p>
            <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-150 text-left">
                <form action="#" method="GET" class="space-y-4" onsubmit="event.preventDefault(); alert('Demo request submitted successfully!');">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 mb-1">School Name</label>
                            <input type="text" placeholder="Casablanca International School" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-primary-500" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 mb-1">Desired Subdomain</label>
                            <div class="flex text-sm">
                                <input type="text" placeholder="casablanca" required class="w-full px-3 py-2 border border-gray-350 border-r-0 rounded-l-lg focus:outline-none focus:border-primary-500" />
                                <span class="bg-gray-100 border border-gray-350 border-l-0 px-3 py-2 rounded-r-lg text-gray-500">.nexus.edu</span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1">Contact Email</label>
                        <input type="email" placeholder="principal@casablanca.edu" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-primary-500" />
                    </div>
                    <button type="submit" class="w-full py-3 bg-primary-500 text-white rounded-lg font-bold text-sm hover:bg-primary-600 transition">
                        Deploy Isolated Sandbox Tenant
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-[#160a28] py-12 text-gray-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center text-white">
                <svg class="h-8 w-8 text-primary-450" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <span class="ml-3 text-xl font-bold tracking-wider">Nexus Academy</span>
            </div>
            <p class="text-sm">
                &copy; {{ date('Y') }} Nexus Education Systems. All rights reserved. Modeled after InfixEdu.
            </p>
        </div>
    </footer>
</body>
</html>
