<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\ShipmentItem;
use App\Models\TrackingEvent;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class ShipmentDemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@cargotrace.test')->first();
        $operator = User::where('email', 'operator@cargotrace.test')->first();
        $customer1 = User::where('email', 'salis.customer@cargotrace.test')->first();
        $customer2 = User::where('email', 'client2@cargotrace.test')->first();

        if (! $customer1 || ! $customer2) {
            return;
        }

        $carriers = Carrier::all()->keyBy('code');
        $locations = Location::all()->keyBy('location_code');

        if ($carriers->isEmpty() || $locations->isEmpty()) {
            return;
        }

        $now = Carbon::now()->startOfHour();

        $shipmentsData = [
            [
                'shipment_number' => 'CT-2026-001',
                'customer_id' => $customer1->id,
                'carrier_code' => 'MRT',
                'origin_code' => 'IDBLW',
                'destination_code' => 'SGSIN',
                'cargo_type' => 'Palm Oil Derivatives & Commodities',
                'weight' => 4500.00,
                'volume' => 19.50,
                'shipping_cost' => 3150.00,
                'currency_code' => 'USD',
                'expected_departure' => $now->copy()->subDays(5),
                'expected_arrival' => $now->copy()->subDays(2),
                'estimated_arrival' => $now->copy()->subDays(2),
                'current_status' => 'DELIVERED',
                'is_delayed' => false,
                'delay_hours' => 0.00,
                'delay_severity' => 'NONE',
                'items' => [
                    ['item_name' => 'Refined Palm Olein Drums', 'quantity' => 20, 'unit_weight' => 200.00],
                    ['item_name' => 'Export Sample Cartons', 'quantity' => 10, 'unit_weight' => 50.00],
                ],
                'events' => [
                    ['status' => 'CREATED', 'location_name' => 'Belawan Medan Terminal', 'lat' => 3.7889000, 'lng' => 98.6881000, 'description' => 'Shipment order registered in CargoTrace.', 'offset_hours' => -120],
                    ['status' => 'BOOKED', 'location_name' => 'Belawan Medan Port', 'lat' => 3.7889000, 'lng' => 98.6881000, 'description' => 'Container slot confirmed with Meratus Line.', 'offset_hours' => -110],
                    ['status' => 'PICKED_UP', 'location_name' => 'Belawan Container Yard', 'lat' => 3.7920000, 'lng' => 98.6950000, 'description' => 'Container sealed and loaded onto vessel.', 'offset_hours' => -96],
                    ['status' => 'IN_TRANSIT', 'location_name' => 'Malacca Strait Corridor', 'lat' => 2.5000000, 'lng' => 101.2000000, 'description' => 'Vessel sailing on schedule through Malacca Strait.', 'offset_hours' => -64],
                    ['status' => 'DELIVERED', 'location_name' => 'Port of Singapore', 'lat' => 1.2644630, 'lng' => 103.8222090, 'description' => 'Cargo discharged and received on time.', 'offset_hours' => -48],
                ],
                'exceptions' => [],
            ],
            [
                'shipment_number' => 'CT-2026-002',
                'customer_id' => $customer1->id,
                'carrier_code' => 'SMI',
                'origin_code' => 'IDJKT',
                'destination_code' => 'MYPKG',
                'cargo_type' => 'Electronics & Industrial Components',
                'weight' => 6200.00,
                'volume' => 26.00,
                'shipping_cost' => 4850.00,
                'currency_code' => 'USD',
                'expected_departure' => $now->copy()->subDays(3),
                'expected_arrival' => $now->copy()->addDays(2),
                'estimated_arrival' => $now->copy()->addDays(2)->addHours(4),
                'current_status' => 'IN_TRANSIT',
                'is_delayed' => false,
                'delay_hours' => 4.00,
                'delay_severity' => 'LOW',
                'items' => [
                    ['item_name' => 'Industrial Control Panels', 'quantity' => 14, 'unit_weight' => 350.00],
                    ['item_name' => 'Fiber Optic Cable Reels', 'quantity' => 10, 'unit_weight' => 130.00],
                ],
                'events' => [
                    ['status' => 'CREATED', 'location_name' => 'Jakarta Logistics Hub', 'lat' => -6.1017270, 'lng' => 106.8687360, 'description' => 'Export booking created.', 'offset_hours' => -72],
                    ['status' => 'BOOKED', 'location_name' => 'Tanjung Priok Jakarta', 'lat' => -6.1017270, 'lng' => 106.8687360, 'description' => 'Space allocated on Samudera Indonesia feeder.', 'offset_hours' => -64],
                    ['status' => 'PICKED_UP', 'location_name' => 'Tanjung Priok Terminal 3', 'lat' => -6.0950000, 'lng' => 106.8850000, 'description' => 'Container gated in and departed.', 'offset_hours' => -50],
                    ['status' => 'IN_TRANSIT', 'location_name' => 'Java Sea Maritime Lane', 'lat' => -1.5000000, 'lng' => 105.2000000, 'description' => 'Minor 4h weather rerouting en route to Port Klang.', 'offset_hours' => -14],
                ],
                'exceptions' => [
                    ['exception_type' => 'WEATHER_DELAY', 'severity' => 'LOW', 'status' => 'OPEN', 'notes' => 'Tropical squall near Karimata Strait causing 4h speed reduction.', 'detected_offset' => -14, 'resolved_offset' => null],
                ],
            ],
            [
                'shipment_number' => 'CT-2026-003',
                'customer_id' => $customer1->id,
                'carrier_code' => 'MSK',
                'origin_code' => 'IDSUB',
                'destination_code' => 'SGSIN',
                'cargo_type' => 'Textiles & Consumer Goods',
                'weight' => 8900.00,
                'volume' => 38.00,
                'shipping_cost' => 6400.00,
                'currency_code' => 'USD',
                'expected_departure' => $now->copy()->subDays(4),
                'expected_arrival' => $now->copy()->addDays(1),
                'estimated_arrival' => $now->copy()->addDays(1)->addHours(16),
                'current_status' => 'IN_TRANSIT',
                'is_delayed' => true,
                'delay_hours' => 16.00,
                'delay_severity' => 'MEDIUM',
                'items' => [
                    ['item_name' => 'Export Apparel Pallets', 'quantity' => 50, 'unit_weight' => 178.00],
                ],
                'events' => [
                    ['status' => 'CREATED', 'location_name' => 'Surabaya Freight Center', 'lat' => -7.1997000, 'lng' => 112.7347000, 'description' => 'Shipment initialized.', 'offset_hours' => -96],
                    ['status' => 'BOOKED', 'location_name' => 'Tanjung Perak Surabaya', 'lat' => -7.1997000, 'lng' => 112.7347000, 'description' => 'Maersk Line booking confirmed.', 'offset_hours' => -86],
                    ['status' => 'PICKED_UP', 'location_name' => 'Tanjung Perak Container Terminal', 'lat' => -7.1950000, 'lng' => 112.7420000, 'description' => 'Departed Surabaya terminal.', 'offset_hours' => -70],
                    ['status' => 'IN_TRANSIT', 'location_name' => 'Batam Anchorage Approach', 'lat' => 1.1200000, 'lng' => 104.0500000, 'description' => 'Berth congestion delaying arrival by 16h.', 'offset_hours' => -10],
                ],
                'exceptions' => [
                    ['exception_type' => 'PORT_CONGESTION', 'severity' => 'MEDIUM', 'status' => 'INVESTIGATING', 'notes' => 'Berth queue congestion at Singapore hub; coordinating priority slot.', 'detected_offset' => -12, 'resolved_offset' => null],
                ],
            ],
            [
                'shipment_number' => 'CT-2026-004',
                'customer_id' => $customer2->id,
                'carrier_code' => 'MRT',
                'origin_code' => 'IDMAK',
                'destination_code' => 'IDJKT',
                'cargo_type' => 'Automotive & Machinery Parts',
                'weight' => 10500.00,
                'volume' => 34.00,
                'shipping_cost' => 4200.00,
                'currency_code' => 'IDR',
                'expected_departure' => $now->copy()->subDays(3),
                'expected_arrival' => $now->copy()->addDays(2),
                'estimated_arrival' => $now->copy()->addDays(3)->addHours(4),
                'current_status' => 'PICKED_UP',
                'is_delayed' => true,
                'delay_hours' => 28.00,
                'delay_severity' => 'HIGH',
                'items' => [
                    ['item_name' => 'Heavy Diesel Engine Blocks', 'quantity' => 15, 'unit_weight' => 600.00],
                    ['item_name' => 'Hydraulic Pump Assemblies', 'quantity' => 25, 'unit_weight' => 60.00],
                ],
                'events' => [
                    ['status' => 'CREATED', 'location_name' => 'Makassar Logistics Park', 'lat' => -5.1154000, 'lng' => 119.4063000, 'description' => 'Order created by PT Samudra Nusantara.', 'offset_hours' => -72],
                    ['status' => 'BOOKED', 'location_name' => 'Makassar New Port', 'lat' => -5.1154000, 'lng' => 119.4063000, 'description' => 'Booked with Meratus Line.', 'offset_hours' => -60],
                    ['status' => 'PICKED_UP', 'location_name' => 'Makassar Customs Gate', 'lat' => -5.1180000, 'lng' => 119.4120000, 'description' => 'Cleared secondary inspection after 28h schedule shift.', 'offset_hours' => -20],
                ],
                'exceptions' => [
                    ['exception_type' => 'CUSTOMS_HOLD', 'severity' => 'HIGH', 'status' => 'RESOLVED', 'notes' => 'Manifest documentation verified and customs hold released.', 'detected_offset' => -40, 'resolved_offset' => -18],
                ],
            ],
            [
                'shipment_number' => 'CT-2026-005',
                'customer_id' => $customer2->id,
                'carrier_code' => 'SMI',
                'origin_code' => 'IDJKT',
                'destination_code' => 'IDSUB',
                'cargo_type' => 'Food & Beverage Cold Chain',
                'weight' => 5400.00,
                'volume' => 21.00,
                'shipping_cost' => 1950.00,
                'currency_code' => 'IDR',
                'expected_departure' => $now->copy()->addHours(12),
                'expected_arrival' => $now->copy()->addDays(4),
                'estimated_arrival' => $now->copy()->addDays(4),
                'current_status' => 'BOOKED',
                'is_delayed' => false,
                'delay_hours' => 0.00,
                'delay_severity' => 'NONE',
                'items' => [
                    ['item_name' => 'Chilled Beverage Pallets', 'quantity' => 45, 'unit_weight' => 120.00],
                ],
                'events' => [
                    ['status' => 'CREATED', 'location_name' => 'Jakarta Cold Storage Hub', 'lat' => -6.1017270, 'lng' => 106.8687360, 'description' => 'Shipment registered.', 'offset_hours' => -18],
                    ['status' => 'BOOKED', 'location_name' => 'Tanjung Priok Jakarta', 'lat' => -6.1017270, 'lng' => 106.8687360, 'description' => 'Reefer slot confirmed with Samudera Indonesia.', 'offset_hours' => -6],
                ],
                'exceptions' => [],
            ],
            [
                'shipment_number' => 'CT-2026-006',
                'customer_id' => $customer2->id,
                'carrier_code' => 'MSK',
                'origin_code' => 'MYPKG',
                'destination_code' => 'IDBLW',
                'cargo_type' => 'Industrial Packaging Materials',
                'weight' => 7200.00,
                'volume' => 30.00,
                'shipping_cost' => 2800.00,
                'currency_code' => 'USD',
                'expected_departure' => $now->copy()->addDays(2),
                'expected_arrival' => $now->copy()->addDays(6),
                'estimated_arrival' => $now->copy()->addDays(6),
                'current_status' => 'CREATED',
                'is_delayed' => false,
                'delay_hours' => 0.00,
                'delay_severity' => 'NONE',
                'items' => [
                    ['item_name' => 'Corrugated Export Rolls', 'quantity' => 36, 'unit_weight' => 200.00],
                ],
                'events' => [
                    ['status' => 'CREATED', 'location_name' => 'Port Klang Malaysia', 'lat' => 3.0000000, 'lng' => 101.4000000, 'description' => 'Draft shipment created awaiting carrier booking.', 'offset_hours' => -2],
                ],
                'exceptions' => [],
            ],
            // Land & Multimodal Transit Shipments (CT-2026-007 .. CT-2026-012)
            [
                'shipment_number' => 'CT-2026-007',
                'customer_id' => $customer1->id,
                'carrier_code' => 'JNE',
                'origin_code' => 'IDMDN',
                'destination_code' => 'IDBLW',
                'cargo_type' => 'Agro-Industrial Goods (Inland)',
                'weight' => 3200.00,
                'volume' => 14.00,
                'shipping_cost' => 650.00,
                'currency_code' => 'IDR',
                'expected_departure' => $now->copy()->subDays(1),
                'expected_arrival' => $now->copy()->addHours(10),
                'estimated_arrival' => $now->copy()->addHours(10),
                'current_status' => 'IN_TRANSIT',
                'is_delayed' => false,
                'delay_hours' => 0.00,
                'delay_severity' => 'NONE',
                'items' => [
                    ['item_name' => 'Processed Rubber Bales', 'quantity' => 32, 'unit_weight' => 100.00],
                ],
                'events' => [
                    ['status' => 'CREATED', 'location_name' => 'Medan Inland Depot', 'lat' => 3.5952000, 'lng' => 98.6722000, 'description' => 'Inland trucking order created.', 'offset_hours' => -24],
                    ['status' => 'BOOKED', 'location_name' => 'Medan Inland Depot', 'lat' => 3.5952000, 'lng' => 98.6722000, 'description' => 'JNE Cargo truck fleet assigned.', 'offset_hours' => -20],
                    ['status' => 'PICKED_UP', 'location_name' => 'Medan Ring Road Toll Gate', 'lat' => 3.6350000, 'lng' => 98.6780000, 'description' => 'Cargo loaded onto container truck.', 'offset_hours' => -14],
                    ['status' => 'IN_TRANSIT', 'location_name' => 'Belawan Highway Corridor', 'lat' => 3.7150000, 'lng' => 98.6820000, 'description' => 'Inland transit heading to Belawan Port.', 'offset_hours' => -4],
                ],
                'exceptions' => [],
            ],
            [
                'shipment_number' => 'CT-2026-008',
                'customer_id' => $customer1->id,
                'carrier_code' => 'POS',
                'origin_code' => 'IDCKR',
                'destination_code' => 'IDBDO',
                'cargo_type' => 'Pharmaceuticals & Retail',
                'weight' => 2400.00,
                'volume' => 11.50,
                'shipping_cost' => 480.00,
                'currency_code' => 'IDR',
                'expected_departure' => $now->copy()->subDays(1),
                'expected_arrival' => $now->copy()->addHours(18),
                'estimated_arrival' => $now->copy()->addHours(21),
                'current_status' => 'IN_TRANSIT',
                'is_delayed' => false,
                'delay_hours' => 3.00,
                'delay_severity' => 'LOW',
                'items' => [
                    ['item_name' => 'Temperature-Controlled Pharma Boxes', 'quantity' => 24, 'unit_weight' => 100.00],
                ],
                'events' => [
                    ['status' => 'CREATED', 'location_name' => 'Cikarang Dry Port', 'lat' => -6.2836000, 'lng' => 107.1492000, 'description' => 'Dry port dispatch registered.', 'offset_hours' => -22],
                    ['status' => 'BOOKED', 'location_name' => 'Cikarang Dry Port', 'lat' => -6.2836000, 'lng' => 107.1492000, 'description' => 'Pos Logistik Indonesia van assigned.', 'offset_hours' => -18],
                    ['status' => 'PICKED_UP', 'location_name' => 'Karawang Timur Hub', 'lat' => -6.3450000, 'lng' => 107.3200000, 'description' => 'Departed Cikarang Dry Port.', 'offset_hours' => -12],
                    ['status' => 'IN_TRANSIT', 'location_name' => 'Cipularang Toll KM 88', 'lat' => -6.6200000, 'lng' => 107.4400000, 'description' => 'Minor highway traffic delay (+3h) en route to Bandung.', 'offset_hours' => -3],
                ],
                'exceptions' => [],
            ],
            [
                'shipment_number' => 'CT-2026-009',
                'customer_id' => $customer1->id,
                'carrier_code' => 'LLM',
                'origin_code' => 'IDBDO',
                'destination_code' => 'IDJKT',
                'cargo_type' => 'E-Commerce Fulfillment Parcels',
                'weight' => 1850.00,
                'volume' => 9.00,
                'shipping_cost' => 390.00,
                'currency_code' => 'IDR',
                'expected_departure' => $now->copy()->subDays(3),
                'expected_arrival' => $now->copy()->subDays(1),
                'estimated_arrival' => $now->copy()->subDays(1),
                'current_status' => 'DELIVERED',
                'is_delayed' => false,
                'delay_hours' => 0.00,
                'delay_severity' => 'NONE',
                'items' => [
                    ['item_name' => 'Sorted E-Commerce Crates', 'quantity' => 37, 'unit_weight' => 50.00],
                ],
                'events' => [
                    ['status' => 'CREATED', 'location_name' => 'Bandung Logistics Hub', 'lat' => -6.9175000, 'lng' => 107.6191000, 'description' => 'Land express order created.', 'offset_hours' => -72],
                    ['status' => 'BOOKED', 'location_name' => 'Bandung Logistics Hub', 'lat' => -6.9175000, 'lng' => 107.6191000, 'description' => 'Lalamove Fleet box truck confirmed.', 'offset_hours' => -66],
                    ['status' => 'PICKED_UP', 'location_name' => 'Pasteur Toll Gate', 'lat' => -6.8930000, 'lng' => 107.5840000, 'description' => 'Fleet departed Bandung.', 'offset_hours' => -56],
                    ['status' => 'IN_TRANSIT', 'location_name' => 'Bekasi Rest Area KM 19', 'lat' => -6.2650000, 'lng' => 107.0400000, 'description' => 'On schedule approaching Jakarta.', 'offset_hours' => -36],
                    ['status' => 'DELIVERED', 'location_name' => 'Tanjung Priok Jakarta', 'lat' => -6.1017270, 'lng' => 106.8687360, 'description' => 'Delivered to port consolidation warehouse.', 'offset_hours' => -24],
                ],
                'exceptions' => [],
            ],
            [
                'shipment_number' => 'CT-2026-010',
                'customer_id' => $customer2->id,
                'carrier_code' => 'JNE',
                'origin_code' => 'IDCKR',
                'destination_code' => 'IDSBY',
                'cargo_type' => 'Heavy Industrial Spare Parts',
                'weight' => 7600.00,
                'volume' => 28.00,
                'shipping_cost' => 1850.00,
                'currency_code' => 'IDR',
                'expected_departure' => $now->copy()->subDays(2),
                'expected_arrival' => $now->copy()->addHours(12),
                'estimated_arrival' => $now->copy()->addDays(1)->addHours(2),
                'current_status' => 'IN_TRANSIT',
                'is_delayed' => true,
                'delay_hours' => 14.00,
                'delay_severity' => 'MEDIUM',
                'items' => [
                    ['item_name' => 'Steel Conveyor Rollers', 'quantity' => 40, 'unit_weight' => 190.00],
                ],
                'events' => [
                    ['status' => 'CREATED', 'location_name' => 'Cikarang Dry Port', 'lat' => -6.2836000, 'lng' => 107.1492000, 'description' => 'Trans-Java trucking initialized.', 'offset_hours' => -48],
                    ['status' => 'BOOKED', 'location_name' => 'Cikarang Dry Port', 'lat' => -6.2836000, 'lng' => 107.1492000, 'description' => 'JNE Cargo heavy-duty trailer booked.', 'offset_hours' => -42],
                    ['status' => 'PICKED_UP', 'location_name' => 'Cikampek Junction', 'lat' => -6.4150000, 'lng' => 107.4550000, 'description' => 'Truck departed West Java corridor.', 'offset_hours' => -32],
                    ['status' => 'IN_TRANSIT', 'location_name' => 'Semarang Toll Transit Hub', 'lat' => -6.9932000, 'lng' => 110.4203000, 'description' => 'Delayed +14h due to Pantura bridge maintenance.', 'offset_hours' => -8],
                ],
                'exceptions' => [
                    ['exception_type' => 'MISROUTED', 'severity' => 'MEDIUM', 'status' => 'INVESTIGATING', 'notes' => 'Rerouted via southern toll segment due to bridge maintenance.', 'detected_offset' => -8, 'resolved_offset' => null],
                ],
            ],
            [
                'shipment_number' => 'CT-2026-011',
                'customer_id' => $customer2->id,
                'carrier_code' => 'POS',
                'origin_code' => 'IDSBY',
                'destination_code' => 'IDSUB',
                'cargo_type' => 'Consumer Electronics',
                'weight' => 2900.00,
                'volume' => 12.00,
                'shipping_cost' => 310.00,
                'currency_code' => 'IDR',
                'expected_departure' => $now->copy()->subHours(8),
                'expected_arrival' => $now->copy()->addHours(16),
                'estimated_arrival' => $now->copy()->addHours(16),
                'current_status' => 'PICKED_UP',
                'is_delayed' => false,
                'delay_hours' => 0.00,
                'delay_severity' => 'NONE',
                'items' => [
                    ['item_name' => 'Smart Home Appliances', 'quantity' => 29, 'unit_weight' => 100.00],
                ],
                'events' => [
                    ['status' => 'CREATED', 'location_name' => 'Surabaya Inland Terminal', 'lat' => -7.2575000, 'lng' => 112.7521000, 'description' => 'Last-mile port shuttle created.', 'offset_hours' => -14],
                    ['status' => 'BOOKED', 'location_name' => 'Surabaya Inland Terminal', 'lat' => -7.2575000, 'lng' => 112.7521000, 'description' => 'Pos Logistik Indonesia assigned.', 'offset_hours' => -10],
                    ['status' => 'PICKED_UP', 'location_name' => 'Dupak Ring Road Checkpoint', 'lat' => -7.2300000, 'lng' => 112.7410000, 'description' => 'Picked up and heading to Tanjung Perak.', 'offset_hours' => -4],
                ],
                'exceptions' => [],
            ],
            [
                'shipment_number' => 'CT-2026-012',
                'customer_id' => $customer2->id,
                'carrier_code' => 'LLM',
                'origin_code' => 'IDMDN',
                'destination_code' => 'IDCKR',
                'cargo_type' => 'Multimodal FMCG Distribution',
                'weight' => 5100.00,
                'volume' => 24.00,
                'shipping_cost' => 1420.00,
                'currency_code' => 'IDR',
                'expected_departure' => $now->copy()->addHours(6),
                'expected_arrival' => $now->copy()->addDays(5),
                'estimated_arrival' => $now->copy()->addDays(5),
                'current_status' => 'BOOKED',
                'is_delayed' => false,
                'delay_hours' => 0.00,
                'delay_severity' => 'NONE',
                'items' => [
                    ['item_name' => 'Packaged Food & Beverage Cartons', 'quantity' => 102, 'unit_weight' => 50.00],
                ],
                'events' => [
                    ['status' => 'CREATED', 'location_name' => 'Medan Inland Depot', 'lat' => 3.5952000, 'lng' => 98.6722000, 'description' => 'Multimodal order registered.', 'offset_hours' => -12],
                    ['status' => 'BOOKED', 'location_name' => 'Medan Inland Depot', 'lat' => 3.5952000, 'lng' => 98.6722000, 'description' => 'Lalamove Fleet multimodal slot booked.', 'offset_hours' => -4],
                ],
                'exceptions' => [],
            ],
        ];

        foreach ($shipmentsData as $data) {
            $carrier = $carriers->get($data['carrier_code']);
            $origin = $locations->get($data['origin_code']);
            $destination = $locations->get($data['destination_code']);

            if (! $carrier || ! $origin || ! $destination) {
                continue;
            }

            $shipment = Shipment::updateOrCreate(
                ['shipment_number' => $data['shipment_number']],
                [
                    'customer_id' => $data['customer_id'],
                    'carrier_id' => $carrier->id,
                    'origin_location_id' => $origin->id,
                    'destination_location_id' => $destination->id,
                    'cargo_type' => $data['cargo_type'],
                    'weight' => $data['weight'],
                    'volume' => $data['volume'],
                    'shipping_cost' => $data['shipping_cost'],
                    'currency_code' => $data['currency_code'],
                    'expected_departure' => $data['expected_departure'],
                    'expected_arrival' => $data['expected_arrival'],
                    'estimated_arrival' => $data['estimated_arrival'],
                    'current_status' => $data['current_status'],
                    'is_delayed' => $data['is_delayed'],
                    'delay_hours' => $data['delay_hours'],
                    'delay_severity' => $data['delay_severity'],
                ]
            );

            foreach ($data['items'] as $item) {
                ShipmentItem::firstOrCreate(
                    [
                        'shipment_id' => $shipment->id,
                        'item_name' => $item['item_name'],
                    ],
                    [
                        'quantity' => $item['quantity'],
                        'unit_weight' => $item['unit_weight'],
                    ]
                );
            }

            foreach ($data['events'] as $ev) {
                TrackingEvent::firstOrCreate(
                    [
                        'shipment_id' => $shipment->id,
                        'status' => $ev['status'],
                        'location_name' => $ev['location_name'],
                    ],
                    [
                        'latitude' => $ev['lat'],
                        'longitude' => $ev['lng'],
                        'description' => $ev['description'],
                        'recorded_at' => $now->copy()->addHours($ev['offset_hours']),
                        'created_by' => $operator?->id,
                    ]
                );
            }

            foreach ($data['exceptions'] as $ex) {
                ShipmentException::firstOrCreate(
                    [
                        'shipment_id' => $shipment->id,
                        'exception_type' => $ex['exception_type'],
                    ],
                    [
                        'severity' => $ex['severity'],
                        'status' => $ex['status'],
                        'notes' => $ex['notes'],
                        'detected_at' => $now->copy()->addHours($ex['detected_offset']),
                        'resolved_at' => $ex['resolved_offset'] !== null ? $now->copy()->addHours($ex['resolved_offset']) : null,
                    ]
                );
            }
        }

        // Seed Idempotent In-App Notifications
        $seededShipments = Shipment::whereIn('shipment_number', [
            'CT-2026-001', 'CT-2026-002', 'CT-2026-003', 'CT-2026-004', 'CT-2026-005', 'CT-2026-010',
        ])->get()->keyBy('shipment_number');

        $notificationsData = [
            [
                'user' => $admin,
                'shipment' => $seededShipments->get('CT-2026-003'),
                'title' => 'Port Congestion Alert: CT-2026-003',
                'message' => 'Shipment CT-2026-003 mengalami antrean sandar (+16h) di pendekatan Singapura.',
                'is_read' => false,
            ],
            [
                'user' => $admin,
                'shipment' => $seededShipments->get('CT-2026-004'),
                'title' => 'Customs Hold Resolved: CT-2026-004',
                'message' => 'Kendala CUSTOMS_HOLD pada shipment CT-2026-004 telah berstatus RESOLVED.',
                'is_read' => true,
            ],
            [
                'user' => $operator,
                'shipment' => $seededShipments->get('CT-2026-002'),
                'title' => 'WEATHER_DELAY Dilaporkan: CT-2026-002',
                'message' => 'Cuaca buruk di Selat Karimata memicu peringatan WEATHER_DELAY (+4h) pada CT-2026-002.',
                'is_read' => false,
            ],
            [
                'user' => $operator,
                'shipment' => $seededShipments->get('CT-2026-003'),
                'title' => 'Investigasi PORT_CONGESTION: CT-2026-003',
                'message' => 'Mohon pantau slot sandar Maersk Line untuk CT-2026-003.',
                'is_read' => false,
            ],
            [
                'user' => $customer1,
                'shipment' => $seededShipments->get('CT-2026-001'),
                'title' => 'Pengiriman CT-2026-001 Telah Tiba (DELIVERED)',
                'message' => 'Kargo CT-2026-001 dari Belawan Medan telah tiba tepat waktu di Port of Singapore.',
                'is_read' => false,
            ],
            [
                'user' => $customer1,
                'shipment' => $seededShipments->get('CT-2026-002'),
                'title' => 'Peringatan WEATHER_DELAY: CT-2026-002',
                'message' => 'Estimasi kedatangan CT-2026-002 bergeser +4 jam akibat cuaca di Laut Jawa.',
                'is_read' => false,
            ],
            [
                'user' => $customer2,
                'shipment' => $seededShipments->get('CT-2026-004'),
                'title' => 'Jadwal & Status Keberangkatan CT-2026-004',
                'message' => 'Shipment CT-2026-004 rute Makassar → Tanjung Priok telah melewati pemeriksaan bea cukai.',
                'is_read' => false,
            ],
            [
                'user' => $customer2,
                'shipment' => $seededShipments->get('CT-2026-005'),
                'title' => 'Booking Dikonfirmasi: CT-2026-005',
                'message' => 'Slot kontainer Samudera Indonesia untuk CT-2026-005 telah dikonfirmasi sesuai jadwal.',
                'is_read' => false,
            ],
        ];

        foreach ($notificationsData as $notif) {
            if (! $notif['user']) {
                continue;
            }

            Notification::firstOrCreate(
                [
                    'user_id' => $notif['user']->id,
                    'shipment_id' => $notif['shipment']?->id,
                    'title' => $notif['title'],
                ],
                [
                    'message' => $notif['message'],
                    'is_read' => $notif['is_read'],
                ]
            );
        }

        // Seed 10 Idempotent System Audit Logs
        $ct1 = $seededShipments->get('CT-2026-001');
        $ct2 = $seededShipments->get('CT-2026-002');
        $ct3 = $seededShipments->get('CT-2026-003');
        $ct4 = $seededShipments->get('CT-2026-004');
        $maersk = $carriers->get('MSK');
        $jne = $carriers->get('JNE');
        $cikarang = $locations->get('IDCKR');

        $auditLogsData = [
            [
                'user_id' => $admin?->id,
                'action' => 'USER_LOGIN',
                'entity_type' => 'User',
                'entity_id' => $admin?->id ?? 1,
                'details' => ['email' => 'admin@cargotrace.test', 'role' => 'admin', 'ip' => '127.0.0.1'],
            ],
            [
                'user_id' => $operator?->id,
                'action' => 'SHIPMENT_CREATED',
                'entity_type' => 'Shipment',
                'entity_id' => $ct1?->id ?? 1,
                'details' => ['shipment_number' => 'CT-2026-001', 'carrier' => 'Meratus Line', 'origin' => 'IDBLW', 'destination' => 'SGSIN'],
            ],
            [
                'user_id' => $operator?->id,
                'action' => 'SHIPMENT_STATUS_UPDATED',
                'entity_type' => 'Shipment',
                'entity_id' => $ct1?->id ?? 1,
                'details' => ['shipment_number' => 'CT-2026-001', 'from' => 'IN_TRANSIT', 'to' => 'DELIVERED'],
            ],
            [
                'user_id' => $operator?->id,
                'action' => 'TRACKING_EVENT_RECORDED',
                'entity_type' => 'TrackingEvent',
                'entity_id' => $ct2?->id ?? 2,
                'details' => ['shipment_number' => 'CT-2026-002', 'status' => 'IN_TRANSIT', 'location' => 'Java Sea Maritime Lane'],
            ],
            [
                'user_id' => $operator?->id,
                'action' => 'EXCEPTION_REPORTED',
                'entity_type' => 'ShipmentException',
                'entity_id' => $ct2?->id ?? 2,
                'details' => ['shipment_number' => 'CT-2026-002', 'exception_type' => 'WEATHER_DELAY', 'severity' => 'LOW'],
            ],
            [
                'user_id' => $operator?->id,
                'action' => 'EXCEPTION_INVESTIGATING',
                'entity_type' => 'ShipmentException',
                'entity_id' => $ct3?->id ?? 3,
                'details' => ['shipment_number' => 'CT-2026-003', 'exception_type' => 'PORT_CONGESTION', 'status' => 'INVESTIGATING'],
            ],
            [
                'user_id' => $operator?->id,
                'action' => 'EXCEPTION_RESOLVED',
                'entity_type' => 'ShipmentException',
                'entity_id' => $ct4?->id ?? 4,
                'details' => ['shipment_number' => 'CT-2026-004', 'exception_type' => 'CUSTOMS_HOLD', 'status' => 'RESOLVED'],
            ],
            [
                'user_id' => $admin?->id,
                'action' => 'CARRIER_UPDATED',
                'entity_type' => 'Carrier',
                'entity_id' => $maersk?->id ?? 3,
                'details' => ['carrier_code' => 'MSK', 'name' => 'Maersk Line', 'category' => 'maritime'],
            ],
            [
                'user_id' => $admin?->id,
                'action' => 'CARRIER_CREATED',
                'entity_type' => 'Carrier',
                'entity_id' => $jne?->id ?? 4,
                'details' => ['carrier_code' => 'JNE', 'name' => 'JNE Cargo', 'category' => 'land'],
            ],
            [
                'user_id' => $admin?->id,
                'action' => 'LOCATION_CREATED',
                'entity_type' => 'Location',
                'entity_id' => $cikarang?->id ?? 8,
                'details' => ['location_code' => 'IDCKR', 'name' => 'Cikarang Dry Port', 'country' => 'Indonesia'],
            ],
        ];

        foreach ($auditLogsData as $log) {
            AuditLog::firstOrCreate(
                [
                    'action' => $log['action'],
                    'entity_type' => $log['entity_type'],
                    'entity_id' => $log['entity_id'],
                ],
                [
                    'user_id' => $log['user_id'],
                    'details' => $log['details'],
                ]
            );
        }
    }
}
