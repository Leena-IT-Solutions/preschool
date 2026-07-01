@extends('public.layouts.app')

@section('title', 'Learning Approach')

@section('meta_description', $content['seo']['meta_description'] ?? 'Discover our playful and structured learning approach. Learn how we foster cognitive, emotional, and social development in early learners.')
@section('meta_keywords', $content['seo']['meta_keywords'] ?? 'early curriculum, play-based learning, cognitive development, sensory learning, kindergarten syllabus')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-[#fed7aa] pt-20 pb-20 overflow-hidden">
        <!-- Playful Storybook Vector Shapes -->
        <!-- Floating Cloud 1 -->
        <div class="absolute top-10 right-10 w-24 h-14 text-white/80 hidden md:block animate-bounce duration-1000" style="animation-duration: 6s;">
            <svg viewBox="0 0 100 60" fill="currentColor">
                <path d="M 20 40 a 20 20 0 0 1 20 -20 a 25 25 0 0 1 45 5 a 15 15 0 0 1 5 15 a 10 10 0 0 1 -10 10 l -60 0 a 10 10 0 0 1 -10 -10 z" />
            </svg>
        </div>
        <!-- Floating Cloud 2 -->
        <div class="absolute bottom-10 left-12 w-28 h-16 text-white/70 hidden lg:block animate-bounce duration-700" style="animation-duration: 5s;">
            <svg viewBox="0 0 100 60" fill="currentColor">
                <path d="M 20 40 a 20 20 0 0 1 20 -20 a 25 25 0 0 1 45 5 a 15 15 0 0 1 5 15 a 10 10 0 0 1 -10 10 l -60 0 a 10 10 0 0 1 -10 -10 z" />
            </svg>
        </div>
        <!-- Floating Pencil / Crayon Icon -->
        <div class="absolute top-1/4 left-1/4 w-10 h-10 text-brand-orange/40 rotate-12 hidden sm:block animate-pulse">
            <i data-lucide="pencil" class="w-full h-full"></i>
        </div>
        <!-- Colorful Sparkles / Stars -->
        <div class="absolute top-1/2 right-1/3 w-5 h-5 text-brand-sky/60 animate-spin" style="animation-duration: 9s;">
            <i data-lucide="sparkles" class="w-full h-full"></i>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4 relative z-10">
            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-brand-orange/20 text-brand-orange-dark border border-brand-orange/25 uppercase tracking-wider">
                🎓 Play-Based Learning
            </span>
            <h1 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="learning-approach" data-section="hero" data-field="title" @endif class="text-4xl sm:text-5xl font-extrabold text-gray-900 leading-tight">
                {{ $content['hero']['title'] ?? 'How We Teach' }}
            </h1>
            <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="learning-approach" data-section="hero" data-field="subtitle" @endif class="text-lg sm:text-xl text-gray-700 max-w-3xl mx-auto leading-relaxed font-medium">
                {{ $content['hero']['subtitle'] ?? 'A child-centric, play-based approach that sparks a lifelong love for learning.' }}
            </p>
        </div>
    </section>

    <!-- Hero Wave Divider -->
    <div class="relative z-10 -mt-12 overflow-hidden">
        <svg viewBox="0 0 1440 120" fill="none" class="w-full h-12 text-white" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0,32L60,42.7C120,53,240,75,360,74.7C480,75,600,53,720,42.7C840,32,960,32,1080,42.7C1200,53,1320,75,1380,85.3L1440,96L1440,120L1380,120C1320,120,1200,120,1080,120C960,120,840,120,720,120C600,120,480,120,360,120C240,120,120,120,60,120L0,120Z" fill="currentColor"/>
        </svg>
    </div>

    <!-- Methodology -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl mx-auto bg-brand-cream-light p-8 md:p-12 rounded-[2.5rem] border-2 border-brand-cream-dark/30 shadow-sm grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
                <div class="md:col-span-3 flex justify-center">
                    <div class="w-20 h-20 rounded-2xl bg-brand-orange text-white flex items-center justify-center shadow-md">
                        <i data-lucide="brain-circuit" class="w-10 h-10"></i>
                    </div>
                </div>
                <div class="md:col-span-9 space-y-4">
                    <h2 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="learning-approach" data-section="methodology" data-field="title" @endif class="text-2xl sm:text-3xl font-extrabold text-gray-900">
                        {{ $content['methodology']['title'] ?? 'Our Learning Philosophy' }}
                    </h2>
                    <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="learning-approach" data-section="methodology" data-field="text" @endif class="text-gray-600 leading-relaxed text-sm md:text-base">
                        {{ $content['methodology']['text'] ?? 'We combine the best of Montessori and Play-Way methods. By offering a mix of structured activities and child-led exploration, we foster cognitive, social, emotional, and physical development. Children learn by doing, asking questions, and interacting with their peers.' }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Key Learning Areas -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-3">
                <h2 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="learning-approach" data-section="key_areas" data-field="title" @endif class="text-3xl sm:text-4xl font-extrabold text-gray-900">
                    {{ $content['key_areas']['title'] ?? 'Curriculum Areas' }}
                </h2>
                <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="learning-approach" data-section="key_areas" data-field="subtitle" @endif class="text-lg text-gray-600">
                    {{ $content['key_areas']['subtitle'] ?? 'Hands-on learning across key domains of early childhood' }}
                </p>
                <div class="w-24 h-2.5 bg-brand-orange rounded-full mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 max-w-6xl mx-auto">
                @if(!empty($content['key_areas']['items']))
                    @php
                        $areaColors = [
                            'sky' => ['border' => 'border-brand-sky/40', 'shadow' => 'shadow-[6px_6px_0px_#38bdf8]', 'bg' => 'bg-brand-sky/15', 'text' => 'text-brand-sky-dark'],
                            'orange' => ['border' => 'border-brand-orange/40', 'shadow' => 'shadow-[6px_6px_0px_#fb923c]', 'bg' => 'bg-brand-orange/15', 'text' => 'text-brand-orange-dark'],
                            'yellow' => ['border' => 'border-brand-yellow/45', 'shadow' => 'shadow-[6px_6px_0px_#facc15]', 'bg' => 'bg-brand-yellow/15', 'text' => 'text-brand-yellow-dark'],
                            'green' => ['border' => 'border-brand-green/40', 'shadow' => 'shadow-[6px_6px_0px_#4ade80]', 'bg' => 'bg-brand-green/15', 'text' => 'text-brand-green-dark']
                        ];
                    @endphp
                    @foreach($content['key_areas']['items'] as $index => $item)
                        @php
                            $c = $areaColors[$item['color'] ?? 'sky'];
                        @endphp
                        <div class="bg-white p-8 rounded-[2rem] border-2 {{ $c['border'] }} {{ $c['shadow'] }} hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all duration-200 space-y-4">
                            <div class="w-12 h-12 rounded-xl {{ $c['bg'] }} {{ $c['text'] }} flex items-center justify-center">
                                <i data-lucide="{{ $item['icon'] }}" class="w-6 h-6"></i>
                            </div>
                            <h3 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="learning-approach" data-section="key_areas" data-field="items.{{ $index }}.title" @endif class="text-xl font-bold text-gray-900 font-playful">{{ $item['title'] }}</h3>
                            <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="learning-approach" data-section="key_areas" data-field="items.{{ $index }}.desc" @endif class="text-gray-600 text-sm leading-relaxed">{{ $item['desc'] }}</p>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    <!-- Pillars of Development (Split Layout) -->
    <section class="py-20 bg-brand-cream bg-[radial-gradient(#e2d9c2_1px,transparent_1px)] [background-size:20px_20px]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center max-w-5xl mx-auto">
                
                <!-- Left Side: Interactive Feature Card -->
                <div class="lg:col-span-5 flex justify-center">
                    <div class="bg-white p-8 md:p-10 rounded-[3rem] border-2 border-brand-green/45 shadow-[10px_10px_0px_#4ade80] text-center space-y-6 max-w-sm relative overflow-hidden group w-full">
                        <div class="absolute w-24 h-24 bg-brand-green/10 rounded-full group-hover:scale-150 transition-transform duration-500" style="top: -2.5rem; right: -2.5rem;"></div>
                        
                        <div class="w-20 h-20 rounded-3xl bg-brand-green/15 text-brand-green-dark flex items-center justify-center mx-auto shadow-sm group-hover:rotate-12 transition-transform duration-300">
                            <i data-lucide="sprout" class="w-10 h-10"></i>
                        </div>
                        
                        <div class="space-y-2">
                            <h3 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="learning-approach" data-section="development_pillars" data-field="title" @endif class="text-2xl font-extrabold text-gray-900 font-playful">
                                {{ $content['development_pillars']['title'] ?? 'Pillars of Development' }}
                            </h3>
                            <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="learning-approach" data-section="development_pillars" data-field="subtitle" @endif class="text-sm text-gray-600 leading-relaxed font-medium">
                                {{ $content['development_pillars']['subtitle'] ?? 'Fostering holistic growth in every child' }}
                            </p>
                        </div>
                        
                        <div class="pt-2">
                            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-extrabold bg-brand-green/20 text-brand-green-dark border border-brand-green/25 uppercase tracking-wider">
                                🌱 Whole-Child Focus
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Right Side: Vertical List of Pillars -->
                <div class="lg:col-span-7 space-y-6 w-full">
                    @if(!empty($content['development_pillars']['items']))
                        @php
                            $pillarColors = [
                                'orange' => ['bg' => 'bg-[#ffedd5]', 'icon' => 'bg-brand-orange text-white'],
                                'sky' => ['bg' => 'bg-[#e0f2fe]', 'icon' => 'bg-brand-sky text-white'],
                                'green' => ['bg' => 'bg-[#dcfce7]', 'icon' => 'bg-brand-green text-white']
                            ];
                        @endphp
                        @foreach($content['development_pillars']['items'] as $index => $item)
                            @php
                                $c = $pillarColors[$item['color'] ?? 'sky'];
                            @endphp
                            <div class="bg-white p-6 rounded-3xl border-2 border-brand-cream-dark/20 shadow-sm hover:shadow-md transition-shadow duration-300 flex flex-col sm:flex-row items-start sm:items-center gap-4 sm:gap-6">
                                <!-- Icon Circle -->
                                <div class="flex-shrink-0 w-14 h-14 rounded-2xl {{ $c['icon'] }} flex items-center justify-center shadow-sm">
                                    <i data-lucide="{{ $item['icon'] }}" class="w-7 h-7"></i>
                                </div>
                                <!-- Text -->
                                <div class="space-y-1">
                                    <h4 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="learning-approach" data-section="development_pillars" data-field="items.{{ $index }}.title" @endif class="text-lg font-extrabold text-gray-900 font-playful">{{ $item['title'] }}</h4>
                                    <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="learning-approach" data-section="development_pillars" data-field="items.{{ $index }}.desc" @endif class="text-gray-600 text-sm leading-relaxed font-medium">{{ $item['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>

            </div>
        </div>
    </section>

    <!-- Daily Schedule (Timeline) -->
    <section class="py-24 bg-brand-cream-light relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-20 space-y-4">
                <h2 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="learning-approach" data-section="schedule" data-field="title" @endif class="text-3xl sm:text-4xl font-extrabold text-gray-900">
                    {{ $content['schedule']['title'] ?? 'A Typical Day at Graceheart' }}
                </h2>
                <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="learning-approach" data-section="schedule" data-field="subtitle" @endif class="text-lg text-gray-600">
                    {{ $content['schedule']['subtitle'] ?? 'A balanced routine of learning, play, and rest' }}
                </p>
                <div class="w-24 h-2.5 bg-brand-sky rounded-full mx-auto"></div>
            </div>

            <!-- Height Chart Timeline -->
            <div class="relative max-w-4xl mx-auto py-12">
                <!-- Giraffe Height Chart Ruler -->
                <div class="absolute left-8 md:left-1/2 -translate-x-1/2 top-6 bottom-6 w-8 bg-amber-400 rounded-full border-4 border-white shadow-lg z-0">
                    <!-- Ruler Ticks -->
                    <div class="absolute inset-y-6 right-1.5 w-2.5 opacity-75 bg-[repeating-linear-gradient(to_bottom,#78350f_0px,#78350f_2px,transparent_2px,transparent_12px)]"></div>
                    
                    <!-- Giraffe Head at the top -->
                    <div class="absolute -top-12 left-1/2 -translate-x-1/2 w-12 h-12 bg-amber-400 rounded-full border-4 border-white shadow-md flex items-center justify-center z-10 animate-bounce" style="animation-duration: 3s;">
                        <span class="text-2xl">🦒</span>
                    </div>
                    
                    <!-- Giraffe Hooves at the bottom -->
                    <div class="absolute -bottom-10 left-1/2 -translate-x-1/2 w-12 h-8 bg-amber-600 rounded-b-xl border-4 border-white shadow-md flex items-center justify-center z-10">
                        <div class="w-full h-full bg-amber-800 rounded-b-lg"></div>
                    </div>
                </div>

                @if(!empty($content['schedule']['items']))
                    @php
                        $colors = ['brand-sky', 'brand-green', 'brand-orange', 'brand-yellow'];
                        // Animal companions for each time slot
                        $animals = [
                            ['emoji' => '🦁', 'name' => 'Leo the Lion', 'saying' => 'Welcome!'],
                            ['emoji' => '🐰', 'name' => 'Bella Bunny', 'saying' => 'Let\'s Learn!'],
                            ['emoji' => '🦒', 'name' => 'Gigi Giraffe', 'saying' => 'Yum Time!'],
                            ['emoji' => '🐸', 'name' => 'Flippy Frog', 'saying' => 'Create!'],
                            ['emoji' => '🐼', 'name' => 'Pip Panda', 'saying' => 'Bye Bye!']
                        ];
                    @endphp
                    <div class="space-y-16">
                        @foreach($content['schedule']['items'] as $index => $item)
                            @php
                                $color = $colors[$index % count($colors)];
                                $isLeft = $index % 2 === 0;
                                $animal = $animals[$index % count($animals)];
                            @endphp
                            <!-- Timeline Item -->
                            <div class="relative flex flex-col md:flex-row items-start md:justify-between group">
                                <!-- Height Indicator Node -->
                                <div class="absolute left-8 md:left-1/2 -translate-x-1/2 w-8 h-8 rounded-full border-4 border-white bg-brand-orange shadow-md z-10 group-hover:scale-125 transition-transform duration-300 flex items-center justify-center">
                                    <div class="w-2.5 h-2.5 rounded-full bg-white"></div>
                                </div>

                                <!-- Left Side -->
                                <div class="w-full md:w-[42%] pl-16 md:pl-0 md:text-right @if(!$isLeft) md:opacity-0 md:pointer-events-none hidden md:block @endif">
                                    @if($isLeft)
                                        <!-- Main Card -->
                                        <div class="bg-white p-6 rounded-[2rem] shadow-md border-2 border-brand-cream-dark/30 hover:shadow-lg transition-all duration-300 inline-block text-left w-full relative">
                                            <span @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="learning-approach" data-section="schedule" data-field="items.{{ $index }}.time" @endif class="inline-block px-3 py-1 rounded-full text-xs font-extrabold bg-{{ $color }}/15 text-{{ $color }}-dark mb-3">
                                                {{ $item['time'] }}
                                            </span>
                                            <h3 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="learning-approach" data-section="schedule" data-field="items.{{ $index }}.activity" @endif class="text-lg font-bold text-gray-900 font-playful mb-2">{{ $item['activity'] }}</h3>
                                            <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="learning-approach" data-section="schedule" data-field="items.{{ $index }}.details" @endif class="text-sm text-gray-600 leading-relaxed">{{ $item['details'] }}</p>
                                        </div>
                                    @else
                                        <!-- Animal Companion Card (shows on the opposite side to balance the layout) -->
                                        <div class="hidden md:flex items-center justify-start space-x-4 bg-amber-50/40 p-4 rounded-2xl border border-amber-200/30">
                                            <span class="text-4xl animate-bounce" style="animation-delay: {{ $index * 0.2 }}s;">{{ $animal['emoji'] }}</span>
                                            <div class="text-left">
                                                <h4 class="font-bold text-gray-800 text-xs font-playful">{{ $animal['name'] }}</h4>
                                                <p class="text-[10px] text-amber-600 font-bold uppercase tracking-wider">{{ $animal['saying'] }}</p>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <!-- Right Side -->
                                <div class="w-full md:w-[42%] pl-16 md:pl-0 @if($isLeft) md:opacity-0 md:pointer-events-none hidden md:block @endif">
                                    @if(!$isLeft)
                                        <!-- Main Card -->
                                        <div class="bg-white p-6 rounded-[2rem] shadow-md border-2 border-brand-cream-dark/30 hover:shadow-lg transition-all duration-300 inline-block text-left w-full">
                                            <span @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="learning-approach" data-section="schedule" data-field="items.{{ $index }}.time" @endif class="inline-block px-3 py-1 rounded-full text-xs font-extrabold bg-{{ $color }}/15 text-{{ $color }}-dark mb-3">
                                                {{ $item['time'] }}
                                            </span>
                                            <h3 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="learning-approach" data-section="schedule" data-field="items.{{ $index }}.activity" @endif class="text-lg font-bold text-gray-900 font-playful mb-2">{{ $item['activity'] }}</h3>
                                            <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="learning-approach" data-section="schedule" data-field="items.{{ $index }}.details" @endif class="text-sm text-gray-600 leading-relaxed">{{ $item['details'] }}</p>
                                        </div>
                                    @else
                                        <!-- Animal Companion Card -->
                                        <div class="hidden md:flex items-center justify-end space-x-4 bg-amber-50/40 p-4 rounded-2xl border border-amber-200/30">
                                            <div class="text-right">
                                                <h4 class="font-bold text-gray-800 text-xs font-playful">{{ $animal['name'] }}</h4>
                                                <p class="text-[10px] text-amber-600 font-bold uppercase tracking-wider">{{ $animal['saying'] }}</p>
                                            </div>
                                            <span class="text-4xl animate-bounce" style="animation-delay: {{ $index * 0.2 }}s;">{{ $animal['emoji'] }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
