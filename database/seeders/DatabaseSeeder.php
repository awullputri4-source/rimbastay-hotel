<?php

namespace Database\Seeders;

use App\Models\Addon;
use App\Models\Booking;
use App\Models\BookingAddon;
use App\Models\Cabin;
use App\Models\Review;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin RimbaStay',
            'email' => 'admin@rimbastay.com',
            'phone' => '0812-3456-7890',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        $guest1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '0813-2244-5566',
            'role' => 'guest',
            'password' => Hash::make('password'),
        ]);

        $guest2 = User::create([
            'name' => 'Siti Rahmawati',
            'email' => 'siti@example.com',
            'phone' => '0857-8899-1122',
            'role' => 'guest',
            'password' => Hash::make('password'),
        ]);

        $guest3 = User::create([
            'name' => 'Rafli Pratama',
            'email' => 'rafli@example.com',
            'phone' => '0821-7766-3344',
            'role' => 'guest',
            'password' => Hash::make('password'),
        ]);

        $cabins = collect([
            [
                'name' => 'Pinus Canopy Cabin',
                'slug' => 'pinus-canopy-cabin',
                'category' => 'Forest Cabin',
                'price_per_night' => 950000,
                'max_guests' => 2,
                'size_sqm' => 38,
                'view_type' => 'Hutan Pinus Berkabut',
                'description' => 'Kabin kayu modern bergaya A-frame dengan jendela kaca penuh menghadap rimbunnya hutan pinus. Dilengkapi teras pribadi untuk menikmati kopi pagi ditemani suara alam.',
                'facilities' => ['King Bed Organik', 'Jendela Panorama', 'Smart Lock', 'Wi-Fi Starlink', 'Air Hangat Solar', 'Teras Pribadi', 'Coffee Pour-Over Kit'],
                'image_path' => 'images/cabins/forest-cabin.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Telaga Star Dome',
                'slug' => 'telaga-star-dome',
                'category' => 'Lake Dome',
                'price_per_night' => 1250000,
                'max_guests' => 2,
                'size_sqm' => 42,
                'view_type' => 'Danau Pegunungan & Langit Bintang',
                'description' => 'Kubah glamping geodesik mewah di tepi danau yang tenang dengan atap transparan untuk stargazing langsung dari tempat tidur. Ideal untuk momen romantis dan healing.',
                'facilities' => ['Atap Stargazing', 'Private Lake Deck', 'AC & Heater', 'Bathtub Outdoor', 'Wi-Fi Starlink', 'Teleskop Mini', 'Sarapan Lokal'],
                'image_path' => 'images/cabins/lake-dome.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Mahoni Treehouse Suite',
                'slug' => 'mahoni-treehouse-suite',
                'category' => 'Treehouse Suite',
                'price_per_night' => 1650000,
                'max_guests' => 3,
                'size_sqm' => 52,
                'view_type' => 'Kanopi Hutan Hujan Tropis',
                'description' => 'Rumah pohon eksklusif setinggi 7 meter yang dibangun berkelanjutan di antara pepohonan mahoni tua. Hadir dengan hammock gantung, balkon luas, dan interior kayu jati hangat.',
                'facilities' => ['Elevated Canopy Balcony', 'Hammock Jaring', 'Rain Shower Hangat', 'Mini Bar Organik', 'Bluetooth Speaker', 'Wi-Fi Starlink', 'Meja Kerja Alam'],
                'image_path' => 'images/cabins/treehouse-suite.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Bambu Lembah Villa',
                'slug' => 'bambu-lembah-villa',
                'category' => 'Bamboo Villa',
                'price_per_night' => 2100000,
                'max_guests' => 4,
                'size_sqm' => 78,
                'view_type' => 'Lembah Hijau & Private Plunge Pool',
                'description' => 'Vila arsitektur bambu megah dengan atap lengkung ikonik dan kolam rendam air hangat pribadi. Dirancang untuk keluarga kecil maupun staycation eksklusif bernuansa tropis.',
                'facilities' => ['Private Warm Plunge Pool', '2 Kamar Tidur', 'Dapur Mini', 'Living Area Terbuka', 'Bathtub Batu Alam', 'Wi-Fi Starlink', 'Butler On-Call'],
                'image_path' => 'images/cabins/bamboo-villa.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Surya Ridge Loft',
                'slug' => 'surya-ridge-loft',
                'category' => 'Forest Cabin',
                'price_per_night' => 1350000,
                'max_guests' => 4,
                'size_sqm' => 56,
                'view_type' => 'Puncak Bukit Sunrise',
                'description' => 'Kabin dua lantai bergaya mezzanine yang menghadap langsung ke arah matahari terbit. Dilengkapi perapian listrik modern dan dek kayu luas untuk menikmati kabut pagi.',
                'facilities' => ['Mezzanine Loft', 'Sunrise Viewing Deck', 'Perapian Modern', 'Smart TV', 'Wi-Fi Starlink', 'Coffee & Tea Bar', 'Parkir Pribadi'],
                'image_path' => 'images/cabins/ridge-loft.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Cemara Creek Lodge',
                'slug' => 'cemara-creek-lodge',
                'category' => 'Bamboo Villa',
                'price_per_night' => 1850000,
                'max_guests' => 4,
                'size_sqm' => 65,
                'view_type' => 'Tepian Sungai Alami',
                'description' => 'Lodge bambu dan batu alam yang berdiri tepat di tepi aliran sungai jernih pegunungan. Gemericik air alami menjadi latar tidur terbaik sepanjang malam.',
                'facilities' => ['Private Riverside Deck', 'Outdoor Firepit', '2 Queen Bed', 'Bathtub Kayu Cedar', 'Wi-Fi Starlink', 'Sarapan Organik', 'Peralatan Yoga'],
                'image_path' => 'images/cabins/creek-lodge.jpg',
                'is_active' => true,
            ],
        ])->map(fn (array $data) => Cabin::create($data));

        $addons = collect([
            [
                'name' => 'Floating Organic Breakfast',
                'description' => 'Sarapan sehat berbahan lokal disajikan di nampan kayu terapung atau di balkon kabin Anda.',
                'price' => 185000,
                'pricing_type' => 'per_night',
                'icon' => 'breakfast',
                'is_active' => true,
            ],
            [
                'name' => 'Private BBQ & Bonfire Kit',
                'description' => 'Paket panggangan daging/sayur organik lengkap dengan api unggun privat dan marshmallow.',
                'price' => 320000,
                'pricing_type' => 'per_stay',
                'icon' => 'bonfire',
                'is_active' => true,
            ],
            [
                'name' => 'Nature Floral & Honeymoon Decor',
                'description' => 'Dekorasi bunga segar alami, lilin aromaterapi, dan kartu ucapan spesial di dalam kabin.',
                'price' => 450000,
                'pricing_type' => 'per_stay',
                'icon' => 'decor',
                'is_active' => true,
            ],
            [
                'name' => 'Eco-Shuttle Antar-Jemput',
                'description' => 'Layanan antar-jemput kendaraan ramah lingkungan dari bandara atau stasiun terdekat.',
                'price' => 275000,
                'pricing_type' => 'per_stay',
                'icon' => 'shuttle',
                'is_active' => true,
            ],
            [
                'name' => 'Extra Bed & Organic Linen',
                'description' => 'Kasur tambahan nyaman lengkap dengan selimut katun organik dan bantal bulu angsa.',
                'price' => 225000,
                'pricing_type' => 'per_night',
                'icon' => 'bed',
                'is_active' => true,
            ],
        ])->map(fn (array $data) => Addon::create($data));

        $voucherRimba = Voucher::create([
            'code' => 'RIMBA15',
            'description' => 'Diskon 15% untuk pelarian akhir pekan bersama alam',
            'discount_type' => 'percent',
            'discount_value' => 15,
            'max_uses' => 50,
            'used_count' => 2,
            'valid_until' => now()->addMonths(6)->toDateString(),
            'is_active' => true,
        ]);

        $voucherEco = Voucher::create([
            'code' => 'ECO200',
            'description' => 'Potongan langsung Rp 200.000 untuk semua tipe kabin',
            'discount_type' => 'fixed',
            'discount_value' => 200000,
            'max_uses' => 30,
            'used_count' => 1,
            'valid_until' => now()->addMonths(4)->toDateString(),
            'is_active' => true,
        ]);

        Voucher::create([
            'code' => 'WELCOME10',
            'description' => 'Diskon 10% khusus tamu baru RimbaStay',
            'discount_type' => 'percent',
            'discount_value' => 10,
            'max_uses' => 100,
            'used_count' => 0,
            'valid_until' => now()->addYear()->toDateString(),
            'is_active' => true,
        ]);

        // 1. Booking Selesai + Ulasan (Budi - Forest Cabin)
        $b1 = Booking::create([
            'booking_code' => 'RMB-20261110-0001',
            'user_id' => $guest1->id,
            'cabin_id' => $cabins[0]->id,
            'voucher_id' => $voucherRimba->id,
            'check_in' => now()->subDays(25)->toDateString(),
            'check_out' => now()->subDays(22)->toDateString(),
            'total_nights' => 3,
            'guests_count' => 2,
            'cabin_subtotal' => 2850000,
            'addons_subtotal' => 320000,
            'discount_amount' => 475500,
            'total_price' => 2694500,
            'special_request' => 'Mohon siapkan kopi arabika lokal di teras.',
            'paid_at' => now()->subDays(27),
            'status' => 'checked_out',
        ]);
        BookingAddon::create([
            'booking_id' => $b1->id,
            'addon_id' => $addons[1]->id,
            'quantity' => 1,
            'unit_price' => 320000,
            'subtotal' => 320000,
        ]);
        Review::create([
            'booking_id' => $b1->id,
            'user_id' => $guest1->id,
            'cabin_id' => $cabins[0]->id,
            'rating' => 5,
            'comment' => 'Suasana hutan pinusnya luar biasa tenang! Kabinnya bersih, hangat, dan paket BBQ api unggunnya bikin malam makin berkesan.',
        ]);

        // 2. Booking Selesai + Ulasan (Siti - Lake Dome)
        $b2 = Booking::create([
            'booking_code' => 'RMB-20261118-0002',
            'user_id' => $guest2->id,
            'cabin_id' => $cabins[1]->id,
            'voucher_id' => $voucherEco->id,
            'check_in' => now()->subDays(16)->toDateString(),
            'check_out' => now()->subDays(14)->toDateString(),
            'total_nights' => 2,
            'guests_count' => 2,
            'cabin_subtotal' => 2500000,
            'addons_subtotal' => 370000,
            'discount_amount' => 200000,
            'total_price' => 2670000,
            'special_request' => 'Check-in sore jam 16.00.',
            'paid_at' => now()->subDays(18),
            'status' => 'checked_out',
        ]);
        BookingAddon::create([
            'booking_id' => $b2->id,
            'addon_id' => $addons[0]->id,
            'quantity' => 1,
            'unit_price' => 185000,
            'subtotal' => 370000,
        ]);
        Review::create([
            'booking_id' => $b2->id,
            'user_id' => $guest2->id,
            'cabin_id' => $cabins[1]->id,
            'rating' => 5,
            'comment' => 'Melihat bintang langsung dari dalam dome sambil mendengar suara danau adalah pengalaman terbaik tahun ini. Floating breakfast-nya sangat segar!',
        ]);

        // 3. Booking Selesai + Ulasan (Rafli - Bamboo Villa)
        $b3 = Booking::create([
            'booking_code' => 'RMB-20261124-0003',
            'user_id' => $guest3->id,
            'cabin_id' => $cabins[3]->id,
            'voucher_id' => null,
            'check_in' => now()->subDays(10)->toDateString(),
            'check_out' => now()->subDays(7)->toDateString(),
            'total_nights' => 3,
            'guests_count' => 4,
            'cabin_subtotal' => 6300000,
            'addons_subtotal' => 450000,
            'discount_amount' => 0,
            'total_price' => 6750000,
            'special_request' => 'Perayaan ulang tahun pernikahan.',
            'paid_at' => now()->subDays(12),
            'status' => 'checked_out',
        ]);
        BookingAddon::create([
            'booking_id' => $b3->id,
            'addon_id' => $addons[2]->id,
            'quantity' => 1,
            'unit_price' => 450000,
            'subtotal' => 450000,
        ]);
        Review::create([
            'booking_id' => $b3->id,
            'user_id' => $guest3->id,
            'cabin_id' => $cabins[3]->id,
            'rating' => 5,
            'comment' => 'Arsitektur bambunya benar-benar memukau dan kolam rendam air hangatnya sangat nyaman untuk keluarga. Pasti kembali lagi!',
        ]);

        // 4. Booking Sedang Checked-In (Siti - Treehouse Suite)
        Booking::create([
            'booking_code' => 'RMB-20261205-0004',
            'user_id' => $guest2->id,
            'cabin_id' => $cabins[2]->id,
            'voucher_id' => $voucherRimba->id,
            'check_in' => now()->subDay()->toDateString(),
            'check_out' => now()->addDays(2)->toDateString(),
            'total_nights' => 3,
            'guests_count' => 2,
            'cabin_subtotal' => 4950000,
            'addons_subtotal' => 0,
            'discount_amount' => 742500,
            'total_price' => 4207500,
            'paid_at' => now()->subDays(3),
            'status' => 'checked_in',
        ]);

        // 5. Booking Terkonfirmasi (Budi - Surya Ridge Loft)
        Booking::create([
            'booking_code' => 'RMB-20261206-0005',
            'user_id' => $guest1->id,
            'cabin_id' => $cabins[4]->id,
            'voucher_id' => null,
            'check_in' => now()->addDays(4)->toDateString(),
            'check_out' => now()->addDays(6)->toDateString(),
            'total_nights' => 2,
            'guests_count' => 3,
            'cabin_subtotal' => 2700000,
            'addons_subtotal' => 275000,
            'discount_amount' => 0,
            'total_price' => 2975000,
            'special_request' => 'Penjemputan di Stasiun Bandung pukul 11.00.',
            'paid_at' => now()->subDay(),
            'status' => 'confirmed',
        ]);

        // 6. Booking Menunggu Verifikasi Admin (Rafli - Cemara Creek Lodge)
        Booking::create([
            'booking_code' => 'RMB-20261207-0006',
            'user_id' => $guest3->id,
            'cabin_id' => $cabins[5]->id,
            'voucher_id' => null,
            'check_in' => now()->addDays(7)->toDateString(),
            'check_out' => now()->addDays(9)->toDateString(),
            'total_nights' => 2,
            'guests_count' => 4,
            'cabin_subtotal' => 3700000,
            'addons_subtotal' => 0,
            'discount_amount' => 0,
            'total_price' => 3700000,
            'special_request' => 'Mohon siapkan matras yoga tambahan.',
            'paid_at' => now(),
            'status' => 'waiting_verification',
        ]);
    }
}
