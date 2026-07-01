<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Welcome') | {{ $siteSettings->school_name }}</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="@yield('meta_description', 'Nurturing curiosity, fostering creativity, and building strong character at Graceheart Preschool. Explore our early learning programs today.')">
    <meta name="keywords" content="@yield('meta_keywords', 'preschool, early learning, child care, kindergarten, play school, kids education, nursery, admission')">
    <link rel="canonical" href="{{ request()->url() }}">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ request()->url() }}">
    <meta property="og:title" content="@yield('title', 'Welcome') | {{ $siteSettings->school_name }}">
    <meta property="og:description" content="@yield('meta_description', 'Nurturing curiosity, fostering creativity, and building strong character at Graceheart Preschool.')">
    <meta property="og:image" content="{{ $siteSettings->logo_path ? asset('storage/' . $siteSettings->logo_path) : asset('assets/logo-share.png') }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ request()->url() }}">
    <meta property="twitter:title" content="@yield('title', 'Welcome') | {{ $siteSettings->school_name }}">
    <meta property="twitter:description" content="@yield('meta_description', 'Nurturing curiosity, fostering creativity, and building strong character at Graceheart Preschool.')">
    <meta property="twitter:image" content="{{ $siteSettings->logo_path ? asset('storage/' . $siteSettings->logo_path) : asset('assets/logo-share.png') }}">

    <!-- Vite CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@0/dist/umd/lucide.js"></script>

    @auth
        @if(auth()->user()->role === 'admin')
            <!-- Admin Inline Editing Styles -->
            <style>
                [data-inline-editable="true"] {
                    position: relative;
                    transition: all 0.2s ease;
                    border-radius: 4px;
                }
                [data-inline-editable="true"]:hover {
                    outline: 2px dashed #fb923c !important; /* Brand orange color */
                    outline-offset: 4px;
                    background-color: rgba(251, 146, 60, 0.05);
                    cursor: text;
                }
                [data-inline-editable="true"]:focus {
                    outline: 2px solid #fb923c !important;
                    outline-offset: 4px;
                    background-color: rgba(251, 146, 60, 0.1);
                }
                /* Toast container */
                #inline-editor-toast-container {
                    position: fixed;
                    top: 24px;
                    right: 24px;
                    z-index: 9999;
                    display: flex;
                    flex-direction: column;
                    gap: 8px;
                    pointer-events: none;
                }
                .inline-editor-toast {
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    background-color: #0f172a;
                    color: #ffffff;
                    padding: 12px 18px;
                    border-radius: 12px;
                    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
                    font-size: 0.875rem;
                    font-weight: 600;
                    opacity: 0;
                    transform: translateY(-20px);
                    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                }
                .inline-editor-toast.show {
                    opacity: 1;
                    transform: translateY(0);
                }
                [data-inline-image="true"] {
                    position: relative;
                    transition: all 0.2s ease;
                }
                [data-inline-image="true"]::after {
                    content: "Change Photo 📷";
                    position: absolute;
                    inset: 0;
                    background: rgba(15, 23, 42, 0.6);
                    backdrop-filter: blur(4px);
                    color: #ffffff;
                    font-size: 0.75rem;
                    font-weight: 800;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    opacity: 0;
                    transition: opacity 0.2s ease;
                    cursor: pointer;
                    border-radius: inherit;
                    z-index: 10;
                }
                [data-inline-image="true"]:hover::after {
                    opacity: 1;
                }
                [data-inline-file="true"] {
                    position: relative;
                    transition: all 0.2s ease;
                }
                [data-inline-file="true"]::after {
                    content: "Upload File 📎";
                    position: absolute;
                    inset: 0;
                    background: rgba(15, 23, 42, 0.7);
                    backdrop-filter: blur(4px);
                    color: #ffffff;
                    font-size: 0.75rem;
                    font-weight: 800;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    opacity: 0;
                    transition: opacity 0.2s ease;
                    cursor: pointer;
                    border-radius: inherit;
                    z-index: 10;
                }
                [data-inline-file="true"]:hover::after {
                    opacity: 1;
                }
            </style>
        @endif
    @endauth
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
                            ['route' => 'notices', 'label' => 'Notices', 'color' => 'hover:bg-brand-green-light hover:text-brand-green-dark'],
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
                        <li><a href="{{ route('notices') }}" class="text-gray-300 hover:text-brand-sky transition-colors">Notices</a></li>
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

    @auth
        @if(auth()->user()->role === 'admin')
            <!-- Floating Toast Container -->
            <div id="inline-editor-toast-container"></div>

            <!-- Admin Inline Editing Scripts -->
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    const editableElements = document.querySelectorAll('[data-inline-editable="true"]');
                    const toastContainer = document.getElementById('inline-editor-toast-container');

                    function showToast(message, type = 'info') {
                        const toast = document.createElement('div');
                        toast.className = 'inline-editor-toast';
                        
                        let iconHtml = '';
                        if (type === 'success') {
                            iconHtml = '<svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>';
                        } else if (type === 'error') {
                            iconHtml = '<svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>';
                        } else {
                            // loading
                            iconHtml = '<svg class="animate-spin w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
                        }

                        toast.innerHTML = iconHtml + '<span>' + message + '</span>';
                        toastContainer.appendChild(toast);
                        
                        // Trigger reflow to apply animations
                        toast.offsetHeight;
                        toast.classList.add('show');

                        if (type !== 'loading') {
                            setTimeout(() => {
                                toast.classList.remove('show');
                                setTimeout(() => toast.remove(), 300);
                            }, 3000);
                        }
                        return toast;
                    }

                    // Prevent click navigation on editable spans/buttons
                    editableElements.forEach(el => {
                        el.addEventListener('click', (e) => {
                            if (el.getAttribute('contenteditable') === 'true') {
                                e.preventDefault();
                                e.stopPropagation();
                            }
                        });

                        // For headers/single-line elements, save and blur on Enter key
                        const isParagraph = el.tagName.toLowerCase() === 'p';
                        el.addEventListener('keydown', (e) => {
                            if (e.key === 'Enter' && !isParagraph && !e.shiftKey) {
                                e.preventDefault();
                                el.blur();
                            }
                        });

                        // Save when focus is lost (blur)
                        el.addEventListener('blur', () => {
                            const originalValue = el.dataset.originalValue || el.innerText.trim();
                            const currentValue = el.innerText.trim();

                            if (originalValue === currentValue) {
                                return; // No change
                            }

                            const page = el.dataset.page;
                            const section = el.dataset.section;
                            const field = el.dataset.field;

                            const loadingToast = showToast('Saving changes...', 'loading');

                            fetch(`/admin/pages/${page}/inline-update`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    section_key: section,
                                    field: field,
                                    value: currentValue
                                })
                            })
                            .then(response => {
                                loadingToast.remove();
                                if (!response.ok) {
                                    throw new Error('Network response was not ok');
                                }
                                return response.json();
                            })
                            .then(data => {
                                if (data.success) {
                                    showToast('Content updated successfully!', 'success');
                                    el.dataset.originalValue = currentValue;
                                } else {
                                    throw new Error(data.message || 'Saving failed');
                                }
                            })
                            .catch(err => {
                                loadingToast.remove();
                                showToast('Error saving: ' + err.message, 'error');
                                // Revert value
                                el.innerText = originalValue;
                            });
                        });

                        // Store original value
                        el.dataset.originalValue = el.innerText.trim();
                    });

                    // Handle dynamic image uploads
                    const imageContainers = document.querySelectorAll('[data-inline-image="true"]');
                    imageContainers.forEach(container => {
                        container.addEventListener('click', (e) => {
                            e.preventDefault();
                            e.stopPropagation();

                            // Create a temporary file input
                            const fileInput = document.createElement('input');
                            fileInput.type = 'file';
                            fileInput.accept = 'image/*';

                            fileInput.addEventListener('change', () => {
                                if (fileInput.files.length === 0) return;

                                const file = fileInput.files[0];
                                const page = container.dataset.page;
                                const section = container.dataset.section;
                                const field = container.dataset.field;

                                const loadingToast = showToast('Uploading image...', 'loading');

                                const formData = new FormData();
                                formData.append('section_key', section);
                                formData.append('field', field);
                                formData.append('file', file);

                                fetch(`/admin/pages/${page}/inline-update`, {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json'
                                    },
                                    body: formData
                                })
                                .then(response => {
                                    loadingToast.remove();
                                    if (!response.ok) {
                                        throw new Error('Image upload failed');
                                    }
                                    return response.json();
                                })
                                .then(data => {
                                    if (data.success && data.url) {
                                        showToast('Image updated successfully!', 'success');
                                        // Update the img inside the container
                                        let img = container.querySelector('img');
                                        if (img) {
                                            img.src = data.url;
                                        } else {
                                            // If there was no image (just placeholder icon), create an image tag
                                            container.innerHTML = `<img src="${data.url}" class="w-full h-full object-cover">`;
                                        }
                                    } else {
                                        throw new Error(data.message || 'Upload failed');
                                    }
                                })
                                .catch(err => {
                                    loadingToast.remove();
                                    showToast('Error uploading: ' + err.message, 'error');
                                });
                            });

                            fileInput.click();
                        });
                    });

                    // Handle dynamic file/document uploads
                    const fileContainers = document.querySelectorAll('[data-inline-file="true"]');
                    fileContainers.forEach(container => {
                        container.addEventListener('click', (e) => {
                            e.preventDefault();
                            e.stopPropagation();

                            // Create a temporary file input
                            const fileInput = document.createElement('input');
                            fileInput.type = 'file';
                            fileInput.accept = '.pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg';

                            fileInput.addEventListener('change', () => {
                                if (fileInput.files.length === 0) return;

                                const file = fileInput.files[0];
                                const page = container.dataset.page;
                                const section = container.dataset.section;
                                const field = container.dataset.field;

                                const loadingToast = showToast('Uploading document...', 'loading');

                                const formData = new FormData();
                                formData.append('section_key', section);
                                formData.append('field', field);
                                formData.append('file', file);

                                fetch(`/admin/pages/${page}/inline-update`, {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json'
                                    },
                                    body: formData
                                })
                                .then(response => {
                                    loadingToast.remove();
                                    if (!response.ok) {
                                        throw new Error('File upload failed');
                                    }
                                    return response.json();
                                })
                                .then(data => {
                                    if (data.success && data.url) {
                                        showToast('Document updated successfully!', 'success');
                                        // Update the inner content to be a download link
                                        container.innerHTML = `
                                            <a href="${data.url}" target="_blank" 
                                               class="px-5 py-3 bg-brand-sky hover:bg-brand-sky-dark text-white font-bold rounded-2xl transition-all duration-300 flex items-center space-x-2 text-sm shadow-sm hover:shadow">
                                                <svg class="w-4.5 h-4.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                                </svg>
                                                <span>Download / View</span>
                                            </a>
                                        `;
                                    } else {
                                        throw new Error(data.message || 'Upload failed');
                                    }
                                })
                                .catch(err => {
                                    loadingToast.remove();
                                    showToast('Error uploading: ' + err.message, 'error');
                                });
                            });

                            fileInput.click();
                        });
                    });
                });
            </script>
        @endif
    @endauth
</body>
</html>
