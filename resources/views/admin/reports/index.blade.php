<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Report | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
</head>
<body class="bg-dark text-white" style="min-height:100vh; background: radial-gradient(circle at top right, #1e293b 0%, #0f172a 100%); font-family: 'Segoe UI', system-ui, sans-serif;">
<div class="container py-5">
    <header class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-sm mb-3"><i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard</a>
            <h1 class="h2 fw-bold mb-1">Financial Report & Analytics</h1>
            <p class="text-white-50 mb-0">Ringkasan pendapatan, status booking, dan tren omzet 6 bulan terakhir.</p>
        </div>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-light"><i class="bi bi-calendar2-check me-2"></i> Booking Management</a>
    </header>

    <section class="row g-4 mb-4">
        <article class="col-md-3"><div class="card border-0 shadow-lg p-3" style="background: rgba(15,23,42,0.82); border:1px solid rgba(255,255,255,0.08); border-radius: 1rem;"><div class="text-white-50 small">Total Booking</div><h2 class="h3 fw-bold mb-0 text-white">{{ $totalBookings }}</h2></div></article>
        <article class="col-md-3"><div class="card border-0 shadow-lg p-3" style="background: rgba(15,23,42,0.82); border:1px solid rgba(255,255,255,0.08); border-radius: 1rem;"><div class="text-white-50 small">Pending</div><h2 class="h3 fw-bold mb-0 text-warning">{{ $pending }}</h2></div></article>
        <article class="col-md-3"><div class="card border-0 shadow-lg p-3" style="background: rgba(15,23,42,0.82); border:1px solid rgba(255,255,255,0.08); border-radius: 1rem;"><div class="text-white-50 small">Confirmed</div><h2 class="h3 fw-bold mb-0 text-success">{{ $confirmed }}</h2></div></article>
        <article class="col-md-3"><div class="card border-0 shadow-lg p-3" style="background: rgba(15,23,42,0.82); border:1px solid rgba(255,255,255,0.08); border-radius: 1rem;"><div class="text-white-50 small">Omzet Terkonfirmasi</div><h2 class="h3 fw-bold mb-0 text-info">Rp {{ number_format($revenue, 0, ',', '.') }}</h2></div></article>
    </section>

    <section class="row g-4 mb-4">
        <article class="col-lg-8">
            <div class="card border-0 shadow-lg p-4" style="background: rgba(15,23,42,0.82); border:1px solid rgba(255,255,255,0.08); border-radius: 1rem;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h2 class="h5 fw-bold mb-1">Trend Pendapatan 6 Bulan</h2>
                        <p class="text-white-50 small mb-0">Visualisasi omzet dari booking yang sudah dikonfirmasi.</p>
                    </div>
                    <span class="badge bg-success-subtle text-success">Chart.js</span>
                </div>
                <canvas id="revenueChart" height="130"></canvas>
            </div>
        </article>
        <article class="col-lg-4">
            <div class="card border-0 shadow-lg p-4" style="background: rgba(15,23,42,0.82); border:1px solid rgba(255,255,255,0.08); border-radius: 1rem;">
                <h2 class="h5 fw-bold mb-3">Status Booking</h2>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item bg-transparent border-secondary d-flex justify-content-between text-white"><span>Pending</span><strong>{{ $pending }}</strong></li>
                    <li class="list-group-item bg-transparent border-secondary d-flex justify-content-between text-white"><span>Confirmed</span><strong>{{ $confirmed }}</strong></li>
                    <li class="list-group-item bg-transparent border-secondary d-flex justify-content-between text-white"><span>Cancelled</span><strong>{{ $cancelled }}</strong></li>
                </ul>
            </div>
        </article>
    </section>

    <section class="card border-0 shadow-lg" style="background: rgba(15,23,42,0.82); border:1px solid rgba(255,255,255,0.08); border-radius: 1rem;">
        <div class="card-body">
            <h2 class="h5 fw-bold mb-1">Ringkasan Transaksi</h2>
            <p class="text-white-50 small mb-3">Data transaksi terbaru yang masuk ke sistem.</p>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                    <tr class="text-white-50">
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>Layanan</th>
                        <th>Status</th>
                        <th>Total</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($bookings->take(8) as $booking)
                        <tr>
                            <td>#{{ $booking->id }}</td>
                            <td>{{ $booking->name }}</td>
                            <td>{{ $booking->service->name ?? '-' }}</td>
                            <td><span class="badge rounded-pill text-capitalize {{ $booking->status === 'confirmed' ? 'bg-success' : ($booking->status === 'cancelled' ? 'bg-danger' : 'bg-warning text-dark') }}">{{ $booking->status }}</span></td>
                            <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4 text-white-50">Belum ada data transaksi.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<script>
  const ctx = document.getElementById('revenueChart');
  if (ctx) {
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: @json(array_column($monthlyRevenue, 'label')),
        datasets: [{
          label: 'Omzet (Rp)',
          data: @json(array_column($monthlyRevenue, 'total')),
          backgroundColor: ['#38bdf8', '#818cf8', '#f472b6', '#f59e0b', '#34d399', '#fb7185'],
          borderRadius: 8
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { labels: { color: '#e5eefb' } } },
        scales: {
          x: { ticks: { color: '#cbd5e1' }, grid: { color: 'rgba(148,163,184,0.12)' } },
          y: { ticks: { color: '#cbd5e1' }, grid: { color: 'rgba(148,163,184,0.12)' } }
        }
      }
    });
  }
</script>
</body>
</html>
