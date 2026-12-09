<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class EarthGlobeMapTest extends TestCase
{
    use RefreshDatabase;

    private function fakeExternalTelemetryApis(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'api.open-meteo.com/*' => Http::response(['current' => ['temperature_2m' => 26.5, 'relative_humidity_2m' => 65, 'apparent_temperature' => 27.0, 'weather_code' => 0, 'wind_speed_10m' => 11.2]], 200),
            'timeapi.io/*' => Http::response(['dateTime' => '2026-12-03T12:00:00', 'timeZone' => 'UTC'], 200),
            'open.er-api.com/*' => Http::response(['rates' => ['USD' => 0.000063, 'EUR' => 0.000058]], 200),
            'api.reliefweb.int/*' => Http::response(['data' => []], 200),
            'opensky-network.org/*' => Http::response(['states' => []], 200),
            'router.project-osrm.org/*' => Http::response(['routes' => []], 200),
            'nominatim.openstreetmap.org/*' => Http::response([], 200),
        ]);
    }

    private function createSampleShipmentForCustomer(User $customer, User $creator): Shipment
    {
        $carrier = Carrier::create([
            'code' => 'GA-GLOBE-01',
            'name' => 'Garuda SkyPharma',
            'transport_type' => 'air',
            'is_active' => true,
        ]);

        $origin = Location::create([
            'code' => 'BDO-GLOBE',
            'name' => 'Bio Farma Bandung',
            'city' => 'Bandung',
            'country' => 'Indonesia',
            'latitude' => -6.8995,
            'longitude' => 107.6001,
            'location_type' => 'facility',
            'has_cold_storage' => true,
        ]);

        $destination = Location::create([
            'code' => 'ABV-GLOBE',
            'name' => 'Abuja Cold Hub',
            'city' => 'Abuja',
            'country' => 'Nigeria',
            'latitude' => 9.0765,
            'longitude' => 7.3986,
            'location_type' => 'cold_storage',
            'has_cold_storage' => true,
        ]);

        $shipment = Shipment::create([
            'shipment_number' => 'SHP-GLOBE-2026-01',
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $destination->id,
            'cargo_type' => 'Polio Vaccine',
            'target_temp_min' => 2.0,
            'target_temp_max' => 8.0,
            'total_weight_kg' => 450.0,
            'expected_departure' => now(),
            'expected_arrival' => now()->addDays(2),
            'current_status' => 'IN_TRANSIT',
            'created_by' => $creator->id,
        ]);

        ShipmentItem::create([
            'shipment_id' => $shipment->id,
            'item_code' => 'BF-NOPV2-01',
            'product_name' => 'nOPV2 Vaccine',
            'batch_number' => 'BATCH-G01',
            'expiry_date' => now()->addYear(),
            'quantity_vials' => 15000,
            'doses_per_vial' => 10,
        ]);

        return $shipment;
    }

    public function test_dashboard_renders_3d_earth_globe_mini_map_with_shape_and_style_controls(): void
    {
        $this->fakeExternalTelemetryApis();

        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $customer = User::factory()->create(['role' => 'customer', 'is_active' => true]);
        $this->createSampleShipmentForCustomer($customer, $admin);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('maplibre-gl@5.8.0', false);
        $response->assertDontSee('leaflet@1.9.4', false);
        $response->assertSee('id="dashboard-mini-map"', false);
        $response->assertSee('data-earth-shape-btn="dashboard-mini-map"', false);
        $response->assertSee('data-earth-style-select="dashboard-mini-map"', false);
        $response->assertSee('data-earth-spin-btn="dashboard-mini-map"', false);
        $response->assertSee('CargoEarthMap.create(\'dashboard-mini-map\'', false);
    }

    public function test_all_role_dashboards_render_without_a_sliding_carousel(): void
    {
        $this->fakeExternalTelemetryApis();

        foreach (['admin', 'operator', 'customer'] as $role) {
            $user = User::factory()->create(['role' => $role, 'is_active' => true]);
            $response = $this->actingAs($user)->get(route('dashboard'));

            $response->assertOk();
            $response->assertSee('id="dashboard-overview"', false);
            $response->assertDontSee('dashboard-carousel', false);
            $response->assertDontSee('aria-roledescription="carousel"', false);
        }
    }

    public function test_tracking_page_renders_3d_globe_and_multiple_map_forms_with_shipments(): void
    {
        $this->fakeExternalTelemetryApis();

        $operator = User::factory()->create(['role' => 'operator', 'is_active' => true]);
        $customer = User::factory()->create(['role' => 'customer', 'is_active' => true]);
        $shipment = $this->createSampleShipmentForCustomer($customer, $operator);

        $response = $this->actingAs($operator)->get(route('tracking.index'));

        $response->assertOk();
        $response->assertSee('maplibre-gl@5.8.0', false);
        $response->assertSee('id="full-tracking-map"', false);
        $response->assertSee('data-shape="globe"', false);
        $response->assertSee('data-shape="horizon"', false);
        $response->assertSee('data-shape="flat"', false);
        $response->assertSee('Satelit Hybrid');
        $response->assertSee('Bumi Murni');
        $response->assertSee('Bumi Malam');
        $response->assertSee('Samudra Maritim');
        $response->assertSee('Topografi');
        $response->assertSee('Peta Jalan (OSM)');
        $response->assertSee($shipment->shipment_number);
    }

    public function test_global_radar_page_renders_3d_globe_weather_map(): void
    {
        $this->fakeExternalTelemetryApis();

        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $response = $this->actingAs($admin)->get(route('global-radar.index'));

        $response->assertOk();
        $response->assertSee('id="weather-interactive-map"', false);
        $response->assertSee('data-earth-shape-btn="weather-interactive-map"', false);
        $response->assertSee('data-earth-style-select="weather-interactive-map"', false);
        $response->assertSee('CargoEarthMap.create(\'weather-interactive-map\'', false);
    }

    public function test_shipment_show_page_renders_3d_corridor_globe_and_enforces_customer_isolation(): void
    {
        $this->fakeExternalTelemetryApis();

        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $ownerCustomer = User::factory()->create(['role' => 'customer', 'is_active' => true]);
        $otherCustomer = User::factory()->create(['role' => 'customer', 'is_active' => true]);
        $shipment = $this->createSampleShipmentForCustomer($ownerCustomer, $admin);

        $ownerResponse = $this->actingAs($ownerCustomer)->get(route('shipments.show', $shipment->id));

        $ownerResponse->assertOk();
        $ownerResponse->assertSee('Peta Rute Koridor');
        $ownerResponse->assertSee('const shipmentData =', false);
        $ownerResponse->assertSee('id="shipment-map"', false);
        $ownerResponse->assertSee('data-earth-shape-btn="shipment-map"', false);
        $ownerResponse->assertSee('CargoEarthMap.create(\'shipment-map\'', false);

        $otherResponse = $this->actingAs($otherCustomer)->get(route('shipments.show', $shipment->id));

        $otherResponse->assertForbidden();
    }
}
