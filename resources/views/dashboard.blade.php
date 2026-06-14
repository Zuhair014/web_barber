<x-app-layout>
    {{-- Memaksa seluruh area layout, navbar, dan body di luar slot menjadi satu tema gelap --}}
    <style>
        body, html, #app, .min-h-screen, nav, header {
            background: #0f172a !important; /* Warna Dark Slate */
            background-image: radial-gradient(circle at top right, #1e293b 0%, #0f172a 100%) !important;
            color: #f8fafc !important;
        }
        /* Menghilangkan border putih/terang bawaan Breeze */
        nav, header, .border-b, .border-gray-100 {
            border-color: rgba(255, 255, 255, 0.08) !important;
        }
        /* Memaksa teks navigasi menu atas berwarna terang */
        nav a, nav button, .text-gray-500, .text-gray-700 {
            color: #94a3b8 !important;
        }
        nav a:hover, nav button:hover {
            color: #ffffff !important;
        }
        .glass-panel {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
    </style>

    <x-slot name="header">
        <h2 class="font-bold text-xl text-white leading-tight flex items-center gap-2">
            <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            Dashboard Pelanggan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            {{-- Notifikasi Khusus jika Mode Masuk adalah Akun Admin --}}
            @if(Auth::user()->role === 'admin')
                <div class="rounded-xl bg-blue-500/10 border border-blue-500/30 p-4 text-sm text-blue-400 flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between shadow-lg backdrop-blur-md">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        <span>Anda sedang mengakses halaman ini dalam <strong class="text-blue-300">Mode Panel Pelanggan</strong>.</span>
                    </div>
                    <a href="{{ route('admin.dashboard') }}" class="font-semibold text-blue-400 hover:text-blue-300 transition-colors flex items-center gap-1">
                        Kembali ke Panel Utama Admin 
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l7-7m-7 7H3"></path></svg>
                    </a>
                </div>
            @endif

            {{-- Welcome Card --}}
            <div class="glass-panel overflow-hidden shadow-2xl rounded-2xl transition-all duration-300 hover:border-amber-500/20">
                <div class="p-6">
                    <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                        <div>
                            <p class="text-xs uppercase tracking-[0.25em] text-amber-500 font-bold">Ruang Cukur App</p>
                            <h3 class="text-2xl font-bold text-white mt-1">Halo, {{ Auth::user()->name }} 👋</h3>
                            <p class="mt-1.5 text-slate-400 text-sm max-w-2xl">Pantau berkala status antrean reservasi treatment rambut Anda, lakukan pemesanan jam baru, atau kelola pengaturan profil.</p>
                        </div>
                        
                        {{-- Grouping Navigasi Tombol Aksi --}}
                        <div class="flex flex-wrap gap-3">
                            {{-- Tombol Kembali ke Beranda --}}
                            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-700 bg-slate-800/50 px-4 py-2.5 text-sm font-semibold text-slate-300 shadow transition-all hover:bg-slate-800 hover:text-white">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                </svg>
                                Beranda Utama
                            </a>

                            <a href="{{ route('booking.create') }}" class="inline-flex items-center rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 px-4 py-2.5 text-sm font-bold text-slate-950 shadow-lg shadow-amber-500/20 transition-all hover:from-amber-400 hover:to-amber-500 transform hover:-translate-y-0.5">
                                Buat Booking Baru
                            </a>
                            
                            @if (Auth::user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center rounded-xl border border-blue-500/30 bg-blue-500/10 px-4 py-2.5 text-sm font-semibold text-blue-400 shadow transition-all hover:bg-blue-500/20">
                                    Buka Admin Dashboard
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Statistik Grid --}}
            <div class="grid gap-4 md:grid-cols-3">
                <div class="glass-panel overflow-hidden shadow-xl rounded-2xl p-5 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Booking Anda</p>
                        <h4 class="mt-2 text-3xl font-extrabold text-white">{{ $bookings->count() }}</h4>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-800/80 text-slate-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    </div>
                </div>
                <div class="glass-panel overflow-hidden shadow-xl rounded-2xl p-5 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Status Menunggu</p>
                        <h4 class="mt-2 text-3xl font-extrabold text-amber-400">{{ $bookings->where('status', 'pending')->count() }}</h4>
                    </div>
                    <div class="p-3 rounded-xl bg-amber-500/10 text-amber-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <div class="glass-panel overflow-hidden shadow-xl rounded-2xl p-5 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Status Dikonfirmasi</p>
                        <h4 class="mt-2 text-3xl font-extrabold text-emerald-400">{{ $bookings->where('status', 'confirmed')->count() }}</h4>
                    </div>
                    <div class="p-3 rounded-xl bg-emerald-500/10 text-emerald-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
            </div>

            {{-- Data Table Section --}}
            <div class="glass-panel overflow-hidden shadow-2xl rounded-2xl">
                <div class="p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
                        <div>
                            <h3 class="text-lg font-bold text-white flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                Riwayat Log Antrean Anda
                            </h3>
                            <p class="text-xs text-slate-400 mt-0.5">Seluruh jejak transaksi pangkas rambut diurutkan dari yang terbaru.</p>
                        </div>
                        <a href="{{ route('booking.create') }}" class="text-xs font-bold text-amber-400 hover:text-amber-300 transition-colors flex items-center gap-1 self-start sm:self-auto bg-slate-800/80 px-3 py-1.5 rounded-lg border border-slate-700/50">
                            <span>+ Tambah Sesi Booking</span>
                        </a>
                    </div>

                    @if ($bookings->isEmpty())
                        <div class="rounded-xl border border-dashed border-slate-700 bg-slate-900/40 p-12 text-center text-slate-400">
                            <svg class="w-10 h-10 mx-auto text-slate-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            <span class="text-sm block">Anda belum memiliki jadwal booking terdaftar.</span>
                        </div>
                    @else
                        <div class="overflow-x-auto -mx-6 sm:mx-0">
                            <table class="min-w-full divide-y divide-slate-800 text-sm">
                                <thead class="bg-slate-900/50 text-left text-slate-400 uppercase text-[11px] font-bold tracking-wider">
                                    <tr>
                                        <th class="px-6 py-3.5">Layanan Treatment</th>
                                        <th class="px-6 py-3.5">Barber Expert</th>
                                        <th class="px-6 py-3.5">Waktu Operasional</th>
                                        <th class="px-6 py-3.5 text-center">Status Sesi</th>
                                        <th class="px-6 py-3.5 text-end">Total Biaya</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-800/60 bg-transparent">
                                    @foreach ($bookings as $booking)
                                        <tr class="hover:bg-white/[0.01] transition-colors">
                                            <td class="px-6 py-4">
                                                <span class="inline-flex items-center gap-1.5 rounded-lg bg-sky-500/10 px-2.5 py-1 text-xs font-semibold text-sky-400 border border-sky-500/20">
                                                    {{ $booking->service->name ?? '-' }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-slate-300 font-medium">
                                                <span class="flex items-center gap-1.5">
                                                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                                    {{ $booking->barber->name ?? '-' }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-slate-300">
                                                <div class="text-slate-200">{{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('d M Y') }}</div>
                                                <div class="text-[11px] text-slate-500 mt-0.5">Pukul {{ $booking->booking_time }} WIB</div>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                @php
                                                    $statusClass = match($booking->status) {
                                                        'confirmed' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                                                        'cancelled' => 'bg-rose-500/10 text-rose-400 border-rose-500/20',
                                                        default => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
                                                    };
                                                @endphp
                                                <span class="inline-block rounded-full px-3 py-1 text-xs font-semibold border {{ $statusClass }} shadow-sm">
                                                    {{ ucfirst($booking->status) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-end font-bold text-white">
                                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>