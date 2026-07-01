<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') | {{ $siteSettings->school_name }} CMS</title>
    
    <!-- Vite CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@0/dist/umd/lucide.js"></script>
</head>
<body class="bg-gray-50 text-gray-800 antialiased font-sans flex min-h-screen" data-gramm="false" data-enable-grammarly="false">

    <!-- Admin Sidebar -->
    <aside class="w-64 bg-gray-900 text-white shrink-0 hidden md:flex flex-col border-r border-gray-800">
        <!-- Brand -->
        <div class="h-20 flex items-center px-6 border-b border-gray-800">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3">
                <div class="bg-brand-sky text-white p-2 rounded-xl">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                </div>
                <span class="text-lg font-bold tracking-tight text-white">{{ $siteSettings->school_name }} <span class="text-xs text-brand-orange block font-medium uppercase -mt-0.5">Control Panel</span></span>
            </a>
        </div>

        <!-- Nav Links -->
        <nav class="flex-grow p-4 space-y-1.5 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ Route::is('admin.dashboard') ? 'bg-brand-sky text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                <i data-lucide="home" class="w-4 h-4"></i>
                <span>Dashboard</span>
            </a>

            <!-- Pages Editor Dropdown/Accordion -->
            <div class="space-y-1">
                <span class="block px-4 pt-4 pb-1 text-xs font-bold text-gray-500 uppercase tracking-wider">Edit Pages</span>
                @php
                    $pages = [
                        'home' => 'Home Page',
                        'about' => 'About Us',
                        'learning-approach' => 'Learning Approach',
                        'facilities' => 'Facilities',
                        'admission' => 'Admissions',
                        'notices' => 'Notices',
                        'contact' => 'Contact Page'
                    ];
                @endphp
                @foreach($pages as $key => $label)
                    <a href="{{ route('admin.pages.edit', $key) }}" 
                       class="flex items-center space-x-3 px-4 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->route('pageKey') === $key ? 'bg-gray-800 text-brand-sky' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                        <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                        <span>{{ $label }}</span>
                    </a>
                @endforeach
            </div>

            <span class="block px-4 pt-4 pb-1 text-xs font-bold text-gray-500 uppercase tracking-wider">Submissions</span>
            
            <a href="{{ route('admin.inquiries.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ Route::is('admin.inquiries.*') ? 'bg-brand-green text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                <i data-lucide="users" class="w-4 h-4"></i>
                <span>Inquiries</span>
            </a>

            <a href="{{ route('admin.messages.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ Route::is('admin.messages.*') ? 'bg-brand-orange text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                <i data-lucide="mail" class="w-4 h-4"></i>
                <span>Messages</span>
            </a>

            <span class="block px-4 pt-4 pb-1 text-xs font-bold text-gray-500 uppercase tracking-wider">Settings</span>

            <a href="{{ route('admin.settings') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ Route::is('admin.settings') ? 'bg-brand-yellow text-gray-900' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                <i data-lucide="settings" class="w-4 h-4"></i>
                <span>Site Settings</span>
            </a>
        </nav>

        <!-- Logout / Profile -->
        <div class="p-4 border-t border-gray-800 flex items-center justify-between">
            <div class="flex items-center space-x-3 overflow-hidden">
                <div class="w-9 h-9 rounded-full bg-gray-700 text-white flex items-center justify-center font-bold text-sm shrink-0">
                    A
                </div>
                <div class="truncate">
                    <p class="text-sm font-bold truncate">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-500 truncate">Administrator</p>
                </div>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST" class="inline shrink-0">
                @csrf
                <button type="submit" class="p-2 text-gray-400 hover:text-red-400 rounded-lg hover:bg-gray-800 transition-colors" title="Logout">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Workspace -->
    <div class="flex-grow flex flex-col min-h-screen overflow-x-hidden">
        <!-- Top Navbar -->
        <header class="h-20 bg-white border-b border-gray-200 flex items-center justify-between px-6 sm:px-8">
            <!-- Breadcrumbs / Page Title -->
            <div>
                <h1 class="text-xl font-bold text-gray-900">@yield('page_title', 'Dashboard')</h1>
            </div>
            
            <div class="flex items-center space-x-4">
                <a href="{{ route('home') }}" target="_blank" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-xl transition-all duration-200 flex items-center space-x-1.5 shadow-sm">
                    <i data-lucide="external-link" class="w-4 h-4"></i>
                    <span>Visit Live Site</span>
                </a>
            </div>
        </header>

        <!-- Page Content Wrapper -->
        <main class="flex-grow p-6 sm:p-8">
            <!-- Flash Message Alerts -->
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 rounded-r-xl flex items-start space-x-3 text-green-800 shadow-sm">
                    <i data-lucide="check-circle" class="w-5 h-5 mt-0.5 text-green-600"></i>
                    <div>
                        <p class="text-sm font-bold">Success</p>
                        <p class="text-xs mt-0.5">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Initialize Lucide Icons -->
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
