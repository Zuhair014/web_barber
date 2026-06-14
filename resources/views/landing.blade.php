<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Cukur | Booking Barbershop Modern</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --primary: #1E5EFF;
            --primary-light: rgba(30, 94, 255, 0.15);
            --secondary: #E63946;
            --dark: #0f172a;
            --light: #f8fafc;
            --muted: #94a3b8;
        }
        
        body { 
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; 
            background: radial-gradient(circle at top right, #1e293b 0%, var(--dark) 100%); 
            color: var(--light); 
            overflow-x: hidden;
        }

        /* Smooth Scroll */
        html { scroll-behavior: smooth; }

        /* Navbar Customization */
        .navbar {
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .hero { min-height: 85vh; display: flex; align-items: center; }

        /* Card Enhancement dengan Glassmorphism Premium */
        .glass-card { 
            background: rgba(30, 41, 59, 0.7); 
            color: var(--light); 
            border: 1px solid rgba(255, 255, 255, 0.08); 
            border-radius: 1.25rem; 
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        
        .glass-card:hover {
            transform: translateY(-8px);
            border-color: rgba(30, 94, 255, 0.4);
            box-shadow: 0 30px 60px rgba(30, 94, 255, 0.15);
            background: rgba(30, 41, 59, 0.85);
        }

        .badge-soft { 
            background: var(--primary-light); 
            color: #60a5fa; 
            border: 1px solid rgba(96, 165, 251, 0.2); 
        }

        /* Tombol Gradasi Lebih Halus */
        .btn-warning { 
            background: linear-gradient(135deg, var(--secondary) 0%, #b91c1c 100%); 
            border: none; 
            color: var(--light);
            font-weight: 600;
            box-shadow: 0 4px 14px rgba(230, 57, 70, 0.4);
            transition: all 0.3s ease;
        }
        
        .btn-warning:hover {
            background: linear-gradient(135deg, #f87171 0%, var(--secondary) 100%);
            color: var(--light);
            transform: scale(1.03);
            box-shadow: 0 6px 20px rgba(230, 57, 70, 0.6);
        }

        .btn-outline-light { 
            color: var(--light); 
            border-color: rgba(255, 255, 255, 0.25); 
            font-weight: 500;
        }
        
        .btn-outline-light:hover { 
            background: rgba(255, 255, 255, 0.08); 
            color: var(--light); 
            border-color: var(--light);
        }

        .text-gold { color: #38bdf8; font-size: 1.15rem; }
        
        .section-title { 
            letter-spacing: 0.15em; 
            text-transform: uppercase; 
            font-size: .85rem; 
            color: var(--secondary); 
            font-weight: 700;
        }

        .service-icon { 
            width: 48px; 
            height: 48px; 
            border-radius: 12px; 
            display: grid; 
            place-items: center; 
            background: var(--primary-light); 
            color: #38bdf8; 
            font-weight: 700; 
        }

        /* Mengganti teks kusam menjadi terang benderang */
        .text-custom-muted { color: var(--muted) !important; }

        /* Floating Animation untuk Gambar Hero */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
        .animated-hero-img {
            animation: float 5s ease-in-out infinite;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background: rgba(15, 23, 42, 0.85); border-bottom: 1px solid rgba(255, 255, 255, 0.06);">
  <div class="container py-2">
    <a class="navbar-brand fw-bold fs-3 d-flex align-items-center gap-2" href="{{ route('home') }}">
      <i class="bi bi-scissors text-danger"></i> Ruang Cukur
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3 mt-3 mt-lg-0">
        <li class="nav-item"><a class="nav-link" href="#services">Layanan</a></li>
        <li class="nav-item"><a class="nav-link" href="#barbers">Barber</a></li>
        <li class="nav-item"><a class="nav-link me-lg-2" href="#booking">Booking</a></li>
        @auth
          @if (Auth::user()->role === 'admin')
            <li class="nav-item mb-2 mb-lg-0"><a class="btn btn-outline-light btn-sm w-100 px-3" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-1"></i> Admin</a></li>
          @endif
          <li class="nav-item mb-2 mb-lg-0"><a class="btn btn-warning btn-sm w-100 px-3" href="{{ url('/dashboard') }}"><i class="bi bi-person me-1"></i> Dashboard</a></li>
        @else
          <li class="nav-item mb-2 mb-lg-0"><a class="btn btn-outline-light btn-sm w-100 px-3" href="{{ route('login') }}">Masuk</a></li>
          <li class="nav-item mb-2 mb-lg-0"><a class="btn btn-warning btn-sm w-100 px-3" href="{{ route('register') }}">Daftar</a></li>
        @endauth
      </ul>
    </div>
  </div>
</nav>

<header class="hero">
  <div class="container py-5">
    <div class="row align-items-center g-5">
      <article class="col-lg-7 text-center text-lg-start">
        <span class="badge rounded-pill badge-soft px-3 py-2 mb-3 fs-7 fw-medium">
            <i class="bi bi-stars text-warning me-1"></i> Barbershop Modern • Booking Cepat • Kualitas Premium
        </span>
        <h1 class="display-4 fw-extrabold lh-sm mb-3 text-white">
            Gaya Rambut Rapi, <br class="d-none d-md-block"> Tanpa Perlu Antre Lama.
        </h1>
        <p class="lead text-custom-muted mb-4 fs-5" style="max-width: 600px;">
            Pilih layanan haircut terbaik Anda, tentukan barber profesional favorit, dan atur waktu kedatangan hanya dalam hitungan detik. 
        </p>
        <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3 mb-5">
          <a href="{{ route('booking.create') }}" class="btn btn-warning btn-lg px-4 py-3 fs-6"><i class="bi bi-calendar-check me-2"></i>Booking Sekarang</a>
          <a href="#services" class="btn btn-outline-light btn-lg px-4 py-3 fs-6">Lihat Semua Layanan</a>
        </div>
        <div class="d-flex gap-2 justify-content-center justify-content-lg-start flex-wrap">
          <span class="badge bg-secondary-subtle text-white-50 border border-secondary-subtle px-3 py-2 rounded-3"><i class="bi bi-check2-circle text-success me-1"></i> 3 Layanan Unggulan</span>
          <span class="badge bg-secondary-subtle text-white-50 border border-secondary-subtle px-3 py-2 rounded-3"><i class="bi bi-check2-circle text-success me-1"></i> 2 Barber Profesional</span>
          <span class="badge bg-secondary-subtle text-white-50 border border-secondary-subtle px-3 py-2 rounded-3"><i class="bi bi-check2-circle text-success me-1"></i> Dashboard Realtime</span>
        </div>
      </article>
      
      <article class="col-lg-5 d-none d-lg-block text-center animated-hero-img">
         <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 500" width="100%" height="auto">
            <circle cx="250" cy="250" r="200" fill="none" stroke="rgba(30, 94, 255, 0.2)" stroke-width="4" stroke-dasharray="10 10"/>
            <circle cx="250" cy="250" r="170" fill="url(#grad)" opacity="0.15"/>
            <defs>
               <linearGradient id="grad" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" style="stop-color:var(--primary);stop-opacity:1" />
                  <stop offset="100%" style="stop-color:var(--secondary);stop-opacity:1" />
               </linearGradient>
            </defs>
            <rect x="235" y="100" width="30" height="260" rx="15" fill="#f8fafc" stroke="#1e293b" stroke-width="8"/>
            <path d="M235,130 L265,160 M235,170 L265,200 M235,210 L265,240 M235,250 L265,280 M235,290 L265,320" stroke="#e63946" stroke-width="12" stroke-linecap="round"/>
            <path d="M235,150 L265,180 M235,190 L265,220 M235,230 L265,260 M235,270 L265,300 M235,310 L265,340" stroke="#1e5eff" stroke-width="12" stroke-linecap="round"/>
            <rect x="235" y="100" width="30" height="260" rx="15" fill="none" stroke="#1e293b" stroke-width="8"/>
            <path d="M220,100 L280,100 M220,360 L280,360" stroke="#94a3b8" stroke-width="12" stroke-linecap="round"/>
            <circle cx="250" cy="80" r="20" fill="#cbd5e1" stroke="#94a3b8" stroke-width="4"/>
         </svg>
      </article>
    </div>
  </div>
</header>

<main class="container py-4">
  <section id="services" class="my-5 pt-4">
    <div class="text-center mb-5">
        <div class="section-title mb-2">Menu Layanan</div>
        <h2 class="h2 fw-bold text-white">Pilih Layanan Terbaik Kami</h2>
        <p class="text-custom-muted">Semua perawatan sudah termasuk cuci rambut dan pijat rileksasi ringan.</p>
    </div>
    <div class="row g-4">
      @foreach($services as $service)
        <article class="col-md-4">
          <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
              <div class="d-flex align-items-center gap-3 mb-4">
                <div class="service-icon"><i class="bi bi-scissors"></i></div>
                <div>
                  <h3 class="h5 fw-bold text-white mb-1">{{ $service->name }}</h3>
                  <span class="badge bg-dark text-info border border-info-subtle small"><i class="bi bi-clock me-1"></i>{{ $service->duration_minutes }} Menit</span>
                </div>
              </div>
              <p class="text-custom-muted mb-4 fs-6 style="line-height: 1.6;">{{ $service->description }}</p>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-3 border-top border-secondary-subtle">
              <span class="fw-bold text-gold">Rp {{ number_format($service->price, 0, ',', '.') }}</span>
              <a href="{{ route('booking.create') }}" class="btn btn-outline-light btn-sm px-3 py-1.5"><i class="bi bi-cart-plus me-1"></i>Pesan</a>
            </div>
          </div>
        </article>
      @endforeach
    </div>
  </section>

  <section id="barbers" class="my-5 pt-5">
    <div class="text-center mb-5">
        <div class="section-title mb-2">Barber Expert</div>
        <h2 class="h2 fw-bold text-white">Dilayani Oleh Barber Profesional</h2>
        <p class="text-custom-muted">Pakar pemotong rambut berpengalaman yang siap mewujudkan potongan impianmu.</p>
    </div>
    <div class="row g-4">
      @foreach($barbers as $barber)
        <article class="col-md-6">
          <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-start mb-3">
              <div class="d-flex align-items-center gap-3">
                 <div class="bg-danger-subtle text-danger rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; font-size: 1.5rem;">
                     <i class="bi bi-person-workspace"></i>
                 </div>
                 <div>
                    <h3 class="h5 fw-bold text-white mb-1">{{ $barber->name }}</h3>
                    <p class="text-warning small fw-medium mb-0"><i class="bi bi-star-fill me-1"></i>Spesialis: {{ $barber->specialty }}</p>
                 </div>
              </div>
              <span class="badge badge-soft px-3 py-2 rounded-3"><i class="bi bi-award me-1"></i>{{ $barber->experience_years }} Tahun</span>
            </div>
            <p class="text-custom-muted mt-2 mb-0" style="font-style: italic; line-height: 1.6;">"{{ $barber->bio }}"</p>
          </div>
        </article>
      @endforeach
    </div>
  </section>

  <section id="booking" class="my-5 pt-5">
    <div class="glass-card p-4 p-lg-5" style="background: linear-gradient(135deg, rgba(30,94,255,0.15) 0%, rgba(15,23,42,0.8) 100%); border-color: rgba(30, 94, 255, 0.3);">
      <div class="row g-4 align-items-center">
        <article class="col-lg-8 text-center text-lg-start">
          <div class="section-title mb-2">Reservasi Online</div>
          <h2 class="h3 fw-bold text-white mb-3">Mulai Amankan Slot Cukurmu Sekarang</h2>
          <p class="text-custom-muted mb-0 fs-6" style="max-width: 680px;">Sistem reservasi kami terintegrasi secara otomatis ke panel admin. Dapatkan kemudahan mengubah jadwal dan pantau antrean secara fleksibel.</p>
        </article>
        <article class="col-lg-4 text-center text-lg-end">
          <a href="{{ route('booking.create') }}" class="btn btn-warning btn-lg px-4 py-3"><i class="bi bi-pencil-square me-2"></i>Isi Formulir Booking</a>
        </article>
      </div>
    </div>
  </section>
</main>

<footer class="py-5 text-center text-custom-muted small border-top border-secondary-subtle mt-5" style="background: #090d16;">
    <div class="container">
        <p class="mb-2 text-white fw-medium">Ruang Cukur App &copy; {{ date('Y') }}</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>