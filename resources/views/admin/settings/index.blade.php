<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>App Settings | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-dark text-white" style="min-height:100vh; background: radial-gradient(circle at top right, #1e293b 0%, #0f172a 100%); font-family: 'Segoe UI', system-ui, sans-serif;">
<div class="container py-5">
    <header class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-sm mb-3"><i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard</a>
            <h1 class="h2 fw-bold mb-1">App Settings</h1>
            <p class="text-white-50 mb-0">Atur profil barbershop, kontak, dan jam operasional aplikasi Anda.</p>
        </div>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-light"><i class="bi bi-graph-up-arrow me-2"></i> Laporan</a>
    </header>

    @if (session('success'))
        <div class="alert alert-success border-0 rounded-4 mb-4">{{ session('success') }}</div>
    @endif

    <section class="row g-4">
        <article class="col-lg-5">
            <div class="card border-0 shadow-lg p-4" style="background: rgba(15,23,42,0.82); border:1px solid rgba(255,255,255,0.08); border-radius: 1rem;">
                <h2 class="h5 fw-bold mb-2">Informasi Toko</h2>
                <p class="text-white-50 small mb-4">Data yang tampil di landing page dan halaman booking bisa disesuaikan di sini.</p>
                <form action="{{ route('admin.settings.update') }}" method="POST" class="row g-3">
                    @csrf
                    <div class="col-12">
                        <label class="form-label text-white-50 small">Nama Toko</label>
                        <input type="text" name="shop_name" value="{{ old('shop_name', $setting->shop_name) }}" class="form-control bg-dark text-white border-secondary" placeholder="Ruang Cukur Barber">
                    </div>
                    <div class="col-12">
                        <label class="form-label text-white-50 small">Alamat</label>
                        <textarea name="address" rows="3" class="form-control bg-dark text-white border-secondary" placeholder="Jl. ...">{{ old('address', $setting->address) }}</textarea>
                    </div>
                    <div class="col-6">
                        <label class="form-label text-white-50 small">WhatsApp</label>
                        <input type="text" name="whatsapp" value="{{ old('whatsapp', $setting->whatsapp) }}" class="form-control bg-dark text-white border-secondary">
                    </div>
                    <div class="col-6">
                        <label class="form-label text-white-50 small">Instagram</label>
                        <input type="text" name="instagram" value="{{ old('instagram', $setting->instagram) }}" class="form-control bg-dark text-white border-secondary">
                    </div>
                    <div class="col-6">
                        <label class="form-label text-white-50 small">Jam Buka</label>
                        <input type="text" name="open_time" value="{{ old('open_time', $setting->open_time) }}" class="form-control bg-dark text-white border-secondary" placeholder="09:00">
                    </div>
                    <div class="col-6">
                        <label class="form-label text-white-50 small">Jam Tutup</label>
                        <input type="text" name="close_time" value="{{ old('close_time', $setting->close_time) }}" class="form-control bg-dark text-white border-secondary" placeholder="20:00">
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-danger w-100">Simpan Pengaturan</button>
                    </div>
                </form>
            </div>
        </article>

        <article class="col-lg-7">
            <div class="card border-0 shadow-lg p-4" style="background: rgba(15,23,42,0.82); border:1px solid rgba(255,255,255,0.08); border-radius: 1rem;">
                <h2 class="h5 fw-bold mb-2">Preview Pengaturan</h2>
                <p class="text-white-50 small mb-4">Informasi yang akan digunakan pada halaman utama dan booking.</p>
                <div class="p-3 rounded-4 border border-secondary-subtle mb-3" style="background: rgba(30,41,59,0.95);">
                    <h3 class="h4 fw-bold mb-1 text-white">{{ $setting->shop_name ?: 'Nama Toko' }}</h3>
                    <p class="text-white-50 mb-2">{{ $setting->address ?: 'Alamat toko belum diisi.' }}</p>
                    <div class="small text-white-50">
                        <i class="bi bi-whatsapp me-1"></i>{{ $setting->whatsapp ?: 'No. WA belum diisi' }}
                        <span class="mx-2">•</span>
                        <i class="bi bi-instagram me-1"></i>{{ $setting->instagram ?: '@instagram' }}
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 rounded-4 border border-secondary-subtle" style="background: rgba(30,41,59,0.95);">
                            <div class="text-white-50 small">Jam Operasional</div>
                            <div class="fw-semibold text-white">{{ $setting->open_time ?: '09:00' }} - {{ $setting->close_time ?: '20:00' }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-4 border border-secondary-subtle" style="background: rgba(30,41,59,0.95);">
                            <div class="text-white-50 small">Status</div>
                            <div class="fw-semibold text-success">Aktif & siap dipakai</div>
                        </div>
                    </div>
                </div>
            </div>
        </article>
    </section>
</div>
</body>
</html>
