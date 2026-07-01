@extends('public.layouts.app')

@section('title', 'Nurturing Young Minds')

@section('meta_description', $content['seo']['meta_description'] ?? 'Nurturing young minds with a play-based curriculum. Explore our early learning programs, kindergarten, and childcare options.')
@section('meta_keywords', $content['seo']['meta_keywords'] ?? 'preschool, kindergarten, play school, early learning, child care, daycare, bangalore preschool')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-[#fef08a] pt-16 pb-24 overflow-hidden">
        <!-- Playful Storybook Vector Shapes -->
        <!-- Happy Sun -->
        <div class="absolute -top-6 -left-6 w-24 h-24 text-brand-orange/85 animate-pulse hidden sm:block">
            <svg viewBox="0 0 100 100" fill="currentColor">
                <circle cx="50" cy="50" r="30" />
                <path d="M50 5 L50 15 M50 85 L50 95 M5 50 L15 50 M85 50 L95 50 M18 18 L25 25 M75 75 L82 82 M18 82 L25 75 M75 18 L82 25" stroke="currentColor" stroke-width="6" stroke-linecap="round" />
            </svg>
        </div>
        <!-- Floating Cloud 1 -->
        <div class="absolute top-10 right-10 w-28 h-16 text-white/90 hidden md:block animate-bounce duration-1000" style="animation-duration: 6s;">
            <svg viewBox="0 0 100 60" fill="currentColor">
                <path d="M 20 40 a 20 20 0 0 1 20 -20 a 25 25 0 0 1 45 5 a 15 15 0 0 1 5 15 a 10 10 0 0 1 -10 10 l -60 0 a 10 10 0 0 1 -10 -10 z" />
            </svg>
        </div>
        <!-- Floating Cloud 2 -->
        <div class="absolute bottom-12 left-8 w-24 h-14 text-white/75 hidden lg:block animate-bounce duration-700" style="animation-duration: 4s;">
            <svg viewBox="0 0 100 60" fill="currentColor">
                <path d="M 20 40 a 20 20 0 0 1 20 -20 a 25 25 0 0 1 45 5 a 15 15 0 0 1 5 15 a 10 10 0 0 1 -10 10 l -60 0 a 10 10 0 0 1 -10 -10 z" />
            </svg>
        </div>
        <!-- Colorful Sparkles / Stars -->
        <div class="absolute top-1/3 left-1/4 w-6 h-6 text-brand-sky/65 animate-spin" style="animation-duration: 8s;">
            <i data-lucide="sparkles" class="w-full h-full"></i>
        </div>
        <div class="absolute top-1/2 right-1/4 w-5 h-5 text-brand-green/75 animate-pulse">
            <i data-lucide="star" class="w-full h-full"></i>
        </div>
        <div class="absolute bottom-6 right-1/3 w-4 h-4 text-brand-sky/60 animate-bounce">
            <i data-lucide="sparkle" class="w-full h-full"></i>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Hero Content -->
                <div class="lg:col-span-7 space-y-8 text-center lg:text-left">
                    <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-semibold bg-brand-sky-light text-brand-sky-dark border border-brand-sky/20 uppercase tracking-wider">
                        ✨ <span @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="home" data-section="hero" data-field="enrollment_text" @endif>{{ $content['hero']['enrollment_text'] ?? 'Enrolling for Academic Year 2026-2027' }}</span>
                    </span>
                    <h1 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="home" data-section="hero" data-field="title" @endif class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-gray-900 leading-tight tracking-tight">
                        {{ $content['hero']['title'] ?? 'Where Learning Meets Play!' }}
                    </h1>
                    <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="home" data-section="hero" data-field="subtitle" @endif class="text-lg sm:text-xl text-gray-600 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                        {{ $content['hero']['subtitle'] ?? 'At Graceheart, we nurture young minds with love, care, and a play-based curriculum designed to spark creativity.' }}
                    </p>
                    <div class="flex flex-col sm:flex-row justify-center lg:justify-start gap-4 pt-2">
                        <a href="{{ $content['hero']['cta_link'] ?? route('admission') }}" class="px-8 py-4 bg-brand-orange text-white font-bold text-lg rounded-full hover:bg-brand-orange-dark shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center space-x-2">
                            <span @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="home" data-section="hero" data-field="cta_text" @endif>{{ $content['hero']['cta_text'] ?? 'Enroll Your Child' }}</span>
                            <i data-lucide="arrow-right" class="w-5 h-5"></i>
                        </a>
                        <a href="{{ route('about') }}" class="px-8 py-4 bg-white text-gray-700 font-bold text-lg rounded-full hover:bg-brand-cream-light border-2 border-brand-cream-dark/40 hover:border-brand-cream-dark shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center">
                            Learn More
                        </a>
                    </div>
                </div>

                <!-- Hero Image Illustration -->
                <div class="lg:col-span-5 flex justify-center">
                    <div class="relative w-full max-w-md lg:max-w-none">
                        <!-- Decorative Frame -->
                        <div class="absolute inset-0 bg-gradient-to-tr from-brand-yellow via-brand-orange to-brand-green rounded-[3rem] rotate-6 scale-95 shadow-xl opacity-30 animate-pulse"></div>
                        <!-- Illustration Card -->
                        <div class="relative bg-white p-6 rounded-[3rem] shadow-2xl border-4 border-brand-cream-dark/20 flex flex-col items-center justify-center aspect-[4/3] text-center overflow-hidden">
                            <!-- SVG Playful Scene -->
                            <svg viewBox="0 0 400 300" class="w-full h-full text-brand-sky" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <!-- Sky/Sun -->
                                <circle cx="340" cy="60" r="35" fill="#FACC15" />
                                <circle cx="340" cy="60" r="45" stroke="#FACC15" stroke-dasharray="6 6" stroke-width="2" />
                                <!-- Clouds -->
                                <path d="M40 90 C 40 75, 60 75, 70 80 C 80 70, 105 70, 115 80 C 125 75, 140 80, 140 90 L 40 90 Z" fill="#E0F2FE" />
                                <path d="M260 100 C 260 88, 276 88, 284 92 C 292 84, 312 84, 320 92 C 328 88, 340 92, 340 100 L 260 100 Z" fill="#E0F2FE" opacity="0.7" />
                                <!-- Hills -->
                                <path d="M-20 300 C 100 240, 200 280, 420 220 L 420 300 L -20 300 Z" fill="#4ADE80" />
                                <path d="M-20 300 C 50 260, 150 220, 280 250 C 350 240, 390 260, 420 250 L 420 300 L -20 300 Z" fill="#22C55E" opacity="0.8" />
                                <!-- School House -->
                                <rect x="140" y="160" width="120" height="90" rx="10" fill="#FB923C" />
                                <polygon points="120,160 200,95 280,160" fill="#EF4444" />
                                <rect x="185" y="200" width="30" height="50" rx="5" fill="#FEF08A" />
                                <circle cx="170" cy="180" r="12" fill="#E0F2FE" />
                                <circle cx="230" cy="180" r="12" fill="#E0F2FE" />
                                <!-- Happy Trees -->
                                <circle cx="80" cy="210" r="25" fill="#16A34A" />
                                <rect x="75" y="225" width="10" height="40" fill="#78350F" />
                                <circle cx="320" cy="190" r="20" fill="#16A34A" />
                                <rect x="316" y="200" width="8" height="50" fill="#78350F" />
                            </svg>
                            <div class="absolute bottom-6 left-0 right-0 text-center px-4">
                                <p class="text-xl font-bold text-gray-900 font-playful tracking-wide">Graceheart Preschool</p>
                                <p class="text-xs text-gray-500 font-medium">A magical space to grow and learn</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Hero Wave Divider -->
    <div class="relative z-10 -mt-12 overflow-hidden">
        <svg viewBox="0 0 1440 120" fill="none" class="w-full h-12 text-white" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0,32L60,42.7C120,53,240,75,360,74.7C480,75,600,53,720,42.7C840,32,960,32,1080,42.7C1200,53,1320,75,1380,85.3L1440,96L1440,120L1380,120C1320,120,1200,120,1080,120C960,120,840,120,720,120C600,120,480,120,360,120C240,120,120,120,60,120L0,120Z" fill="currentColor"/>
        </svg>
    </div>

    <!-- Welcome / Intro Section -->
    <section class="py-20 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Welcome Illustration -->
                <div class="flex justify-center order-last lg:order-first">
                    <div class="relative max-w-md">
                        <!-- Playful frame -->
                        <div class="absolute -inset-4 bg-brand-green-light rounded-[2.5rem] -rotate-3 border border-brand-green/20"></div>
                        <div class="relative bg-brand-cream p-8 rounded-[2.5rem] shadow-xl border-4 border-white flex flex-col items-center justify-center space-y-4 aspect-square">
                            <div class="bg-brand-green text-white p-5 rounded-full shadow-md">
                                <i data-lucide="book-open-check" class="w-12 h-12"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 font-playful text-center">Nurturing Play-Way Method</h3>
                            <p class="text-sm text-gray-600 text-center leading-relaxed">
                                Our curriculum blends structured Montessori sensory kits with free-flowing creative games, giving children the perfect mix of learning and play.
                            </p>
                            <div class="flex space-x-2">
                                <span class="w-3 h-3 rounded-full bg-brand-sky"></span>
                                <span class="w-3 h-3 rounded-full bg-brand-yellow"></span>
                                <span class="w-3 h-3 rounded-full bg-brand-green"></span>
                                <span class="w-3 h-3 rounded-full bg-brand-orange"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Welcome Content -->
                <div class="space-y-6">
                    <div class="space-y-2">
                        <span @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="home" data-section="welcome" data-field="subtitle" @endif class="text-brand-orange font-bold text-lg tracking-wider font-playful uppercase block">
                            {{ $content['welcome']['subtitle'] ?? 'A Second Home for Your Little One' }}
                        </span>
                        <h2 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="home" data-section="welcome" data-field="title" @endif class="text-3xl sm:text-4xl font-extrabold text-gray-900 leading-tight">
                            {{ $content['welcome']['title'] ?? 'Welcome to Graceheart' }}
                        </h2>
                    </div>
                    <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="home" data-section="welcome" data-field="text" @endif class="text-lg text-gray-600 leading-relaxed">
                        {{ $content['welcome']['text'] ?? 'We believe that every child is unique and learns at their own pace. Our warm, nurturing environment and experienced teachers ensure your child feels safe, loved, and inspired to explore the world around them.' }}
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('about') }}" class="inline-flex items-center space-x-2 text-brand-sky-dark font-bold hover:text-brand-sky transition-colors duration-300 group">
                            <span>Read Our Full Story</span>
                            <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Wavy Divider -->
    <div class="bg-white overflow-hidden -mb-1">
        <svg viewBox="0 0 1440 120" fill="none" class="w-full h-16 text-brand-cream-light" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0,32L60,42.7C120,53,240,75,360,74.7C480,75,600,53,720,42.7C840,32,960,32,1080,42.7C1200,53,1320,75,1380,85.3L1440,96L1440,120L1380,120C1320,120,1200,120,1080,120C960,120,840,120,720,120C600,120,480,120,360,120C240,120,120,120,60,120L0,120Z" fill="currentColor"/>
        </svg>
    </div>

    <!-- Core Values / Pillars Section -->
    <section class="py-20 bg-brand-cream-light relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-3">
                <h2 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="home" data-section="values" data-field="title" @endif class="text-3xl sm:text-4xl font-extrabold text-gray-900">
                    {{ $content['values']['title'] ?? 'Our Core Pillars' }}
                </h2>
                <div class="w-24 h-2.5 bg-brand-yellow rounded-full mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @if(!empty($content['values']['items']))
                    @foreach($content['values']['items'] as $index => $item)
                        @php
                            $colors = [
                                'sky' => ['bg' => 'bg-brand-sky/15', 'text' => 'text-brand-sky-dark', 'border' => 'border-brand-sky/40', 'shadow' => 'shadow-[6px_6px_0px_#38bdf8]'],
                                'yellow' => ['bg' => 'bg-brand-yellow/20', 'text' => 'text-brand-yellow-dark', 'border' => 'border-brand-yellow/40', 'shadow' => 'shadow-[6px_6px_0px_#facc15]'],
                                'green' => ['bg' => 'bg-brand-green/15', 'text' => 'text-brand-green-dark', 'border' => 'border-brand-green/40', 'shadow' => 'shadow-[6px_6px_0px_#4ade80]'],
                                'orange' => ['bg' => 'bg-brand-orange/15', 'text' => 'text-brand-orange-dark', 'border' => 'border-brand-orange/40', 'shadow' => 'shadow-[6px_6px_0px_#fb923c]']
                            ];
                            $c = $colors[$item['color'] ?? 'sky'];
                        @endphp
                        <div class="bg-white p-8 rounded-3xl border-2 {{ $c['border'] }} {{ $c['shadow'] }} hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all duration-200 group cursor-pointer">
                            <div class="w-14 h-14 rounded-2xl {{ $c['bg'] }} {{ $c['text'] }} flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-200">
                                <i data-lucide="{{ $item['icon'] ?? 'sparkles' }}" class="w-7 h-7"></i>
                            </div>
                            <h3 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="home" data-section="values" data-field="items.{{ $index }}.title" @endif class="text-xl font-bold text-gray-900 mb-3 font-playful">{{ $item['title'] }}</h3>
                            <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="home" data-section="values" data-field="items.{{ $index }}.desc" @endif class="text-sm text-gray-600 leading-relaxed">{{ $item['desc'] }}</p>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section class="py-20 bg-white relative">
        <!-- Playful top wave -->
        <div class="absolute top-0 inset-x-0 overflow-hidden h-6">
            <svg viewBox="0 0 1440 40" fill="none" class="w-full h-full text-brand-cream-light" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                <path d="M0,0 C240,30 480,30 720,0 C960,30 1200,30 1440,0 L1440,40 L0,40 Z" fill="currentColor"/>
            </svg>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
            <div class="text-center max-w-3xl mx-auto mb-12 space-y-4">
                <h2 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="home" data-section="programs" data-field="title" @endif class="text-3xl sm:text-4xl font-extrabold text-gray-900">
                    {{ $content['programs']['title'] ?? 'Our Programs' }}
                </h2>
                <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="home" data-section="programs" data-field="subtitle" @endif class="text-lg text-gray-600">
                    {{ $content['programs']['subtitle'] ?? 'Tailored learning for every developmental stage' }}
                </p>
                <div class="w-24 h-2.5 bg-brand-green rounded-full mx-auto"></div>
            </div>

            <!-- Tabbed Switcher Buttons -->
            <div class="flex flex-wrap justify-center gap-4 mb-12">
                @if(!empty($content['programs']['items']))
                    @foreach($content['programs']['items'] as $index => $program)
                        @php
                            $colors = [
                                'sky' => 'active:bg-brand-sky active:text-white text-brand-sky-dark bg-brand-sky-light/40 border-brand-sky/30 hover:bg-brand-sky/20',
                                'orange' => 'active:bg-brand-orange active:text-white text-brand-orange-dark bg-brand-orange-light/40 border-brand-orange/30 hover:bg-brand-orange/20',
                                'green' => 'active:bg-brand-green active:text-white text-brand-green-dark bg-brand-green-light/40 border-brand-green/30 hover:bg-brand-green/20'
                            ];
                            $c = $colors[$program['color'] ?? 'sky'];
                        @endphp
                        <button onclick="switchTab({{ $index }})" id="tab-btn-{{ $index }}" 
                                class="px-6 py-3.5 rounded-full text-base font-bold border-2 transition-all duration-300 shadow-sm hover:shadow-md hover:-translate-y-0.5 {{ $index === 0 ? 'bg-brand-sky text-white border-transparent' : 'bg-white text-gray-600 border-gray-200' }}">
                            {{ $program['name'] }}
                        </button>
                    @endforeach
                @endif
            </div>

            <!-- Tab Content Cards -->
            <div class="max-w-4xl mx-auto">
                @if(!empty($content['programs']['items']))
                    @foreach($content['programs']['items'] as $index => $program)
                        @php
                            $colors = [
                                'sky' => ['bg' => 'bg-brand-sky-light/40', 'border' => 'border-brand-sky/20', 'icon' => 'baby', 'accent' => 'bg-brand-sky', 'text' => 'text-brand-sky-dark'],
                                'orange' => ['bg' => 'bg-brand-orange-light/40', 'border' => 'border-brand-orange/20', 'icon' => 'palette', 'accent' => 'bg-brand-orange', 'text' => 'text-brand-orange-dark'],
                                'green' => ['bg' => 'bg-brand-green-light/40', 'border' => 'border-brand-green/20', 'icon' => 'book-open', 'accent' => 'bg-brand-green', 'text' => 'text-brand-green-dark']
                            ];
                            $c = $colors[$program['color'] ?? 'sky'];
                            
                            $bullets = [
                                'Toddler Group' => [
                                    'Sensory & tactile play activities',
                                    'Basic motor skill development',
                                    'Introduction to social sharing',
                                    'Fun story & rhyme sessions'
                                ],
                                'Nursery' => [
                                    'Basic phonics & vocabulary',
                                    'Creative arts & clay modeling',
                                    'Math readiness & shapes',
                                    'Independent washroom habits'
                                ],
                                'Kindergarten' => [
                                    'Advanced reading & writing',
                                    'Logical thinking & science kits',
                                    'Creative drama & music sessions',
                                    'Teamwork & collaboration skills'
                                ]
                            ];
                            $pBullets = $bullets[$program['name']] ?? ['Hands-on interactive learning', 'Nurturing and certified staff', 'Safe and child-friendly environment'];
                        @endphp
                        <div id="tab-content-{{ $index }}" class="tab-content {{ $index === 0 ? '' : 'hidden' }} bg-white border-2 {{ $c['border'] }} rounded-[3rem] p-8 md:p-12 shadow-lg transition-opacity duration-300">
                            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
                                <!-- Details Column -->
                                <div class="md:col-span-7 space-y-6">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                        <h3 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="home" data-section="programs" data-field="items.{{ $index }}.name" @endif class="text-3xl font-bold text-gray-900 font-playful">{{ $program['name'] }}</h3>
                                        <span class="inline-block self-start px-4 py-1.5 rounded-full text-xs font-extrabold {{ $c['accent'] }} text-white uppercase tracking-wider shadow-sm">
                                            Age: <span @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="home" data-section="programs" data-field="items.{{ $index }}.age" @endif>{{ $program['age'] }}</span>
                                        </span>
                                    </div>
                                    <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="home" data-section="programs" data-field="items.{{ $index }}.desc" @endif class="text-gray-600 leading-relaxed text-sm md:text-base">
                                        {{ $program['desc'] }}
                                    </p>
                                    
                                    <!-- Curriculum Bullet Points -->
                                    <div class="space-y-3 pt-2">
                                        <h4 class="font-bold text-gray-900 text-sm font-playful uppercase tracking-wider">Key Highlights</h4>
                                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                            @foreach($pBullets as $bullet)
                                                <li class="flex items-center space-x-2 text-sm text-gray-600">
                                                    <i data-lucide="check-circle" class="w-4 h-4 {{ $c['text'] }} shrink-0"></i>
                                                    <span>{{ $bullet }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>

                                    <div class="flex flex-col sm:flex-row items-center gap-4 pt-4 border-t border-gray-100">
                                        <div class="text-sm text-gray-500 flex items-center space-x-1.5">
                                            <i data-lucide="clock" class="w-4 h-4 text-gray-400"></i>
                                            <span>Timing: <strong @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="home" data-section="programs" data-field="items.{{ $index }}.time" @endif class="text-gray-700">{{ $program['time'] }}</strong></span>
                                        </div>
                                        <a href="{{ route('admission') }}" class="w-full sm:w-auto sm:ml-auto px-6 py-3 bg-brand-orange hover:bg-brand-orange-dark text-white font-bold text-center rounded-2xl transition-all duration-300 shadow-md">
                                            Inquire Details
                                        </a>
                                    </div>
                                </div>

                                <!-- Illustration Column -->
                                <div class="md:col-span-5 flex justify-center">
                                    <div class="relative w-full max-w-[220px] aspect-square rounded-[2.5rem] {{ $c['bg'] }} border-4 border-white shadow-md flex items-center justify-center overflow-hidden">
                                        <i data-lucide="{{ $c['icon'] }}" class="w-20 h-20 {{ $c['text'] }} animate-pulse"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    <!-- Tab Switcher Script -->
    <script>
        function switchTab(activeIndex) {
            // Hide all content cards
            document.querySelectorAll('.tab-content').forEach((el) => {
                el.classList.add('hidden');
            });
            
            // Show active content card
            const activeContent = document.getElementById('tab-content-' + activeIndex);
            if (activeContent) {
                activeContent.classList.remove('hidden');
            }

            // Reset all button styles
            document.querySelectorAll('[id^="tab-btn-"]').forEach((btn) => {
                btn.className = "px-6 py-3.5 rounded-full text-base font-bold border-2 transition-all duration-300 shadow-sm hover:shadow-md hover:-translate-y-0.5 bg-white text-gray-600 border-gray-200";
            });

            // Set active button style based on its color theme
            const activeBtn = document.getElementById('tab-btn-' + activeIndex);
            if (activeIndex === 0) {
                activeBtn.className = "px-6 py-3.5 rounded-full text-base font-bold border-2 transition-all duration-300 shadow-md hover:-translate-y-0.5 bg-brand-sky text-white border-transparent";
            } else if (activeIndex === 1) {
                activeBtn.className = "px-6 py-3.5 rounded-full text-base font-bold border-2 transition-all duration-300 shadow-md hover:-translate-y-0.5 bg-brand-orange text-white border-transparent";
            } else if (activeIndex === 2) {
                activeBtn.className = "px-6 py-3.5 rounded-full text-base font-bold border-2 transition-all duration-300 shadow-md hover:-translate-y-0.5 bg-brand-green text-white border-transparent";
            }
        }
    </script>

    <!-- Testimonials Spotlight -->
    <section class="py-20 bg-brand-cream bg-[radial-gradient(#e2d9c2_1px,transparent_1px)] [background-size:20px_20px] relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-3">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900">What Parents Say</h2>
                <div class="w-24 h-2.5 bg-brand-orange rounded-full mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                <!-- Testimonial 1 (Orange/Yellow Theme) -->
                <div class="flex flex-col justify-between group">
                    <div class="bg-white p-8 rounded-[2.5rem] border-2 border-brand-orange/20 shadow-md relative hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                        <!-- Stars -->
                        <div class="flex space-x-1 mb-4 text-brand-yellow-dark">
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        </div>
                        <p class="text-gray-600 italic text-sm leading-relaxed">
                            "Sending our daughter to Graceheart was the best decision we made. She comes home every day singing new songs and excited to tell us about her activities. The teachers are incredibly warm and loving!"
                        </p>
                        <!-- Speech Bubble Triangle -->
                        <div class="absolute top-full left-10 w-0 h-0 border-t-[16px] border-t-white border-x-[12px] border-x-transparent"></div>
                    </div>
                    <!-- Parent Info -->
                    <div class="flex items-center space-x-3 mt-6 pl-6">
                        <div class="w-11 h-11 rounded-full bg-brand-orange/20 text-brand-orange-dark flex items-center justify-center font-bold border-2 border-white shadow-sm shrink-0">
                            M
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm font-playful">Meera Sharma</h4>
                            <p class="text-xs text-gray-500">Parent of Aarav (Nursery)</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 (Green Theme) -->
                <div class="flex flex-col justify-between group">
                    <div class="bg-white p-8 rounded-[2.5rem] border-2 border-brand-green/20 shadow-md relative hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                        <!-- Stars -->
                        <div class="flex space-x-1 mb-4 text-brand-yellow-dark">
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        </div>
                        <p class="text-gray-600 italic text-sm leading-relaxed">
                            "The focus on safety and cleanliness at Graceheart is top-notch. The play area is beautifully designed and child-friendly. My son has developed excellent social skills and loves his circle time."
                        </p>
                        <!-- Speech Bubble Triangle -->
                        <div class="absolute top-full left-10 w-0 h-0 border-t-[16px] border-t-white border-x-[12px] border-x-transparent"></div>
                    </div>
                    <!-- Parent Info -->
                    <div class="flex items-center space-x-3 mt-6 pl-6">
                        <div class="w-11 h-11 rounded-full bg-brand-green/20 text-brand-green-dark flex items-center justify-center font-bold border-2 border-white shadow-sm shrink-0">
                            R
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm font-playful">Rohan Verma</h4>
                            <p class="text-xs text-gray-500">Parent of Kabir (Toddler Group)</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 3 (Sky Blue Theme) -->
                <div class="flex flex-col justify-between group">
                    <div class="bg-white p-8 rounded-[2.5rem] border-2 border-brand-sky/20 shadow-md relative hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                        <!-- Stars -->
                        <div class="flex space-x-1 mb-4 text-brand-yellow-dark">
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        </div>
                        <p class="text-gray-600 italic text-sm leading-relaxed">
                            "The transition to preschool was so smooth thanks to the caring staff at Graceheart. They understood my son's separation anxiety and handled it with so much patience and care."
                        </p>
                        <!-- Speech Bubble Triangle -->
                        <div class="absolute top-full left-10 w-0 h-0 border-t-[16px] border-t-white border-x-[12px] border-x-transparent"></div>
                    </div>
                    <!-- Parent Info -->
                    <div class="flex items-center space-x-3 mt-6 pl-6">
                        <div class="w-11 h-11 rounded-full bg-brand-sky/20 text-brand-sky-dark flex items-center justify-center font-bold border-2 border-white shadow-sm shrink-0">
                            P
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm font-playful">Dr. Priya Nair</h4>
                            <p class="text-xs text-gray-500">Parent of Ishaan (LKG)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
