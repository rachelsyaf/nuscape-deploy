<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Khusus
        $admin = User::updateOrCreate(
            ['email' => 'nuscapeid@gmail.com'],
            [
                'name' => 'Administrator NUSCAPE',
                'role' => 'admin',
                'password' => Hash::make('admin12345'),
            ]
        );

        // Akun User Contoh
        $sampleUser = User::updateOrCreate(
            ['email' => 'wisatawan@nuscape.id'],
            [
                'name' => 'Raka Pratama',
                'role' => 'user',
                'password' => Hash::make('user12345'),
            ]
        );

        // 2. Kategori Wisata Jember
        $categories = [
            'Wisata Bahari & Pantai' => 'Pesona pesisir selatan Kabupaten Jember dengan panorama tebing karang, teluk, dan ombak Samudra Hindia.',
            'Wisata Alam & Pegunungan' => 'Kawasan dataran tinggi, perkebunan lereng Argopuro, air terjun alami, dan udara sejuk Kabupaten Jember.',
            'Agrowisata & Edukasi' => 'Destinasi wisata berbasis perkebunan kopi, kakao, botani, dan pembelajaran alam khas Jember.',
            'Wisata Budaya & Sejarah' => 'Ruang edukasi literasi, sejarah aksara nusantara, dan kekayaan budaya masyarakat Pandhalungan Jember.',
        ];

        $categoryModels = [];
        foreach ($categories as $name => $desc) {
            $categoryModels[$name] = Category::create([
                'name' => $name,
                'description' => $desc,
            ]);
        }

        // 3. Fasilitas
        $facilityNames = [
            'Area Parkir Luas',
            'Toilet Umum',
            'Mushola',
            'Warung Kuliner & Kafe',
            'Gazebo & Area Istirahat',
            'Spot Foto Panorama',
            'Pusat Informasi Wisata',
            'Akses Ramah Keluarga',
        ];

        $facilityModels = [];
        foreach ($facilityNames as $fName) {
            $facilityModels[$fName] = Facility::create(['name' => $fName]);
        }

        // Pastikan direktori storage tersedia
        Storage::disk('public')->makeDirectory('destinations');
        Storage::disk('public')->makeDirectory('galleries');

        // 4. Data Destinasi Wisata Kabupaten Jember (8 Destinasi)
        $destinationsData = [
            [
                'name' => 'Pantai Tanjung Papuma',
                'category' => 'Wisata Bahari & Pantai',
                'description' => 'Pantai Tanjung Papuma (Pasir Putih Malikan) merupakan ikon wisata bahari unggulan Kabupaten Jember. Dikelilingi hutan lindung dan gugusan batu karang eksotis seperti Siti Hinggil, pantai ini menawarkan panorama matahari terbit dan terbenam dengan hamparan pasir putih bersih.',
                'address' => 'Desa Lojejer, Kecamatan Wuluhan, Kabupaten Jember, Jawa Timur 68162',
                'ticket_price' => 25000,
                'opening_hours' => '06.00 - 18.00 WIB',
                'latitude' => -8.4316820,
                'longitude' => 113.5539240,
                'color' => ['#1B4332', '#2D6A4F'],
                'facilities' => ['Area Parkir Luas', 'Toilet Umum', 'Mushola', 'Warung Kuliner & Kafe', 'Gazebo & Area Istirahat', 'Spot Foto Panorama'],
            ],
            [
                'name' => 'Pantai Payangan & Bukit Samboja',
                'category' => 'Wisata Bahari & Pantai',
                'description' => 'Pantai Payangan terkenal dengan deretan perahu nelayan tradisional yang bersandar di teluk alami serta Bukit Samboja yang menawarkan pemandangan garis pantai selatan Jember dari ketinggian 360 derajat.',
                'address' => 'Dusun Payangan, Desa Sumberejo, Kecamatan Ambulu, Kabupaten Jember, Jawa Timur 68172',
                'ticket_price' => 10000,
                'opening_hours' => '24 Jam',
                'latitude' => -8.4357210,
                'longitude' => 113.5824510,
                'color' => ['#1E6091', '#184E77'],
                'facilities' => ['Area Parkir Luas', 'Toilet Umum', 'Mushola', 'Warung Kuliner & Kafe', 'Spot Foto Panorama'],
            ],
            [
                'name' => 'Puncak Rembangan',
                'category' => 'Wisata Alam & Pegunungan',
                'description' => 'Terletak di lereng Pegunungan Argopuro pada ketinggian sekitar 650 mdpl, Puncak Rembangan menyajikan udara sejuk, hamparan perkebunan kopi dan buah naga, serta panorama gemerlap lampu Kota Jember pada malam hari.',
                'address' => 'Desa Kemuning Lor, Kecamatan Arjasa, Kabupaten Jember, Jawa Timur 68191',
                'ticket_price' => 15000,
                'opening_hours' => '07.00 - 21.00 WIB',
                'latitude' => -8.0819440,
                'longitude' => 113.6880560,
                'color' => ['#2D6A4F', '#40916C'],
                'facilities' => ['Area Parkir Luas', 'Toilet Umum', 'Mushola', 'Warung Kuliner & Kafe', 'Gazebo & Area Istirahat', 'Akses Ramah Keluarga'],
            ],
            [
                'name' => 'Air Terjun Tancak',
                'category' => 'Wisata Alam & Pegunungan',
                'description' => 'Air Terjun Tancak adalah air terjun tertinggi di Kabupaten Jember dengan ketinggian sekitar 82 meter. Perjalanan menuju lokasi melewati perkebunan kopi rakyat dan jalur trekking hutan hujan tropis lereng Gunung Argopuro.',
                'address' => 'Area Pegunungan Argopuro, Desa Suci, Kecamatan Panti, Kabupaten Jember, Jawa Timur 68153',
                'ticket_price' => 10000,
                'opening_hours' => '07.00 - 16.00 WIB',
                'latitude' => -8.0468120,
                'longitude' => 113.6354180,
                'color' => ['#1B4332', '#52B788'],
                'facilities' => ['Area Parkir Luas', 'Toilet Umum', 'Mushola', 'Spot Foto Panorama'],
            ],
            [
                'name' => 'Taman Botani Sukorambi',
                'category' => 'Agrowisata & Edukasi',
                'description' => 'Wisata edukasi alam seluas 8 hektare yang memadukan koleksi ratusan spesies flora, taman herbal, wahana rekreasi keluarga, dan pemandangan perbukitan hijau yang asri tidak jauh dari pusat Kota Jember.',
                'address' => 'Jl. Mujahir, Krajan, Kecamatan Sukorambi, Kabupaten Jember, Jawa Timur 68151',
                'ticket_price' => 20000,
                'opening_hours' => '07.00 - 16.30 WIB',
                'latitude' => -8.1517220,
                'longitude' => 113.6611110,
                'color' => ['#386641', '#6A994E'],
                'facilities' => ['Area Parkir Luas', 'Toilet Umum', 'Mushola', 'Warung Kuliner & Kafe', 'Gazebo & Area Istirahat', 'Pusat Informasi Wisata', 'Akses Ramah Keluarga'],
            ],
            [
                'name' => 'Agrowisata Puslitkoka Jember',
                'category' => 'Agrowisata & Edukasi',
                'description' => 'Pusat Penelitian Kopi dan Kakao Indonesia (Puslitkoka) menghadirkan wisata edukasi proses pengolahan kopi dan cokelat dari kebun hingga penyajian, dilengkapi tur kereta kayu keliling kebun riset.',
                'address' => 'Jl. PB Sudirman No. 90, Desa Nogosari, Kecamatan Rambipuji, Kabupaten Jember, Jawa Timur 68152',
                'ticket_price' => 15000,
                'opening_hours' => '08.00 - 16.00 WIB',
                'latitude' => -8.2580560,
                'longitude' => 113.6083330,
                'color' => ['#582F0E', '#7F4F24'],
                'facilities' => ['Area Parkir Luas', 'Toilet Umum', 'Mushola', 'Warung Kuliner & Kafe', 'Pusat Informasi Wisata', 'Akses Ramah Keluarga'],
            ],
            [
                'name' => 'Museum Huruf Jember',
                'category' => 'Wisata Budaya & Sejarah',
                'description' => 'Satu-satunya museum di Indonesia yang secara khusus mendokumentasikan sejarah perkembangan aksara dunia dan aksara nusantara mulai dari piktogram, aksara Jawa, Lontara, hingga tipografi modern.',
                'address' => 'Jl. Bengawan Solo No. 27, Tegal Boto Lor, Kecamatan Sumbersari, Kabupaten Jember, Jawa Timur 68121',
                'ticket_price' => 0,
                'opening_hours' => '09.00 - 17.00 WIB',
                'latitude' => -8.1726390,
                'longitude' => 113.7048610,
                'color' => ['#6B4423', '#9C6644'],
                'facilities' => ['Area Parkir Luas', 'Toilet Umum', 'Pusat Informasi Wisata', 'Akses Ramah Keluarga'],
            ],
        ];

        foreach ($destinationsData as $index => $item) {
            $slug = Str::slug($item['name']);
            $svgPath = "destinations/{$slug}.svg";
            $galleryPath = "galleries/{$slug}-galeri-1.svg";

            // Generate ilustrasi SVG berkualitas agar tampilan langsung rapi tanpa broken image
            Storage::disk('public')->put($svgPath, $this->generateDestinationSvg($item['name'], $item['category'], $item['color'][0], $item['color'][1]));
            Storage::disk('public')->put($galleryPath, $this->generateDestinationSvg('Panorama ' . $item['name'], 'Galeri Resmi NUSCAPE Jember', $item['color'][1], $item['color'][0]));

            $destination = Destination::create([
                'category_id' => $categoryModels[$item['category']]->id,
                'name' => $item['name'],
                'slug' => $slug,
                'description' => $item['description'],
                'address' => $item['address'],
                'ticket_price' => $item['ticket_price'],
                'opening_hours' => $item['opening_hours'],
                'latitude' => $item['latitude'],
                'longitude' => $item['longitude'],
                'main_image' => $svgPath,
            ]);

            $facilityIds = collect($item['facilities'])
                ->map(fn ($f) => $facilityModels[$f]->id)
                ->toArray();
            $destination->facilities()->sync($facilityIds);

            Gallery::create([
                'destination_id' => $destination->id,
                'image' => $galleryPath,
                'caption' => 'Suasana kawasan ' . $item['name'] . ', Kabupaten Jember',
            ]);

            if ($index === 0) {
                Report::create([
                    'user_id' => $sampleUser->id,
                    'destination_id' => $destination->id,
                    'report_type' => 'Harga tiket',
                    'description' => 'Saat akhir pekan dan hari libur nasional, tarif tiket masuk mengalami penyesuaian menjadi Rp 35.000 per orang.',
                    'status' => 'Menunggu',
                    'admin_note' => null,
                ]);
            }
        }
    }

