@extends('public.layouts.app')

@section('title', 'Admissions')

@section('meta_description', $content['seo']['meta_description'] ?? 'Register your child at Graceheart Preschool. View admission criteria, fees structure, enrollment process, and submit inquiries online.')
@section('meta_keywords', $content['seo']['meta_keywords'] ?? 'preschool admission, enrollment, age criteria, application form, school fees, join preschool')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-[#bae6fd] pt-20 pb-20 overflow-hidden">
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
        <!-- Floating Paper Airplane -->
        <div class="absolute top-1/4 right-1/4 w-10 h-10 text-brand-sky-dark/30 -rotate-12 hidden sm:block animate-pulse">
            <i data-lucide="send" class="w-full h-full"></i>
        </div>
        <!-- Colorful Sparkles / Stars -->
        <div class="absolute top-1/2 left-1/3 w-5 h-5 text-brand-orange/60 animate-spin" style="animation-duration: 8s;">
            <i data-lucide="sparkles" class="w-full h-full"></i>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4 relative z-10">
            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-brand-sky/20 text-brand-sky-dark border border-brand-sky/25 uppercase tracking-wider">
                ✨ Admissions Open
            </span>
            <h1 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="admission" data-section="hero" data-field="title" @endif class="text-4xl sm:text-5xl font-extrabold text-gray-900 leading-tight">
                {{ $content['hero']['title'] ?? 'Join the Graceheart Family' }}
            </h1>
            <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="admission" data-section="hero" data-field="subtitle" @endif class="text-lg sm:text-xl text-gray-700 max-w-3xl mx-auto leading-relaxed font-medium">
                {{ $content['hero']['subtitle'] ?? 'Simple steps to secure a bright, joyful future for your child.' }}
            </p>
        </div>
    </section>

    <!-- Hero Wave Divider -->
    <div class="relative z-10 -mt-12 overflow-hidden">
        <svg viewBox="0 0 1440 120" fill="none" class="w-full h-12 text-white" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0,32L60,42.7C120,53,240,75,360,74.7C480,75,600,53,720,42.7C840,32,960,32,1080,42.7C1200,53,1320,75,1380,85.3L1440,96L1440,120L1380,120C1320,120,1200,120,1080,120C960,120,840,120,720,120C600,120,480,120,360,120C240,120,120,120,60,120L0,120Z" fill="currentColor"/>
        </svg>
    </div>

    <!-- Admission Process & Age Criteria -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 max-w-5xl mx-auto items-start">
                <!-- Admission Steps -->
                <div class="lg:col-span-7 space-y-8">
                    <h2 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="admission" data-section="process" data-field="title" @endif class="text-2xl sm:text-3xl font-extrabold text-gray-900 mb-6">
                        {{ $content['process']['title'] ?? 'Our Admission Process' }}
                    </h2>
                    @if(!empty($content['process']['steps']))
                        @php
                            $colors = ['brand-sky', 'brand-green', 'brand-orange'];
                            $bgStyles = [
                                'brand-sky' => 'bg-brand-sky-light/40 border-brand-sky/20',
                                'brand-green' => 'bg-brand-green-light/40 border-brand-green/20',
                                'brand-orange' => 'bg-brand-orange-light/40 border-brand-orange/20'
                            ];
                        @endphp
                        <div class="space-y-6">
                            @foreach($content['process']['steps'] as $index => $step)
                                @php
                                    $color = $colors[$index % count($colors)];
                                    $bgStyle = $bgStyles[$color] ?? 'bg-white border-gray-200';
                                @endphp
                                <div class="flex items-start space-x-4 p-5 border-2 {{ $bgStyle }} rounded-3xl shadow-sm hover:shadow-md transition-all duration-300">
                                    <div class="w-10 h-10 shrink-0 rounded-full bg-{{ $color }} text-white font-bold flex items-center justify-center shadow-md">
                                        {{ $step['step'] }}
                                    </div>
                                    <div>
                                        <h3 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="admission" data-section="process" data-field="steps.{{ $index }}.title" @endif class="text-lg font-bold text-gray-900 font-playful mb-1">{{ $step['title'] }}</h3>
                                        <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="admission" data-section="process" data-field="steps.{{ $index }}.desc" @endif class="text-sm text-gray-600 leading-relaxed">{{ $step['desc'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Age Criteria -->
                <div class="lg:col-span-5 bg-white p-8 rounded-[2.5rem] border-2 border-brand-yellow/40 shadow-[8px_8px_0px_#facc15] hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all duration-200 cursor-pointer space-y-6">
                    <div>
                        <h2 @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="admission" data-section="criteria" data-field="title" @endif class="text-2xl font-bold text-gray-900 font-playful mb-1">
                            {{ $content['criteria']['title'] ?? 'Age Criteria' }}
                        </h2>
                        <p @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="admission" data-section="criteria" data-field="subtitle" @endif class="text-xs text-gray-500 font-medium uppercase tracking-wider">
                            {{ $content['criteria']['subtitle'] ?? 'Calculated as of June 1st of the academic year' }}
                        </p>
                    </div>

                    <div class="overflow-hidden rounded-2xl border border-brand-yellow/25 bg-white">
                        <table class="min-w-full divide-y divide-brand-yellow/20">
                            <thead class="bg-brand-yellow/15">
                                <tr>
                                    <th scope="col" class="px-6 py-3.5 text-left text-xs font-bold text-brand-yellow-dark uppercase tracking-wider font-playful">Program</th>
                                    <th scope="col" class="px-6 py-3.5 text-left text-xs font-bold text-brand-yellow-dark uppercase tracking-wider font-playful">Age Group</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-brand-yellow/10 text-sm text-gray-600">
                                @if(!empty($homeContent['programs']['items']))
                                    @foreach($homeContent['programs']['items'] as $index => $item)
                                        <tr>
                                            <td @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="home" data-section="programs" data-field="items.{{ $index }}.name" @endif class="px-6 py-4 font-semibold text-gray-900">{{ $item['name'] }}</td>
                                            <td @if(auth()->check() && auth()->user()->role === 'admin') contenteditable="true" data-inline-editable="true" data-page="home" data-section="programs" data-field="items.{{ $index }}.age" @endif class="px-6 py-4">{{ $item['age'] }}</td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Admission Inquiry Form -->
    <section class="py-20 bg-brand-cream-light relative" id="inquiry">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto bg-white p-8 md:p-12 rounded-[3rem] shadow-xl border-2 border-brand-cream-dark/30">
                <div class="text-center space-y-3 mb-10">
                    <div class="w-12 h-12 bg-brand-sky text-white rounded-2xl flex items-center justify-center mx-auto shadow-md">
                        <i data-lucide="file-text" class="w-6 h-6"></i>
                    </div>
                    <h2 class="text-3xl font-extrabold text-gray-900 font-playful">Admission Inquiry Form</h2>
                    <p class="text-sm text-gray-500 max-w-lg mx-auto">
                        Fill out the details below, and our admissions team will get in touch with you within 24 hours.
                    </p>
                </div>

                <!-- Success Alert -->
                @if(session('success'))
                    <div class="mb-8 p-6 bg-brand-green/10 border-2 border-brand-green/20 rounded-3xl flex items-start space-x-3 text-brand-green-dark">
                        <i data-lucide="check-circle-2" class="w-6 h-6 shrink-0 mt-0.5"></i>
                        <div>
                            <h4 class="font-bold text-lg">Submission Successful!</h4>
                            <p class="text-sm leading-relaxed mt-0.5">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                <!-- Form -->
                <form action="{{ route('admission.submit') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <!-- Child's Name -->
                        <div class="space-y-2">
                            <label for="child_name" class="block text-sm font-bold text-gray-700 font-playful">Child's Full Name <span class="text-brand-orange">*</span></label>
                            <input type="text" name="child_name" id="child_name" required value="{{ old('child_name') }}"
                                   class="w-full px-5 py-3.5 rounded-2xl border-2 border-brand-cream-dark/30 focus:border-brand-sky focus:ring-0 outline-none transition-all duration-300 text-sm placeholder-gray-400">
                            @error('child_name') <p class="text-xs text-brand-orange font-semibold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Child's DOB -->
                        <div class="space-y-2">
                            <label for="child_dob" class="block text-sm font-bold text-gray-700 font-playful">Child's Date of Birth <span class="text-brand-orange">*</span></label>
                            <input type="date" name="child_dob" id="child_dob" required value="{{ old('child_dob') }}"
                                   class="w-full px-5 py-3.5 rounded-2xl border-2 border-brand-cream-dark/30 focus:border-brand-sky focus:ring-0 outline-none transition-all duration-300 text-sm text-gray-600">
                            @error('child_dob') <p class="text-xs text-brand-orange font-semibold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Parent's Name -->
                        <div class="space-y-2">
                            <label for="parent_name" class="block text-sm font-bold text-gray-700 font-playful">Parent / Guardian Name <span class="text-brand-orange">*</span></label>
                            <input type="text" name="parent_name" id="parent_name" required value="{{ old('parent_name') }}"
                                   class="w-full px-5 py-3.5 rounded-2xl border-2 border-brand-cream-dark/30 focus:border-brand-sky focus:ring-0 outline-none transition-all duration-300 text-sm placeholder-gray-400">
                            @error('parent_name') <p class="text-xs text-brand-orange font-semibold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Parent's Email -->
                        <div class="space-y-2">
                            <label for="email" class="block text-sm font-bold text-gray-700 font-playful">Email Address <span class="text-brand-orange">*</span></label>
                            <input type="email" name="email" id="email" required value="{{ old('email') }}"
                                   class="w-full px-5 py-3.5 rounded-2xl border-2 border-brand-cream-dark/30 focus:border-brand-sky focus:ring-0 outline-none transition-all duration-300 text-sm placeholder-gray-400">
                            @error('email') <p class="text-xs text-brand-orange font-semibold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Parent's Phone -->
                        <div class="space-y-2">
                            <label for="phone" class="block text-sm font-bold text-gray-700 font-playful">Phone Number <span class="text-brand-orange">*</span></label>
                            <input type="tel" name="phone" id="phone" required value="{{ old('phone') }}"
                                   class="w-full px-5 py-3.5 rounded-2xl border-2 border-brand-cream-dark/30 focus:border-brand-sky focus:ring-0 outline-none transition-all duration-300 text-sm placeholder-gray-400">
                            @error('phone') <p class="text-xs text-brand-orange font-semibold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Program Interested -->
                        <div class="space-y-2">
                            <label for="program_interested" class="block text-sm font-bold text-gray-700 font-playful">Program Interested <span class="text-brand-orange">*</span></label>
                            <select name="program_interested" id="program_interested" required
                                    class="w-full px-5 py-3.5 rounded-2xl border-2 border-brand-cream-dark/30 focus:border-brand-sky focus:ring-0 outline-none transition-all duration-300 text-sm text-gray-600 bg-white">
                                <option value="" disabled selected>Select a program</option>
                                <option value="Toddler Group" {{ old('program_interested') === 'Toddler Group' ? 'selected' : '' }}>Toddler Group (1.5 - 2.5 Years)</option>
                                <option value="Nursery" {{ old('program_interested') === 'Nursery' ? 'selected' : '' }}>Nursery (2.5 - 3.5 Years)</option>
                                <option value="LKG" {{ old('program_interested') === 'LKG' ? 'selected' : '' }}>Lower Kindergarten (LKG) (3.5 - 4.5 Years)</option>
                                <option value="UKG" {{ old('program_interested') === 'UKG' ? 'selected' : '' }}>Upper Kindergarten (UKG) (4.5 - 5.5 Years)</option>
                            </select>
                            @error('program_interested') <p class="text-xs text-brand-orange font-semibold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Academic Year -->
                        <div class="space-y-2">
                            <label for="academic_year" class="block text-sm font-bold text-gray-700 font-playful">Academic Year <span class="text-brand-orange">*</span></label>
                            <select name="academic_year" id="academic_year" required
                                    class="w-full px-5 py-3.5 rounded-2xl border-2 border-brand-cream-dark/30 focus:border-brand-sky focus:ring-0 outline-none transition-all duration-300 text-sm text-gray-600 bg-white">
                                <option value="" disabled selected>Select academic year</option>
                                <option value="2026-2027" {{ old('academic_year') === '2026-2027' ? 'selected' : '' }}>2026 - 2027</option>
                                <option value="2027-2028" {{ old('academic_year') === '2027-2028' ? 'selected' : '' }}>2027 - 2028</option>
                                <option value="2028-2029" {{ old('academic_year') === '2028-2029' ? 'selected' : '' }}>2028 - 2029</option>
                            </select>
                            @error('academic_year') <p class="text-xs text-brand-orange font-semibold mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- Additional Message -->
                    <div class="space-y-2">
                        <label for="message" class="block text-sm font-bold text-gray-700 font-playful">Additional Comments / Questions</label>
                        <textarea name="message" id="message" rows="4"
                                  class="w-full px-5 py-3.5 rounded-2xl border-2 border-brand-cream-dark/30 focus:border-brand-sky focus:ring-0 outline-none transition-all duration-300 text-sm placeholder-gray-400 resize-none">{{ old('message') }}</textarea>
                        @error('message') <p class="text-xs text-brand-orange font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2 text-center">
                        <button type="submit" class="w-full sm:w-auto px-10 py-4 bg-brand-orange hover:bg-brand-orange-dark text-white font-bold rounded-full shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300">
                            Submit Inquiry
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
