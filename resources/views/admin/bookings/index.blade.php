<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Management | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-dark text-white" style="min-height:100vh; background: radial-gradient(circle at top right, #1e293b 0%, #0f172a 100%); font-family: 'Segoe UI', system-ui, sans-serif;">
<div class="container py-5">
    <header class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-sm mb-3"><i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard</a>
            <h1 class="h2 fw-bold mb-1">Booking Management</h1>
            <p class="text-white-50 mb-0">Lihat, saring, dan kelola seluruh transaksi booking dari satu panel.</p>
        </div>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-light"><i class="bi bi-graph-up-arrow me-2"></i> Laporan Keuangan</a>
    </header>

    <section class="card border-0 shadow-lg mb-4" style="background: rgba(15,23,42,0.82); backdrop-filter: blur(14px); border:1px solid rgba(255,255,255,0.08); border-radius: 1rem;">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label text-white-50 small">Cari pelanggan</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control bg-dark text-white border-secondary" placeholder="Nama / email / telepon">
                </div>
                <div class="col-md-2">
                    <label class="form-label text-white-50 small">Status</label>
                    <select name="status" class="form-select bg-dark text-white border-secondary">
                        <option value="">Semua status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label text-white-50 small">Tanggal mulai</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control bg-dark text-white border-secondary">
                </div>
                <div class="col-md-2">
                    <label class="form-label text-white-50 small">Tanggal akhir</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control bg-dark text-white border-secondary">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-danger w-100">Filter</button>
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-light">Reset</a>
                </div>
            </form>
        </div>
    </section>

    <section class="card border-0 shadow-lg" style="background: rgba(15,23,42,0.82); border:1px solid rgba(255,255,255,0.08); border-radius: 1rem; overflow:hidden;">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="h5 fw-bold mb-1">Daftar Transaksi Booking</h2>
                    <p class="text-white-50 small mb-0">Menampilkan {{ $bookings->total() }} data hasil filter.</p>
                </div>
                <span class="badge bg-primary-subtle text-primary">Admin Panel</span>
            </div>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                    <tr class="text-white-50">
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>Layanan</th>
                        <th>Barber</th>
                        <th>Jadwal</th>
                        <th>Status</th>
                        <th>Total</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($bookings as $booking)
                        <tr>
                            <td>#{{ $booking->id }}</td>
                            <td>
                                <div class="fw-semibold text-white">{{ $booking->name }}</div>
                                <small class="text-white-50">{{ $booking->email }}</small>
                            </td>
                            <td>{{ $booking->service->name ?? '-' }}</td>
                            <td>{{ $booking->barber->name ?? '-' }}</td>
                            <td>
                                <div>{{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('d M Y') }}</div>
                                <small class="text-white-50">{{ $booking->booking_time }}</small>
                            </td>
                            <td>
                                @php
                                    $badge = match($booking->status) {
                                        'confirmed' => 'bg-success',
                                        'cancelled' => 'bg-danger',
                                        default => 'bg-warning text-dark'
                                    };
                                @endphp
                                <span class="badge {{ $badge }} rounded-pill text-capitalize">{{ $booking->status }}</span>
                            </td>
                            <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-white-50">Belum ada data booking yang sesuai filter.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $bookings->links() }}</div>
        </div>
    </section>
</div>
</body>
</html>
