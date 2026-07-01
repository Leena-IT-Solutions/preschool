@extends('public.layouts.app')

@section('title', 'About Us')

@section('meta_description', $content['seo']['meta_description'] ?? 'Learn about Graceheart Preschool\'s mission, values, history, and meet our team of dedicated early childhood educators.')
@section('meta_keywords', $content['seo']['meta_keywords'] ?? 'about graceheart, preschool philosophy, early educators, daycare teaching team, school values')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-[#dcfce7] pt-20 pb-20 overflow-hidden">
        <!-- Playful Storybook Vector Shapes -->
        <!-- Floating Cloud 1 -->
        <div class="absolute top-10 left-10 w-24 h-14 text-white/80 hidden md:block animate-bounce duration-1000" style="animation-duration: 5s;">
            <svg viewBox="0 0 100 60" fill="currentColor">
                <path d="M 20 40 a 20 20 0 0 1 20 -20 a 25 25 0 0 1 45 5 a 15 15 0 0 1 5 15 a 10 10 0 0 1 -10 10 l -60 0 a 10 10 0 0 1 -10 -10 z" />
            </svg>
        </div>
        <!-- Floating Cloud 2 -->
        <div class="absolute bottom-10 right-12 w-28 h-16 text-white/70 hidden lg:block animate-bounce duration-700" style="animation-duration: 7s;">
            <svg viewBox="0 0 100 60" fill="currentColor">
                <path d="M 20 40 a 20 20 0 0 1 20 -20 a 25 25 0 0 1 45 5 a 15 15 0 0 1 5 15 a 10 10 0 0 1 -10 10 l -60 0 a 10 10 0 0 1 -10 -10 z" />
            </svg>
        </div>
        <!-- Colorful Sparkles / Stars -->
        <div class="absolute top-1/4 right-1/4 w-6 h-6 text-brand-orange/60 animate-spin" style="animation-duration: 8s;">
            <i data-lucide="sparkles" class="w-full h-full"></i>
        </div>
        <div class="absolute top-1/2 left-1/3 w-5 h-5 text-brand-sky/60 animate-pulse">
            <i data-lucide="star" class="w-full h-full"></i>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4 relative z-10">
            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-brand-green/20 text-brand-green-dark border border-brand-green/25 uppercase tracking-wider">
                🌱 Growing Together
            </span>
            <h1 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="about" data-section="hero" data-field="title" @endif class="text-4xl sm:text-5xl font-extrabold text-gray-900 leading-tight">
                {{ $content['hero']['title'] ?? 'Our Story & Vision' }}
            </h1>
            <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="about" data-section="hero" data-field="subtitle" @endif class="text-lg sm:text-xl text-gray-700 max-w-3xl mx-auto leading-relaxed font-medium">
                {{ $content['hero']['subtitle'] ?? 'Nurturing the future leaders, creators, and thinkers since 2018.' }}
            </p>
        </div>
    </section>

    <!-- Hero Wave Divider -->
    <div class="relative z-10 -mt-12 overflow-hidden">
        <svg viewBox="0 0 1440 120" fill="none" class="w-full h-12 text-white" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0,32L60,42.7C120,53,240,75,360,74.7C480,75,600,53,720,42.7C840,32,960,32,1080,42.7C1200,53,1320,75,1380,85.3L1440,96L1440,120L1380,120C1320,120,1200,120,1080,120C960,120,840,120,720,120C600,120,480,120,360,120C240,120,120,120,60,120L0,120Z" fill="currentColor"/>
        </svg>
    </div>

    <!-- Mission & Vision -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
                <!-- Mission (Sky Blue 3D Shadow Card) -->
                <div class="bg-white p-10 rounded-[2.5rem] border-2 border-brand-sky/40 shadow-[8px_8px_0px_#38bdf8] hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all duration-200 space-y-4 relative overflow-hidden group cursor-pointer">
                    <div class="w-14 h-14 rounded-2xl bg-brand-sky/15 text-brand-sky-dark flex items-center justify-center group-hover:scale-110 transition-transform duration-200">
                        <i data-lucide="target" class="w-7 h-7"></i>
                    </div>
                    <h2 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="about" data-section="mission_vision" data-field="mission_title" @endif class="text-2xl font-bold text-gray-900 font-playful">
                        {{ $content['mission_vision']['mission_title'] ?? 'Our Mission' }}
                    </h2>
                    <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="about" data-section="mission_vision" data-field="mission_text" @endif class="text-gray-600 leading-relaxed text-sm">
                        {{ $content['mission_vision']['mission_text'] ?? 'To provide a safe, happy, and stimulating environment where children can grow, learn, and play, building a strong foundation for lifelong learning.' }}
                    </p>
                </div>
 
                <!-- Vision (Orange 3D Shadow Card) -->
                <div class="bg-white p-10 rounded-[2.5rem] border-2 border-brand-orange/40 shadow-[8px_8px_0px_#fb923c] hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all duration-200 space-y-4 relative overflow-hidden group cursor-pointer">
                    <div class="w-14 h-14 rounded-2xl bg-brand-orange/15 text-brand-orange-dark flex items-center justify-center group-hover:scale-110 transition-transform duration-200">
                        <i data-lucide="eye" class="w-7 h-7"></i>
                    </div>
                    <h2 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="about" data-section="mission_vision" data-field="vision_title" @endif class="text-2xl font-bold text-gray-900 font-playful">
                        {{ $content['mission_vision']['vision_title'] ?? 'Our Vision' }}
                    </h2>
                    <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="about" data-section="mission_vision" data-field="vision_text" @endif class="text-gray-600 leading-relaxed text-sm">
                        {{ $content['mission_vision']['vision_text'] ?? 'To be a leading preschool that inspires curiosity, creativity, and compassion in every child, preparing them to thrive in a diverse and changing world.' }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Director's Message -->
    <section class="py-20 bg-brand-cream bg-[radial-gradient(#e2d9c2_1px,transparent_1px)] [background-size:20px_20px] relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-5xl mx-auto bg-white p-8 md:p-12 rounded-[3rem] border-2 border-brand-yellow/45 shadow-[10px_10px_0px_#facc15] grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <!-- Director Polaroid Photo -->
                <div class="lg:col-span-4 flex justify-center">
                    <div class="relative w-full max-w-[220px] aspect-square rounded-[2rem] bg-brand-yellow-light border-4 border-white shadow-xl -rotate-3 hover:rotate-0 transition-transform duration-300 flex flex-col items-center justify-center p-4">
                        <div @if(auth()->check() && auth()->user()->role === 'admin') data-inline-image="true" data-page="about" data-section="director" data-field="image_path" @endif class="w-full h-[80%] rounded-xl bg-brand-yellow/20 flex items-center justify-center overflow-hidden">
                            @if(!empty($content['director']['image_path']))
                                <img src="{{ asset('storage/' . $content['director']['image_path']) }}" alt="{{ $content['director']['name'] ?? 'Director' }}" class="w-full h-full object-cover">
                            @else
                                <i data-lucide="user-round" class="w-20 h-20 text-brand-yellow-dark"></i>
                            @endif
                        </div>
                        <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="about" data-section="director" data-field="name" @endif class="text-[10px] text-gray-500 font-bold tracking-wider mt-2 uppercase font-playful">{{ $content['director']['name'] ?? 'Director Sarah' }}</p>
                    </div>
                </div>
                <!-- Director Text -->
                <div class="lg:col-span-8 space-y-6 relative">
                    <div class="absolute -top-6 -left-4 text-brand-yellow opacity-30 text-7xl font-serif">“</div>
                    <div class="space-y-1 relative z-10">
                        <h2 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="about" data-section="director" data-field="title" @endif class="text-3xl font-extrabold text-gray-900">
                            {{ $content['director']['title'] ?? 'A Message From Our Director' }}
                        </h2>
                        <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="about" data-section="director" data-field="name" @endif class="text-brand-orange font-bold text-lg font-playful">
                            {{ $content['director']['name'] ?? 'Mrs. Sarah Jenkins' }}
                        </p>
                    </div>
                    <p class="text-gray-600 leading-relaxed text-sm md:text-base italic relative z-10">
                        " <span @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="about" data-section="director" data-field="text" @endif>{{ $content['director']['text'] ?? 'Welcome to Graceheart! As educators, we know that the early years are critical for brain development and social growth. Our goal is to make these years as joyful and enriching as possible. We partner with parents to ensure each child receives the care and guidance they need to blossom. We invite you to join our warm community and experience the joy of learning together.' }}</span> "
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-3">
                <h2 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="about" data-section="team" data-field="title" @endif class="text-3xl sm:text-4xl font-extrabold text-gray-900">
                    {{ $content['team']['title'] ?? 'Meet Our Caring Educators' }}
                </h2>
                <div class="w-24 h-2.5 bg-brand-green rounded-full mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 max-w-5xl mx-auto">
                @if(!empty($content['team']['items']))
                    @php
                        $colors = [
                            'sky' => ['bg' => 'bg-[#bae6fd]', 'border' => 'border-brand-sky/40', 'btn' => 'bg-brand-sky-dark/15 text-brand-sky-dark', 'iconBg' => 'bg-brand-sky/15', 'text' => 'text-brand-sky-dark'],
                            'green' => ['bg' => 'bg-[#bbf7d0]', 'border' => 'border-brand-green/40', 'btn' => 'bg-brand-green-dark/15 text-brand-green-dark', 'iconBg' => 'bg-brand-green/15', 'text' => 'text-brand-green-dark'],
                            'orange' => ['bg' => 'bg-[#fed7aa]', 'border' => 'border-brand-orange/40', 'btn' => 'bg-brand-orange-dark/15 text-brand-orange-dark', 'iconBg' => 'bg-brand-orange/15', 'text' => 'text-brand-orange-dark']
                        ];
                    @endphp
                    @foreach($content['team']['items'] as $index => $member)
                        @php
                            $c = $colors[$member['color'] ?? 'sky'];
                        @endphp
                        <div class="rounded-3xl border-2 {{ $c['border'] }} {{ $c['bg'] }} p-6 text-center flex flex-col items-center hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group cursor-pointer">
                            <!-- Avatar -->
                            <div @if(auth()->check() && auth()->user()->role === 'admin') data-inline-image="true" data-page="about" data-section="team" data-field="items.{{ $index }}.image_path" @endif class="w-24 h-24 rounded-full bg-white flex items-center justify-center mb-6 border-4 border-white shadow-md group-hover:scale-105 transition-transform duration-300 text-gray-700 overflow-hidden">
                                @if(!empty($member['image_path']))
                                    <img src="{{ asset('storage/' . $member['image_path']) }}" alt="{{ $member['name'] }}" class="w-full h-full object-cover">
                                @else
                                    <i data-lucide="user-round" class="w-12 h-12"></i>
                                @endif
                            </div>
                            <h3 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="about" data-section="team" data-field="items.{{ $index }}.name" @endif class="text-xl font-bold text-gray-900 font-playful mb-1">{{ $member['name'] }}</h3>
                            <span @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="about" data-section="team" data-field="items.{{ $index }}.role" @endif class="inline-block px-4 py-1 rounded-full text-xs font-extrabold {{ $c['btn'] }} mb-4">
                                {{ $member['role'] }}
                            </span>
                            <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="about" data-section="team" data-field="items.{{ $index }}.bio" @endif class="text-sm text-gray-800 leading-relaxed font-medium">
                                {{ $member['bio'] }}
                            </p>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>
@endsection
