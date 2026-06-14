<x-guest-layout>
    {{-- Memaksa seluruh area background luar guest-layout menjadi hitam-slate mewah --}}
    <style>
        body, html, .min-h-screen {
            background: #0f172a !important;
            background-image: radial-gradient(circle at top right, #1e293b 0%, #0f172a 100%) !important;
            color: #f8fafc !important;
        }
        /* Mengubah kotak putih pembungkus form menjadi Glassmorphism */
        .min-h-screen > div:nth-child(2) {
            background: rgba(30, 41, 59, 0.6) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3) !important;
            border-radius: 1.5rem !important;
        }
        /* Menyesuaikan warna label teks bawaan Breeze */
        label {
            color: #94a3b8 !important;
            font-size: 0.875rem;
            font-weight: 500;
        }
    </style>

    <!-- Header Judul Bertema Barbershop -->
    <div class="text-center mb-6">
        <h2 class="text-2xl font-extrabold text-white tracking-tight flex items-center justify-center gap-2">
            <svg class="w-7 h-7 text-amber-500 animate-pulse" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
    <!-- Bilah Pisau Gunting Kiri -->
    <path d="M6 18L18 7" />
    
    <!-- Bilah Pisau Gunting Kanan -->
    <path d="M6 6L18 17" />
    
    <!-- Lingkaran Pegangan Kiri Bawah -->
    <circle cx="5" cy="18" r="2" />
    
    <!-- Lingkaran Pegangan Kiri Atas -->
    <circle cx="5" cy="6" r="2" />
    
    <!-- Titik Sekrup/Engsel Tengah Gunting -->
    <circle cx="12" cy="12" r="0.7" fill="currentColor" />
</svg>
            Ruang Cukur
        </h2>
        <p class="text-xs text-slate-400 mt-1">Masuk ke akun Anda untuk mulai manajemen antrean</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" 
                class="block mt-1 w-full bg-slate-950/60 border-slate-700 text-white placeholder-slate-500 rounded-xl px-4 py-2.5 focus:border-amber-500 focus:ring-amber-500/20 transition-all" 
                type="email" 
                name="email" 
                :value="old('email')" 
                placeholder="nama@email.com"
                required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-rose-400" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" 
                class="block mt-1 w-full bg-slate-950/60 border-slate-700 text-white placeholder-slate-500 rounded-xl px-4 py-2.5 focus:border-amber-500 focus:ring-amber-500/20 transition-all"
                type="password"
                name="password"
                placeholder="••••••••"
                required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-rose-400" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-slate-700 bg-slate-950 text-amber-500 shadow-sm focus:ring-amber-500/30" name="remember">
                <span class="ms-2 text-xs text-slate-400 hover:text-slate-300 transition-colors">{{ __('Ingat Saya') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-xs text-amber-500 hover:text-amber-400 font-medium transition-colors" href="{{ route('password.request') }}">
                    {{ __('Lupa Password?') }}
                </a>
            @endif
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit" class="w-full flex justify-center items-center rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 px-4 py-3 text-sm font-bold text-slate-950 shadow-lg shadow-amber-500/10 hover:from-amber-400 hover:to-amber-500 transform hover:-translate-y-0.5 active:translate-y-0 transition-all duration-150">
                {{ __('Masuk ke Aplikasi') }}
            </button>
        </div>
    </form>
</x-guest-layout>