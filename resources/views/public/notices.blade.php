@extends('public.layouts.app')

@section('title', 'Notices')

@section('meta_description', $content['seo']['meta_description'] ?? 'Stay updated with the latest notices, circulars, exam schedules, and holiday announcements from Graceheart Preschool.')
@section('meta_keywords', $content['seo']['meta_keywords'] ?? 'school notices, announcements, circulars, parents bulletin, school schedule, academic calendar')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-[#bbf7d0] pt-20 pb-20 overflow-hidden">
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
                📢 School Board
            </span>
            <h1 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="notices" data-section="hero" data-field="title" @endif class="text-4xl sm:text-5xl font-extrabold text-gray-900 leading-tight">
                {{ $content['hero']['title'] ?? 'Notices' }}
            </h1>
            <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="notices" data-section="hero" data-field="subtitle" @endif class="text-lg sm:text-xl text-gray-700 max-w-3xl mx-auto leading-relaxed font-medium">
                {{ $content['hero']['subtitle'] ?? 'Stay updated with our latest announcements, circulars, and resource documents.' }}
            </p>
        </div>
    </section>

    <!-- Hero Wave Divider -->
    <div class="relative z-10 -mt-12 overflow-hidden">
        <svg viewBox="0 0 1440 120" fill="none" class="w-full h-12 text-white" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0,32L60,42.7C120,53,240,75,360,74.7C480,75,600,53,720,42.7C840,32,960,32,1080,42.7C1200,53,1320,75,1380,85.3L1440,96L1440,120L1380,120C1320,120,1200,120,1080,120C960,120,840,120,720,120C600,120,480,120,360,120C240,120,120,120,60,120L0,120Z" fill="currentColor"/>
        </svg>
    </div>

    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl mx-auto space-y-8">
                <h2 class="text-3xl font-extrabold text-gray-900 font-playful text-center mb-6">
                    Notices, Announcements & Circulars
                </h2>
                
                @php
                    $links = $content['resources']['links'] ?? [];
                    // Keep track of the original database index before sorting
                    foreach ($links as $index => &$link) {
                        $link['_original_index'] = $index;
                    }
                    unset($link);
                    
                    // Sort links by date descending if dates are set
                    usort($links, function($a, $b) {
                        return strcmp($b['date'] ?? '', $a['date'] ?? '');
                    });
                @endphp

                <!-- Filter Tabs -->
                <div class="flex flex-wrap items-center justify-center gap-2 border-b border-gray-100 pb-6">
                    <button onclick="filterNotices('all')" id="tab-all" class="filter-tab px-5 py-2.5 rounded-full text-sm font-bold transition-all duration-300 bg-brand-sky text-white shadow-sm">
                        All
                    </button>
                    <button onclick="filterNotices('Notice')" id="tab-Notice" class="filter-tab px-5 py-2.5 rounded-full text-sm font-bold text-gray-500 hover:bg-gray-100 transition-all duration-300">
                        Notices
                    </button>
                    <button onclick="filterNotices('Announcement')" id="tab-Announcement" class="filter-tab px-5 py-2.5 rounded-full text-sm font-bold text-gray-500 hover:bg-gray-100 transition-all duration-300">
                        Announcements
                    </button>
                    <button onclick="filterNotices('Circular')" id="tab-Circular" class="filter-tab px-5 py-2.5 rounded-full text-sm font-bold text-gray-500 hover:bg-gray-100 transition-all duration-300">
                        Circulars
                    </button>
                </div>

                <!-- Notices List -->
                @if(!empty($links))
                    <div class="space-y-4" id="notices-list">
                        @foreach($links as $link)
                            @php
                                $origIndex = $link['_original_index'];
                                $type = $link['type'] ?? 'Notice';
                                $bgClass = 'bg-brand-sky/10 text-brand-sky-dark border-brand-sky/20';
                                $icon = 'file-text';
                                
                                if ($type === 'Announcement') {
                                    $bgClass = 'bg-brand-orange/10 text-brand-orange-dark border-brand-orange/20';
                                    $icon = 'megaphone';
                                } elseif ($type === 'Circular') {
                                    $bgClass = 'bg-brand-green/10 text-brand-green-dark border-brand-green/20';
                                    $icon = 'scroll';
                                }
                            @endphp
                            
                            <div class="notice-card p-6 bg-white rounded-3xl border-2 border-brand-cream-dark/20 hover:border-brand-green transition-all duration-300 flex flex-col md:flex-row md:items-center justify-between gap-6 shadow-sm hover:shadow-md" data-type="{{ $type }}">
                                <div class="flex items-start space-x-4">
                                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 {{ $bgClass }} border">
                                        <i data-lucide="{{ $icon }}" class="w-6 h-6"></i>
                                    </div>
                                    <div class="space-y-1.5">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="px-3 py-1 rounded-full text-xs font-extrabold uppercase border {{ $bgClass }}">
                                                {{ $type }}
                                            </span>
                                            @if(!empty($link['date']))
                                                <span class="text-xs text-gray-400 font-medium">
                                                    {{ \Carbon\Carbon::parse($link['date'])->format('M d, Y') }}
                                                </span>
                                            @endif
                                        </div>
                                        <h3 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="notices" data-section="resources" data-field="links.{{ $origIndex }}.title" @endif class="text-lg font-bold text-gray-900 font-playful">{{ $link['title'] }}</h3>
                                        <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="notices" data-section="resources" data-field="links.{{ $origIndex }}.desc" @endif class="text-sm text-gray-600 leading-relaxed">{{ $link['desc'] }}</p>
                                    </div>
                                </div>
                                
                                <div @if(auth()->check() && auth()->user()->role === 'admin') data-inline-file="true" data-page="notices" data-section="resources" data-field="links.{{ $origIndex }}.file_path" @endif class="shrink-0 md:self-center relative rounded-2xl overflow-hidden">
                                    @if(!empty($link['file_path']))
                                        <a href="{{ asset('storage/' . $link['file_path']) }}" target="_blank" 
                                           class="px-5 py-3 bg-brand-sky hover:bg-brand-sky-dark text-white font-bold rounded-2xl transition-all duration-300 flex items-center space-x-2 text-sm shadow-sm hover:shadow">
                                            <i data-lucide="download" class="w-4 h-4"></i>
                                            <span>Download / View</span>
                                        </a>
                                    @else
                                        <span class="px-5 py-3 bg-gray-100 text-gray-400 font-bold rounded-2xl flex items-center space-x-2 text-sm cursor-not-allowed">
                                            <i data-lucide="file-x" class="w-4 h-4"></i>
                                            <span>No attachment</span>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-16 bg-brand-cream-light/20 rounded-[2.5rem] border border-dashed border-gray-200">
                        <i data-lucide="bell-off" class="w-12 h-12 text-gray-400 mx-auto mb-4"></i>
                        <p class="text-gray-500 font-medium font-playful text-lg">No announcements or notices published yet.</p>
                    </div>
                @endif
                
                <!-- Filter Empty State (Hidden initially) -->
                <div id="filter-empty-state" class="hidden text-center py-16 bg-brand-cream-light/20 rounded-[2.5rem] border border-dashed border-gray-200">
                    <i data-lucide="search" class="w-12 h-12 text-gray-400 mx-auto mb-4"></i>
                    <p class="text-gray-500 font-medium font-playful text-lg">No records found matching the selected filter.</p>
                </div>
                
            </div>
        </div>
    </section>

    <!-- Filter JS -->
    <script>
        function filterNotices(type) {
            // Update tab styles
            const tabs = document.querySelectorAll('.filter-tab');
            tabs.forEach(tab => {
                tab.classList.remove('bg-brand-sky', 'text-white', 'shadow-sm');
                tab.classList.add('text-gray-500', 'hover:bg-gray-100');
            });
            
            const activeTab = document.getElementById(`tab-${type}`);
            if (activeTab) {
                activeTab.classList.remove('text-gray-500', 'hover:bg-gray-100');
                activeTab.classList.add('bg-brand-sky', 'text-white', 'shadow-sm');
            }
            
            // Filter cards
            const cards = document.querySelectorAll('.notice-card');
            let visibleCount = 0;
            
            cards.forEach(card => {
                const cardType = card.getAttribute('data-type');
                if (type === 'all' || cardType === type) {
                    card.style.display = 'flex';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Handle empty state
            const emptyState = document.getElementById('filter-empty-state');
            if (emptyState) {
                if (visibleCount === 0 && cards.length > 0) {
                    emptyState.classList.remove('hidden');
                } else {
                    emptyState.classList.add('hidden');
                }
            }
        }
    </script>
@endsection
