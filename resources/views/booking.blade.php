<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Cukur | Booking Barbershop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            /* Tema Gelap & Emas Premium */
            --dark-bg: #0f172a;
            --dark-panel: rgba(30, 41, 59, 0.6);
            --amber-gold: #f59e0b;
            --amber-hover: #d97706;
            --text-light: #f8fafc;
            --text-muted: #94a3b8;
        }
        
        body { 
            background: #0f172a;
            background-image: radial-gradient(circle at top right, #1e293b 0%, #0f172a 100%); 
            color: var(--text-light); 
            font-family: 'Segoe UI', sans-serif;
            min-h-screen: 100vh;
        }

        /* Desain Glassmorphic Sesuai Dashboard & Login */
        .glass-card { 
            background: var(--dark-panel); 
            color: var(--text-light); 
            border: 1px solid rgba(255, 255, 255, 0.08); 
            border-radius: 1.5rem; 
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        /* Kustomisasi Input Form Bertema Gelap */
        .form-label {
            color: var(--text-muted);
            font-size: 0.875rem;
            font-weight: 500;
        }

        .form-control, .form-select { 
            background: rgba(15, 23, 42, 0.6); 
            color: var(--text-light) !important; 
            border: 1px solid rgba(255, 255, 255, 0.12); 
            border-radius: 0.75rem;
            padding: 0.65rem 1rem;
            transition: all 0.2s ease;
        }

        .form-control:focus, .form-select:focus {
            background: rgba(15, 23, 42, 0.8);
            border-color: var(--amber-gold);
            box-shadow: 0 0 0 0.25rem rgba(245, 158, 11, 0.15);
        }

        .form-control::placeholder { 
            color: rgba(148, 163, 184, 0.4); 
        }

        /* Mengubah warna opsi dropdown bawaan browser agar tidak putih silau */
        .form-select option {
            background-color: #1e293b;
            color: var(--text-light);
        }

        /* Tombol Emas Gradasi */
        .btn-gold { 
            background: linear-gradient(135deg, var(--amber-gold), var(--amber-hover)); 
            border: none; 
            color: #0f172a; 
            font-weight: 700;
            border-radius: 0.75rem;
            transition: all 0.2s ease;
        }
        
        .btn-gold:hover {
            background: linear-gradient(135deg, #fbbf24, var(--amber-gold));
            color: #0f172a;
            transform: translateY(-1px);
        }

        /* Tombol Kembali Transparan */
        .btn-outline-custom { 
            color: var(--text-muted); 
            border: 1px solid rgba(255, 255, 255, 0.12); 
            background: rgba(255, 255, 255, 0.03);
            border-radius: 0.5rem;
        }
        
        .btn-outline-custom:hover { 
            background: rgba(255, 255, 255, 0.08); 
            color: var(--text-light); 
            border-color: rgba(255, 255, 255, 0.2);
        }

        .badge-amber {
            background: rgba(245, 158, 11, 0.1);
            color: var(--amber-gold);
            border: 1px solid rgba(245, 158, 11, 0.2);
        }

        .text-muted-custom {
            color: var(--text-muted) !important;
        }
    </style>
</head>
<body>
<div class="container py-5">
  <div class="row g-4 align-items-center">
    
    <section class="col-lg-5">
      <a href="{{ route('home') }}" class="btn btn-outline-custom btn-sm mb-3">← Kembali ke beranda</a>
      
      <div class="glass-card p-4">
        <div class="d-flex align-items-center gap-3 mb-3">
          <div class="rounded-4 d-flex align-items-center justify-content-center bg-slate-900 border border-secondary border-0" style="width:64px; height:64px; background: rgba(15, 23, 42, 0.8); border: 1px solid rgba(255,255,255,0.08) !important;">
            <svg class="w-7 h-7 text-warning" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" style="width: 32px; height: 32px;" xmlns="http://www.w3.org/2000/svg">
                <path d="M6 18L18 7" />
                <path d="M6 6L18 17" />
                <circle cx="5" cy="18" r="2" />
                <circle cx="5" cy="6" r="2" />
                <circle cx="12" cy="12" r="0.7" fill="currentColor" />
            </svg>
          </div>
          <div>
            <p class="text-warning small mb-0 text-uppercase fw-bold tracking-wider" style="font-size: 0.75rem;">Ruang Cukur</p>
            <h1 class="h3 fw-bold mb-0 text-white">Form Booking</h1>
          </div>
        </div>
        <p class="text-muted-custom mb-4 small">Isi data singkat, pilih barber favorit, dan tentukan jadwal yang Anda inginkan.</p>
        
        <ul class="list-unstyled d-grid gap-3 mb-0">
          <li class="d-flex gap-3">
            <span class="badge badge-amber d-flex align-items-center justify-content-center" style="width: 24px; height: 24px; font-weight: 700;">1</span>
            <div><strong class="text-white">Input data pelanggan</strong><br><small class="text-muted-custom">Nama, email, dan nomor kontak aktif.</small></div>
          </li>
          <li class="d-flex gap-3">
            <span class="badge badge-amber d-flex align-items-center justify-content-center" style="width: 24px; height: 24px; font-weight: 700;">2</span>
            <div><strong class="text-white">Pilih layanan & barber</strong><br><small class="text-muted-custom">Sesuaikan dengan kebutuhan grooming Anda.</small></div>
          </li>
          <li class="d-flex gap-3">
            <span class="badge badge-amber d-flex align-items-center justify-content-center" style="width: 24px; height: 24px; font-weight: 700;">3</span>
            <div><strong class="text-white">Konfirmasi jadwal</strong><br><small class="text-muted-custom">Booking otomatis terdata langsung di sistem admin.</small></div>
          </li>
        </ul>
      </div>
    </section>

    <section class="col-lg-7">
      <div class="glass-card p-4 p-lg-5">
        @if (session('success'))
          <div class="alert alert-success bg-emerald-500/10 border border-emerald-500/20 text-success rounded-3 mb-4">{{ session('success') }}</div>
        @endif

        <form action="{{ route('booking.store') }}" method="POST">
          @csrf
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nama Lengkap</label>
              <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" required value="{{ old('name') }}" placeholder="Masukkan nama Anda">
              @error('name')<div class="invalid-feedback d-block text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            
            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" required value="{{ old('email') }}" placeholder="nama@email.com">
              @error('email')<div class="invalid-feedback d-block text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            
            <div class="col-md-6">
              <label class="form-label">Nomor HP</label>
              <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" required value="{{ old('phone') }}" placeholder="Contoh: 081234567xxx">
              @error('phone')<div class="invalid-feedback d-block text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            
            <div class="col-md-6">
              <label class="form-label">Layanan</label>
              <select name="service_id" class="form-select @error('service_id') is-invalid @enderror" required>
                <option value="" style="color: #64748b;">Pilih layanan treatment</option>
                @foreach($services as $service)
                  <option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>{{ $service->name }} (Rp {{ number_format($service->price, 0, ',', '.') }})</option>
                @endforeach
              </select>
              @error('service_id')<div class="invalid-feedback d-block text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            
            <div class="col-md-6">
              <label class="form-label">Barber Expert</label>
              <select name="barber_id" class="form-select @error('barber_id') is-invalid @enderror" required>
                <option value="">Pilih barber andalan</option>
                @foreach($barbers as $barber)
                  <option value="{{ $barber->id }}" @selected(old('barber_id') == $barber->id)>{{ $barber->name }} - {{ $barber->specialty }}</option>
                @endforeach
              </select>
              @error('barber_id')<div class="invalid-feedback d-block text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            
            <div class="col-md-6">
              <label class="form-label">Tanggal Booking</label>
              <input type="date" name="booking_date" class="form-control @error('booking_date') is-invalid @enderror" required value="{{ old('booking_date') }}">
              @error('booking_date')<div class="invalid-feedback d-block text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            
            <div class="col-12">
              <label class="form-label">Jam Operasional</label>
              <select name="booking_time" class="form-select @error('booking_time') is-invalid @enderror" required>
                <option value="">Tentukan waktu kedatangan</option>
                <option value="09:00" @selected(old('booking_time') == '09:00')>09.00 WIB</option>
                <option value="10:30" @selected(old('booking_time') == '10:30')>10.30 WIB</option>
                <option value="12:00" @selected(old('booking_time') == '12:00')>12.00 WIB</option>
                <option value="14:00" @selected(old('booking_time') == '14:00')>14.00 WIB</option>
                <option value="16:00" @selected(old('booking_time') == '16:00')>16.00 WIB</option>
                <option value="18:30" @selected(old('booking_time') == '18:30')>18.30 WIB</option>
              </select>
              @error('booking_time')<div class="invalid-feedback d-block text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            
            <div class="col-12">
              <label class="form-label">Catatan Tambahan (opsional)</label>
              <textarea name="notes" rows="3" class="form-control" placeholder="Contoh: Ingin potongan model Fade, cukur kumis sekalian, dll.">{{ old('notes') }}</textarea>
            </div>
            
            <div class="col-12 pt-2">
              <button type="submit" class="btn btn-gold btn-lg w-100 py-2.5 text-uppercase tracking-wider text-sm">Konfirmasi Amankan Antrean</button>
            </div>
          </div>
        </form>
      </div>
    </section>

  </div>
</div>
</body>
</html>