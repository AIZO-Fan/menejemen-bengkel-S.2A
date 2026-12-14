<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Service;
use App\Models\ServiceOrder;
use App\Models\ServiceOrderItem;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\WorkshopSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Owner Account
        User::updateOrCreate(
            ['email' => 'owner@apexgarage.id'],
            [
                'name' => 'Hendra Wijaya (Pemilik)',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Workshop Settings
        WorkshopSetting::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Bengkel S.2A',
                'tagline' => 'Presisi Mekanik, Performa Maksimal',
                'description' => 'Bengkel mobil umum terpercaya dengan peralatan diagnosa modern, mekanik berpengalaman, serta sistem estimasi biaya transparan sebelum pengerjaan dilakukan.',
                'address' => 'Jl. Raya Otomotif No. 88, Kebayoran Baru, Jakarta Selatan',
                'phone' => '(021) 720-8899',
                'whatsapp' => '6281298765432',
                'email' => 'service@apexgarage.id',
                'operating_hours' => 'Senin - Sabtu: 08.00 - 17.30 WIB',
            ]
        );

        // 3. Master Services
        $services = [
            [
                'name' => 'Tune Up & Perawatan Berkala',
                'category' => 'Perawatan Berkala',
                'description' => 'Pembersihan ruang bakar, throttle body, pengecekan busi, filter udara, dan penyetelan performa mesin agar tetap irit dan bertenaga.',
                'estimated_price' => 450000,
                'estimated_duration' => '2 - 3 Jam',
                'icon' => 'wrench',
            ],
            [
                'name' => 'Ganti Oli & Filter Mesin',
                'category' => 'Perawatan Berkala',
                'description' => 'Penggantian oli mesin full synthetic berkualitas tinggi beserta filter oli original dan pengecekan 20 titik vital kendaraan.',
                'estimated_price' => 350000,
                'estimated_duration' => '45 - 60 Menit',
                'icon' => 'droplet',
            ],
            [
                'name' => 'Servis Sistem Rem & ABS',
                'category' => 'Kaki-Kaki & Rem',
                'description' => 'Pengecekan dan penggantian kampas rem, bubut piringan cakram, kuras minyak rem, serta kalibrasi sensor ABS.',
                'estimated_price' => 300000,
                'estimated_duration' => '1 - 2 Jam',
                'icon' => 'disc',
            ],
            [
                'name' => 'Servis AC & Kelistrikan',
                'category' => 'AC & Kelistrikan',
                'description' => 'Flushing freon, pembersihan evaporator & kondensor, pengecekan kompresor AC, aki, alternator, dan sistem kelistrikan.',
                'estimated_price' => 375000,
                'estimated_duration' => '2 Jam',
                'icon' => 'snowflake',
            ],
            [
                'name' => 'Spooring, Balancing & Kaki-Kaki',
                'category' => 'Kaki-Kaki & Rem',
                'description' => 'Penyelarasan sudut roda 3D, balancing 4 roda, serta pemeriksaan shockbreaker, ball joint, tie rod, dan bushing arm.',
                'estimated_price' => 400000,
                'estimated_duration' => '1.5 - 2 Jam',
                'icon' => 'compass',
            ],
            [
                'name' => 'Diagnosa ECU & Scan Komputer',
                'category' => 'Diagnosa',
                'description' => 'Pemindaian menyeluruh sistem komputerisasi kendaraan (OBD-II) untuk mendeteksi kode error mesin, transmisi, dan sensor.',
                'estimated_price' => 200000,
                'estimated_duration' => '45 Menit',
                'icon' => 'cpu',
            ],
        ];

        $serviceModels = [];
        foreach ($services as $srv) {
            $serviceModels[] = Service::create($srv);
        }

        // 4. Customers & Vehicles
        $customersData = [
            [
                'name' => 'Budi Santoso',
                'phone' => '081234567801',
                'email' => 'budi.santoso@example.com',
                'address' => 'Jl. Kemang Timur No. 14, Jakarta Selatan',
                'vehicle' => ['plate_number' => 'B 1428 KJL', 'brand' => 'Toyota', 'model' => 'Innova Zenix', 'year' => 2023, 'color' => 'Hitam Metalik', 'mileage' => 32400],
            ],
            [
                'name' => 'Siti Rahmawati',
                'phone' => '081345678902',
                'email' => 'siti.rahma@example.com',
                'address' => 'Jl. Gandaria Tengah No. 22, Jakarta Selatan',
                'vehicle' => ['plate_number' => 'B 2891 SZX', 'brand' => 'Honda', 'model' => 'Civic RS', 'year' => 2022, 'color' => 'Putih Mutiara', 'mileage' => 28100],
            ],
            [
                'name' => 'Andi Pratama',
                'phone' => '085678901234',
                'email' => null,
                'address' => 'Jl. Fatmawati No. 105, Jakarta Selatan',
                'vehicle' => ['plate_number' => 'B 1904 PJR', 'brand' => 'Mitsubishi', 'model' => 'Pajero Sport', 'year' => 2021, 'color' => 'Abu-Abu', 'mileage' => 54000],
            ],
            [
                'name' => 'Dewi Lestari',
                'phone' => '087890123456',
                'email' => 'dewi.lestari@example.com',
                'address' => 'Jl. Radio Dalam No. 9, Jakarta Selatan',
                'vehicle' => ['plate_number' => 'B 1173 ERT', 'brand' => 'Suzuki', 'model' => 'Ertiga Hybrid', 'year' => 2023, 'color' => 'Silver', 'mileage' => 19500],
            ],
            [
                'name' => 'Reza Mahendra',
                'phone' => '081901234567',
                'email' => 'reza.m@example.com',
                'address' => 'Jl. Senopati No. 41, Jakarta Selatan',
                'vehicle' => ['plate_number' => 'B 8821 BMW', 'brand' => 'BMW', 'model' => '320i M Sport', 'year' => 2020, 'color' => 'Biru Sapphire', 'mileage' => 41200],
            ],
            [
                'name' => 'Agus Setiawan',
                'phone' => '081287654321',
                'email' => null,
                'address' => 'Jl. Cipete Raya No. 77, Jakarta Selatan',
                'vehicle' => ['plate_number' => 'B 2045 AVZ', 'brand' => 'Toyota', 'model' => 'Avanza Veloz', 'year' => 2019, 'color' => 'Putih', 'mileage' => 76800],
            ],
        ];

        $vehicles = [];
        foreach ($customersData as $data) {
            $vehicleData = $data['vehicle'];
            unset($data['vehicle']);
            $customer = Customer::create($data);
            $vehicles[] = Vehicle::create(array_merge($vehicleData, ['customer_id' => $customer->id]));
        }

        // 5. Service Orders (Historical + Active Today)
        $ordersConfig = [
            // 10 days ago - Lunas & Diambil
            [
                'booking_code' => 'BKL-261203-A1B2',
                'vehicle' => $vehicles[4],
                'service' => $serviceModels[0],
                'source' => 'online',
                'date_offset' => -10,
                'time' => '09:00',
                'complaint' => 'Mesin agak bergetar saat idle dan tarikan awal terasa berat.',
                'inspection_notes' => 'Busi silinder 2 & 3 sudah aus, throttle body kotor. Perlu tune up dan ganti busi iridium.',
                'status' => 'diambil',
                'estimated_cost' => 1450000,
                'items' => [
                    ['item_name' => 'Jasa Tune Up & Carbon Clean', 'type' => 'jasa', 'qty' => 1, 'unit_price' => 550000],
                    ['item_name' => 'Busi Iridium Original (Set 4 pcs)', 'type' => 'sparepart', 'qty' => 4, 'unit_price' => 225000],
                ],
                'payment' => ['amount' => 1450000, 'method' => 'transfer', 'offset' => -10],
            ],
            // 6 days ago - Lunas & Diambil
            [
                'booking_code' => 'BKL-261207-C3D4',
                'vehicle' => $vehicles[2],
                'service' => $serviceModels[2],
                'source' => 'whatsapp',
                'date_offset' => -6,
                'time' => '10:30',
                'complaint' => 'Rem berdecit saat kecepatan rendah dan setir sedikit bergetar saat pengereman.',
                'inspection_notes' => 'Kampas rem depan tersisa 15%, piringan cakram sedikit bergelombang perlu dibubut.',
                'status' => 'diambil',
                'estimated_cost' => 1180000,
                'items' => [
                    ['item_name' => 'Jasa Servis Rem & Bubut Disc Brake', 'type' => 'jasa', 'qty' => 1, 'unit_price' => 430000],
                    ['item_name' => 'Kampas Rem Depan Set Original', 'type' => 'sparepart', 'qty' => 1, 'unit_price' => 750000],
                ],
                'payment' => ['amount' => 1180000, 'method' => 'qris', 'offset' => -6],
            ],
            // 3 days ago - Lunas & Diambil
            [
                'booking_code' => 'BKL-261210-E5F6',
                'vehicle' => $vehicles[5],
                'service' => $serviceModels[3],
                'source' => 'walk_in',
                'date_offset' => -3,
                'time' => '13:00',
                'complaint' => 'AC kurang dingin saat siang hari macet.',
                'inspection_notes' => 'Evaporator berdebu tebal dan tekanan freon berkurang. Dilakukan servis AC menyeluruh.',
                'status' => 'diambil',
                'estimated_cost' => 650000,
                'items' => [
                    ['item_name' => 'Jasa Cuci Evaporator & Flushing AC', 'type' => 'jasa', 'qty' => 1, 'unit_price' => 400000],
                    ['item_name' => 'Freon R134a + Oli Kompresor + Filter Kabin', 'type' => 'sparepart', 'qty' => 1, 'unit_price' => 250000],
                ],
                'payment' => ['amount' => 650000, 'method' => 'tunai', 'offset' => -3],
            ],
            // Yesterday - Lunas & Diambil
            [
                'booking_code' => 'BKL-261212-G7H8',
                'vehicle' => $vehicles[1],
                'service' => $serviceModels[1],
                'source' => 'online',
                'date_offset' => -1,
                'time' => '09:30',
                'complaint' => 'Servis ganti oli rutin kelipatan 10.000 km.',
                'inspection_notes' => 'Kondisi kaki-kaki dan rem aman. Oli mesin dan filter diganti.',
                'status' => 'diambil',
                'estimated_cost' => 820000,
                'items' => [
                    ['item_name' => 'Jasa Ganti Oli & General Check 20 Titik', 'type' => 'jasa', 'qty' => 1, 'unit_price' => 150000],
                    ['item_name' => 'Oli Mesin 0W-20 Full Synthetic (4 Liter)', 'type' => 'sparepart', 'qty' => 4, 'unit_price' => 145000],
                    ['item_name' => 'Filter Oli Original', 'type' => 'sparepart', 'qty' => 1, 'unit_price' => 90000],
                ],
                'payment' => ['amount' => 820000, 'method' => 'debit', 'offset' => -1],
            ],
            // Today - Selesai (Menunggu diambil & pelunasan)
            [
                'booking_code' => 'BKL-261213-J9K1',
                'vehicle' => $vehicles[0],
                'service' => $serviceModels[4],
                'source' => 'telepon',
                'date_offset' => 0,
                'time' => '08:30',
                'complaint' => 'Setir terasa menarik ke kiri saat jalan lurus dan bunyi gluduk di jalan berlubang.',
                'inspection_notes' => 'Link stabilizer kiri aus dan sudut toe roda depan melenceng. Sudah diganti & spooring 3D.',
                'status' => 'selesai',
                'estimated_cost' => 980000,
                'items' => [
                    ['item_name' => 'Jasa Spooring 3D & Balancing 4 Roda', 'type' => 'jasa', 'qty' => 1, 'unit_price' => 400000],
                    ['item_name' => 'Jasa Bongkar Pasang Kaki-Kaki', 'type' => 'jasa', 'qty' => 1, 'unit_price' => 180000],
                    ['item_name' => 'Link Stabilizer Depan Kiri Original', 'type' => 'sparepart', 'qty' => 1, 'unit_price' => 400000],
                ],
                'payment' => ['amount' => 500000, 'method' => 'transfer', 'offset' => 0, 'notes' => 'DP 50%'],
            ],
            // Today - Sedang Dikerjakan
            [
                'booking_code' => 'BKL-261213-M2N3',
                'vehicle' => $vehicles[3],
                'service' => $serviceModels[0],
                'source' => 'online',
                'date_offset' => 0,
                'time' => '10:00',
                'complaint' => 'Lampu check engine menyala sejak kemarin sore dan konsumsi BBM terasa boros.',
                'inspection_notes' => 'Hasil scan ECU menunjukkan sensor O2 kotor. Sedang dilakukan pembersihan injector & tune up.',
                'status' => 'dikerjakan',
                'estimated_cost' => 550000,
                'items' => [
                    ['item_name' => 'Jasa Scan ECU OBD-II & Reset', 'type' => 'jasa', 'qty' => 1, 'unit_price' => 200000],
                    ['item_name' => 'Jasa Tune Up & Cleaning Injector', 'type' => 'jasa', 'qty' => 1, 'unit_price' => 350000],
                ],
                'payment' => null,
            ],
            // Today - Menunggu Antrean
            [
                'booking_code' => 'BKL-261213-P4Q5',
                'vehicle' => $vehicles[2],
                'service' => $serviceModels[1],
                'source' => 'whatsapp',
                'date_offset' => 0,
                'time' => '14:00',
                'complaint' => 'Ganti oli mesin diesel dan cek filter solar.',
                'inspection_notes' => null,
                'status' => 'menunggu',
                'estimated_cost' => 0,
                'items' => [],
                'payment' => null,
            ],
        ];

        foreach ($ordersConfig as $cfg) {
            $date = now()->addDays($cfg['date_offset']);
            $order = ServiceOrder::create([
                'booking_code' => $cfg['booking_code'],
                'customer_id' => $cfg['vehicle']->customer_id,
                'vehicle_id' => $cfg['vehicle']->id,
                'service_id' => $cfg['service']->id,
                'source' => $cfg['source'],
                'scheduled_date' => $date->toDateString(),
                'scheduled_time' => $cfg['time'],
                'complaint' => $cfg['complaint'],
                'inspection_notes' => $cfg['inspection_notes'],
                'status' => $cfg['status'],
                'estimated_cost' => $cfg['estimated_cost'],
                'started_at' => in_array($cfg['status'], ['dikerjakan', 'selesai', 'diambil']) ? $date->copy()->setTime(9, 0) : null,
                'completed_at' => in_array($cfg['status'], ['selesai', 'diambil']) ? $date->copy()->setTime(15, 30) : null,
            ]);

            foreach ($cfg['items'] as $item) {
                ServiceOrderItem::create(array_merge($item, [
                    'service_order_id' => $order->id,
                ]));
            }

            if ($cfg['payment']) {
                Payment::create([
                    'service_order_id' => $order->id,
                    'amount' => $cfg['payment']['amount'],
                    'payment_method' => $cfg['payment']['method'],
                    'paid_at' => now()->addDays($cfg['payment']['offset'])->setTime(16, 0),
                    'reference_number' => strtoupper($cfg['payment']['method']) . '-' . rand(100000, 999999),
                    'notes' => $cfg['payment']['notes'] ?? 'Pembayaran servis kendaraan',
                ]);
            }
        }
    }
}
