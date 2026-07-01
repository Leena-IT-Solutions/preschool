@extends('admin.layouts.admin')

@section('title', 'Edit ' . ucfirst(str_replace('-', ' ', $pageKey)))
@section('page_title', 'Edit Page: ' . ucfirst(str_replace('-', ' ', $pageKey)))

@section('content')
    <div class="max-w-4xl mx-auto">
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-2xl text-sm space-y-1 shadow-sm mb-6">
                <div class="font-bold flex items-center">
                    <i data-lucide="alert-circle" class="w-4 h-4 mr-2"></i>
                    Please correct the following errors:
                </div>
                <ul class="list-disc list-inside pl-1 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.pages.update', $pageKey) }}" method="POST" enctype="multipart/form-data" class="space-y-10">
            @csrf

            <!-- ========================================================================= -->
            <!-- HOME PAGE -->
            <!-- ========================================================================= -->
            @if($pageKey === 'home')
                <!-- Hero Section -->
                <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm space-y-6">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center space-x-2 border-b border-gray-100 pb-3">
                        <span class="w-2.5 h-2.5 rounded-full bg-brand-sky"></span>
                        <span>Hero Banner Section</span>
                    </h3>
                    <div class="space-y-4">
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Enrollment Badge Text</label>
                            <input type="text" name="sections[hero][enrollment_text]" value="{{ $sections['hero']->content['enrollment_text'] ?? '' }}"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Hero Title</label>
                            <input type="text" name="sections[hero][title]" value="{{ $sections['hero']->content['title'] ?? '' }}"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Hero Subtitle</label>
                            <textarea name="sections[hero][subtitle]" rows="3"
                                      class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm resize-none">{{ $sections['hero']->content['subtitle'] ?? '' }}</textarea>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold text-gray-600 uppercase">CTA Button Text</label>
                                <input type="text" name="sections[hero][cta_text]" value="{{ $sections['hero']->content['cta_text'] ?? '' }}"
                                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold text-gray-600 uppercase">CTA Button Link</label>
                                <input type="text" name="sections[hero][cta_link]" value="{{ $sections['hero']->content['cta_link'] ?? '' }}"
                                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Welcome Section -->
                <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm space-y-6">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center space-x-2 border-b border-gray-100 pb-3">
                        <span class="w-2.5 h-2.5 rounded-full bg-brand-orange"></span>
                        <span>Welcome Section</span>
                    </h3>
                    <div class="space-y-4">
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Welcome Title</label>
                            <input type="text" name="sections[welcome][title]" value="{{ $sections['welcome']->content['title'] ?? '' }}"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Welcome Subtitle</label>
                            <input type="text" name="sections[welcome][subtitle]" value="{{ $sections['welcome']->content['subtitle'] ?? '' }}"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Welcome Body Text</label>
                            <textarea name="sections[welcome][text]" rows="5"
                                      class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">{{ $sections['welcome']->content['text'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Core Values -->
                <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm space-y-6">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center space-x-2 border-b border-gray-100 pb-3">
                        <span class="w-2.5 h-2.5 rounded-full bg-brand-yellow-dark"></span>
                        <span>Core Values Section</span>
                    </h3>
                    <div class="space-y-6">
                        <div class="space-y-1.5 mb-4">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Section Title</label>
                            <input type="text" name="sections[values][title]" value="{{ $sections['values']->content['title'] ?? '' }}"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                        </div>
                        @if(!empty($sections['values']->content['items']))
                            @foreach($sections['values']->content['items'] as $index => $item)
                                <div class="p-5 bg-gray-50 border border-gray-200 rounded-xl space-y-4">
                                    <h4 class="font-bold text-sm text-gray-700">Value Card #{{ $index + 1 }} (Icon: {{ $item['icon'] }})</h4>
                                    <input type="hidden" name="sections[values][items][{{ $index }}][icon]" value="{{ $item['icon'] }}">
                                    <input type="hidden" name="sections[values][items][{{ $index }}][color]" value="{{ $item['color'] }}">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-500">Title</label>
                                            <input type="text" name="sections[values][items][{{ $index }}][title]" value="{{ $item['title'] }}"
                                                   class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs">
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-500">Description</label>
                                            <textarea name="sections[values][items][{{ $index }}][desc]" rows="2"
                                                      class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs resize-none">{{ $item['desc'] }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <!-- Programs -->
                <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm space-y-6">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center space-x-2 border-b border-gray-100 pb-3">
                        <span class="w-2.5 h-2.5 rounded-full bg-brand-green"></span>
                        <span>Our Programs</span>
                    </h3>
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold text-gray-600 uppercase">Section Title</label>
                                <input type="text" name="sections[programs][title]" value="{{ $sections['programs']->content['title'] ?? '' }}"
                                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold text-gray-600 uppercase">Section Subtitle</label>
                                <input type="text" name="sections[programs][subtitle]" value="{{ $sections['programs']->content['subtitle'] ?? '' }}"
                                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                            </div>
                        </div>
                        @if(!empty($sections['programs']->content['items']))
                            @foreach($sections['programs']->content['items'] as $index => $item)
                                <div class="p-5 bg-gray-50 border border-gray-200 rounded-xl space-y-4">
                                    <h4 class="font-bold text-sm text-gray-700">{{ $item['name'] }}</h4>
                                    <input type="hidden" name="sections[programs][items][{{ $index }}][color]" value="{{ $item['color'] }}">
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-500">Program Name</label>
                                            <input type="text" name="sections[programs][items][{{ $index }}][name]" value="{{ $item['name'] }}"
                                                   class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs">
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-500">Age Group</label>
                                            <input type="text" name="sections[programs][items][{{ $index }}][age]" value="{{ $item['age'] }}"
                                                   class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs">
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-500">Timing</label>
                                            <input type="text" name="sections[programs][items][{{ $index }}][time]" value="{{ $item['time'] }}"
                                                   class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs">
                                        </div>
                                    </div>
                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-500">Description</label>
                                        <textarea name="sections[programs][items][{{ $index }}][desc]" rows="3"
                                                  class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs">{{ $item['desc'] }}</textarea>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

            <!-- ========================================================================= -->
            <!-- ABOUT PAGE -->
            <!-- ========================================================================= -->
            @elseif($pageKey === 'about')
                <!-- Hero Section -->
                <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm space-y-4">
                    <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-3">Hero Section</h3>
                    <div class="space-y-3">
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Hero Title</label>
                            <input type="text" name="sections[hero][title]" value="{{ $sections['hero']->content['title'] ?? '' }}"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Hero Subtitle</label>
                            <textarea name="sections[hero][subtitle]" rows="3"
                                      class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">{{ $sections['hero']->content['subtitle'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Mission & Vision -->
                <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm space-y-6">
                    <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-3">Mission & Vision</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Mission -->
                        <div class="space-y-3 p-5 bg-gray-50 border border-gray-200 rounded-xl">
                            <h4 class="font-bold text-sm text-gray-700">Mission Statement</h4>
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold text-gray-500">Title</label>
                                <input type="text" name="sections[mission_vision][mission_title]" value="{{ $sections['mission_vision']->content['mission_title'] ?? '' }}"
                                       class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs bg-white">
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold text-gray-500">Content</label>
                                <textarea name="sections[mission_vision][mission_text]" rows="4"
                                          class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs bg-white">{{ $sections['mission_vision']->content['mission_text'] ?? '' }}</textarea>
                            </div>
                        </div>
                        <!-- Vision -->
                        <div class="space-y-3 p-5 bg-gray-50 border border-gray-200 rounded-xl">
                            <h4 class="font-bold text-sm text-gray-700">Vision Statement</h4>
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold text-gray-500">Title</label>
                                <input type="text" name="sections[mission_vision][vision_title]" value="{{ $sections['mission_vision']->content['vision_title'] ?? '' }}"
                                       class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs bg-white">
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold text-gray-500">Content</label>
                                <textarea name="sections[mission_vision][vision_text]" rows="4"
                                          class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs bg-white">{{ $sections['mission_vision']->content['vision_text'] ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Director's Message -->
                <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm space-y-4">
                    <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-3">Director's Message</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Section Title</label>
                            <input type="text" name="sections[director][title]" value="{{ $sections['director']->content['title'] ?? '' }}"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Director Name</label>
                            <input type="text" name="sections[director][name]" value="{{ $sections['director']->content['name'] ?? '' }}"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-gray-600 uppercase">Message Text</label>
                        <textarea name="sections[director][text]" rows="5"
                                  class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">{{ $sections['director']->content['text'] ?? '' }}</textarea>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-gray-600 uppercase">Director Image (Max: 1MB)</label>
                        @if(!empty($sections['director']->content['image_path']))
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $sections['director']->content['image_path']) }}" alt="Director Image" class="w-32 h-32 object-cover rounded-xl border border-gray-200">
                            </div>
                        @endif
                        <input type="file" name="images[director][image_path]" accept="image/*"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm bg-white">
                    </div>
                </div>

                <!-- Team Members -->
                <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm space-y-6">
                    <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-3">Our Educators</h3>
                    <div class="space-y-6">
                        <div class="space-y-1.5 mb-4">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Section Title</label>
                            <input type="text" name="sections[team][title]" value="{{ $sections['team']->content['title'] ?? '' }}"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                        </div>
                        @if(!empty($sections['team']->content['items']))
                            @foreach($sections['team']->content['items'] as $index => $item)
                                <div class="p-5 bg-gray-50 border border-gray-200 rounded-xl space-y-4">
                                    <h4 class="font-bold text-sm text-gray-700">Teacher #{{ $index + 1 }}</h4>
                                    <input type="hidden" name="sections[team][items][{{ $index }}][color]" value="{{ $item['color'] }}">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-500">Name</label>
                                            <input type="text" name="sections[team][items][{{ $index }}][name]" value="{{ $item['name'] }}"
                                                   class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs">
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-500">Role</label>
                                            <input type="text" name="sections[team][items][{{ $index }}][role]" value="{{ $item['role'] }}"
                                                   class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs">
                                        </div>
                                    </div>
                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-500">Biography</label>
                                        <textarea name="sections[team][items][{{ $index }}][bio]" rows="3"
                                                  class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs">{{ $item['bio'] }}</textarea>
                                    </div>
                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-500">Educator Image (Max: 1MB)</label>
                                        @if(!empty($item['image_path']))
                                            <div class="mb-2">
                                                <img src="{{ asset('storage/' . $item['image_path']) }}" alt="Educator Image" class="w-20 h-20 object-cover rounded-full border border-gray-200">
                                            </div>
                                        @endif
                                        <input type="hidden" name="sections[team][items][{{ $index }}][image_path]" value="{{ $item['image_path'] ?? '' }}">
                                        <input type="file" name="images[team][items][{{ $index }}][image_path]" accept="image/*"
                                               class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs bg-white">
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

            <!-- ========================================================================= -->
            <!-- LEARNING APPROACH -->
            <!-- ========================================================================= -->
            @elseif($pageKey === 'learning-approach')
                <!-- Hero Section -->
                <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm space-y-4">
                    <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-3">Hero Section</h3>
                    <div class="space-y-3">
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Hero Title</label>
                            <input type="text" name="sections[hero][title]" value="{{ $sections['hero']->content['title'] ?? '' }}"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Hero Subtitle</label>
                            <textarea name="sections[hero][subtitle]" rows="3"
                                      class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">{{ $sections['hero']->content['subtitle'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Methodology -->
                <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm space-y-4">
                    <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-3">Learning Philosophy</h3>
                    <div class="space-y-3">
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Title</label>
                            <input type="text" name="sections[methodology][title]" value="{{ $sections['methodology']->content['title'] ?? '' }}"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Description</label>
                            <textarea name="sections[methodology][text]" rows="5"
                                      class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">{{ $sections['methodology']->content['text'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Key Learning Areas -->
                <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm space-y-6">
                    <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-3">Curriculum Areas</h3>
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold text-gray-600 uppercase">Section Title</label>
                                <input type="text" name="sections[key_areas][title]" value="{{ $sections['key_areas']->content['title'] ?? '' }}"
                                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold text-gray-600 uppercase">Section Subtitle</label>
                                <input type="text" name="sections[key_areas][subtitle]" value="{{ $sections['key_areas']->content['subtitle'] ?? '' }}"
                                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                            </div>
                        </div>
                        @if(!empty($sections['key_areas']->content['items']))
                            @foreach($sections['key_areas']->content['items'] as $index => $item)
                                <div class="p-5 bg-gray-50 border border-gray-200 rounded-xl space-y-4">
                                    <h4 class="font-bold text-sm text-gray-700">Area #{{ $index + 1 }}</h4>
                                    <input type="hidden" name="sections[key_areas][items][{{ $index }}][icon]" value="{{ $item['icon'] }}">
                                    <input type="hidden" name="sections[key_areas][items][{{ $index }}][color]" value="{{ $item['color'] }}">
                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-500">Title</label>
                                        <input type="text" name="sections[key_areas][items][{{ $index }}][title]" value="{{ $item['title'] }}"
                                               class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs">
                                    </div>
                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-500">Description</label>
                                        <textarea name="sections[key_areas][items][{{ $index }}][desc]" rows="2"
                                                  class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs">{{ $item['desc'] }}</textarea>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <!-- Pillars of Development -->
                <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm space-y-6">
                    <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-3">Pillars of Development</h3>
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold text-gray-600 uppercase">Section Title</label>
                                <input type="text" name="sections[development_pillars][title]" value="{{ $sections['development_pillars']->content['title'] ?? '' }}"
                                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold text-gray-600 uppercase">Section Subtitle</label>
                                <input type="text" name="sections[development_pillars][subtitle]" value="{{ $sections['development_pillars']->content['subtitle'] ?? '' }}"
                                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                            </div>
                        </div>
                        @if(!empty($sections['development_pillars']->content['items']))
                            @foreach($sections['development_pillars']->content['items'] as $index => $item)
                                <div class="p-5 bg-gray-50 border border-gray-200 rounded-xl space-y-4">
                                    <h4 class="font-bold text-sm text-gray-700">Pillar #{{ $index + 1 }}</h4>
                                    <input type="hidden" name="sections[development_pillars][items][{{ $index }}][icon]" value="{{ $item['icon'] }}">
                                    <input type="hidden" name="sections[development_pillars][items][{{ $index }}][color]" value="{{ $item['color'] }}">
                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-500">Title</label>
                                        <input type="text" name="sections[development_pillars][items][{{ $index }}][title]" value="{{ $item['title'] }}"
                                               class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs">
                                    </div>
                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-500">Description</label>
                                        <textarea name="sections[development_pillars][items][{{ $index }}][desc]" rows="2"
                                                  class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs">{{ $item['desc'] }}</textarea>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>


                <!-- Schedule -->
                <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm space-y-6">
                    <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-3">Daily Schedule</h3>
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold text-gray-600 uppercase">Section Title</label>
                                <input type="text" name="sections[schedule][title]" value="{{ $sections['schedule']->content['title'] ?? '' }}"
                                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold text-gray-600 uppercase">Section Subtitle</label>
                                <input type="text" name="sections[schedule][subtitle]" value="{{ $sections['schedule']->content['subtitle'] ?? '' }}"
                                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                            </div>
                        </div>
                        @if(!empty($sections['schedule']->content['items']))
                            @foreach($sections['schedule']->content['items'] as $index => $item)
                                <div class="p-5 bg-gray-50 border border-gray-200 rounded-xl space-y-4">
                                    <h4 class="font-bold text-sm text-gray-700">Schedule Item #{{ $index + 1 }}</h4>
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-500">Timing</label>
                                            <input type="text" name="sections[schedule][items][{{ $index }}][time]" value="{{ $item['time'] }}"
                                                   class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs">
                                        </div>
                                        <div class="space-y-1.5 sm:col-span-2">
                                            <label class="block text-xs font-bold text-gray-500">Activity Name</label>
                                            <input type="text" name="sections[schedule][items][{{ $index }}][activity]" value="{{ $item['activity'] }}"
                                                   class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs">
                                        </div>
                                    </div>
                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-500">Details</label>
                                        <textarea name="sections[schedule][items][{{ $index }}][details]" rows="2"
                                                  class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs">{{ $item['details'] }}</textarea>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

            <!-- ========================================================================= -->
            <!-- FACILITIES -->
            <!-- ========================================================================= -->
            @elseif($pageKey === 'facilities')
                <!-- Hero Section -->
                <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm space-y-4">
                    <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-3">Hero Section</h3>
                    <div class="space-y-3">
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Hero Title</label>
                            <input type="text" name="sections[hero][title]" value="{{ $sections['hero']->content['title'] ?? '' }}"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Hero Subtitle</label>
                            <textarea name="sections[hero][subtitle]" rows="3"
                                      class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">{{ $sections['hero']->content['subtitle'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Facilities List -->
                <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm space-y-6">
                    <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-3">Facilities List</h3>
                    <div class="space-y-6">
                        <div class="space-y-1.5 mb-4">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Section Title</label>
                            <input type="text" name="sections[items][title]" value="{{ $sections['items']->content['title'] ?? '' }}"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                        </div>
                        @if(!empty($sections['items']->content['list']))
                            @foreach($sections['items']->content['list'] as $index => $item)
                                <div class="p-5 bg-gray-50 border border-gray-200 rounded-xl space-y-4">
                                    <h4 class="font-bold text-sm text-gray-700">Facility #{{ $index + 1 }}</h4>
                                    <input type="hidden" name="sections[items][list][{{ $index }}][color]" value="{{ $item['color'] }}">
                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-500">Title</label>
                                        <input type="text" name="sections[items][list][{{ $index }}][title]" value="{{ $item['title'] }}"
                                               class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs">
                                    </div>
                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-500">Description</label>
                                        <textarea name="sections[items][list][{{ $index }}][desc]" rows="3"
                                                  class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs">{{ $item['desc'] }}</textarea>
                                    </div>
                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-500">Facility Image (Max: 1MB)</label>
                                        @if(!empty($item['image_path']))
                                            <div class="mb-2">
                                                <img src="{{ asset('storage/' . $item['image_path']) }}" alt="Facility Image" class="w-32 h-20 object-cover rounded-xl border border-gray-200">
                                            </div>
                                        @endif
                                        <input type="hidden" name="sections[items][list][{{ $index }}][image_path]" value="{{ $item['image_path'] ?? '' }}">
                                        <input type="file" name="images[items][list][{{ $index }}][image_path]" accept="image/*"
                                               class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs bg-white">
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

            <!-- ========================================================================= -->
            <!-- ADMISSION -->
            <!-- ========================================================================= -->
            @elseif($pageKey === 'admission')
                <!-- Hero Section -->
                <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm space-y-4">
                    <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-3">Hero Section</h3>
                    <div class="space-y-3">
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Hero Title</label>
                            <input type="text" name="sections[hero][title]" value="{{ $sections['hero']->content['title'] ?? '' }}"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Hero Subtitle</label>
                            <textarea name="sections[hero][subtitle]" rows="3"
                                      class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">{{ $sections['hero']->content['subtitle'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Process Steps -->
                <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm space-y-6">
                    <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-3">Admission Process</h3>
                    <div class="space-y-6">
                        <div class="space-y-1.5 mb-4">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Section Title</label>
                            <input type="text" name="sections[process][title]" value="{{ $sections['process']->content['title'] ?? '' }}"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                        </div>
                        @if(!empty($sections['process']->content['steps']))
                            @foreach($sections['process']->content['steps'] as $index => $item)
                                <div class="p-5 bg-gray-50 border border-gray-200 rounded-xl space-y-4">
                                    <h4 class="font-bold text-sm text-gray-700">Step #{{ $item['step'] }}</h4>
                                    <input type="hidden" name="sections[process][steps][{{ $index }}][step]" value="{{ $item['step'] }}">
                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-500">Step Title</label>
                                        <input type="text" name="sections[process][steps][{{ $index }}][title]" value="{{ $item['title'] }}"
                                               class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs">
                                    </div>
                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-500">Step Description</label>
                                        <textarea name="sections[process][steps][{{ $index }}][desc]" rows="3"
                                                  class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs">{{ $item['desc'] }}</textarea>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <!-- Age Criteria -->
                <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm space-y-6">
                    <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-3">Age Criteria</h3>
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold text-gray-600 uppercase">Section Title</label>
                                <input type="text" name="sections[criteria][title]" value="{{ $sections['criteria']->content['title'] ?? '' }}"
                                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold text-gray-600 uppercase">Section Subtitle</label>
                                <input type="text" name="sections[criteria][subtitle]" value="{{ $sections['criteria']->content['subtitle'] ?? '' }}"
                                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                            </div>
                        </div>
                        @if($homePrograms && !empty($homePrograms->content['items']))
                            @foreach($homePrograms->content['items'] as $index => $item)
                                <div class="p-5 bg-gray-50 border border-gray-200 rounded-xl mb-4">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-500">Program Name</label>
                                            <a href="{{ route('admin.pages.edit', 'home') }}#programs" class="block w-full px-4 py-3 rounded-xl border border-brand-sky/30 bg-white hover:bg-brand-sky/5 text-brand-sky hover:underline text-sm font-bold transition-colors">
                                                🔗 {{ $item['name'] }} (Edit under Our Programs on Home Page)
                                            </a>
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-500">Age Group</label>
                                            <input type="text" disabled value="{{ $item['age'] }}"
                                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-500 text-sm cursor-not-allowed">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

            <!-- ========================================================================= -->
            <!-- NOTICES -->
            <!-- ========================================================================= -->
            @elseif($pageKey === 'notices')
                <!-- Hero Section -->
                <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm space-y-4">
                    <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-3">Hero Section</h3>
                    <div class="space-y-3">
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Hero Title</label>
                            <input type="text" name="sections[hero][title]" value="{{ $sections['hero']->content['title'] ?? '' }}"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Hero Subtitle</label>
                            <textarea name="sections[hero][subtitle]" rows="3"
                                      class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">{{ $sections['hero']->content['subtitle'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>


                <!-- Add New Notice Card -->
                <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm space-y-6">
                    <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-3">Add New Notice / Circular</h3>
                    
                    <div class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold text-gray-600 uppercase">Type</label>
                                <select id="new-notice-type" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs bg-white">
                                    <option value="Notice">Notice</option>
                                    <option value="Announcement">Announcement</option>
                                    <option value="Circular">Circular</option>
                                </select>
                            </div>
                            
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold text-gray-600 uppercase">Publish Date</label>
                                <input type="date" id="new-notice-date" value="{{ date('Y-m-d') }}"
                                       class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs">
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Title / Name</label>
                            <input type="text" id="new-notice-title" placeholder="e.g. Mid-term Exam Schedule"
                                   class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs">
                        </div>

                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Brief Description</label>
                            <input type="text" id="new-notice-desc" placeholder="e.g. Detailed timetable for LKG and UKG students."
                                   class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs">
                        </div>

                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Attachment File (Max 5MB)</label>
                            <div id="new-file-input-wrapper">
                                <input type="file" id="new-notice-file" 
                                       class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-brand-sky/10 file:text-brand-sky-dark hover:file:bg-brand-sky/20">
                            </div>
                        </div>
                        
                        <div class="pt-2 flex justify-end">
                            <button type="button" onclick="handleAddNoticeClick()" class="px-6 py-2.5 bg-brand-sky hover:bg-brand-sky-dark text-white font-bold rounded-xl text-xs flex items-center space-x-1.5 shadow-sm hover:shadow transition-all duration-150">
                                <i data-lucide="plus" class="w-4 h-4"></i>
                                <span>Add to List</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Existing Notices Collapsible List Card -->
                <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm space-y-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Existing Notices, Announcements & Circulars</h3>
                        <p class="text-xs text-gray-500 mt-1">Reorder, edit details, or remove notices. Click any item to expand/collapse its fields.</p>
                    </div>
                    
                    <div id="notices-container" class="space-y-3">
                        @if(!empty($sections['resources']->content['links']))
                            @foreach($sections['resources']->content['links'] as $index => $item)
                                <div class="notice-item bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm hover:shadow transition-all duration-200" data-index="{{ $index }}">
                                    <!-- Header Summary (Clickable to Toggle) -->
                                    <div onclick="toggleNoticeExpand(this)" class="px-6 py-4 bg-gray-50 border-b border-gray-100 flex items-center justify-between cursor-pointer select-none hover:bg-gray-100/70 transition-colors">
                                        <div class="flex items-center space-x-3 overflow-hidden mr-4">
                                            @php
                                                $type = $item['type'] ?? 'Notice';
                                                $badgeClass = 'bg-brand-sky/10 text-brand-sky-dark border-brand-sky/20';
                                                if ($type === 'Announcement') {
                                                    $badgeClass = 'bg-brand-orange/10 text-brand-orange-dark border-brand-orange/20';
                                                } elseif ($type === 'Circular') {
                                                    $badgeClass = 'bg-brand-green/10 text-brand-green-dark border-brand-green/20';
                                                }
                                            @endphp
                                            <span class="notice-type-badge px-2.5 py-1 rounded-full text-[10px] font-bold uppercase border {{ $badgeClass }} shrink-0">{{ $type }}</span>
                                            <span class="notice-title font-bold text-sm text-gray-800 truncate">{{ $item['title'] ?? 'Untitled Notice' }}</span>
                                            <span class="notice-date text-xs text-gray-400 font-medium shrink-0">{{ $item['date'] ?? '' }}</span>
                                        </div>
                                        <div class="flex items-center space-x-3 shrink-0">
                                            <span class="notice-attachment-indicator text-gray-400 {{ !empty($item['file_path']) ? '' : 'hidden' }}">
                                                <i data-lucide="paperclip" class="w-4 h-4 text-brand-sky"></i>
                                            </span>
                                            <button type="button" onclick="event.stopPropagation(); removeNoticeItem(this)" class="text-red-500 hover:text-red-700 p-1.5 rounded-lg hover:bg-red-50 transition-colors">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                            <span class="expand-icon text-gray-400 transition-transform duration-200">
                                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <!-- Expanded Form Fields -->
                                    <div class="notice-fields p-6 space-y-4 hidden border-t border-gray-100 bg-white">
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <div class="space-y-1.5">
                                                <label class="block text-xs font-bold text-gray-500">Type</label>
                                                <select name="sections[resources][links][{{ $index }}][type]" onchange="updateNoticeSummary(this, 'type')" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs bg-white">
                                                    <option value="Notice" {{ ($item['type'] ?? '') === 'Notice' ? 'selected' : '' }}>Notice</option>
                                                    <option value="Announcement" {{ ($item['type'] ?? '') === 'Announcement' ? 'selected' : '' }}>Announcement</option>
                                                    <option value="Circular" {{ ($item['type'] ?? '') === 'Circular' ? 'selected' : '' }}>Circular</option>
                                                </select>
                                            </div>
                                            
                                            <div class="space-y-1.5">
                                                <label class="block text-xs font-bold text-gray-500">Publish Date</label>
                                                <input type="date" name="sections[resources][links][{{ $index }}][date]" value="{{ $item['date'] ?? date('Y-m-d') }}" oninput="updateNoticeSummary(this, 'date')"
                                                       class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs">
                                            </div>
                                        </div>

                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-500">Title / Name</label>
                                            <input type="text" name="sections[resources][links][{{ $index }}][title]" value="{{ $item['title'] }}" oninput="updateNoticeSummary(this, 'title')"
                                                   class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs" required>
                                        </div>

                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-500">Brief Description</label>
                                            <input type="text" name="sections[resources][links][{{ $index }}][desc]" value="{{ $item['desc'] }}"
                                                   class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs" required>
                                        </div>

                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-500">Attachment File (Max 5MB)</label>
                                            @if(!empty($item['file_path']))
                                                <div class="flex items-center space-x-2 text-xs text-gray-500 mb-1 bg-white p-2 rounded-lg border border-gray-100 w-fit">
                                                    <i data-lucide="file" class="w-4 h-4 text-brand-sky"></i>
                                                    <a href="{{ asset('storage/' . $item['file_path']) }}" target="_blank" class="hover:underline font-semibold text-brand-sky-dark font-sans">View Current File</a>
                                                </div>
                                            @endif
                                            <input type="file" name="images[resources][links][{{ $index }}][file_path]" onchange="updateNoticeSummary(this, 'file')"
                                                   class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-brand-sky/10 file:text-brand-sky-dark hover:file:bg-brand-sky/20">
                                            <input type="hidden" name="sections[resources][links][{{ $index }}][file_path]" value="{{ $item['file_path'] ?? '' }}">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <script>
                    function toggleNoticeExpand(header) {
                        const item = header.closest('.notice-item');
                        const fields = item.querySelector('.notice-fields');
                        const icon = header.querySelector('.expand-icon');
                        
                        if (fields.classList.contains('hidden')) {
                            document.querySelectorAll('.notice-fields').forEach(el => {
                                if (el !== fields) {
                                    el.classList.add('hidden');
                                    el.closest('.notice-item').querySelector('.expand-icon').style.transform = '';
                                }
                            });
                            
                            fields.classList.remove('hidden');
                            icon.style.transform = 'rotate(180deg)';
                        } else {
                            fields.classList.add('hidden');
                            icon.style.transform = '';
                        }
                    }

                    function updateNoticeSummary(input, field) {
                        const item = input.closest('.notice-item');
                        if (field === 'title') {
                            item.querySelector('.notice-title').innerText = input.value || 'Untitled Notice';
                        } else if (field === 'date') {
                            item.querySelector('.notice-date').innerText = input.value || '';
                        } else if (field === 'type') {
                            const badge = item.querySelector('.notice-type-badge');
                            const val = input.value;
                            badge.innerText = val;
                            
                            badge.className = "notice-type-badge px-2.5 py-1 rounded-full text-[10px] font-bold uppercase border ";
                            if (val === 'Announcement') {
                                badge.classList.add('bg-brand-orange/10', 'text-brand-orange-dark', 'border-brand-orange/20');
                            } else if (val === 'Circular') {
                                badge.classList.add('bg-brand-green/10', 'text-brand-green-dark', 'border-brand-green/20');
                            } else {
                                badge.classList.add('bg-brand-sky/10', 'text-brand-sky-dark', 'border-brand-sky/20');
                            }
                        } else if (field === 'file') {
                            const indicator = item.querySelector('.notice-attachment-indicator');
                            if (input.files && input.files.length > 0) {
                                indicator.classList.remove('hidden');
                            }
                        }
                    }

                    function handleAddNoticeClick() {
                        const titleInput = document.getElementById('new-notice-title');
                        const descInput = document.getElementById('new-notice-desc');
                        const typeSelect = document.getElementById('new-notice-type');
                        const dateInput = document.getElementById('new-notice-date');
                        const fileInput = document.getElementById('new-notice-file');
                        
                        const title = titleInput.value.trim();
                        const desc = descInput.value.trim();
                        const type = typeSelect.value;
                        const date = dateInput.value;
                        
                        if (!title) {
                            alert('Please enter a Title for the notice.');
                            titleInput.focus();
                            return;
                        }
                        
                        if (!desc) {
                            alert('Please enter a Brief Description for the notice.');
                            descInput.focus();
                            return;
                        }
                        
                        const container = document.getElementById('notices-container');
                        const items = container.querySelectorAll('.notice-item');
                        
                        let nextIndex = 0;
                        items.forEach(item => {
                            const idx = parseInt(item.getAttribute('data-index'));
                            if (idx >= nextIndex) {
                                nextIndex = idx + 1;
                            }
                        });
                        
                        let badgeClass = 'bg-brand-sky/10 text-brand-sky-dark border-brand-sky/20';
                        if (type === 'Announcement') {
                            badgeClass = 'bg-brand-orange/10 text-brand-orange-dark border-brand-orange/20';
                        } else if (type === 'Circular') {
                            badgeClass = 'bg-brand-green/10 text-brand-green-dark border-brand-green/20';
                        }
                        
                        const hasFile = fileInput.files && fileInput.files.length > 0;
                        
                        const html = `
                            <div class="notice-item bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm hover:shadow transition-all duration-200" data-index="${nextIndex}">
                                <div onclick="toggleNoticeExpand(this)" class="px-6 py-4 bg-gray-50 border-b border-gray-100 flex items-center justify-between cursor-pointer select-none hover:bg-gray-100/70 transition-colors">
                                    <div class="flex items-center space-x-3 overflow-hidden mr-4">
                                        <span class="notice-type-badge px-2.5 py-1 rounded-full text-[10px] font-bold uppercase border ${badgeClass} shrink-0">${type}</span>
                                        <span class="notice-title font-bold text-sm text-gray-800 truncate">${title}</span>
                                        <span class="notice-date text-xs text-gray-400 font-medium shrink-0">${date}</span>
                                    </div>
                                    <div class="flex items-center space-x-3 shrink-0">
                                        <span class="notice-attachment-indicator text-gray-400 ${hasFile ? '' : 'hidden'}">
                                            <i data-lucide="paperclip" class="w-4 h-4 text-brand-sky"></i>
                                        </span>
                                        <button type="button" onclick="event.stopPropagation(); removeNoticeItem(this)" class="text-red-500 hover:text-red-700 p-1.5 rounded-lg hover:bg-red-50 transition-colors">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                        <span class="expand-icon text-gray-400 transition-transform duration-200">
                                            <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="notice-fields p-6 space-y-4 hidden border-t border-gray-100 bg-white">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-500">Type</label>
                                            <select name="sections[resources][links][${nextIndex}][type]" onchange="updateNoticeSummary(this, 'type')" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs bg-white">
                                                <option value="Notice" ${type === 'Notice' ? 'selected' : ''}>Notice</option>
                                                <option value="Announcement" ${type === 'Announcement' ? 'selected' : ''}>Announcement</option>
                                                <option value="Circular" ${type === 'Circular' ? 'selected' : ''}>Circular</option>
                                            </select>
                                        </div>
                                        
                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-500">Publish Date</label>
                                            <input type="date" name="sections[resources][links][${nextIndex}][date]" value="${date}" oninput="updateNoticeSummary(this, 'date')"
                                                   class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs">
                                        </div>
                                    </div>

                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-500">Title / Name</label>
                                        <input type="text" name="sections[resources][links][${nextIndex}][title]" value="${title}" oninput="updateNoticeSummary(this, 'title')"
                                               class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs" required>
                                    </div>

                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-500">Brief Description</label>
                                        <input type="text" name="sections[resources][links][${nextIndex}][desc]" value="${desc}"
                                               class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-xs" required>
                                    </div>

                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-500">Attachment File (Max 5MB)</label>
                                        <div class="file-input-placeholder"></div>
                                        <input type="hidden" name="sections[resources][links][${nextIndex}][file_path]" value="">
                                    </div>
                                </div>
                            </div>
                        `;
                        
                        container.insertAdjacentHTML('beforeend', html);
                        const newItem = container.lastElementChild;
                        
                        if (hasFile) {
                            const placeholder = newItem.querySelector('.file-input-placeholder');
                            fileInput.setAttribute('name', `images[resources][links][${nextIndex}][file_path]`);
                            fileInput.removeAttribute('id');
                            fileInput.onchange = function() { updateNoticeSummary(this, 'file'); };
                            placeholder.replaceWith(fileInput);
                            
                            const wrapper = document.getElementById('new-file-input-wrapper');
                            wrapper.innerHTML = `
                                <input type="file" id="new-notice-file" 
                                       class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-brand-sky/10 file:text-brand-sky-dark hover:file:bg-brand-sky/20">
                            `;
                        } else {
                            const placeholder = newItem.querySelector('.file-input-placeholder');
                            placeholder.outerHTML = `
                                <input type="file" name="images[resources][links][${nextIndex}][file_path]" onchange="updateNoticeSummary(this, 'file')"
                                       class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-brand-sky/10 file:text-brand-sky-dark hover:file:bg-brand-sky/20">
                            `;
                        }
                        
                        titleInput.value = '';
                        descInput.value = '';
                        
                        lucide.createIcons();
                        reindexNotices();
                    }
                    
                    function removeNoticeItem(button) {
                        const item = button.closest('.notice-item');
                        item.remove();
                        reindexNotices();
                    }
                    
                    function reindexNotices() {
                        const container = document.getElementById('notices-container');
                        const items = container.querySelectorAll('.notice-item');
                        
                        items.forEach((item, index) => {
                            item.setAttribute('data-index', index);
                            
                            item.querySelectorAll('input, select, textarea').forEach(input => {
                                const name = input.getAttribute('name');
                                if (name) {
                                    const newName = name.replace(/\[links\]\[\d+\]/, `[links][${index}]`);
                                    input.setAttribute('name', newName);
                                }
                            });
                        });
                    }
                </script>

            <!-- ========================================================================= -->
            <!-- CONTACT PAGE -->
            <!-- ========================================================================= -->
            @elseif($pageKey === 'contact')
                <!-- Hero Section -->
                <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm space-y-4">
                    <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-3">Hero Section</h3>
                    <div class="space-y-3">
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Hero Title</label>
                            <input type="text" name="sections[hero][title]" value="{{ $sections['hero']->content['title'] ?? '' }}"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Hero Subtitle</label>
                            <textarea name="sections[hero][subtitle]" rows="3"
                                      class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">{{ $sections['hero']->content['subtitle'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>
            @endif

            <!-- SEO Settings Card -->
            <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm space-y-6">
                <h3 class="text-lg font-bold text-gray-900 flex items-center space-x-2 border-b border-gray-100 pb-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-brand-sky"></span>
                    <span>SEO & Metadata Settings</span>
                </h3>
                <div class="space-y-4">
                    <div class="space-y-1.5">
                        <label for="seo_description" class="block text-xs font-bold text-gray-600 uppercase">Meta Description</label>
                        <textarea name="sections[seo][meta_description]" id="seo_description" rows="3" max-length="160"
                                  class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm"
                                  placeholder="Brief description of the page (max 160 characters)...">{{ $sections['seo']->content['meta_description'] ?? '' }}</textarea>
                        <p class="text-[10px] text-gray-400">Provide a summary of this page to display in search engine results. Recommended length: 150-160 characters.</p>
                    </div>

                    <div class="space-y-1.5">
                        <label for="seo_keywords" class="block text-xs font-bold text-gray-600 uppercase">Meta Keywords</label>
                        <input type="text" name="sections[seo][meta_keywords]" id="seo_keywords" value="{{ $sections['seo']->content['meta_keywords'] ?? '' }}"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm"
                               placeholder="e.g. preschool, kindergarten, admissions, daycare">
                        <p class="text-[10px] text-gray-400">Comma-separated list of keywords that represent this page's focus.</p>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-2 flex justify-end">
                <button type="submit" class="px-8 py-3.5 bg-brand-sky hover:bg-brand-sky-dark text-white font-bold rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
                    Save Page Changes
                </button>
            </div>
        </form>
    </div>
@endsection
