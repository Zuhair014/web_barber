<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Kontrol Admin | Ruang Cukur</title>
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
            --glass-bg: rgba(30, 41, 59, 0.7);
            --glass-border: rgba(255, 255, 255, 0.08);
        }
        
        body { 
            background: radial-gradient(circle at top right, #1e293b 0%, var(--dark) 100%); 
            color: var(--light); 
            font-family: 'Segoe UI', system-ui, sans-serif;
            min-height: 100vh;
        }

        /* Komponen Kartu Bertema Glassmorphism */
        .glass-card { 
            background: var(--glass-bg); 
            color: var(--light); 
            border: 1px solid var(--glass-border); 
            border-radius: 1.25rem; 
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.3s ease;
        }
        
        .glass-card:hover {
            border-color: rgba(30, 94, 255, 0.3);
        }

        /* Penyesuaian Elemen Tabel Pasca Tema Gelap */
        .table-custom {
            color: var(--light) !important;
        }
        .table-custom th {
            color: var(--muted);
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 600;
            border-bottom: 2px solid rgba(255, 255, 255, 0.1) !important;
        }
        .table-custom td {
            padding: 1rem 0.75rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .table-striped > tbody > tr:nth-of-type(odd) > * {
            --bs-table-color-type: var(--light);
            --bs-table-bg-type: rgba(255, 255, 255, 0.02);
        }

        /* Desain Komponen Input/Form Bergaya Gelap */
        .form-control {
            background-color: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: var(--light);
            border-radius: 0.75rem;
            padding: 0.625rem 1rem;
            transition: all 0.2s ease;
        }
        .form-control:focus {
            background-color: rgba(15, 23, 42, 0.85);
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(30, 94, 255, 0.25);
            color: var(--light);
        }
        .form-control::placeholder {
            color: #64748b;
        }

        /* Custom Badge */
        .badge-soft-info {
            background: var(--primary-light);
            color: #38bdf8;
            border: 1px solid rgba(56, 189, 248, 0.2);
        }

        /* Tombol-tombol */
        .btn-danger-grad {
            background: linear-gradient(135deg, var(--secondary) 0%, #b91c1c 100%);
            border: none;
            color: var(--light);
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(230, 57, 70, 0.3);
            border-radius: 0.75rem;
        }
        .btn-danger-grad:hover {
            background: linear-gradient(135deg, #f87171 0%, var(--secondary) 100%);
            color: var(--light);
        }
        
        .btn-outline-light-custom {
            color: var(--light);
            border-color: rgba(255, 255, 255, 0.2);
            border-radius: 0.75rem;
            transition: all 0.2s ease;
        }
        .btn-outline-light-custom:hover {
            background: rgba(255, 255, 255, 0.08);
            color: var(--light);
            border-color: var(--light);
        }
        .btn-outline-light-custom:hover .bi-arrow-left {
            transform: translateX(-4px);
        }
        .bi-arrow-left {
            display: inline-block;
            transition: transform 0.2s ease;
        }

        .text-custom-muted { color: var(--muted) !important; }
        .text-gold { color: #38bdf8; }
        
        /* Mengganti gaya pagination bawaan Laravel agar menyatu dengan tema gelap */
        .pagination .page-link {
            background-color: var(--glass-bg);
            border-color: var(--glass-border);
            color: var(--light);
        }
        .pagination .page-item.active .page-link {
            background-color: var(--primary);
            border-color: var(--primary);
        }
    </style>
</head>
<body>
<div class="container py-5">
  
  <header class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-5">
    <div>
      <a href="{{ url('/') }}" class="btn btn-outline-light-custom btn-sm mb-3 px-3 py-1.5">
         <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
      </a>
      <h1 class="h2 fw-bold mb-1 text-white d-flex align-items-center gap-2">
         <i class="bi bi-speedometer2 text-primary"></i> Dashboard Admin
      </h1>
      <p class="text-custom-muted mb-0">Kelola operasional data layanan, staf barber, dan pesanan masuk dari pelanggan.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
       <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-light-custom px-3 py-2">
          <i class="bi bi-calendar2-check me-2"></i>Booking Management
       </a>
       <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-light-custom px-3 py-2">
          <i class="bi bi-graph-up-arrow me-2"></i>Financial Report
       </a>
       <a href="{{ route('admin.settings.index') }}" class="btn btn-outline-light-custom px-3 py-2">
          <i class="bi bi-gear me-2"></i>Settings
       </a>
       <a href="{{ route('dashboard') }}" class="btn btn-outline-light-custom px-4 py-2">
          <i class="bi bi-person-circle me-2"></i>Ke Dashboard User
       </a>
    </div>
  </header>

  <section class="row g-4 mb-5">
    <div class="col-6 col-md-3">
       <div class="glass-card p-3 d-flex align-items-center gap-3">
          <div class="rounded-3 bg-primary-subtle text-primary p-3 d-none d-sm-block"><i class="bi bi-journal-bookmark fs-4"></i></div>
          <div>
             <small class="text-custom-muted d-block text-uppercase small fw-bold">Total Booking</small>
             <h2 class="h3 fw-bold mb-0 mt-1 text-white">{{ $bookings->total() }}</h2>
          </div>
       </div>
    </div>
    <div class="col-6 col-md-3">
       <div class="glass-card p-3 d-flex align-items-center gap-3">
          <div class="rounded-3 bg-warning-subtle text-warning p-3 d-none d-sm-block"><i class="bi bi-hourglass-split fs-4"></i></div>
          <div>
             <small class="text-custom-muted d-block text-uppercase small fw-bold">Menunggu</small>
             <h2 class="h3 fw-bold mb-0 mt-1 text-warning">{{ $bookings->where('status', 'pending')->count() }}</h2>
          </div>
       </div>
    </div>
    <div class="col-6 col-md-3">
       <div class="glass-card p-3 d-flex align-items-center gap-3">
          <div class="rounded-3 bg-success-subtle text-success p-3 d-none d-sm-block"><i class="bi bi-check-circle fs-4"></i></div>
          <div>
             <small class="text-custom-muted d-block text-uppercase small fw-bold">Dikonfirmasi</small>
             <h2 class="h3 fw-bold mb-0 mt-1 text-success">{{ $bookings->where('status', 'confirmed')->count() }}</h2>
          </div>
       </div>
    </div>
    <div class="col-6 col-md-3">
       <div class="glass-card p-3 d-flex align-items-center gap-3">
          <div class="rounded-3 bg-danger-subtle text-danger p-3 d-none d-sm-block"><i class="bi bi-x-circle fs-4"></i></div>
          <div>
             <small class="text-custom-muted d-block text-uppercase small fw-bold">Dibatalkan</small>
             <h2 class="h3 fw-bold mb-0 mt-1 text-danger">{{ $bookings->where('status', 'cancelled')->count() }}</h2>
          </div>
       </div>
    </div>
  </section>

  @if (session('success'))
    <div class="alert alert-success bg-success-subtle text-success border-success-subtle rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-check-circle-fill"></i> <div>{{ session('success') }}</div>
    </div>
  @endif

  <section class="row g-4 mb-5">
    <div class="col-lg-6">
      <div class="glass-card p-4">
        <h2 class="h5 fw-bold text-white mb-1"><i class="bi bi-scissors text-danger me-2"></i>Tambah Layanan Baru</h2>
        <p class="text-custom-muted small mb-4">Masukkan data katalog treatment jasa pangkas rambut baru.</p>
        
        <form action="{{ route('admin.services.store') }}" method="POST" class="row g-3">
          @csrf
          <div class="col-12">
             <input type="text" name="name" class="form-control" placeholder="Nama layanan (contoh: Haircut Premium)" required>
          </div>
          <div class="col-12">
             <textarea name="description" class="form-control" rows="2" placeholder="Tuliskan deskripsi singkat keuntungan layanan..."></textarea>
          </div>
          <div class="col-md-6">
             <div class="input-group">
                 <input type="number" name="duration_minutes" class="form-control" placeholder="Durasi" min="1" required>
                 <span class="input-group-text bg-dark border-secondary-subtle text-white-50">Menit</span>
             </div>
          </div>
          <div class="col-md-6">
             <div class="input-group">
                 <span class="input-group-text bg-dark border-secondary-subtle text-white-50">Rp</span>
                 <input type="number" name="price" class="form-control" placeholder="Harga" min="0" step="500" required>
             </div>
          </div>
          <div class="col-12 py-1">
             <div class="form-check form-switch">
                 <input class="form-check-input" type="checkbox" name="active" value="1" id="switchService" checked>
                 <label class="form-check-label text-white-50 small" for="switchService">Aktifkan layanan langsung di opsi pemesanan</label>
             </div>
          </div>
          <div class="col-12">
             <button type="submit" class="btn btn-danger-grad w-100 py-2.5">Simpan Layanan</button>
          </div>
        </form>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="glass-card p-4">
        <h2 class="h5 fw-bold text-white mb-1"><i class="bi bi-person-badge text-primary me-2"></i>Tambah Barber Expert</h2>
        <p class="text-custom-muted small mb-4">Daftarkan tenaga ahli penata rambut profesional baru Anda.</p>
        
        <form action="{{ route('admin.barbers.store') }}" method="POST" class="row g-3">
          @csrf
          <div class="col-12">
             <input type="text" name="name" class="form-control" placeholder="Nama lengkap barber" required>
          </div>
          <div class="col-12">
             <input type="text" name="specialty" class="form-control" placeholder="Keahlian spesifik (contoh: Fade Cut / Pompadour)" required>
          </div>
          <div class="col-md-6">
             <div class="input-group">
                 <input type="number" name="experience_years" class="form-control" placeholder="Pengalaman" min="0" required>
                 <span class="input-group-text bg-dark border-secondary-subtle text-white-50">Tahun</span>
             </div>
          </div>
          <div class="col-md-6">
             <input type="text" name="bio" class="form-control" placeholder="Quote / bio singkat singkat">
          </div>
          <div class="col-12 py-1">
             <div class="form-check form-switch">
                 <input class="form-check-input" type="checkbox" name="active" value="1" id="switchBarber" checked>
                 <label class="form-check-label text-white-50 small" for="switchBarber">Aktifkan status barber ketersediaan kerja</label>
             </div>
          </div>
          <div class="col-12">
             <button type="submit" class="btn btn-outline-light-custom w-100 py-2.5">Simpan Data Barber</button>
          </div>
        </form>
      </div>
    </div>
  </section>

  <section class="row g-4 mb-5">
    <div class="col-12">
      <div class="glass-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div>
            <h2 class="h5 fw-bold text-white mb-1"><i class="bi bi-pencil-square text-gold me-2"></i>Edit Layanan & Barber</h2>
            <p class="text-custom-muted small mb-0">Perbarui data layanan dan barber yang sudah ada langsung dari panel admin.</p>
          </div>
        </div>

        <div class="row g-4">
          <article class="col-lg-6">
            <div class="glass-card p-3" style="background: rgba(15, 23, 42, 0.85);">
              <h3 class="h6 fw-semibold text-white mb-3">Daftar Layanan</h3>
              <div class="d-grid gap-3">
                @foreach($services as $service)
                  <form action="{{ route('admin.services.update', $service) }}" method="POST" class="border border-secondary-subtle rounded-4 p-3">
                    @csrf
                    @method('PATCH')
                    <div class="row g-2">
                      <div class="col-12"><input type="text" name="name" value="{{ $service->name }}" class="form-control form-control-sm" required></div>
                      <div class="col-12"><textarea name="description" rows="2" class="form-control form-control-sm">{{ $service->description }}</textarea></div>
                      <div class="col-6"><input type="number" name="duration_minutes" value="{{ $service->duration_minutes }}" class="form-control form-control-sm" min="1" required></div>
                      <div class="col-6"><input type="number" name="price" value="{{ $service->price }}" class="form-control form-control-sm" min="0" step="500" required></div>
                      <div class="col-12">
                        <label class="form-check-label small text-white-50"><input type="checkbox" name="active" value="1" {{ $service->active ? 'checked' : '' }} class="form-check-input me-2"> Aktif</label>
                      </div>
                      <div class="col-12"><button type="submit" class="btn btn-sm btn-warning w-100">Simpan Perubahan</button></div>
                    </div>
                  </form>
                @endforeach
              </div>
            </div>
          </article>

          <article class="col-lg-6">
            <div class="glass-card p-3" style="background: rgba(15, 23, 42, 0.85);">
              <h3 class="h6 fw-semibold text-white mb-3">Daftar Barber</h3>
              <div class="d-grid gap-3">
                @foreach($barbers as $barber)
                  <form action="{{ route('admin.barbers.update', $barber) }}" method="POST" class="border border-secondary-subtle rounded-4 p-3">
                    @csrf
                    @method('PATCH')
                    <div class="row g-2">
                      <div class="col-12"><input type="text" name="name" value="{{ $barber->name }}" class="form-control form-control-sm" required></div>
                      <div class="col-12"><input type="text" name="specialty" value="{{ $barber->specialty }}" class="form-control form-control-sm" required></div>
                      <div class="col-6"><input type="number" name="experience_years" value="{{ $barber->experience_years }}" class="form-control form-control-sm" min="1" required></div>
                      <div class="col-6"><input type="text" name="bio" value="{{ $barber->bio }}" class="form-control form-control-sm" placeholder="Bio"></div>
                      <div class="col-12">
                        <label class="form-check-label small text-white-50"><input type="checkbox" name="active" value="1" {{ $barber->active ? 'checked' : '' }} class="form-check-input me-2"> Aktif</label>
                      </div>
                      <div class="col-12"><button type="submit" class="btn btn-sm btn-outline-light-custom w-100">Simpan Perubahan</button></div>
                    </div>
                  </form>
                @endforeach
              </div>
            </div>
          </article>
        </div>
      </div>
    </div>
  </section>

  <section class="glass-card p-3 overflow-hidden">
    <div class="p-3">
        <h3 class="h5 fw-bold text-white mb-1"><i class="bi bi-list-stars text-gold me-2"></i>Log Antrean Reservasi</h3>
        <p class="text-custom-muted small mb-0">Data transaksi reservasi pelanggan diurutkan berdasarkan waktu terbaru.</p>
    </div>
    <div class="table-responsive">
      <table class="table table-custom table-striped mb-0 align-middle">
        <thead>
          <tr>
            <th>Pelanggan</th>
            <th>Layanan</th>
            <th>Barber</th>
            <th>Jadwal Reservasi</th>
            <th class="text-center">Status</th>
            <th class="text-center">Manajemen Tindakan</th>
            <th class="text-end">Total Bayar</th>
          </tr>
        </thead>
        <tbody>
          @forelse($bookings as $booking)
            <tr>
              <td>
                <div class="fw-bold text-white">{{ $booking->name }}</div>
                <div class="small text-custom-muted"><i class="bi bi-envelope me-1"></i>{{ $booking->email }} <span class="mx-1">·</span> <i class="bi bi-telephone me-1"></i>{{ $booking->phone }}</div>
              </td>
              <td><span class="badge badge-soft-info"><i class="bi bi-scissors me-1"></i>{{ $booking->service->name ?? '-' }}</span></td>
              <td><i class="bi bi-person text-white-50 me-1"></i>{{ $booking->barber->name ?? '-' }}</td>
              <td>
                 <div class="text-white-50"><i class="bi bi-calendar3 me-1"></i> {{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('d M Y') }}</div>
                 <div class="small text-custom-muted"><i class="bi bi-clock me-1"></i> Jam {{ $booking->booking_time }}</div>
              </td>
              <td class="text-center">
                @php 
                  $statusClass = match($booking->status) {
                     'confirmed' => 'bg-success text-white',
                     'cancelled' => 'bg-danger text-white', 
                     default     => 'bg-warning text-dark'
                  }; 
                @endphp
                <span class="badge rounded-pill {{ $statusClass }} px-3 py-1.5 small fw-semibold">{{ ucfirst($booking->status) }}</span>
              </td>
              <td class="text-center">
                <div class="d-flex justify-content-center gap-2">
                  @if($booking->status !== 'confirmed')
                    <form action="{{ route('admin.bookings.status', $booking) }}" method="POST" class="d-inline">
                      @csrf
                      <input type="hidden" name="status" value="confirmed">
                      <button type="submit" class="btn btn-sm btn-success px-2.5 py-1.5" title="Setujui Pesanan"><i class="bi bi-check-lg"></i></button>
                    </form>
                  @endif
                  
                  @if($booking->status !== 'cancelled')
                    <form action="{{ route('admin.bookings.status', $booking) }}" method="POST" class="d-inline">
                      @csrf
                      <input type="hidden" name="status" value="cancelled">
                      <button type="submit" class="btn btn-sm btn-outline-danger px-2.5 py-1.5" title="Tolak/Batalkan"><i class="bi bi-x-lg"></i></button>
                    </form>
                  @endif
                </div>
              </td>
              <td class="text-end fw-bold text-white">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
            </tr>
          @empty
            <tr>
               <td colspan="7" class="text-center text-custom-muted py-5">
                   <i class="bi bi-inbox fs-2 d-block mb-2"></i> Belum ada rekaman antrean pesanan masuk.
               </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  <div class="mt-4 d-flex justify-content-center">
      {{ $bookings->links() }}
  </div>
</div>
</body>
</html>