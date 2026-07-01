<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | {{ $siteSettings->school_name }}</title>
    
    <!-- Vite CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@0/dist/umd/lucide.js"></script>
</head>
<body class="bg-brand-cream-light min-h-screen flex items-center justify-center p-4" data-gramm="false" data-enable-grammarly="false">

    <div class="w-full max-w-md">
        <!-- Logo / Title -->
        <div class="text-center mb-8 space-y-3">
            <div class="inline-flex items-center justify-center bg-brand-sky text-white p-3.5 rounded-2xl shadow-lg">
                <i data-lucide="lock" class="w-8 h-8"></i>
            </div>
            <span class="text-lg font-bold text-brand-sky font-playful tracking-wide block uppercase mb-1">{{ $siteSettings->school_name }}</span>
            <h1 class="text-3xl font-extrabold text-gray-900 font-playful tracking-tight">Admin Dashboard</h1>
            <p class="text-sm text-gray-500 font-medium">Please sign in to manage Graceheart Preschool</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-brand-cream-dark/30">
            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
                @csrf
                
                <!-- Email -->
                <div class="space-y-1.5">
                    <label for="email" class="block text-sm font-bold text-gray-700 font-playful">Email Address</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </span>
                        <input type="email" name="email" id="email" required autofocus value="{{ old('email') }}"
                               class="w-full pl-11 pr-5 py-3.5 rounded-2xl border-2 border-brand-cream-dark/30 focus:border-brand-sky focus:ring-0 outline-none transition-all duration-300 text-sm placeholder-gray-400"
                               placeholder="admin@graceheart.com">
                    </div>
                </div>

                <!-- Password -->
                <div class="space-y-1.5">
                    <label for="password" class="block text-sm font-bold text-gray-700 font-playful">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                            <i data-lucide="key-round" class="w-4 h-4"></i>
                        </span>
                        <input type="password" name="password" id="password" required
                               class="w-full pl-11 pr-5 py-3.5 rounded-2xl border-2 border-brand-cream-dark/30 focus:border-brand-sky focus:ring-0 outline-none transition-all duration-300 text-sm placeholder-gray-400"
                               placeholder="••••••••">
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center space-x-2 text-sm text-gray-600 cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="rounded-lg border-gray-300 text-brand-sky focus:ring-brand-sky cursor-pointer">
                        <span>Remember me</span>
                    </label>
                </div>

                <!-- Error Display -->
                @if($errors->any())
                    <div class="p-4 bg-brand-orange-light/40 border border-brand-orange/20 text-brand-orange-dark text-xs font-semibold rounded-2xl flex items-start space-x-2">
                        <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 mt-0.5"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <!-- Submit Button -->
                <div class="pt-2">
                    <button type="submit" class="w-full py-4 bg-brand-sky hover:bg-brand-sky-dark text-white font-bold rounded-2xl shadow-md hover:shadow-lg transition-all duration-300 flex items-center justify-center space-x-2">
                        <span>Sign In</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </div>
            </form>
        </div>

        <!-- Back to site -->
        <div class="text-center mt-6">
            <a href="{{ route('home') }}" class="text-sm text-gray-500 hover:text-brand-sky transition-colors flex items-center justify-center space-x-1 font-semibold">
                <i data-lucide="chevron-left" class="w-4 h-4"></i>
                <span>Back to public site</span>
            </a>
        </div>
    </div>

    <!-- Initialize Lucide Icons -->
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
