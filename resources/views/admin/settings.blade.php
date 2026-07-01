@extends('admin.layouts.admin')

@section('title', 'Site Settings')
@section('page_title', 'Global Site Settings')

@section('content')
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl border border-gray-200 shadow-sm">
        
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- School Info Section -->
            <div class="space-y-4">
                <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-2">School Contact Details</h3>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- School Name -->
                    <div class="space-y-1.5 col-span-2">
                        <label for="school_name" class="block text-xs font-bold text-gray-600 uppercase">School Name</label>
                        <input type="text" name="school_name" id="school_name" required value="{{ old('school_name', $settings->school_name) }}"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                        @error('school_name') <p class="text-xs text-brand-orange font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Contact Email -->
                    <div class="space-y-1.5">
                        <label for="contact_email" class="block text-xs font-bold text-gray-600 uppercase">Contact Email</label>
                        <input type="email" name="contact_email" id="contact_email" required value="{{ old('contact_email', $settings->contact_email) }}"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                        @error('contact_email') <p class="text-xs text-brand-orange font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Contact Phone -->
                    <div class="space-y-1.5">
                        <label for="contact_phone" class="block text-xs font-bold text-gray-600 uppercase">Contact Phone</label>
                        <input type="text" name="contact_phone" id="contact_phone" required value="{{ old('contact_phone', $settings->contact_phone) }}"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm">
                        @error('contact_phone') <p class="text-xs text-brand-orange font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Address -->
                <div class="space-y-1.5">
                    <label for="address" class="block text-xs font-bold text-gray-600 uppercase">Campus Address</label>
                    <textarea name="address" id="address" rows="3" required
                              class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm resize-none">{{ old('address', $settings->address) }}</textarea>
                    @error('address') <p class="text-xs text-brand-orange font-semibold mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Social Media Section -->
            <div class="space-y-4 pt-4">
                <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-2">Social Media Links</h3>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Facebook -->
                    <div class="space-y-1.5">
                        <label for="facebook_url" class="block text-xs font-bold text-gray-600 uppercase">Facebook Page URL</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                                <i data-lucide="facebook" class="w-4 h-4"></i>
                            </span>
                            <input type="url" name="facebook_url" id="facebook_url" value="{{ old('facebook_url', $settings->facebook_url) }}"
                                   class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm"
                                   placeholder="https://facebook.com/...">
                        </div>
                        @error('facebook_url') <p class="text-xs text-brand-orange font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Instagram -->
                    <div class="space-y-1.5">
                        <label for="instagram_url" class="block text-xs font-bold text-gray-600 uppercase">Instagram Page URL</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                                <i data-lucide="instagram" class="w-4 h-4"></i>
                            </span>
                            <input type="url" name="instagram_url" id="instagram_url" value="{{ old('instagram_url', $settings->instagram_url) }}"
                                   class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm"
                                   placeholder="https://instagram.com/...">
                        </div>
                        @error('instagram_url') <p class="text-xs text-brand-orange font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Map & Timings Section -->
            <div class="space-y-4 pt-4">
                <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-2">Campus Map & Timings</h3>
                
                <div class="grid grid-cols-1 gap-4">
                    <!-- Google Map Link -->
                    <div class="space-y-1.5">
                        <label for="google_map_url" class="block text-xs font-bold text-gray-600 uppercase">Google Map Link / Embed URL</label>
                        <input type="text" name="google_map_url" id="google_map_url" value="{{ old('google_map_url', $settings->google_map_url) }}"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm"
                               placeholder="e.g., https://www.google.com/maps/embed?pb=...">
                        <p class="text-[10px] text-gray-400">Paste either the embed URL (from Google Maps > Share > Embed a map > src attribute) or direct Google Map location link.</p>
                        @error('google_map_url') <p class="text-xs text-brand-orange font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Office Timing Hours -->
                    <div class="space-y-1.5">
                        <label for="office_hours" class="block text-xs font-bold text-gray-600 uppercase">Office Timing Hours</label>
                        <textarea name="office_hours" id="office_hours" rows="3"
                                  class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-sky focus:ring-0 outline-none text-sm resize-none"
                                  placeholder="e.g. Mon - Fri: 8:30 AM - 3:30 PM&#10;Saturday: 9:00 AM - 1:00 PM">{{ old('office_hours', $settings->office_hours) }}</textarea>
                        <p class="text-[10px] text-gray-400">Enter timing hours shown on the public Contact page. Supports multiple lines.</p>
                        @error('office_hours') <p class="text-xs text-brand-orange font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Logo Section -->
            <div class="space-y-4 pt-4">
                <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-2">School Logo</h3>
                
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
                    <!-- Logo Preview -->
                    <div class="w-20 h-20 rounded-2xl bg-gray-100 border border-gray-200 flex items-center justify-center overflow-hidden shrink-0">
                        @if($settings->logo_path)
                            <img src="{{ asset('storage/' . $settings->logo_path) }}" alt="School Logo" class="w-full h-full object-contain">
                        @else
                            <i data-lucide="image" class="w-8 h-8 text-gray-400"></i>
                        @endif
                    </div>
                    
                    <!-- File Upload -->
                    <div class="space-y-1.5 flex-grow">
                        <label for="logo" class="block text-xs font-bold text-gray-600 uppercase">Upload New Logo (JPG, PNG, SVG - Max 2MB)</label>
                        <input type="file" name="logo" id="logo"
                               class="w-full px-4 py-2 rounded-xl border border-gray-200 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200 cursor-pointer">
                        @error('logo') <p class="text-xs text-brand-orange font-semibold mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Save Button -->
            <div class="pt-6 flex justify-end border-t border-gray-100">
                <button type="submit" class="px-8 py-3.5 bg-brand-sky hover:bg-brand-sky-dark text-white font-bold rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
                    Save Settings
                </button>
            </div>
        </form>
    </div>
@endsection
