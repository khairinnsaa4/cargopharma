<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $seaCarrierIds = DB::table('carriers')
            ->where('transport_type', 'sea')
            ->pluck('id');

        if ($seaCarrierIds->isNotEmpty()) {
            $seaShipmentIds = DB::table('shipments')
                ->whereIn('carrier_id', $seaCarrierIds)
                ->pluck('id');

            if ($seaShipmentIds->isNotEmpty()) {
                DB::table('shipment_items')->whereIn('shipment_id', $seaShipmentIds)->delete();
                DB::table('tracking_events')->whereIn('shipment_id', $seaShipmentIds)->delete();
                DB::table('shipment_exceptions')->whereIn('shipment_id', $seaShipmentIds)->delete();
                DB::table('shipments')->whereIn('id', $seaShipmentIds)->delete();
            }

            DB::table('carriers')->whereIn('id', $seaCarrierIds)->delete();
        }

        $legacyPortCodes = ['JKT-PRIOK', 'SGP-PSA', 'RTM-GATE', 'LOS-APAPA'];
        $legacyLocationIds = DB::table('locations')
            ->whereIn('code', $legacyPortCodes)
            ->pluck('id');

        foreach ($legacyLocationIds as $locId) {
            $usedInShipments = DB::table('shipments')
                ->where('origin_location_id', $locId)
                ->orWhere('destination_location_id', $locId)
                ->exists();
            $usedInEvents = DB::table('tracking_events')
                ->where('location_id', $locId)
                ->exists();

            if (! $usedInShipments && ! $usedInEvents) {
                DB::table('locations')->where('id', $locId)->delete();
            }
        }
    }

    public function down(): void
    {
        // Intentional no-op: sea freight transport has been permanently removed.
    }
};
