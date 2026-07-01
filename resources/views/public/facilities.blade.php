@extends('public.layouts.app')

@section('title', 'Our Facilities')

@section('meta_description', $content['seo']['meta_description'] ?? 'Explore our child-friendly campus facilities, including modern classrooms, sensory gardens, play areas, and secure environments.')
@section('meta_keywords', $content['seo']['meta_keywords'] ?? 'school infrastructure, indoor playground, sensory garden, child safety, smart classrooms, preschool campus')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-[#fef08a] pt-20 pb-20 overflow-hidden">
        <!-- Playful Storybook Vector Shapes -->
        <!-- Floating Cloud 1 (Top Right) -->
        <div class="absolute top-10 right-10 w-24 h-14 text-white/80 hidden md:block animate-bounce duration-1000" style="animation-duration: 6s;">
            <svg viewBox="0 0 100 60" fill="currentColor">
                <path d="M 20 40 a 20 20 0 0 1 20 -20 a 25 25 0 0 1 45 5 a 15 15 0 0 1 5 15 a 10 10 0 0 1 -10 10 l -60 0 a 10 10 0 0 1 -10 -10 z" />
            </svg>
        </div>
        <!-- Floating Cloud 2 (Bottom Left) -->
        <div class="absolute bottom-10 left-12 w-28 h-16 text-white/70 hidden lg:block animate-bounce duration-700" style="animation-duration: 5s;">
            <svg viewBox="0 0 100 60" fill="currentColor">
                <path d="M 20 40 a 20 20 0 0 1 20 -20 a 25 25 0 0 1 45 5 a 15 15 0 0 1 5 15 a 10 10 0 0 1 -10 10 l -60 0 a 10 10 0 0 1 -10 -10 z" />
            </svg>
        </div>
        <!-- Floating Toy Brick Icon -->
        <div class="absolute top-1/4 left-1/4 w-10 h-10 text-brand-orange/40 rotate-12 hidden sm:block animate-pulse">
            <i data-lucide="toy-brick" class="w-full h-full"></i>
        </div>
        <!-- Colorful Sparkles / Stars -->
        <div class="absolute top-1/2 right-1/3 w-5 h-5 text-brand-sky/60 animate-spin" style="animation-duration: 9s;">
            <i data-lucide="sparkles" class="w-full h-full"></i>
        </div>
        <div class="absolute top-1/3 left-1/3 w-5 h-5 text-brand-green/60 animate-pulse">
            <i data-lucide="star" class="w-full h-full"></i>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4 relative z-10">
            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-brand-yellow/20 text-brand-yellow-dark border border-brand-yellow/25 uppercase tracking-wider">
                🏡 Our Safe Haven
            </span>
            <h1 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="facilities" data-section="hero" data-field="title" @endif class="text-4xl sm:text-5xl font-extrabold text-gray-900 leading-tight">
                {{ $content['hero']['title'] ?? 'Our Playful Campus' }}
            </h1>
            <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="facilities" data-section="hero" data-field="subtitle" @endif class="text-lg sm:text-xl text-gray-700 max-w-3xl mx-auto leading-relaxed font-medium">
                {{ $content['hero']['subtitle'] ?? 'A safe, clean, and vibrant space designed specifically for early learners.' }}
            </p>
        </div>
    </section>

    <!-- Hero Wave Divider -->
    <div class="relative z-10 -mt-12 overflow-hidden">
        <svg viewBox="0 0 1440 120" fill="none" class="w-full h-12 text-white" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0,32L60,42.7C120,53,240,75,360,74.7C480,75,600,53,720,42.7C840,32,960,32,1080,42.7C1200,53,1320,75,1380,85.3L1440,96L1440,120L1380,120C1320,120,1200,120,1080,120C960,120,840,120,720,120C600,120,480,120,360,120C240,120,120,120,60,120L0,120Z" fill="currentColor"/>
        </svg>
    </div>

    <!-- Facilities Grid -->
    <section id="facilities-grid" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-3">
                <h2 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="facilities" data-section="items" data-field="title" @endif class="text-3xl font-extrabold text-gray-900">
                    {{ $content['items']['title'] ?? 'What Makes Our Campus Special' }}
                </h2>
                <div class="w-24 h-2 bg-brand-green rounded-full mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
                @if(!empty($content['items']['list']))
                    @php
                        $icons = [
                            'Smart Classrooms' => 'monitor',
                            'Safe Outdoor Playground' => 'smile',
                            'Sensory & Toy Room' => 'toy-brick',
                            'Kids Library' => 'book-open'
                        ];
                        $colors = [
                            'sky' => ['bg' => 'bg-brand-sky/10', 'text' => 'text-brand-sky-dark', 'border' => 'border-brand-sky/20', 'hover' => 'hover:border-brand-sky shadow-brand-sky/5'],
                            'green' => ['bg' => 'bg-brand-green/10', 'text' => 'text-brand-green-dark', 'border' => 'border-brand-green/20', 'hover' => 'hover:border-brand-green shadow-brand-green/5'],
                            'orange' => ['bg' => 'bg-brand-orange/10', 'text' => 'text-brand-orange-dark', 'border' => 'border-brand-orange/20', 'hover' => 'hover:border-brand-orange shadow-brand-orange/5'],
                            'yellow' => ['bg' => 'bg-brand-yellow/10', 'text' => 'text-brand-yellow-dark', 'border' => 'border-brand-yellow/20', 'hover' => 'hover:border-brand-yellow shadow-brand-yellow/5']
                        ];
                    @endphp
                    @foreach($content['items']['list'] as $index => $item)
                        @php
                            $c = $colors[$item['color'] ?? 'sky'];
                            $iconName = $icons[$item['title']] ?? 'sparkles';
                        @endphp
                        <div class="bg-white rounded-[2.5rem] border-2 {{ $c['border'] }} {{ $c['hover'] }} hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col group">
                            @if(!empty($item['image_path']))
                                <div @if(auth()->check() && auth()->user()->role === 'admin') data-inline-image="true" data-page="facilities" data-section="items" data-field="list.{{ $index }}.image_path" @endif class="h-52 w-full overflow-hidden relative">
                                    <img src="{{ asset('storage/' . $item['image_path']) }}" alt="{{ $item['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    <!-- Icon overlayed in corner -->
                                    <div class="absolute bottom-4 right-4 w-12 h-12 rounded-xl bg-white/90 backdrop-blur-sm {{ $c['text'] }} flex items-center justify-center shadow-md">
                                        <i data-lucide="{{ $iconName }}" class="w-6 h-6"></i>
                                    </div>
                                </div>
                            @endif
                            <div class="p-8 space-y-3 flex-grow">
                                <div class="flex items-center gap-3">
                                    @if(empty($item['image_path']))
                                        <div class="w-12 h-12 rounded-xl {{ $c['bg'] }} {{ $c['text'] }} flex items-center justify-center shadow-sm">
                                            <i data-lucide="{{ $iconName }}" class="w-6 h-6"></i>
                                        </div>
                                    @endif
                                    <h3 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="facilities" data-section="items" data-field="list.{{ $index }}.title" @endif class="text-2xl font-bold text-gray-900 font-playful">{{ $item['title'] }}</h3>
                                </div>
                                <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="facilities" data-section="items" data-field="list.{{ $index }}.desc" @endif class="text-sm text-gray-600 leading-relaxed font-medium">
                                    {{ $item['desc'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    <!-- Safety & Security Section -->
    <section class="py-24 bg-brand-cream bg-[radial-gradient(#e2d9c2_1px,transparent_1px)] [background-size:20px_20px] relative overflow-hidden">
        <!-- Playful Background Shapes -->
        <div class="absolute -left-16 -bottom-16 w-64 h-64 bg-brand-sky/5 rounded-full blur-3xl"></div>
        <div class="absolute -right-16 -top-16 w-64 h-64 bg-brand-orange/5 rounded-full blur-3xl"></div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="bg-white p-8 md:p-16 rounded-[3.5rem] border-2 border-brand-sky/40 shadow-[12px_12px_0px_#38bdf8] grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Left Side: Section Intro -->
                <div class="lg:col-span-5 space-y-6">
                    <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-extrabold bg-brand-sky/15 text-brand-sky-dark border border-brand-sky/25 uppercase tracking-wider">
                        🛡️ Secure & Protected
                    </span>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 leading-tight font-playful">
                        Safety First, Always!
                    </h2>
                    <p class="text-gray-600 leading-relaxed font-medium text-sm md:text-base">
                        Our entire campus is designed with child safety at its core. We leave no stone unturned to keep your little one secure, happy, and thriving in a protected environment.
                    </p>
                    <div class="p-4 bg-brand-sky-light/40 border border-brand-sky/20 rounded-2xl flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-brand-sky text-white flex items-center justify-center shrink-0 shadow-sm">
                            <i data-lucide="shield-check" class="w-5 h-5"></i>
                        </div>
                        <div class="space-y-0.5">
                            <h4 class="font-bold text-sm text-gray-800 font-playful">Peace of Mind for Parents</h4>
                            <p class="text-xs text-gray-500 font-medium">We maintain strict safety protocols and open communication at all times.</p>
                        </div>
                    </div>
                </div>

                <!-- Right Side: Safety Pillars Grid -->
                <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Pillar 1 -->
                    <div class="bg-gray-50/50 p-6 rounded-3xl border border-gray-100 hover:border-brand-sky/30 hover:bg-white transition-all duration-300 space-y-3 group">
                        <div class="w-12 h-12 rounded-xl bg-brand-sky/15 text-brand-sky-dark flex items-center justify-center group-hover:scale-110 transition-transform duration-300 shadow-sm">
                            <i data-lucide="video" class="w-6 h-6"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 font-playful">CCTV Monitored</h3>
                        <p class="text-xs text-gray-500 leading-relaxed font-medium">
                            Continuous smart surveillance across all classrooms, corridors, and outdoor play areas.
                        </p>
                    </div>

                    <!-- Pillar 2 -->
                    <div class="bg-gray-50/50 p-6 rounded-3xl border border-gray-100 hover:border-brand-green/30 hover:bg-white transition-all duration-300 space-y-3 group">
                        <div class="w-12 h-12 rounded-xl bg-brand-green/15 text-brand-green-dark flex items-center justify-center group-hover:scale-110 transition-transform duration-300 shadow-sm">
                            <i data-lucide="sparkles" class="w-6 h-6"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 font-playful">Child-Safe Space</h3>
                        <p class="text-xs text-gray-500 leading-relaxed font-medium">
                            Round-cornered furniture, anti-skid flooring, soft turf playground, and safety gates.
                        </p>
                    </div>

                    <!-- Pillar 3 -->
                    <div class="bg-gray-50/50 p-6 rounded-3xl border border-gray-100 hover:border-brand-orange/30 hover:bg-white transition-all duration-300 space-y-3 group">
                        <div class="w-12 h-12 rounded-xl bg-brand-orange/15 text-brand-orange-dark flex items-center justify-center group-hover:scale-110 transition-transform duration-300 shadow-sm">
                            <i data-lucide="heart-pulse" class="w-6 h-6"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 font-playful">First-Aid Certified</h3>
                        <p class="text-xs text-gray-500 leading-relaxed font-medium">
                            All educators and support staff are fully trained in pediatric first aid and emergency care.
                        </p>
                    </div>

                    <!-- Pillar 4 -->
                    <div class="bg-gray-50/50 p-6 rounded-3xl border border-gray-100 hover:border-brand-yellow-dark/30 hover:bg-white transition-all duration-300 space-y-3 group">
                        <div class="w-12 h-12 rounded-xl bg-brand-yellow/15 text-brand-yellow-dark flex items-center justify-center group-hover:scale-110 transition-transform duration-300 shadow-sm">
                            <i data-lucide="user-check" class="w-6 h-6"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 font-playful">Verified Access</h3>
                        <p class="text-xs text-gray-500 leading-relaxed font-medium">
                            Strict gate control, parent ID verification, and pre-authorized pickup protocols.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
