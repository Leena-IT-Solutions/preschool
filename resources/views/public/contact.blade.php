@extends('public.layouts.app')

@section('title', 'Contact Us')

@section('meta_description', $content['seo']['meta_description'] ?? 'Contact Graceheart Preschool. Get campus location, map directions, email address, phone numbers, and office timing hours.')
@section('meta_keywords', $content['seo']['meta_keywords'] ?? 'contact school, campus location, google map, phone number, email address, school timings')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-[#fed7aa] pt-20 pb-20 overflow-hidden">
        <!-- Playful Storybook Vector Shapes -->
        <!-- Floating Cloud 1 -->
        <div class="absolute top-10 left-10 w-24 h-14 text-white/80 hidden md:block animate-bounce duration-1000" style="animation-duration: 6s;">
            <svg viewBox="0 0 100 60" fill="currentColor">
                <path d="M 20 40 a 20 20 0 0 1 20 -20 a 25 25 0 0 1 45 5 a 15 15 0 0 1 5 15 a 10 10 0 0 1 -10 10 l -60 0 a 10 10 0 0 1 -10 -10 z" />
            </svg>
        </div>
        <!-- Floating Cloud 2 -->
        <div class="absolute bottom-10 right-1/3 w-28 h-16 text-white/70 hidden lg:block animate-bounce duration-700" style="animation-duration: 5s;">
            <svg viewBox="0 0 100 60" fill="currentColor">
                <path d="M 20 40 a 20 20 0 0 1 20 -20 a 25 25 0 0 1 45 5 a 15 15 0 0 1 5 15 a 10 10 0 0 1 -10 10 l -60 0 a 10 10 0 0 1 -10 -10 z" />
            </svg>
        </div>
        <!-- Colorful Sparkles / Stars -->
        <div class="absolute top-1/2 left-1/3 w-5 h-5 text-brand-sky/60 animate-spin" style="animation-duration: 8s;">
            <i data-lucide="sparkles" class="w-full h-full"></i>
        </div>
        <div class="absolute top-1/4 right-1/4 w-6 h-6 text-brand-green/60 animate-pulse">
            <i data-lucide="star" class="w-full h-full"></i>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8 space-y-4 text-center lg:text-left">
                    <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-brand-orange/20 text-brand-orange-dark border border-brand-orange/25 uppercase tracking-wider">
                        👋 Say Hello
                    </span>
                    <h1 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="contact" data-section="hero" data-field="title" @endif class="text-4xl sm:text-5xl font-extrabold text-gray-900 leading-tight">
                        {{ $content['hero']['title'] ?? 'Get in Touch' }}
                    </h1>
                    <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="contact" data-section="hero" data-field="subtitle" @endif class="text-lg text-gray-700 max-w-2xl mx-auto lg:mx-0 leading-relaxed font-medium">
                        {{ $content['hero']['subtitle'] ?? 'We would love to welcome you and your child to our campus. Reach out to us today!' }}
                    </p>
                </div>
                <div class="lg:col-span-4 hidden lg:flex justify-center">
                    <!-- Cute Mailbox Illustration (3D Shadow Card) -->
                    <div class="w-44 h-44 bg-white border-2 border-brand-orange/40 rounded-[2.5rem] shadow-[8px_8px_0px_#fb923c] flex items-center justify-center -rotate-3 hover:rotate-0 hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all duration-200 cursor-pointer">
                        <i data-lucide="mailbox" class="w-20 h-20 text-brand-orange"></i>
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

    <!-- Main Content: Contact Cards & Form -->
    <section class="py-16 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 max-w-6xl mx-auto items-stretch">
                
                <!-- Left: Deconstructed Contact Cards -->
                <div class="lg:col-span-5 space-y-6 flex flex-col justify-between">
                    <div class="space-y-6">
                        <h2 class="text-2xl font-extrabold text-gray-900 font-playful mb-2">Campus Info</h2>
                        
                        <!-- Card 1: Call Us (Sky Blue Theme) -->
                        <div class="p-6 bg-white border-2 border-brand-sky/20 rounded-[2rem] hover:border-brand-sky hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex items-center space-x-5 group">
                            <div class="w-14 h-14 rounded-2xl bg-brand-sky/10 text-brand-sky-dark flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform duration-300">
                                <i data-lucide="phone" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-sm font-playful">Call Us</h4>
                                <p class="text-base text-gray-700 font-semibold mt-0.5">{{ $siteSettings->contact_phone }}</p>
                                <p class="text-xs text-gray-400">Mon-Fri, 9am - 3pm</p>
                            </div>
                        </div>

                        <!-- Card 2: Email Us (Green Theme) -->
                        <div class="p-6 bg-white border-2 border-brand-green/20 rounded-[2rem] hover:border-brand-green hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex items-center space-x-5 group">
                            <div class="w-14 h-14 rounded-2xl bg-brand-green/10 text-brand-green-dark flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform duration-300">
                                <i data-lucide="mail" class="w-6 h-6"></i>
                            </div>
                            <div class="overflow-hidden">
                                <h4 class="font-bold text-gray-900 text-sm font-playful">Email Us</h4>
                                <p class="text-base text-gray-700 font-semibold mt-0.5 truncate break-all">{{ $siteSettings->contact_email }}</p>
                                <p class="text-xs text-gray-400">We reply within 24 hours</p>
                            </div>
                        </div>

                        <!-- Card 3: Our Location (Orange Theme) -->
                        <div class="p-6 bg-white border-2 border-brand-orange/20 rounded-[2rem] hover:border-brand-orange hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex items-center space-x-5 group">
                            <div class="w-14 h-14 rounded-2xl bg-brand-orange/10 text-brand-orange-dark flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform duration-300">
                                <i data-lucide="map-pin" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-sm font-playful">Our Campus</h4>
                                @if(!empty($siteSettings->google_map_url))
                                    <a href="{{ $siteSettings->google_map_url }}" target="_blank" class="text-sm text-gray-700 font-semibold mt-0.5 leading-relaxed hover:text-brand-orange transition-colors flex items-start">
                                        <span>{{ $siteSettings->address }}</span>
                                        <i data-lucide="external-link" class="w-3.5 h-3.5 ml-1.5 mt-0.5 text-brand-orange shrink-0"></i>
                                    </a>
                                @else
                                    <p class="text-sm text-gray-700 font-semibold mt-0.5 leading-relaxed">{{ $siteSettings->address }}</p>
                                @endif
                            </div>
                        </div>

                        <!-- Card 4: Hours (Yellow Theme) -->
                        <div class="p-6 bg-white border-2 border-brand-yellow/20 rounded-[2rem] hover:border-brand-yellow hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex items-center space-x-5 group">
                            <div class="w-14 h-14 rounded-2xl bg-brand-yellow/10 text-brand-yellow-dark flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform duration-300">
                                <i data-lucide="clock" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-sm font-playful">Timings</h4>
                                @if(!empty($siteSettings->office_hours))
                                    <div class="text-sm text-gray-700 font-semibold mt-0.5 leading-relaxed font-sans whitespace-pre-line">{!! e($siteSettings->office_hours) !!}</div>
                                @else
                                    <p class="text-sm text-gray-700 font-semibold mt-0.5 font-sans">Mon - Fri: 8:30 AM - 3:30 PM</p>
                                    <p class="text-xs text-gray-400 font-sans">Saturday: 9:00 AM - 1:00 PM</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Playful Contact Form -->
                <div class="lg:col-span-7 bg-brand-cream-light/30 border-2 border-brand-cream-dark/40 p-8 md:p-10 rounded-[3rem] shadow-sm flex flex-col justify-center relative">
                    <div class="absolute -top-6 -right-6 w-12 h-12 bg-brand-yellow text-white rounded-2xl flex items-center justify-center shadow-md rotate-12">
                        <i data-lucide="sparkles" class="w-6 h-6"></i>
                    </div>

                    <div class="space-y-2 mb-8">
                        <h2 class="text-3xl font-extrabold text-gray-900 font-playful flex items-center space-x-2">
                            <span>Send a Magic Message</span>
                            <i data-lucide="send" class="w-6 h-6 text-brand-sky shrink-0"></i>
                        </h2>
                        <p class="text-sm text-gray-500">Fill in the fields below and we'll get right back to you!</p>
                    </div>

                    <!-- Success Alert -->
                    @if(session('success'))
                        <div class="mb-8 p-6 bg-brand-green/10 border-2 border-brand-green/25 rounded-3xl flex items-start space-x-3 text-brand-green-dark animate-bounce">
                            <i data-lucide="check-circle-2" class="w-6 h-6 shrink-0 mt-0.5"></i>
                            <div>
                                <h4 class="font-bold text-lg">Message Sent!</h4>
                                <p class="text-sm leading-relaxed mt-0.5">{{ session('success') }}</p>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-5">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <!-- Name -->
                            <div class="space-y-1.5">
                                <label for="name" class="block text-sm font-bold text-gray-700 font-playful">Your Name <span class="text-brand-orange">*</span></label>
                                <input type="text" name="name" id="name" required value="{{ old('name') }}"
                                       class="w-full px-5 py-3.5 rounded-2xl border-2 border-brand-cream-dark/40 focus:border-brand-sky focus:ring-0 outline-none transition-all duration-300 text-sm placeholder-gray-400">
                                @error('name') <p class="text-xs text-brand-orange font-semibold mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Email -->
                            <div class="space-y-1.5">
                                <label for="email" class="block text-sm font-bold text-gray-700 font-playful">Email Address <span class="text-brand-orange">*</span></label>
                                <input type="email" name="email" id="email" required value="{{ old('email') }}"
                                       class="w-full px-5 py-3.5 rounded-2xl border-2 border-brand-cream-dark/40 focus:border-brand-sky focus:ring-0 outline-none transition-all duration-300 text-sm placeholder-gray-400">
                                @error('email') <p class="text-xs text-brand-orange font-semibold mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Phone -->
                            <div class="space-y-1.5">
                                <label for="phone" class="block text-sm font-bold text-gray-700 font-playful">Phone Number</label>
                                <input type="tel" name="phone" id="phone" value="{{ old('phone') }}"
                                       class="w-full px-5 py-3.5 rounded-2xl border-2 border-brand-cream-dark/40 focus:border-brand-sky focus:ring-0 outline-none transition-all duration-300 text-sm placeholder-gray-400">
                                @error('phone') <p class="text-xs text-brand-orange font-semibold mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Subject -->
                            <div class="space-y-1.5">
                                <label for="subject" class="block text-sm font-bold text-gray-700 font-playful">Subject</label>
                                <input type="text" name="subject" id="subject" value="{{ old('subject') }}"
                                       class="w-full px-5 py-3.5 rounded-2xl border-2 border-brand-cream-dark/40 focus:border-brand-sky focus:ring-0 outline-none transition-all duration-300 text-sm placeholder-gray-400">
                                @error('subject') <p class="text-xs text-brand-orange font-semibold mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <!-- Message -->
                        <div class="space-y-1.5">
                            <label for="message" class="block text-sm font-bold text-gray-700 font-playful">Your Message <span class="text-brand-orange">*</span></label>
                            <textarea name="message" id="message" rows="5" required
                                      class="w-full px-5 py-3.5 rounded-2xl border-2 border-brand-cream-dark/40 focus:border-brand-sky focus:ring-0 outline-none transition-all duration-300 text-sm placeholder-gray-400 resize-none">{{ old('message') }}</textarea>
                            @error('message') <p class="text-xs text-brand-orange font-semibold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-2">
                            <button type="submit" class="w-full px-6 py-4 bg-brand-orange hover:bg-brand-orange-dark text-white font-bold rounded-2xl shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center space-x-2">
                                <span>Send Message</span>
                                <i data-lucide="send" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </section>

    <!-- Map Wave Divider -->
    <div class="bg-brand-cream-light overflow-hidden -mb-1">
        <svg viewBox="0 0 1440 120" fill="none" class="w-full h-12 text-white" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0,32L60,42.7C120,53,240,75,360,74.7C480,75,600,53,720,42.7C840,32,960,32,1080,42.7C1200,53,1320,75,1380,85.3L1440,96L1440,0L1380,0C1320,0,1200,0,1080,0C960,0,840,0,720,0C600,0,480,0,360,0C240,0,120,0,60,0L0,0Z" fill="currentColor"/>
        </svg>
    </div>

    <!-- Map Section -->
    <section class="py-16 bg-brand-cream-light relative">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-10 space-y-3">
                <h2 class="text-3xl font-extrabold text-gray-900 font-playful">Find Our Campus</h2>
                <p class="text-sm text-gray-500">Visit us to experience our nurturing environment firsthand.</p>
                <div class="w-24 h-2 bg-brand-sky rounded-full mx-auto"></div>
            </div>
            <!-- Framed Map -->
            <div class="rounded-[3rem] overflow-hidden border-8 border-white shadow-xl h-[400px] relative bg-gray-100 max-w-5xl mx-auto">
                <iframe src="{{ !empty($siteSettings->google_map_url) ? $siteSettings->google_map_url : 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3887.9734199923835!2d77.59247731536484!3d12.971598718361099!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bae1670c0c7b01d%3A0x63db61a7a03fb40e!2sBengaluru%2C%20Karnataka!5e0!3m2!1sen!2sin!4v1624869500000!5m2!1sen!2sin' }}" 
                        class="absolute inset-0 w-full h-full border-0" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </section>
@endsection
