@extends('public.layouts.app')

@section('title', 'Parent Corner')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-[#bbf7d0] pt-20 pb-20 overflow-hidden">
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
        <!-- Floating Heart Companion -->
        <div class="absolute top-1/4 left-1/4 w-10 h-10 text-brand-green-dark/30 rotate-12 hidden sm:block animate-pulse">
            <i data-lucide="heart" class="w-full h-full"></i>
        </div>
        <!-- Colorful Sparkles / Stars -->
        <div class="absolute top-1/2 right-1/3 w-5 h-5 text-brand-orange/60 animate-spin" style="animation-duration: 8s;">
            <i data-lucide="sparkles" class="w-full h-full"></i>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4 relative z-10">
            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-brand-green/20 text-brand-green-dark border border-brand-green/25 uppercase tracking-wider">
                🤝 Partnering with Parents
            </span>
            <h1 class="text-4xl sm:text-5xl font-extrabold text-gray-900 leading-tight">
                {{ $content['hero']['title'] ?? 'Parent Resource Corner' }}
            </h1>
            <p class="text-lg sm:text-xl text-gray-700 max-w-3xl mx-auto leading-relaxed font-medium">
                {{ $content['hero']['subtitle'] ?? 'Everything you need to stay connected and support your child\'s learning journey.' }}
            </p>
        </div>
    </section>

    <!-- Hero Wave Divider -->
    <div class="relative z-10 -mt-12 overflow-hidden">
        <svg viewBox="0 0 1440 120" fill="none" class="w-full h-12 text-white" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0,32L60,42.7C120,53,240,75,360,74.7C480,75,600,53,720,42.7C840,32,960,32,1080,42.7C1200,53,1320,75,1380,85.3L1440,96L1440,120L1380,120C1320,120,1200,120,1080,120C960,120,840,120,720,120C600,120,480,120,360,120C240,120,120,120,60,120L0,120Z" fill="currentColor"/>
        </svg>
    </div>

    <!-- Parent Portal Preview (Future Scope) -->
    <section class="py-8 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl mx-auto bg-gradient-to-r from-brand-sky-light/40 to-brand-green-light/40 p-8 rounded-[2.5rem] border-2 border-brand-sky/15 shadow-sm flex flex-col md:flex-row items-center justify-between gap-6 relative overflow-hidden">
                <div class="space-y-2 text-center md:text-left">
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-extrabold bg-brand-sky text-white uppercase tracking-wider">Coming Soon</span>
                    <h3 class="text-2xl font-bold text-gray-900 font-playful">Interactive Parent Portal</h3>
                    <p class="text-sm text-gray-600 max-w-lg leading-relaxed">
                        We are currently developing a secure parent portal! Soon you will be able to log in to view your child's daily progress, digital diaries, attendance, fee invoices, and message teachers directly.
                    </p>
                </div>
                <div class="shrink-0">
                    <button class="px-6 py-3.5 bg-white text-gray-400 font-bold rounded-2xl border border-gray-200 cursor-not-allowed flex items-center space-x-2">
                        <i data-lucide="lock" class="w-4 h-4"></i>
                        <span>Parent Login</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQs & Resources -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 max-w-5xl mx-auto items-start">
                <!-- FAQs Accordion -->
                <div class="lg:col-span-7 space-y-6">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mb-6">
                        {{ $content['faqs']['title'] ?? 'Frequently Asked Questions' }}
                    </h2>

                    @if(!empty($content['faqs']['items']))
                        <div class="space-y-4">
                            @foreach($content['faqs']['items'] as $index => $faq)
                                <details class="group bg-white border border-brand-cream-dark/30 rounded-2xl p-5 [&_summary::-webkit-details-marker]:hidden transition-all duration-300">
                                    <summary class="flex justify-between items-center font-bold font-playful text-base md:text-lg text-gray-900 cursor-pointer list-none select-none">
                                        <span>{{ $faq['q'] }}</span>
                                        <span class="transition-transform duration-300 group-open:rotate-180 shrink-0 ml-4">
                                            <i data-lucide="chevron-down" class="w-5 h-5 text-brand-sky-dark"></i>
                                        </span>
                                    </summary>
                                    <p class="mt-4 text-sm text-gray-600 leading-relaxed border-t border-gray-100 pt-4">
                                        {{ $faq['a'] }}
                                    </p>
                                </details>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Resources Links -->
                <div class="lg:col-span-5 bg-brand-cream-light/40 p-8 rounded-[2.5rem] border-2 border-brand-cream-dark/30 shadow-sm space-y-6">
                    <h2 class="text-2xl font-bold text-gray-900 font-playful">
                        {{ $content['resources']['title'] ?? 'Quick Resources' }}
                    </h2>
                    
                    @if(!empty($content['resources']['links']))
                        <div class="space-y-4">
                            @foreach($content['resources']['links'] as $link)
                                <div class="p-5 bg-white rounded-2xl border border-brand-cream-dark/20 hover:border-brand-green transition-colors duration-300 flex items-start gap-4 group">
                                    @if(!empty($link['file_path']))
                                        <a href="{{ asset('storage/' . $link['file_path']) }}" target="_blank" 
                                           class="w-10 h-10 shrink-0 rounded-xl bg-brand-green/10 text-brand-green flex items-center justify-center group-hover:scale-105 transition-transform duration-300">
                                            <i data-lucide="download" class="w-5 h-5"></i>
                                        </a>
                                    @else
                                        <div class="w-10 h-10 shrink-0 rounded-xl bg-gray-100 text-gray-400 flex items-center justify-center">
                                            <i data-lucide="file-x" class="w-5 h-5"></i>
                                        </div>
                                    @endif
                                    <div class="space-y-1">
                                        @if(!empty($link['file_path']))
                                            <a href="{{ asset('storage/' . $link['file_path']) }}" target="_blank" 
                                               class="font-bold text-gray-900 font-playful hover:text-brand-green-dark transition-colors block text-sm md:text-base">
                                                {{ $link['title'] }}
                                            </a>
                                        @else
                                            <span class="font-bold text-gray-400 font-playful block text-sm md:text-base cursor-not-allowed">
                                                {{ $link['title'] }}
                                            </span>
                                        @endif
                                        <p class="text-xs text-gray-500 leading-relaxed">{{ $link['desc'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
