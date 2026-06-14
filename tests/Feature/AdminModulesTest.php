<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminModulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_bookings_report_and_settings_pages_are_accessible(): void
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $this->actingAs($admin);

        $this->get(route('admin.bookings.index'))->assertOk();
        $this->get(route('admin.reports.index'))->assertOk();
        $this->get(route('admin.settings.index'))->assertOk();
    }

    public function test_admin_can_update_settings(): void
    {
        $admin = User::create([
            'name' => 'Admin Setting',
            'email' => 'settings@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $this->actingAs($admin);

        $response = $this->post(route('admin.settings.update'), [
            'shop_name' => 'Barber Studio',
            'address' => 'Jl. Contoh No. 1',
            'whatsapp' => '08123456789',
            'instagram' => '@barberstudio',
            'open_time' => '09:00',
            'close_time' => '20:00',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('settings', ['shop_name' => 'Barber Studio']);
        $this->assertTrue(Setting::where('shop_name', 'Barber Studio')->exists());
    }
}
