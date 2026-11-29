<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CampaignSeeder extends Seeder
{
    public function run(): void
    {
        $medis = Category::where('slug', 'medis-kesehatan')->firstOrFail();
        $pendidikan = Category::where('slug', 'pendidikan')->firstOrFail();
        $kemanusiaan = Category::where('slug', 'kemanusiaan')->firstOrFail();
        $infrastruktur = Category::where('slug', 'infrastruktur-sosial')->firstOrFail();

        $campaigns = [
            [
                'category_id' => $medis->id,
                'title' => 'Bantu Dek Alif Berjuang Melawan Kelainan Jantung Bawaan',
                'slug' => 'bantu-dek-alif-kelainan-jantung-bawaan',
                'summary' => 'Dek Alif (3 tahun) membutuhkan tindakan operasi katup jantung segera sebelum kondisinya semakin kritis.',
                'description' => "Halo para #OrangBaik, perkenalkan nama saya Rahmat, ayah dari Muhammad Alif (3 tahun). Sejak usia 6 bulan, Alif sering mengalami sesak napas berat dan bibir membiru saat menangis. Setelah pemeriksaan intensif di RSUP, dokter mendiagnosis Alif mengidap Tetralogy of Fallot (kelainan anatomi jantung bawaan).\n\nSatu-satunya jalan bagi Alif untuk bisa tumbuh sehat seperti anak-anak lainnya adalah melalui operasi koreksi jantung total. Biaya yang dibutuhkan untuk operasi dan perawatan intensif PICU pasca-operasi mencapai puluhan juta rupiah di luar tanggungan BPJS.\n\nSebagai buruh harian lepas, tabungan kami sudah terkuras untuk biaya bolak-balik berobat dan obat non-BPJS. Oleh karena itu, kami memohon doa dan bantuan kebaikan dari teman-teman semua agar Alif bisa segera menjalani operasi.",
                'organizer_name' => 'Rahmat Hidayat (Orang Tua)',
                'target_amount' => 60000000,
                'collected_amount' => 45000000,
                'image' => 'indian-child-2021-09-03-12-46-58-utc.jpg',
                'deadline' => now()->addDays(6)->toDateString(),
                'status' => 'active',
            ],
            [
                'category_id' => $pendidikan->id,
                'title' => 'Renovasi Gedung Belajar SD Pelosok Negeri yang Nyaris Roboh',
                'slug' => 'renovasi-gedung-belajar-sd-pelosok-negeri',
                'summary' => '70 siswa harus belajar bergantian karena plafon kelas ambruk terkena badai angin beberapa pekan lalu.',
                'description' => "Sekolah Dasar Negeri di pelosok daerah ini menampung 70 siswa dari tiga dusun sekitar. Beberapa pekan lalu, angin kencang merusak atap dan plafon dua ruang kelas utama sehingga kegiatan belajar mengajar terpaksa dilakukan secara bergantian.\n\nDana yang terkumpul akan digunakan untuk mengganti rangka atap baja ringan, memperbaiki dinding kelas, serta menyediakan meja dan kursi belajar baru yang layak dan aman bagi anak-anak.",
                'organizer_name' => 'Komite Peduli Pendidikan Nusantara',
                'target_amount' => 50000000,
                'collected_amount' => 21000000,
                'image' => 'group-of-kids-using-tablet-in-school-2021-09-24-03-47-39-utc-e1752131460102.png',
                'deadline' => now()->addDays(14)->toDateString(),
                'status' => 'active',
            ],
            [
                'category_id' => $kemanusiaan->id,
                'title' => 'Paket Pangan & Sembako untuk 500 Lansia Dhuafa Sebatang Kara',
                'slug' => 'paket-pangan-sembako-500-lansia-dhuafa',
                'summary' => 'Bantu para lansia tidak mampu agar dapat mencukupi kebutuhan makan sehat harian mereka dengan layak.',
                'description' => "Banyak lansia dhuafa di pinggiran kota dan pedesaan yang hidup sebatang kara tanpa penghasilan tetap. Untuk makan sehari-hari saja, mereka sering kali mengandalkan belas kasihan tetangga sekitar.\n\nMelalui program ini, kami menyalurkan paket sembako bergizi berisi beras, minyak goreng, telur, susu lansia, dan kebutuhan pokok lainnya secara rutin setiap bulan.",
                'organizer_name' => 'Yayasan Sahabat Lansia Indonesia',
                'target_amount' => 35000000,
                'collected_amount' => 31150000,
                'image' => 'glad-volunteer-in-a-face-mask-with-a-paper-bag-2021-09-03-14-17-58-utc.jpg',
                'deadline' => now()->addDays(3)->toDateString(),
                'status' => 'active',
            ],
            [
                'category_id' => $infrastruktur->id,
                'title' => 'Air Bersih untuk Warga Desa Kekeringan di Gunung Kidul',
                'slug' => 'air-bersih-warga-desa-kekeringan-gunung-kidul',
                'summary' => 'Pembangunan sumur bor dan pipanisasi demi menyediakan air bersih layak minum untuk 250 KK.',
                'description' => "Setiap musim kemarau tiba, lebih dari 250 kepala keluarga di desa ini kesulitan mendapatkan akses air bersih untuk minum, memasak, dan mandi. Warga harus membeli air tangki dengan harga tinggi atau berjalan jauh menuju sumber air.\n\nDonasi Anda akan dialokasikan untuk pengeboran sumur dalam, pemasangan pompa submersible, tangki penampungan, serta jaringan pipa distribusi ke rumah warga.",
                'organizer_name' => 'Relawan Aksi Air Bersih',
                'target_amount' => 40000000,
                'collected_amount' => 18500000,
                'image' => 'volunteer-with-garbage-outdoors-2021-08-28-11-56-56-utc.jpg',
                'deadline' => now()->addDays(21)->toDateString(),
                'status' => 'active',
            ],
            [
                'category_id' => $pendidikan->id,
                'title' => 'Beasiswa Pendidikan Santri Yatim Penghafal Al-Quran',
                'slug' => 'beasiswa-pendidikan-santri-yatim',
                'summary' => 'Dukungan biaya hidup dan perlengkapan sekolah untuk santri yatim piatu berprestasi.',
                'description' => "Program beasiswa ini ditujukan untuk membantu 40 santri yatim piatu agar tetap dapat melanjutkan pendidikan formal sekaligus memperdalam hafalan Al-Quran tanpa terkendala biaya SPP, seragam, buku pelajaran, dan kebutuhan asrama.",
                'organizer_name' => 'Dompet Peduli Pendidikan Yatim',
                'target_amount' => 25000000,
                'collected_amount' => 12400000,
                'image' => 'asian-beautiful-boy-charity-cheerful-child-childhood-children-color-cute-dress-education-emotion_t20_b6GeGV.jpg',
                'deadline' => now()->addDays(18)->toDateString(),
                'status' => 'active',
            ],
            [
                'category_id' => $medis->id,
                'title' => 'Bantuan Medis Balita Penderita Tumor Mata di Kupang',
                'slug' => 'bantuan-medis-balita-tumor-mata-kupang',
                'summary' => 'Biaya akomodasi dan kemoterapi lanjutan balita usia 2 tahun di rumah sakit rujukan provinsi.',
                'description' => "Adik kecil berusia 2 tahun asal Kupang ini harus menjalani rangkaian kemoterapi dan kontrol rutin di rumah sakit rujukan. Keluarga sangat membutuhkan dukungan untuk biaya transportasi, tempat tinggal sementara selama pengobatan, serta kebutuhan nutrisi khusus balita.",
                'organizer_name' => 'Tim Medis Peduli Timur',
                'target_amount' => 30000000,
                'collected_amount' => 28000000,
                'image' => 'photorealistic-kid-refugee-camp.jpg',
                'deadline' => now()->addDays(2)->toDateString(),
                'status' => 'active',
            ],
        ];

        foreach ($campaigns as $campaign) {
            Campaign::updateOrCreate(
                ['slug' => $campaign['slug']],
                $campaign
            );
        }
    }
}
