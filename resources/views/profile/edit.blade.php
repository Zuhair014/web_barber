<x-app-layout>
    {{-- Gaya CSS Pintas: Mengubah paksa tema tanpa merusak fungsi komponen Blade --}}
    <style>
        /* 1. Latar Belakang Utama */
        body, html, #app, .min-h-screen, nav, header {
            background: #0f172a !important;
            background-image: radial-gradient(circle at top right, #1e293b 0%, #0f172a 100%) !important;
            color: #f8fafc !important;
        }

        /* 2. Mengubah Judul dan Deskripsi Bawaan Breeze menjadi Terang */
        h2, .text-gray-900 { color: #ffffff !important; font-weight: 700 !important; }
        p, .text-gray-600, .text-gray-800 { color: #94a3b8 !important; }

        /* 3. Panel Kotak Pembungkus (Glassmorphism) */
        .bg-white, .glass-panel {
            background: rgba(30, 41, 59, 0.4) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.06) !important;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3) !important;
        }

        /* 4. Mengubah Kotak Input Menjadi Gelap */
        input[type="text"], input[type="email"], input[type="password"] {
            background-color: rgba(15, 23, 42, 0.6) !important;
            border-color: #334155 !important;
            color: #ffffff !important;
            border-radius: 0.75rem !important;
        }
        input[type="text"]:focus, input[type="email"]:focus, input[type="password"]:focus {
            border-color: #f59e0b !important;
            --tw-ring-color: rgba(245, 158, 11, 0.2) !important;
        }

        /* 5. Mengubah Label */
        label, .text-gray-700 { color: #94a3b8 !important; font-weight: 500 !important; }

        /* 6. Mengubah Tombol Save Menjadi Emas Amber */
        button[type="submit"]:not(.bg-red-600), .inline-flex.items-center.px-4.py-2.bg-gray-800 {
            background: linear-gradient(135deg, #f59e0b, #d97706) !important;
            color: #0f172a !important;
            font-weight: 700 !important;
            border-radius: 0.75rem !important;
            border: none !important;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-size: 0.75rem;
            transition: all 0.15s ease !important;
        }
        button[type="submit"]:not(.bg-red-600):hover {
            background: linear-gradient(135deg, #fbbf24, #f59e0b) !important;
            transform: translateY(-1px);
        }

        /* Border navigasi atas */
        nav, header { border-color: rgba(255, 255, 255, 0.08) !important; }
    </style>

    <x-slot name="header">
        <h2 class="font-bold text-xl text-white leading-tight flex items-center gap-2">
            <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            {{ __('Account Settings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Tombol Kembali Ke Dashboard -->
            <div class="flex justify-start px-4 sm:px-0">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-700 bg-slate-800/40 px-4 py-2 text-xs font-bold text-slate-300 tracking-wide uppercase transition-all hover:bg-slate-800 hover:text-white">
                    &larr; Dashboard
                </a>
            </div>

            <!-- Bagian 1: Informasi Profil -->
            <div class="p-6 sm:p-8 glass-panel shadow sm:rounded-2xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Bagian 2: Update Password -->
            <div class="p-6 sm:p-8 glass-panel shadow sm:rounded-2xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Bagian 3: Hapus Akun -->
            <div class="p-6 sm:p-8 glass-panel shadow sm:rounded-2xl">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>