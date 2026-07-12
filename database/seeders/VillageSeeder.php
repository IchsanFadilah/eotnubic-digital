<?php

namespace Database\Seeders;

use App\Enums\AgendaCategory;
use App\Enums\GalleryMediaType;
use App\Enums\LetterApplicationStatus;
use App\Enums\OrganizationRole;
use App\Models\AgendaEvent;
use App\Models\Announcement;
use App\Models\CarouselSlide;
use App\Models\ContactMessage;
use App\Models\GalleryItem;
use App\Models\Institution;
use App\Models\InstitutionOfficer;
use App\Models\JdihDocument;
use App\Models\LetterApplication;
use App\Models\LetterType;
use App\Models\NewsArticle;
use App\Models\OrganizationMember;
use App\Models\PopulationDemographic;
use App\Models\PopulationStatistic;
use App\Models\PpidDocument;
use App\Models\RtUnit;
use App\Models\RwUnit;
use App\Models\VillageGoal;
use App\Models\VillagePotential;
use App\Models\VillageProgram;
use App\Models\VillageSetting;
use Illuminate\Database\Seeder;

class VillageSeeder extends Seeder
{
    public function run(): void
    {
        // Village Settings
        VillageSetting::updateOrCreate(['key' => 'village_name'], ['value' => 'Desa Cibuntu']);
        VillageSetting::updateOrCreate(['key' => 'tagline'], ['value' => 'Desa Mandiri, Sejahtera, dan Berbudaya']);
        VillageSetting::updateOrCreate(['key' => 'address'], ['value' => 'Jl. Raya Cibuntu No. 1, Kecamatan Ciampea, Kabupaten Bogor, Jawa Barat 16620']);
        VillageSetting::updateOrCreate(['key' => 'phone'], ['value' => '(0251) 834-5678']);
        VillageSetting::updateOrCreate(['key' => 'email'], ['value' => 'desa.cibuntu@bogor.go.id']);
        VillageSetting::updateOrCreate(['key' => 'office_hours'], ['value' => 'Senin – Jumat: 08.00 – 15.00 WIB | Sabtu: 08.00 – 12.00 WIB']);
        VillageSetting::updateOrCreate(['key' => 'vision'], ['value' => 'Mewujudkan Desa Cibuntu yang maju, mandiri, sejahtera, dan berbudaya berdasarkan iman dan takwa.']);
        VillageSetting::updateOrCreate(['key' => 'village_profile'], ['value' => 'Desa Cibuntu merupakan desa yang terletak di wilayah Kecamatan Ciampea, Kabupaten Bogor. Desa ini memiliki luas wilayah 312,4 hektar dengan potensi pertanian, perkebunan, dan peternakan yang terus dikembangkan.']);

        // Carousel
        CarouselSlide::firstOrCreate(['title' => 'Selamat Datang di Desa Cibuntu'], [
            'subtitle' => 'Membangun desa yang transparan, melayani, dan berdaya saing',
            'image_path' => null,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // Organization
        OrganizationMember::firstOrCreate(['name' => 'H. Ahmad Suryadi, S.E.'], [
            'position' => 'Kepala Desa',
            'role' => OrganizationRole::KepalaDesa,
            'bio' => 'Memimpin dengan semangat melayani masyarakat sejak 2019. Fokus pada transparansi dan pemberdayaan.',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        OrganizationMember::firstOrCreate(['name' => 'Siti Aminah, S.Sos.'], [
            'position' => 'Sekretaris Desa',
            'role' => OrganizationRole::Sekretaris,
            'sort_order' => 2,
            'is_active' => true,
        ]);

        // Programs
        VillageProgram::firstOrCreate(['title' => 'Pembangunan Jalan Desa Tahap II'], [
            'excerpt' => 'Pembangunan infrastruktur jalan sepanjang 2,4 km untuk meningkatkan akses warga.',
            'content' => 'Program ini bertujuan meningkatkan konektivitas antar dusun dan mempercepat distribusi hasil pertanian.',
            'is_published' => true,
            'published_at' => now()->subDays(12),
        ]);

        // Tujuan Kerja (separate from Program Desa - for beranda highlights)
        VillageGoal::firstOrCreate(['title' => 'Meningkatkan Kesejahteraan dan Kemandirian Masyarakat'], [
            'description' => 'Memberdayakan warga melalui program ekonomi kreatif, UMKM, dan pelatihan keterampilan.',
            'sort_order' => 1,
            'is_priority' => true,
            'is_published' => true,
            'published_at' => now()->subDays(20),
        ]);
        VillageGoal::firstOrCreate(['title' => 'Pembangunan Infrastruktur Desa yang Berkualitas'], [
            'description' => 'Membangun dan memelihara jalan, irigasi, serta fasilitas umum untuk mendukung aktivitas warga.',
            'sort_order' => 2,
            'is_priority' => true,
            'is_published' => true,
            'published_at' => now()->subDays(15),
        ]);
        VillageGoal::firstOrCreate(['title' => 'Pelayanan Publik yang Cepat, Transparan dan Responsif'], [
            'description' => 'Meningkatkan kualitas layanan administrasi dan digitalisasi untuk kemudahan akses masyarakat.',
            'sort_order' => 3,
            'is_priority' => false,
            'is_published' => true,
            'published_at' => now()->subDays(10),
        ]);

        // Announcements
        Announcement::firstOrCreate(['title' => 'Jadwal Pelayanan Administrasi Lebaran'], [
            'excerpt' => 'Pelayanan administrasi akan dibuka kembali pada tanggal 15 April.',
            'content' => 'Selama libur lebaran, pelayanan tatap muka ditutup. Silakan ajukan secara online.',
            'is_published' => true,
            'published_at' => now()->subDays(4),
        ]);

        // Agenda
        AgendaEvent::firstOrCreate(['title' => 'Rapat Koordinasi RT/RW'], [
            'description' => 'Rapat koordinasi bulanan untuk membahas program kerja triwulan.',
            'location' => 'Balai Desa Cibuntu',
            'category' => AgendaCategory::Pemerintahan,
            'start_at' => now()->addDays(5)->setTime(9, 0),
            'is_published' => true,
        ]);

        // Population
        PopulationStatistic::firstOrCreate(['label' => 'Jumlah Penduduk'], ['value' => '4.872', 'unit' => 'Jiwa', 'sort_order' => 1]);
        PopulationStatistic::firstOrCreate(['label' => 'Kepala Keluarga'], ['value' => '1.428', 'unit' => 'KK', 'sort_order' => 2]);
        PopulationStatistic::firstOrCreate(['label' => 'Luas Wilayah'], ['value' => '312,4', 'unit' => 'Ha', 'sort_order' => 3]);

        PopulationDemographic::firstOrCreate(['category' => 'Usia Produktif (15-64)'], ['male' => 1420, 'female' => 1385, 'total' => 2805]);

        // Letter Types
        LetterType::firstOrCreate(['slug' => 'keterangan-domisili'], ['name' => 'Surat Keterangan Domisili', 'is_active' => true]);
        LetterType::firstOrCreate(['slug' => 'keterangan-usaha'], ['name' => 'Surat Keterangan Usaha', 'is_active' => true]);

        // Sample Letter Application
        LetterApplication::firstOrCreate(['tracking_number' => 'SRT-20260706-ABCD'], [
            'letter_type_id' => 1,
            'applicant_name' => 'Budi Santoso',
            'applicant_nik' => '3201012345678901',
            'applicant_phone' => '081234567890',
            'applicant_address' => 'RT 02 RW 01, Dusun Mekarsari',
            'purpose' => 'Untuk keperluan administrasi bank',
            'status' => LetterApplicationStatus::Pending,
        ]);

        // Institutions
        $pkk = Institution::firstOrCreate(['type' => 'pkk'], ['name' => 'PKK Desa Cibuntu', 'profile' => 'Meningkatkan kesejahteraan keluarga melalui berbagai kegiatan pemberdayaan.', 'is_published' => true]);
        InstitutionOfficer::firstOrCreate(['institution_id' => $pkk->id, 'name' => 'Ibu Ratna Sari'], ['position' => 'Ketua PKK']);

        // RW / RT
        $rw1 = RwUnit::firstOrCreate(['name' => 'RW 01'], ['chairman_name' => 'Pak H. Darma', 'rt_count' => 6, 'population' => 1250]);
        RtUnit::firstOrCreate(['rw_unit_id' => $rw1->id, 'name' => 'RT 01'], ['chairman_name' => 'Pak Ujang', 'population' => 210]);

        // News
        NewsArticle::firstOrCreate(['title' => 'Festival Budaya Cibuntu 2026 Digelar Meriah'], [
            'excerpt' => 'Warga antusias menyambut acara tahunan yang menampilkan seni dan kuliner lokal.',
            'content' => 'Festival Budaya Cibuntu kembali digelar dengan semarak. Berbagai pertunjukan seni tradisional dan bazar UMKM diikuti oleh ratusan warga.',
            'is_published' => true,
            'published_at' => now()->subDays(2),
        ]);

        // Gallery
        GalleryItem::firstOrCreate(['title' => 'Gotong Royong Membersihkan Sungai'], [
            'category' => 'Kegiatan Sosial',
            'media_type' => GalleryMediaType::Image->value,
            'file_path' => 'gallery/placeholder.jpg',
            'is_published' => true,
        ]);

        // Potensi Desa (matching reference design)
        VillagePotential::firstOrCreate(['title' => 'Sumber mata air'], [
            'description' => 'Sumber mata air yang digunakan untuk kebutuhan air bersih desa',
            'location' => 'Dusun Kramat',
            'category' => 'Sumber Daya Alam',
            'image_path' => null,
            'is_published' => true,
            'sort_order' => 1,
            'published_at' => now(),
        ]);
        VillagePotential::firstOrCreate(['title' => 'Lahan pertanian subur'], [
            'description' => 'Lahan dengan tingkat kesuburan tinggi untuk pertanian',
            'location' => 'Seluruh wilayah desa',
            'category' => 'Pertanian',
            'image_path' => null,
            'is_published' => true,
            'sort_order' => 2,
            'published_at' => now(),
        ]);
        VillagePotential::firstOrCreate(['title' => 'Tambak ikan'], [
            'description' => 'Area tambak untuk budidaya ikan dan udang',
            'location' => 'Dusun Pesisir',
            'category' => 'Peternakan',
            'image_path' => null,
            'is_published' => true,
            'sort_order' => 3,
            'published_at' => now(),
        ]);
        VillagePotential::firstOrCreate(['title' => 'Tanaman padi'], [
            'description' => 'Tanaman padi varietas unggul',
            'location' => 'Area persawahan',
            'category' => 'Pertanian',
            'image_path' => null,
            'is_published' => true,
            'sort_order' => 4,
            'published_at' => now(),
        ]);
        VillagePotential::firstOrCreate(['title' => 'Palawija'], [
            'description' => 'Jagung, kacang tanah, dan kedelai',
            'location' => 'Area tegalan',
            'category' => 'Pertanian',
            'image_path' => null,
            'is_published' => true,
            'sort_order' => 5,
            'published_at' => now(),
        ]);
        VillagePotential::firstOrCreate(['title' => 'Peternakan ayam'], [
            'description' => 'Peternakan ayam broiler dan petelur',
            'location' => 'Dusun Tengah',
            'category' => 'Peternakan',
            'image_path' => null,
            'is_published' => true,
            'sort_order' => 6,
            'published_at' => now(),
        ]);
        VillagePotential::firstOrCreate(['title' => 'Wisata kuliner laut'], [
            'description' => 'Pusat kuliner seafood segar hasil tangkapan nelayan',
            'location' => 'Dusun Pesisir',
            'category' => 'Pariwisata',
            'image_path' => null,
            'is_published' => true,
            'sort_order' => 7,
            'published_at' => now(),
        ]);
        VillagePotential::firstOrCreate(['title' => 'Kerajinan anyaman bambu'], [
            'description' => 'Industri rumahan kerajinan bambu',
            'location' => 'Dusun Kramat',
            'category' => 'Industri/UMKM',
            'image_path' => null,
            'is_published' => true,
            'sort_order' => 8,
            'published_at' => now(),
        ]);
        VillagePotential::firstOrCreate(['title' => 'Kelompok seni tradisional'], [
            'description' => 'Kelompok seni tradisional yang masih aktif',
            'location' => 'Dusun Tengah',
            'category' => 'Budaya/Kesenian',
            'image_path' => null,
            'is_published' => true,
            'sort_order' => 9,
            'published_at' => now(),
        ]);

        // JDIH
        JdihDocument::firstOrCreate(['title' => 'Peraturan Desa tentang Pengelolaan Sampah'], [
            'number' => '1', 'year' => 2025, 'type' => 'Perdes', 'is_published' => true,
        ]);

        // PPID
        PpidDocument::firstOrCreate(['title' => 'Daftar Informasi Publik Tahun 2026'], ['category' => 'Informasi Berkala', 'is_published' => true]);

        // Contact messages
        ContactMessage::firstOrCreate(['email' => 'warga@example.com'], [
            'name' => 'Warga Contoh',
            'subject' => 'Pertanyaan tentang layanan surat',
            'message' => 'Apakah bisa mengajukan surat secara online untuk keperluan sekolah?',
        ]);
    }
}
