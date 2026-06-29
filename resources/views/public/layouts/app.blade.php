<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Welcome') | {{ $siteSettings->school_name }}</title>
    
    <!-- Vite CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-brand-cream-light text-gray-800 antialiased font-sans flex flex-col min-h-screen selection:bg-brand-sky selection:text-white" data-gramm="false" data-enable-grammarly="false">

    <!-- Header Navigation -->
    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur-md shadow-sm border-b border-brand-cream-dark/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                    @if($siteSettings->logo_path)
                        <img src="{{ asset('storage/' . $siteSettings->logo_path) }}" alt="{{ $siteSettings->school_name }}" class="h-12 w-auto">
                    @else
                        <div class="bg-brand-sky text-white p-2.5 rounded-2xl shadow-md group-hover:scale-105 transition-transform duration-300">
                            <i data-lucide="baby" class="w-7 h-7"></i>
                        </div>
                    @endif
                    <div>
                        <span class="text-2xl font-bold tracking-tight text-gray-900 group-hover:text-brand-sky duration-300 block">
                            {{ explode(' ', $siteSettings->school_name)[0] }}<span class="text-brand-orange">{{ explode(' ', $siteSettings->school_name)[1] ?? '' }}</span>
                        </span>
                        <span class="text-xs text-gray-500 font-medium tracking-wider uppercase block -mt-1">Early Learning Center</span>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                <nav class="hidden md:flex space-x-1 lg:space-x-2 items-center">
                    @php
                        $links = [
                            ['route' => 'home', 'label' => 'Home', 'color' => 'hover:bg-brand-sky-light hover:text-brand-sky-dark'],
                            ['route' => 'about', 'label' => 'About Us', 'color' => 'hover:bg-brand-green-light hover:text-brand-green-dark'],
                            ['route' => 'learning-approach', 'label' => 'Learning', 'color' => 'hover:bg-brand-orange-light hover:text-brand-orange-dark'],
                            ['route' => 'facilities', 'label' => 'Facilities', 'color' => 'hover:bg-brand-yellow-light hover:text-brand-yellow-dark'],
                            ['route' => 'admission', 'label' => 'Admissions', 'color' => 'hover:bg-brand-sky-light hover:text-brand-sky-dark'],
                            ['route' => 'parent-corner', 'label' => 'Parent Corner', 'color' => 'hover:bg-brand-green-light hover:text-brand-green-dark'],
                            ['route' => 'contact', 'label' => 'Contact', 'color' => 'hover:bg-brand-orange-light hover:text-brand-orange-dark']
                        ];
                    @endphp

                    @foreach($links as $link)
                        <a href="{{ route($link['route']) }}" 
                           class="px-4 py-2 rounded-full text-sm font-semibold transition-all duration-300 {{ Route::is($link['route']) ? 'bg-brand-cream-dark text-brand-orange-dark' : 'text-gray-600 ' . $link['color'] }}">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                    
                    <a href="{{ route('admission') }}" class="ml-4 px-5 py-2.5 bg-brand-orange text-white font-semibold rounded-full hover:bg-brand-orange-dark shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">
                        Enroll Now
                    </a>
                </nav>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-button" class="text-gray-600 hover:text-brand-sky p-2 rounded-xl focus:outline-none">
                        <i data-lucide="menu" class="w-6 h-6 block" id="menu-icon"></i>
                        <i data-lucide="x" class="w-6 h-6 hidden" id="close-icon"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Drawer -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-b border-brand-cream-dark/20 px-4 pt-2 pb-6 space-y-2 transition-all duration-300">
            @foreach($links as $link)
                <a href="{{ route($link['route']) }}" 
                   class="block px-4 py-3 rounded-2xl text-base font-semibold {{ Route::is($link['route']) ? 'bg-brand-cream-light text-brand-orange-dark' : 'text-gray-600 hover:bg-gray-50' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
            <a href="{{ route('admission') }}" class="block text-center px-4 py-3 bg-brand-orange text-white font-semibold rounded-2xl shadow-md hover:bg-brand-orange-dark transition-all duration-300">
                Enroll Now
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer Wave Divider -->
    <div class="bg-white overflow-hidden -mb-1">
        <svg viewBox="0 0 1440 120" fill="none" class="w-full h-12 text-[#0b1b3d]" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0,32L60,42.7C120,53,240,75,360,74.7C480,75,600,53,720,42.7C840,32,960,32,1080,42.7C1200,53,1320,75,1380,85.3L1440,96L1440,120L1380,120C1320,120,1200,120,1080,120C960,120,840,120,720,120C600,120,480,120,360,120C240,120,120,120,60,120L0,120Z" fill="currentColor"/>
        </svg>
    </div>

    <!-- Footer -->
    <footer class="bg-[#0b1b3d] text-gray-300 pt-16 pb-8 relative overflow-hidden">
        <!-- Playful Background Circles -->
        <div class="absolute -top-12 -left-12 w-24 h-24 bg-brand-sky/5 rounded-full blur-xl"></div>
        <div class="absolute bottom-8 right-8 w-36 h-36 bg-brand-yellow/5 rounded-full blur-xl"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 md:gap-8">
                <!-- School Intro -->
                <div class="space-y-4">
                    <div class="flex items-center space-x-3">
                        <div class="bg-brand-sky text-white p-2 rounded-xl">
                            <i data-lucide="baby" class="w-5 h-5"></i>
                        </div>
                        <span class="text-xl font-bold text-white">{{ $siteSettings->school_name }}</span>
                    </div>
                    <p class="text-sm text-gray-300 leading-relaxed">
                        Nurturing curiosity, fostering creativity, and building strong character in a safe, loving, and joyful play-based environment.
                    </p>
                    <!-- Social Links -->
                    <div class="flex space-x-3 pt-2">
                        @if($siteSettings->facebook_url)
                            <a href="{{ $siteSettings->facebook_url }}" target="_blank" class="w-9 h-9 flex items-center justify-center bg-white/10 border border-white/25 text-brand-sky hover:bg-brand-sky hover:text-white rounded-full transition-all duration-300 shadow-sm">
                                <i data-lucide="facebook" class="w-4 h-4"></i>
                            </a>
                        @endif
                        @if($siteSettings->instagram_url)
                            <a href="{{ $siteSettings->instagram_url }}" target="_blank" class="w-9 h-9 flex items-center justify-center bg-white/10 border border-white/25 text-brand-orange hover:bg-brand-orange hover:text-white rounded-full transition-all duration-300 shadow-sm">
                                <i data-lucide="instagram" class="w-4 h-4"></i>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-base font-bold text-white mb-4 font-playful tracking-wide">Quick Links</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('about') }}" class="text-gray-300 hover:text-brand-sky transition-colors">About Our School</a></li>
                        <li><a href="{{ route('learning-approach') }}" class="text-gray-300 hover:text-brand-green transition-colors">Learning Approach</a></li>
                        <li><a href="{{ route('facilities') }}" class="text-gray-300 hover:text-brand-orange transition-colors">Our Facilities</a></li>
                        <li><a href="{{ route('admission') }}" class="text-gray-300 hover:text-brand-yellow transition-colors">Admissions</a></li>
                    </ul>
                </div>

                <!-- Parents Info -->
                <div>
                    <h4 class="text-base font-bold text-white mb-4 font-playful tracking-wide">For Parents</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('parent-corner') }}" class="text-gray-300 hover:text-brand-sky transition-colors">FAQ & Resources</a></li>
                        <li><a href="{{ route('admission') }}#inquiry" class="text-gray-300 hover:text-brand-green transition-colors">Admission Inquiry</a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-300 hover:text-brand-orange transition-colors">Location & Directions</a></li>
                        <li><a href="{{ route('admin.login') }}" class="text-gray-400 hover:text-white transition-colors">Staff Login</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="space-y-3">
                    <h4 class="text-base font-bold text-white mb-4 font-playful tracking-wide">Contact Us</h4>
                    <div class="flex items-start space-x-3 text-sm text-gray-300">
                        <i data-lucide="map-pin" class="w-5 h-5 text-brand-orange shrink-0 mt-0.5"></i>
                        <span>{{ $siteSettings->address }}</span>
                    </div>
                    <div class="flex items-center space-x-3 text-sm text-gray-300">
                        <i data-lucide="phone" class="w-4 h-4 text-brand-sky shrink-0"></i>
                        <span>{{ $siteSettings->contact_phone }}</span>
                    </div>
                    <div class="flex items-center space-x-3 text-sm text-gray-300">
                        <i data-lucide="mail" class="w-4 h-4 text-brand-green shrink-0"></i>
                        <span class="break-all">{{ $siteSettings->contact_email }}</span>
                    </div>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="mt-12 pt-8 border-t border-gray-800 text-center text-xs text-gray-500 space-y-1">
                <p>&copy; {{ date('Y') }} {{ $siteSettings->school_name }}. All rights reserved.</p>
                <p>Designed & developed by <a href="https://leenaitsolutions.in" target="_blank" class="hover:text-brand-green hover:underline transition-colors font-semibold">Leena IT Solutions</a></p>
                <p class="text-[10px] opacity-75 pt-1">Designed with love for young learners.</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript for Mobile Menu & Lucide Icons -->
    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // Mobile Menu Toggle
        const menuBtn = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('menu-icon');
        const closeIcon = document.getElementById('close-icon');

        menuBtn.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.contains('hidden');
            if (isHidden) {
                mobileMenu.classList.remove('hidden');
                menuIcon.classList.add('hidden');
                closeIcon.classList.remove('hidden');
            } else {
                mobileMenu.classList.add('hidden');
                menuIcon.classList.remove('hidden');
                closeIcon.classList.add('hidden');
            }
        });
    </script>
</body>
</html>
