<?php

namespace Database\Seeders;

use App\Models\Carrier;
use App\Models\Location;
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
        $operator = User::where('email', 'operator@cargotrace.test')->first();
        $customer1 = User::where('email', 'customer@cargotrace.test')->first();
        $customer2 = User::where('email', 'customer2@cargotrace.test')->first();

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
                'shipment_number' => 'CT-DEMO-1001',
                'customer_id' => $customer1->id,
                'carrier_code' => 'FSH',
                'origin_code' => 'IDJKT',
                'destination_code' => 'SGSIN',
                'cargo_type' => 'Electronics & Semiconductors',
                'weight' => 4250.00,
                'volume' => 18.50,
                'shipping_cost' => 3200.00,
                'currency_code' => 'USD',
                'expected_departure' => $now->copy()->subDays(5),
                'expected_arrival' => $now->copy()->subDays(2),
                'estimated_arrival' => $now->copy()->subDays(2),
                'current_status' => 'DELIVERED',
                'is_delayed' => false,
                'delay_hours' => 0.00,
                'delay_severity' => 'NONE',
                'items' => [
                    ['item_name' => 'Industrial Server Racks', 'quantity' => 12, 'unit_weight' => 250.00],
                    ['item_name' => 'Optical Network Switches', 'quantity' => 25, 'unit_weight' => 50.00],
                ],
                'events' => [
                    ['status' => 'CREATED', 'location_name' => 'Jakarta Logistics Hub', 'lat' => -6.1017270, 'lng' => 106.8687360, 'description' => 'Shipment order registered in CargoTrace.', 'offset_hours' => -120],
                    ['status' => 'BOOKED', 'location_name' => 'Port of Tanjung Priok', 'lat' => -6.1017270, 'lng' => 106.8687360, 'description' => 'Vessel slot confirmed with FastShip.', 'offset_hours' => -110],
                    ['status' => 'PICKED_UP', 'location_name' => 'Tanjung Priok Terminal 3', 'lat' => -6.0950000, 'lng' => 106.8850000, 'description' => 'Container sealed and loaded onto vessel.', 'offset_hours' => -96],
                    ['status' => 'IN_TRANSIT', 'location_name' => 'Singapore Strait', 'lat' => 1.1500000, 'lng' => 103.6500000, 'description' => 'Vessel cruising on schedule toward Singapore.', 'offset_hours' => -64],
                    ['status' => 'DELIVERED', 'location_name' => 'Port of Singapore', 'lat' => 1.2644630, 'lng' => 103.8222090, 'description' => 'Cargo discharged and signed off by consignee.', 'offset_hours' => -48],
                ],
                'exceptions' => [
                    ['exception_type' => 'DOCUMENTATION_ISSUE', 'severity' => 'LOW', 'status' => 'RESOLVED', 'notes' => 'Commercial invoice HS code verified and cleared.', 'detected_offset' => -100, 'resolved_offset' => -92],
                ],
            ],
            [
                'shipment_number' => 'CT-DEMO-1002',
                'customer_id' => $customer1->id,
                'carrier_code' => 'CGP',
                'origin_code' => 'SGSIN',
                'destination_code' => 'NLRTM',
                'cargo_type' => 'Medical & Cold-Chain Supplies',
                'weight' => 6800.00,
                'volume' => 28.00,
                'shipping_cost' => 7850.00,
                'currency_code' => 'USD',
                'expected_departure' => $now->copy()->subDays(4),
                'expected_arrival' => $now->copy()->addDays(3),
                'estimated_arrival' => $now->copy()->addDays(3)->addHours(4),
                'current_status' => 'IN_TRANSIT',
                'is_delayed' => false,
                'delay_hours' => 4.00,
                'delay_severity' => 'LOW',
                'items' => [
                    ['item_name' => 'Diagnostic Imaging Modules', 'quantity' => 8, 'unit_weight' => 650.00],
                    ['item_name' => 'Sterile Lab Consumables', 'quantity' => 40, 'unit_weight' => 40.00],
                ],
                'events' => [
                    ['status' => 'CREATED', 'location_name' => 'Singapore Export Zone', 'lat' => 1.2644630, 'lng' => 103.8222090, 'description' => 'Export booking created.', 'offset_hours' => -96],
                    ['status' => 'BOOKED', 'location_name' => 'Port of Singapore', 'lat' => 1.2644630, 'lng' => 103.8222090, 'description' => 'Reefer container allocated by CargoPro.', 'offset_hours' => -88],
                    ['status' => 'PICKED_UP', 'location_name' => 'PSA Tuas Mega Port', 'lat' => 1.2800000, 'lng' => 103.6300000, 'description' => 'Container gated in and loaded.', 'offset_hours' => -76],
                    ['status' => 'IN_TRANSIT', 'location_name' => 'Suez Canal Maritime Corridor', 'lat' => 30.5852000, 'lng' => 32.2654000, 'description' => 'Minor 4h weather rerouting en route to Rotterdam.', 'offset_hours' => -18],
                ],
                'exceptions' => [
                    ['exception_type' => 'WEATHER_DELAY', 'severity' => 'LOW', 'status' => 'INVESTIGATING', 'notes' => 'Moderate crosswind in Red Sea; monitoring ETA.', 'detected_offset' => -20, 'resolved_offset' => null],
                ],
            ],
            [
                'shipment_number' => 'CT-DEMO-1003',
                'customer_id' => $customer1->id,
                'carrier_code' => 'LGP',
                'origin_code' => 'IDJKT',
                'destination_code' => 'USLAX',
                'cargo_type' => 'Textiles & Apparel',
                'weight' => 9400.00,
                'volume' => 42.00,
                'shipping_cost' => 9100.00,
                'currency_code' => 'USD',
                'expected_departure' => $now->copy()->subDays(6),
                'expected_arrival' => $now->copy()->addDays(1),
                'estimated_arrival' => $now->copy()->addDays(1)->addHours(16),
                'current_status' => 'IN_TRANSIT',
                'is_delayed' => true,
                'delay_hours' => 16.00,
                'delay_severity' => 'MEDIUM',
                'items' => [
                    ['item_name' => 'Export Garment Pallets', 'quantity' => 60, 'unit_weight' => 156.67],
                ],
                'events' => [
                    ['status' => 'CREATED', 'location_name' => 'Jakarta Freight Terminal', 'lat' => -6.1017270, 'lng' => 106.8687360, 'description' => 'Shipment initialized.', 'offset_hours' => -140],
                    ['status' => 'BOOKED', 'location_name' => 'Port of Tanjung Priok', 'lat' => -6.1017270, 'lng' => 106.8687360, 'description' => 'Carrier space confirmed.', 'offset_hours' => -130],
                    ['status' => 'PICKED_UP', 'location_name' => 'Jakarta Container Yard', 'lat' => -6.1100000, 'lng' => 106.8900000, 'description' => 'Departed origin terminal.', 'offset_hours' => -115],
                    ['status' => 'IN_TRANSIT', 'location_name' => 'Mid-Pacific Transshipment Hub', 'lat' => 21.3069000, 'lng' => -157.8583000, 'description' => 'Berth queue delay reported (+16h ETA shift).', 'offset_hours' => -12],
                ],
                'exceptions' => [
                    ['exception_type' => 'PORT_CONGESTION', 'severity' => 'MEDIUM', 'status' => 'OPEN', 'notes' => 'Terminal berth congestion delaying unloading window by 16 hours.', 'detected_offset' => -14, 'resolved_offset' => null],
                ],
            ],
            [
                'shipment_number' => 'CT-DEMO-1004',
                'customer_id' => $customer2->id,
                'carrier_code' => 'FSH',
                'origin_code' => 'MYPKG',
                'destination_code' => 'DEHAM',
                'cargo_type' => 'Automotive Spare Parts',
                'weight' => 11200.00,
                'volume' => 36.50,
                'shipping_cost' => 8400.00,
                'currency_code' => 'EUR',
                'expected_departure' => $now->copy()->subDays(3),
                'expected_arrival' => $now->copy()->addDays(2),
                'estimated_arrival' => $now->copy()->addDays(3)->addHours(6),
                'current_status' => 'PICKED_UP',
                'is_delayed' => true,
                'delay_hours' => 30.00,
                'delay_severity' => 'HIGH',
                'items' => [
                    ['item_name' => 'Precision Transmission Assemblies', 'quantity' => 32, 'unit_weight' => 280.00],
                    ['item_name' => 'Alloy Brake Calipers', 'quantity' => 80, 'unit_weight' => 28.00],
                ],
                'events' => [
                    ['status' => 'CREATED', 'location_name' => 'Port Klang Logistics Park', 'lat' => 3.0000000, 'lng' => 101.4000000, 'description' => 'Order created by Customer Two.', 'offset_hours' => -72],
                    ['status' => 'BOOKED', 'location_name' => 'Port Klang', 'lat' => 3.0000000, 'lng' => 101.4000000, 'description' => 'Booked on FastShip Europe Express.', 'offset_hours' => -60],
                    ['status' => 'PICKED_UP', 'location_name' => 'Port Klang Customs Gate', 'lat' => 3.0150000, 'lng' => 101.3850000, 'description' => 'Held for secondary export customs inspection (+30h).', 'offset_hours' => -24],
                ],
                'exceptions' => [
                    ['exception_type' => 'CUSTOMS_HOLD', 'severity' => 'HIGH', 'status' => 'OPEN', 'notes' => 'Awaiting physical customs clearance documentation.', 'detected_offset' => -24, 'resolved_offset' => null],
                ],
            ],
            [
                'shipment_number' => 'CT-DEMO-1005',
                'customer_id' => $customer2->id,
                'carrier_code' => 'CGP',
                'origin_code' => 'AUMEL',
                'destination_code' => 'AUSYD',
                'cargo_type' => 'Agricultural Commodities',
                'weight' => 5500.00,
                'volume' => 22.00,
                'shipping_cost' => 2450.00,
                'currency_code' => 'AUD',
                'expected_departure' => $now->copy()->addHours(12),
                'expected_arrival' => $now->copy()->addDays(4),
                'estimated_arrival' => $now->copy()->addDays(4),
                'current_status' => 'BOOKED',
                'is_delayed' => false,
                'delay_hours' => 0.00,
                'delay_severity' => 'NONE',
                'items' => [
                    ['item_name' => 'Packaged Grain Crates', 'quantity' => 50, 'unit_weight' => 110.00],
                ],
                'events' => [
                    ['status' => 'CREATED', 'location_name' => 'Melbourne Export Depot', 'lat' => -37.8300000, 'lng' => 144.9210000, 'description' => 'Shipment created.', 'offset_hours' => -18],
                    ['status' => 'BOOKED', 'location_name' => 'Port of Melbourne', 'lat' => -37.8300000, 'lng' => 144.9210000, 'description' => 'Container booking confirmed.', 'offset_hours' => -6],
                ],
                'exceptions' => [],
            ],
            [
                'shipment_number' => 'CT-DEMO-1006',
                'customer_id' => $customer2->id,
                'carrier_code' => 'LGP',
                'origin_code' => 'USNYC',
                'destination_code' => 'NLRTM',
                'cargo_type' => 'Industrial Machinery',
                'weight' => 14800.00,
                'volume' => 54.00,
                'shipping_cost' => 11200.00,
                'currency_code' => 'USD',
                'expected_departure' => $now->copy()->addDays(2),
                'expected_arrival' => $now->copy()->addDays(7),
                'estimated_arrival' => $now->copy()->addDays(7),
                'current_status' => 'CREATED',
                'is_delayed' => false,
                'delay_hours' => 0.00,
                'delay_severity' => 'NONE',
                'items' => [
                    ['item_name' => 'CNC Milling Unit', 'quantity' => 2, 'unit_weight' => 7400.00],
                ],
                'events' => [
                    ['status' => 'CREATED', 'location_name' => 'Newark Freight Hub', 'lat' => 40.6690000, 'lng' => -74.0450000, 'description' => 'Draft shipment created awaiting carrier booking.', 'offset_hours' => -2],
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
    }
}
