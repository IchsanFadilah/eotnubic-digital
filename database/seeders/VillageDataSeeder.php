<?php

namespace Database\Seeders;

use App\Enums\AgendaCategory;
use App\Enums\GalleryMediaType;
use App\Enums\InstitutionType;
use App\Enums\OrganizationRole;
use App\Models\AgendaEvent;
use App\Models\Announcement;
use App\Models\CarouselSlide;
use App\Models\GalleryItem;
use App\Models\Institution;
use App\Models\InstitutionActivity;
use App\Models\InstitutionOfficer;
use App\Models\JdihDocument;
use App\Models\LetterType;
use App\Models\NewsArticle;
use App\Models\OrganizationMember;
use App\Models\PopulationDemographic;
use App\Models\PopulationStatistic;
use App\Models\PpidDocument;
use App\Models\RtUnit;
use App\Models\RwUnit;
use App\Models\VillageProgram;
use App\Services\VillageSettings;
use Illuminate\Database\Seeder;

class VillageDataSeeder extends Seeder
{
    public function run(): void
    {
        $settings = app(VillageSettings::class);

        $settings->set('village_name', 'Desa Cibuntu');
        $settings->set('tagline', 'Desa Mandiri, Sejahtera, dan Berbudaya');
        $settings->set('address', 'Jl. Raya Desa No. 1, Desa Cibuntu, Kecamatan Ciampea, Kabupaten Bogor, Jawa Barat 16620');
        $settings->set('phone', '(022) 1234-5678');
        $settings->set('email', 'info@desacibuntu.go.id');
        $settings->set('office_hours', 'Senin – Jumat: 08.00 – 15.00 WIB | Sabtu: 08.00 – 12.00 WIB');
        $settings->set('profile_content', '<p>Desa Cibuntu merupakan desa yang terletak di Kecamatan Ciampea, Kabupaten Bogor, Provinsi Jawa Barat. Desa ini dikenal dengan masyarakatnya yang gotong royong, potensi pertanian yang melimpah, serta kearifan lokal yang masih terjaga.</p><p>Sejak tahun 2010, Desa Cibuntu terus berkomitmen untuk meningkatkan kualitas pelayanan publik melalui digitalisasi pemerintahan desa dan transparansi informasi kepada seluruh warga.</p>');
        $settings->set('vision', 'Terwujudnya Desa Cibuntu yang mandiri, sejahtera, berbudaya, dan berkelanjutan menuju masyarakat yang cerdas dan berdaya saing.');
        $settings->set('mission', "1. Meningkatkan kualitas pelayanan publik yang transparan dan akuntabel.\n2. Mengembangkan potensi ekonomi lokal berbasis pertanian dan UMKM.\n3. Memperkuat tata kelola pemerintahan desa yang partisipatif.\n4. Melestarikan nilai-nilai budaya dan kearifan lokal.\n5. Mewujudkan kesejahteraan sosial melalui pembangunan berkelanjutan.");
        $settings->set('map_embed', '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.9356!2d107.6!3d-6.9!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwNTQnMDAuMCJTIDEwN8KwMzYnMDAuMCJF!5e0!3m2!1sid!2sid!4v1600000000000" width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>');
        $settings->set('social_media', json_encode([
            'facebook' => 'https://facebook.com/desacibuntu',
            'instagram' => 'https://instagram.com/desacibuntu',
            'youtube' => 'https://youtube.com/@desacibuntu',
            'whatsapp' => '6281234567890',
        ]));

        CarouselSlide::query()->insert([
            ['title' => 'Selamat Datang di Desa Cibuntu', 'subtitle' => 'Portal Resmi Pemerintahan Desa', 'image_path' => 'carousel/slide-1.jpg', 'link' => null, 'sort_order' => 1, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Layanan Surat Online', 'subtitle' => 'Ajukan surat keterangan tanpa antre', 'image_path' => 'carousel/slide-2.jpg', 'link' => '/layanan/permohonan-surat', 'sort_order' => 2, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Gotong Royong Membangun Desa', 'subtitle' => 'Bersama wujudkan desa yang sejahtera', 'image_path' => 'carousel/slide-3.jpg', 'link' => null, 'sort_order' => 3, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        OrganizationMember::query()->insert([
            ['name' => 'H. Ahmad Suryadi', 'position' => 'Kepala Desa', 'role' => OrganizationRole::KepalaDesa->value, 'photo_path' => null, 'bio' => 'Berpengalaman lebih dari 15 tahun dalam pembangunan desa dan pemberdayaan masyarakat.', 'sort_order' => 1, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Drs. Budi Santoso, M.Si', 'position' => 'Sekretaris Desa', 'role' => OrganizationRole::Sekretaris->value, 'photo_path' => null, 'bio' => 'Bertanggung jawab atas administrasi dan tata kelola pemerintahan desa.', 'sort_order' => 2, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Siti Aminah', 'position' => 'Bendahara Desa', 'role' => OrganizationRole::Bendahara->value, 'photo_path' => null, 'bio' => 'Mengelola keuangan desa secara transparan dan akuntabel.', 'sort_order' => 3, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Rudi Hartono', 'position' => 'Kasi Pemerintahan', 'role' => OrganizationRole::Kasi->value, 'photo_path' => null, 'bio' => 'Menangani urusan pemerintahan dan ketentraman masyarakat.', 'sort_order' => 4, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Dewi Lestari', 'position' => 'Kasi Kesejahteraan', 'role' => OrganizationRole::Kasi->value, 'photo_path' => null, 'bio' => 'Fokus pada program sosial dan kesejahteraan warga.', 'sort_order' => 5, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Agus Prasetyo', 'position' => 'Kasi Pelayanan', 'role' => OrganizationRole::Kasi->value, 'photo_path' => null, 'bio' => 'Mengkoordinasikan layanan administrasi kependudukan.', 'sort_order' => 6, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Maya Sari', 'position' => 'Staff Administrasi', 'role' => OrganizationRole::Staff->value, 'photo_path' => null, 'bio' => null, 'sort_order' => 7, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Joko Widodo', 'position' => 'Staff Keuangan', 'role' => OrganizationRole::Staff->value, 'photo_path' => null, 'bio' => null, 'sort_order' => 8, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        PopulationStatistic::query()->insert([
            ['label' => 'Jumlah Penduduk', 'value' => '4.856', 'unit' => 'jiwa', 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['label' => 'Kepala Keluarga', 'value' => '1.423', 'unit' => 'KK', 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['label' => 'Luas Wilayah', 'value' => '325,5', 'unit' => 'Ha', 'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['label' => 'Jumlah RW', 'value' => '8', 'unit' => 'RW', 'sort_order' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['label' => 'Jumlah RT', 'value' => '32', 'unit' => 'RT', 'sort_order' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['label' => 'Tingkat Pendidikan', 'value' => '87,3', 'unit' => '%', 'sort_order' => 6, 'created_at' => now(), 'updated_at' => now()],
        ]);

        PopulationDemographic::query()->insert([
            ['category' => '0-5 tahun', 'male' => 198, 'female' => 185, 'total' => 383, 'created_at' => now(), 'updated_at' => now()],
            ['category' => '6-17 tahun', 'male' => 412, 'female' => 398, 'total' => 810, 'created_at' => now(), 'updated_at' => now()],
            ['category' => '18-35 tahun', 'male' => 645, 'female' => 612, 'total' => 1257, 'created_at' => now(), 'updated_at' => now()],
            ['category' => '36-55 tahun', 'male' => 523, 'female' => 548, 'total' => 1071, 'created_at' => now(), 'updated_at' => now()],
            ['category' => '56+ tahun', 'male' => 312, 'female' => 423, 'total' => 735, 'created_at' => now(), 'updated_at' => now()],
        ]);

        VillageProgram::query()->insert([
            ['title' => 'Desa Digital Cibuntu', 'slug' => 'desa-digital-cibuntu', 'excerpt' => 'Transformasi digital layanan publik desa.', 'content' => '<p>Program Desa Digital bertujuan untuk meningkatkan akses warga terhadap layanan administrasi melalui platform online. Termasuk pengajuan surat, informasi publik, dan transparansi anggaran desa.</p>', 'pdf_path' => null, 'is_published' => true, 'published_at' => now()->subDays(30), 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Pemberdayaan UMKM Lokal', 'slug' => 'pemberdayaan-umkm-lokal', 'excerpt' => 'Dukungan pelatihan dan pemasaran produk warga.', 'content' => '<p>Program ini memberikan pelatihan manajemen usaha, bantuan modal usaha, dan fasilitasi pemasaran digital untuk UMKM di Desa Cibuntu.</p>', 'pdf_path' => null, 'is_published' => true, 'published_at' => now()->subDays(20), 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Gerakan Desa Bersih', 'slug' => 'gerakan-desa-bersih', 'excerpt' => 'Kampanye kebersihan dan pengelolaan sampah.', 'content' => '<p>Gerakan Desa Bersih mengajak seluruh warga untuk menjaga kebersihan lingkungan melalui bank sampah, komposting, dan edukasi pengelolaan limbah.</p>', 'pdf_path' => null, 'is_published' => true, 'published_at' => now()->subDays(10), 'created_at' => now(), 'updated_at' => now()],
        ]);

        Announcement::query()->insert([
            ['title' => 'Pengumuman Penerimaan BLT-DD 2026', 'slug' => 'pengumuman-blt-dd-2026', 'excerpt' => 'Daftar penerima BLT Dana Desa tahun 2026.', 'content' => '<p>Berdasarkan hasil verifikasi tim desa, berikut adalah daftar warga yang berhak menerima BLT Dana Desa tahun 2026. Daftar dapat diakses di kantor desa.</p>', 'pdf_path' => null, 'is_published' => true, 'published_at' => now()->subDays(3), 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Jadwal Pelayanan KTP-el Bulan Juli', 'slug' => 'jadwal-pelayanan-ktp-el-juli', 'excerpt' => 'Pelayanan rekam KTP-el di kantor desa.', 'content' => '<p>Pelayanan rekam KTP-el akan dilaksanakan setiap Selasa dan Kamis pukul 08.00–14.00 WIB di Kantor Desa Cibuntu.</p>', 'pdf_path' => null, 'is_published' => true, 'published_at' => now()->subDays(5), 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Pembagian Sembako untuk Lansia', 'slug' => 'pembagian-sembako-lansia', 'excerpt' => 'Program bantuan sembako bagi warga lansia.', 'content' => '<p>Pemerintah Desa akan membagikan paket sembako kepada warga lansia (60+) pada hari Sabtu, 12 Juli 2026 di Balai Desa.</p>', 'pdf_path' => null, 'is_published' => true, 'published_at' => now()->subDay(), 'created_at' => now(), 'updated_at' => now()],
        ]);

        AgendaEvent::query()->insert([
            ['title' => 'Rapat Koordinasi RT/RW', 'slug' => 'rapat-koordinasi-rt-rw', 'description' => 'Rapat koordinasi bulanan dengan ketua RT/RW seluruh desa.', 'location' => 'Balai Desa Cibuntu', 'category' => AgendaCategory::Pemerintahan->value, 'start_at' => now()->addDays(5)->setTime(9, 0), 'end_at' => now()->addDays(5)->setTime(12, 0), 'image_path' => null, 'is_published' => true, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Posyandu Balita RW 03', 'slug' => 'posyandu-balita-rw-03', 'description' => 'Pemeriksaan kesehatan balita dan imunisasi.', 'location' => 'Posyandu Melati RW 03', 'category' => AgendaCategory::Kesehatan->value, 'start_at' => now()->addDays(8)->setTime(8, 0), 'end_at' => now()->addDays(8)->setTime(11, 0), 'image_path' => null, 'is_published' => true, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Festival Budaya Desa', 'slug' => 'festival-budaya-desa', 'description' => 'Pertunjukan seni tradisional dan pameran produk lokal.', 'location' => 'Lapangan Desa', 'category' => AgendaCategory::Budaya->value, 'start_at' => now()->addDays(15)->setTime(14, 0), 'end_at' => now()->addDays(15)->setTime(20, 0), 'image_path' => null, 'is_published' => true, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Pelatihan UMKM Digital', 'slug' => 'pelatihan-umkm-digital', 'description' => 'Pelatihan pemasaran produk melalui media sosial.', 'location' => 'Aula Kantor Desa', 'category' => AgendaCategory::Ekonomi->value, 'start_at' => now()->addDays(20)->setTime(9, 0), 'end_at' => now()->addDays(20)->setTime(15, 0), 'image_path' => null, 'is_published' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        LetterType::query()->insert([
            ['name' => 'Surat Keterangan Domisili', 'slug' => 'surat-keterangan-domisili', 'description' => 'Surat keterangan tempat tinggal warga.', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Surat Keterangan Tidak Mampu (SKTM)', 'slug' => 'surat-keterangan-tidak-mampu', 'description' => 'Surat keterangan tidak mampu untuk keperluan administrasi.', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Surat Keterangan Usaha (SKU)', 'slug' => 'surat-keterangan-usaha', 'description' => 'Surat keterangan usaha untuk pelaku UMKM.', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Surat Pengantar Nikah', 'slug' => 'surat-pengantar-nikah', 'description' => 'Surat pengantar untuk keperluan pernikahan.', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        PpidDocument::query()->insert([
            ['title' => 'Laporan Keuangan Desa 2025', 'slug' => 'laporan-keuangan-desa-2025', 'category' => 'Laporan Keuangan', 'description' => 'Laporan realisasi anggaran pendapatan dan belanja desa tahun 2025.', 'file_path' => null, 'external_url' => null, 'is_published' => true, 'published_at' => now()->subMonths(2), 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Rencana Kerja Pemerintah Desa 2026', 'slug' => 'rkpd-desa-2026', 'category' => 'Perencanaan', 'description' => 'Dokumen perencanaan pembangunan desa tahun 2026.', 'file_path' => null, 'external_url' => null, 'is_published' => true, 'published_at' => now()->subMonth(), 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Peraturan Desa tentang Retribusi', 'slug' => 'perdes-retribusi', 'category' => 'Peraturan', 'description' => 'Peraturan desa mengenai pengelolaan retribusi pasar desa.', 'file_path' => null, 'external_url' => null, 'is_published' => true, 'published_at' => now()->subMonths(3), 'created_at' => now(), 'updated_at' => now()],
        ]);

        JdihDocument::query()->insert([
            ['title' => 'Peraturan Desa No. 5 Tahun 2024 tentang Pengelolaan Sampah', 'slug' => 'perdes-no-5-2024-sampah', 'number' => '05/2024', 'year' => 2024, 'type' => 'Peraturan Desa', 'description' => 'Mengatur tata kelola pengelolaan sampah di wilayah desa.', 'file_path' => null, 'is_published' => true, 'published_at' => now()->subYear(), 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Peraturan Kepala Desa No. 3 Tahun 2025 tentang Jam Pelayanan', 'slug' => 'perkades-no-3-2025-jam-pelayanan', 'number' => '03/2025', 'year' => 2025, 'type' => 'Peraturan Kepala Desa', 'description' => 'Menetapkan jam pelayanan administrasi di kantor desa.', 'file_path' => null, 'is_published' => true, 'published_at' => now()->subMonths(6), 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Keputusan BPD No. 1 Tahun 2026 tentang RKPDes', 'slug' => 'sk-bpd-no-1-2026-rkpd', 'number' => '01/2026', 'year' => 2026, 'type' => 'Keputusan BPD', 'description' => 'Persetujuan Rencana Kerja Pemerintah Desa tahun 2026.', 'file_path' => null, 'is_published' => true, 'published_at' => now()->subMonths(1), 'created_at' => now(), 'updated_at' => now()],
        ]);

        $institutions = [
            ['type' => InstitutionType::Pkk, 'name' => 'PKK Desa Cibuntu', 'slug' => 'pkk-desa-cibuntu', 'profile' => '<p>Tim Penggerak PKK Desa Cibuntu aktif dalam program pemberdayaan keluarga, kesehatan ibu-anak, dan pendidikan anak usia dini.</p>', 'vision' => 'Keluarga sehat, cerdas, dan sejahtera.', 'mission' => 'Menggerakkan partisipasi keluarga dalam pembangunan desa.'],
            ['type' => InstitutionType::KarangTaruna, 'name' => 'Karang Taruna Cibuntu', 'slug' => 'karang-taruna-cibuntu', 'profile' => '<p>Organisasi kepemudaan yang fokus pada pengembangan bakat, kewirausahaan, dan kegiatan sosial pemuda desa.</p>', 'vision' => 'Pemuda kreatif dan berdaya.', 'mission' => 'Mengembangkan potensi pemuda melalui kegiatan positif.'],
            ['type' => InstitutionType::Posyandu, 'name' => 'Posyandu Desa Cibuntu', 'slug' => 'posyandu-desa-cibuntu', 'profile' => '<p>Posyandu tersebar di setiap RW untuk pelayanan kesehatan ibu hamil, balita, dan lansia.</p>', 'vision' => 'Masyarakat sehat dan produktif.', 'mission' => 'Menyelenggarakan pelayanan kesehatan terpadu.'],
            ['type' => InstitutionType::Lpm, 'name' => 'LPM Desa Cibuntu', 'slug' => 'lpm-desa-cibuntu', 'profile' => '<p>Lembaga Pemberdayaan Masyarakat berperan dalam perencanaan pembangunan dan pengawasan program desa.</p>', 'vision' => 'Masyarakat berdaya dan mandiri.', 'mission' => 'Mendorong partisipasi masyarakat dalam pembangunan.'],
            ['type' => InstitutionType::Satlinmas, 'name' => 'Satlinmas Desa Cibuntu', 'slug' => 'satlinmas-desa-cibuntu', 'profile' => '<p>Satuan Perlindungan Masyarakat menjaga ketertiban dan keamanan lingkungan desa.</p>', 'vision' => 'Desa aman dan tertib.', 'mission' => 'Melaksanakan ronda malam dan pengamanan lingkungan.'],
        ];

        foreach ($institutions as $data) {
            $institution = Institution::query()->create([
                'type' => $data['type']->value,
                'name' => $data['name'],
                'slug' => $data['slug'],
                'profile' => $data['profile'],
                'vision' => $data['vision'],
                'mission' => $data['mission'],
                'contact_phone' => '(022) 1234-5678',
                'contact_email' => 'info@desacibuntu.go.id',
                'contact_address' => 'Kantor Desa Cibuntu',
                'is_published' => true,
            ]);

            InstitutionOfficer::query()->create([
                'institution_id' => $institution->id,
                'name' => 'Ketua '.$data['name'],
                'position' => 'Ketua',
                'sort_order' => 1,
            ]);

            InstitutionActivity::query()->create([
                'institution_id' => $institution->id,
                'title' => 'Kegiatan Rutin Bulanan',
                'description' => 'Pelaksanaan kegiatan rutin organisasi di tingkat desa.',
                'date' => now()->subDays(15)->toDateString(),
                'sort_order' => 1,
            ]);
        }

        $rwData = [
            ['name' => 'RW 01', 'chairman_name' => 'Bapak Sutrisno', 'rt_count' => 4, 'population' => 612, 'rts' => [
                ['name' => 'RT 01', 'chairman_name' => 'Pak Joko', 'population' => 152],
                ['name' => 'RT 02', 'chairman_name' => 'Pak Bambang', 'population' => 148],
                ['name' => 'RT 03', 'chairman_name' => 'Pak Eko', 'population' => 156],
                ['name' => 'RT 04', 'chairman_name' => 'Pak Hendra', 'population' => 156],
            ]],
            ['name' => 'RW 02', 'chairman_name' => 'Ibu Siti Rahayu', 'rt_count' => 4, 'population' => 598, 'rts' => [
                ['name' => 'RT 01', 'chairman_name' => 'Pak Andi', 'population' => 145],
                ['name' => 'RT 02', 'chairman_name' => 'Pak Dedi', 'population' => 150],
                ['name' => 'RT 03', 'chairman_name' => 'Pak Rudi', 'population' => 151],
                ['name' => 'RT 04', 'chairman_name' => 'Pak Yoga', 'population' => 152],
            ]],
            ['name' => 'RW 03', 'chairman_name' => 'Bapak Agus Salim', 'rt_count' => 4, 'population' => 625, 'rts' => [
                ['name' => 'RT 01', 'chairman_name' => 'Pak Toni', 'population' => 158],
                ['name' => 'RT 02', 'chairman_name' => 'Pak Bayu', 'population' => 155],
                ['name' => 'RT 03', 'chairman_name' => 'Pak Fajar', 'population' => 156],
                ['name' => 'RT 04', 'chairman_name' => 'Pak Gilang', 'population' => 156],
            ]],
        ];

        foreach ($rwData as $index => $rw) {
            $rwUnit = RwUnit::query()->create([
                'name' => $rw['name'],
                'chairman_name' => $rw['chairman_name'],
                'rt_count' => $rw['rt_count'],
                'population' => $rw['population'],
                'sort_order' => $index + 1,
            ]);

            foreach ($rw['rts'] as $rtIndex => $rt) {
                RtUnit::query()->create([
                    'rw_unit_id' => $rwUnit->id,
                    'name' => $rt['name'],
                    'chairman_name' => $rt['chairman_name'],
                    'population' => $rt['population'],
                    'sort_order' => $rtIndex + 1,
                ]);
            }
        }

        NewsArticle::query()->insert([
            ['title' => 'Desa Cibuntu Raih Penghargaan Desa Terbaik 2025', 'slug' => 'desa-cibuntu-raih-penghargaan-2025', 'excerpt' => 'Desa Cibuntu meraih penghargaan desa terbaik tingkat kabupaten.', 'content' => '<p>Desa Cibuntu berhasil meraih penghargaan Desa Terbaik tingkat Kabupaten Bogor tahun 2025 berkat inovasi layanan digital dan transparansi pengelolaan dana desa.</p><p>Penghargaan ini menjadi motivasi bagi seluruh perangkat desa dan warga untuk terus meningkatkan kualitas pelayanan publik.</p>', 'image_path' => null, 'author' => 'Humas Desa', 'is_published' => true, 'published_at' => now()->subDays(7), 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Panen Raya Padi di Desa Cibuntu', 'slug' => 'panen-raya-padi-cibuntu', 'excerpt' => 'Petani desa sukses panen raya dengan hasil melimpah.', 'content' => '<p>Para petani Desa Cibuntu menggelar panen raya dengan hasil panen yang meningkat 15% dibanding tahun lalu. Keberhasilan ini didukung program bantuan benih unggul dan irigasi desa.</p>', 'image_path' => null, 'author' => 'Humas Desa', 'is_published' => true, 'published_at' => now()->subDays(14), 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Peluncuran Bank Sampah Desa', 'slug' => 'peluncuran-bank-sampah-desa', 'excerpt' => 'Bank sampah resmi beroperasi untuk pengelolaan limbah.', 'content' => '<p>Pemerintah Desa meluncurkan Bank Sampah sebagai bagian dari program Desa Bersih. Warga dapat menukar sampah terpilah dengan saldo tabungan atau sembako.</p>', 'image_path' => null, 'author' => 'Humas Desa', 'is_published' => true, 'published_at' => now()->subDays(21), 'created_at' => now(), 'updated_at' => now()],
        ]);

        GalleryItem::query()->insert([
            ['title' => 'Gotong Royong Bersih Desa', 'category' => 'Kegiatan', 'media_type' => GalleryMediaType::Image->value, 'file_path' => 'gallery/kegiatan-1.jpg', 'thumbnail_path' => null, 'is_published' => true, 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Festival Budaya Lokal', 'category' => 'Budaya', 'media_type' => GalleryMediaType::Image->value, 'file_path' => 'gallery/budaya-1.jpg', 'thumbnail_path' => null, 'is_published' => true, 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Pembangunan Jalan Desa', 'category' => 'Infrastruktur', 'media_type' => GalleryMediaType::Image->value, 'file_path' => 'gallery/infrastruktur-1.jpg', 'thumbnail_path' => null, 'is_published' => true, 'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Posyandu Balita', 'category' => 'Kesehatan', 'media_type' => GalleryMediaType::Image->value, 'file_path' => 'gallery/kesehatan-1.jpg', 'thumbnail_path' => null, 'is_published' => true, 'sort_order' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Pasar Desa Mingguan', 'category' => 'Ekonomi', 'media_type' => GalleryMediaType::Image->value, 'file_path' => 'gallery/ekonomi-1.jpg', 'thumbnail_path' => null, 'is_published' => true, 'sort_order' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Pemandangan Sawah', 'category' => 'Alam', 'media_type' => GalleryMediaType::Image->value, 'file_path' => 'gallery/alam-1.jpg', 'thumbnail_path' => null, 'is_published' => true, 'sort_order' => 6, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
