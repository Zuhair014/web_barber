<?php

namespace App\Http\Controllers;

use App\Models\Barber;
use App\Models\Booking;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function landing()
    {
        return view('landing', [
            'services' => Service::where('active', true)->get(),
            'barbers' => Barber::where('active', true)->get(),
        ]);
    }

    public function create()
    {
        return view('booking', [
            'services' => Service::where('active', true)->get(),
            'barbers' => Barber::where('active', true)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email'],
            'phone' => ['required', 'string', 'max:30'],
            'service_id' => [
                'required',
                'exists:services,id',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (! Service::where('id', $value)->where('active', true)->exists()) {
                        $fail('Layanan yang dipilih saat ini tidak tersedia.');
                    }
                },
            ],
            'barber_id' => [
                'required',
                'exists:barbers,id',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (! Barber::where('id', $value)->where('active', true)->exists()) {
                        $fail('Barber yang dipilih saat ini tidak tersedia.');
                    }
                },
            ],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'booking_time' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $service = Service::findOrFail($validated['service_id']);

        $slotTaken = Booking::where('barber_id', $validated['barber_id'])
            ->where('booking_date', $validated['booking_date'])
            ->where('booking_time', $validated['booking_time'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($slotTaken) {
            return back()
                ->withErrors([
                    'booking_time' => 'Jadwal ini sudah dipesan untuk barber yang dipilih. Silakan pilih jam lain.',
                ])
                ->withInput();
        }

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'service_id' => $validated['service_id'],
            'barber_id' => $validated['barber_id'],
            'booking_date' => $validated['booking_date'],
            'booking_time' => $validated['booking_time'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
            'total_price' => $service->price,
        ]);

        $redirectRoute = Auth::check() ? 'dashboard' : 'booking.create';

        return redirect()
            ->route($redirectRoute)
            ->with('success', 'Booking berhasil dibuat. Nomor booking Anda: #' . $booking->id . '. Tim kami akan menghubungi Anda.');
    }

    public function admin()
    {
        if (! Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        $bookings = Booking::with(['user', 'service', 'barber'])->latest()->paginate(10);
        $services = Service::latest()->get();
        $barbers = Barber::latest()->get();

        return view('admin.dashboard', compact('bookings', 'services', 'barbers'));
    }

    public function bookingsIndex(Request $request)
    {
        if (! Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        $query = Booking::query()->with(['user', 'service', 'barber'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%")
                    ->orWhere('phone', 'like', "%{$term}%");
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('booking_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('booking_date', '<=', $request->date_to);
        }

        $bookings = $query->paginate(15)->withQueryString();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function financeReport()
    {
        if (! Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        $bookings = Booking::with('service')->get();

        $totalBookings = $bookings->count();
        $pending = $bookings->where('status', 'pending')->count();
        $confirmed = $bookings->where('status', 'confirmed')->count();
        $cancelled = $bookings->where('status', 'cancelled')->count();
        $revenue = $bookings->where('status', 'confirmed')->sum('total_price');

        $monthlyRevenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $value = Booking::where('status', 'confirmed')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->sum('total_price');

            $monthlyRevenue[] = [
                'label' => $month->translatedFormat('M Y'),
                'total' => $value,
            ];
        }

        return view('admin.reports.index', compact(
            'bookings',
            'totalBookings',
            'pending',
            'confirmed',
            'cancelled',
            'revenue',
            'monthlyRevenue'
        ));
    }

    public function storeService(Request $request)
    {
        if (! Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'duration_minutes' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0'],
            'active' => ['nullable', 'boolean'],
        ]);

        Service::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'duration_minutes' => $validated['duration_minutes'],
            'price' => $validated['price'],
            'active' => $request->boolean('active', true),
        ]);

        return back()->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function storeBarber(Request $request)
    {
        if (! Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'specialty' => ['required', 'string', 'max:100'],
            'experience_years' => ['required', 'integer', 'min:1'],
            'bio' => ['nullable', 'string'],
            'active' => ['nullable', 'boolean'],
        ]);

        Barber::create([
            'name' => $validated['name'],
            'specialty' => $validated['specialty'],
            'experience_years' => $validated['experience_years'],
            'bio' => $validated['bio'] ?? null,
            'active' => $request->boolean('active', true),
        ]);

        return back()->with('success', 'Barber berhasil ditambahkan.');
    }

    public function editService(Service $service)
    {
        if (! Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        return view('admin.services.edit', compact('service'));
    }

    public function editBarber(Barber $barber)
    {
        if (! Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        return view('admin.barbers.edit', compact('barber'));
    }

    public function updateService(Request $request, Service $service)
    {
        if (! Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'duration_minutes' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0'],
            'active' => ['nullable', 'boolean'],
        ]);

        $service->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'duration_minutes' => $validated['duration_minutes'],
            'price' => $validated['price'],
            'active' => $request->boolean('active', true),
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function updateBarber(Request $request, Barber $barber)
    {
        if (! Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'specialty' => ['required', 'string', 'max:100'],
            'experience_years' => ['required', 'integer', 'min:1'],
            'bio' => ['nullable', 'string'],
            'active' => ['nullable', 'boolean'],
        ]);

        $barber->update([
            'name' => $validated['name'],
            'specialty' => $validated['specialty'],
            'experience_years' => $validated['experience_years'],
            'bio' => $validated['bio'] ?? null,
            'active' => $request->boolean('active', true),
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Barber berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        if (! Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,cancelled'],
        ]);

        $booking->update(['status' => $validated['status']]);

        return back()->with('success', 'Status booking berhasil diperbarui.');
    }
}