//     private function generateDestinationSvg(string $title, string $subtitle, string $c1, string $c2): string
//     {
//         $safeTitle = htmlspecialchars($title, ENT_XML1);
//         $safeSubtitle = htmlspecialchars($subtitle, ENT_XML1);

//         return <<<SVG
// <svg xmlns="http://www.w3.org/2000/svg" width="1200" height="750" viewBox="0 0 1200 750">
//   <defs>
//     <linearGradient id="bg" x1="0%" y1="0%" x2="100%" y2="100%">
//       <stop offset="0%" stop-color="{$c1}"/>
//       <stop offset="100%" stop-color="{$c2}"/>
//     </linearGradient>
//   </defs>
//   <rect width="1200" height="750" fill="url(#bg)"/>
//   <circle cx="980" cy="170" r="140" fill="#FAF7F2" fill-opacity="0.08"/>
//   <path d="M0 560 Q 300 430, 620 530 T 1200 470 L 1200 750 L 0 750 Z" fill="#FAF7F2" fill-opacity="0.12"/>
//   <path d="M0 620 Q 400 520, 820 610 T 1200 560 L 1200 750 L 0 750 Z" fill="#000000" fill-opacity="0.18"/>
//   <text x="80" y="615" font-family="Georgia, serif" font-size="46" font-weight="bold" fill="#FAF7F2">{$safeTitle}</text>
//   <text x="80" y="665" font-family="Arial, sans-serif" font-size="24" fill="#E9ECEF" letter-spacing="1">{$safeSubtitle} • Kabupaten Jember</text>
// </svg>
// SVG;
//     }
}
