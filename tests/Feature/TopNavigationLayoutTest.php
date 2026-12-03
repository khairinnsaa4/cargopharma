<?php

namespace Tests\Feature;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TopNavigationLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_renders_top_navigation_without_sidebar_and_with_all_role_menus(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin CargoPharma',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('shipments.index'));

        $response->assertOk();
        $response->assertSee('id="app-topbar"', false);
        $response->assertDontSee('<aside', false);
        $response->assertSeeInOrder(['Dasbor', 'Pengiriman', 'Pelacakan', 'Insiden', 'Radar Global']);
        $response->assertSee('Operasional');
        $response->assertSee('Armada');
        $response->assertSee('Lokasi');
        $response->assertSee('Laporan');
        $response->assertSee('Sistem');
        $response->assertSee('Pengguna');
        $response->assertSee('Audit Log');
        $response->assertSee('Admin CargoPharma');
        $response->assertSee('Keluar');
    }

    public function test_operator_renders_operational_dropdown_without_system_menu(): void
    {
        $operator = User::factory()->create([
            'name' => 'Operator Rian',
            'role' => 'operator',
            'is_active' => true,
        ]);

        $response = $this->actingAs($operator)->get(route('shipments.index'));

        $response->assertOk();
        $response->assertSee('id="app-topbar"', false);
        $response->assertDontSee('<aside', false);
        $response->assertSee('Operasional');
        $response->assertSee('Armada');
        $response->assertDontSee('id="nav-dropdown-sistem"', false);
        $response->assertDontSee(route('users.index'), false);
        $response->assertDontSee(route('audit-logs.index'), false);
    }

    public function test_customer_renders_primary_menus_without_operational_or_system_dropdowns(): void
    {
        $customer = User::factory()->create([
            'name' => 'Dr. Adebayo',
            'role' => 'customer',
            'is_active' => true,
        ]);

        $response = $this->actingAs($customer)->get(route('shipments.index'));

        $response->assertOk();
        $response->assertSee('id="app-topbar"', false);
        $response->assertDontSee('<aside', false);
        $response->assertSeeInOrder(['Dasbor', 'Pengiriman', 'Pelacakan', 'Insiden', 'Radar Global']);
        $response->assertDontSee('id="nav-dropdown-operasional"', false);
        $response->assertDontSee('id="nav-dropdown-sistem"', false);
        $response->assertDontSee(route('carriers.index'), false);
        $response->assertDontSee(route('users.index'), false);
    }

    public function test_top_navigation_shows_unread_notification_badge_for_authenticated_user(): void
    {
        $user = User::factory()->create([
            'role' => 'operator',
            'is_active' => true,
        ]);

        Notification::create([
            'user_id' => $user->id,
            'title' => 'Temperature Excursion',
            'message' => 'Sensor threshold alert.',
            'type' => 'warning',
            'is_read' => false,
        ]);

        Notification::create([
            'user_id' => $user->id,
            'title' => 'Shipment Dispatched',
            'message' => 'Cold box loaded.',
            'type' => 'info',
            'is_read' => true,
        ]);

        $response = $this->actingAs($user)->get(route('notifications.index'));

        $response->assertOk();
        $response->assertSee('href="'.route('notifications.index').'"', false);
        $response->assertSee('1');
    }

    public function test_authenticated_pages_render_top_navigation_consistently(): void
    {
        Http::fake([
            '*' => Http::response([], 200),
        ]);

        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $routes = [
            'dashboard',
            'shipments.index',
            'tracking.index',
            'exceptions.index',
            'global-radar.index',
            'carriers.index',
            'locations.index',
            'reports.index',
            'users.index',
            'audit-logs.index',
            'notifications.index',
        ];

        foreach ($routes as $routeName) {
            $response = $this->actingAs($admin)->get(route($routeName));

            $response->assertOk();
            $response->assertSee('id="app-topbar"', false);
            $response->assertDontSee('<aside', false);
        }
    }
}
