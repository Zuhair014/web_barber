<?php

namespace Tests\Feature;

use App\Models\Barber;
use App\Models\Booking;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingLogicTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_rejects_inactive_service(): void
    {
        $barber = Barber::create([
            'name' => 'Rian',
            'specialty' => 'Classic',
            'experience_years' => 5,
            'bio' => 'Barber test',
            'active' => true,
        ]);

        $service = Service::create([
            'name' => 'Inactive Cut',
            'description' => 'Layanan nonaktif',
            'duration_minutes' => 30,
            'price' => 50000,
            'active' => false,
        ]);

        $response = $this->post(route('booking.store'), [
            'name' => 'Test User',
            'email' => 'user@example.com',
            'phone' => '08123456789',
            'service_id' => $service->id,
            'barber_id' => $barber->id,
            'booking_date' => now()->addDay()->toDateString(),
            'booking_time' => '10:30',
            'notes' => 'Test booking',
        ]);

        $response->assertSessionHasErrors('service_id');
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_booking_rejects_duplicate_slot_for_same_barber(): void
    {
        $barber = Barber::create([
            'name' => 'Adit',
            'specialty' => 'Beard',
            'experience_years' => 4,
            'bio' => 'Barber test 2',
            'active' => true,
        ]);

        $service = Service::create([
            'name' => 'Premium Cut',
            'description' => 'Layanan aktif',
            'duration_minutes' => 45,
            'price' => 75000,
            'active' => true,
        ]);

        Booking::create([
            'user_id' => null,
            'name' => 'Existing Customer',
            'email' => 'existing@example.com',
            'phone' => '08111111111',
            'service_id' => $service->id,
            'barber_id' => $barber->id,
            'booking_date' => now()->addDay()->toDateString(),
            'booking_time' => '14:00',
            'notes' => 'Existing booking',
            'status' => 'pending',
            'total_price' => $service->price,
        ]);

        $response = $this->post(route('booking.store'), [
            'name' => 'New Customer',
            'email' => 'new@example.com',
            'phone' => '08222222222',
            'service_id' => $service->id,
            'barber_id' => $barber->id,
            'booking_date' => now()->addDay()->toDateString(),
            'booking_time' => '14:00',
            'notes' => 'Duplicate booking attempt',
        ]);

        $response->assertSessionHasErrors('booking_time');
        $this->assertDatabaseCount('bookings', 1);
    }
}
