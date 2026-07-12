# Website Desa Digital — Desa Cibuntu

Website resmi Desa Cibuntu (Kecamatan Ciampea, Kabupaten Bogor) dibangun di atas Laravel 13 + Livewire 4 + Flux UI + Preline UI + Tailwind.

## Fitur Utama

**Public (Preline UI):**
- Navbar sticky floating dengan dropdown hover (mouseover)
- Carousel hero full-width
- Semua halaman: Beranda, Profil (dengan sambutan Kades), Struktur, Program (detail + PDF), Pengumuman, Agenda (list + kalender interaktif), Data Penduduk
- Layanan: Form + Tracking surat (tab), PPID lengkap, JDIH lengkap
- Lembaga: Halaman khusus RT/RW (kartu + tabel), PKK, Karang Taruna, Posyandu, LPM, Satlinmas
- Berita (list + detail), Galeri (grid + lightbox smooth), Kontak (form + peta)

**Admin (Flux UI + Preline blocks):**
- Sidebar sticky lengkap
- Semua CRUD via modal pop-up
- Konfirmasi hapus (modal/confirm)
- Pengaturan Umum (ubah nama desa, logo, favicon) → nama desa otomatis update di public
- Manajemen Surat: Workflow lengkap + Generate PDF otomatis + Edit Template + Import DOCX
- Agenda + FullCalendar interaktif (Livewire sync)
- Semua manajemen konten (Berita, Galeri, Lembaga, dll)

**Desain:**
- Warna dominan Emerald + Green + White
- Aksen Amber/Yellow
- Setiap section layered / gradient / soft contrast (tidak flat)
- Modern, bersih, ramah warga desa, aksesibel

## Instalasi & Menjalankan

1. Pastikan project sudah ada dan `composer install` + `npm install` sudah dilakukan.

2. Jalankan migrasi & seeder:

```bash
php artisan migrate --force
php artisan db:seed --force
```

3. Link storage:

```bash
php artisan storage:link
```

4. Build asset:

```bash
npm run build
# atau untuk development
npm run dev
```

5. Login Admin:
- Email: `admin@desacibuntu.test`
- Password: `password`

## Seeding Data Dummy

Seeder sudah sangat lengkap dan realistis (VillageDataSeeder).

Jalankan:

```bash
php artisan db:seed --class=DatabaseSeeder
# atau khusus data desa
php artisan db:seed --class=VillageDataSeeder
```

Data mencakup:
- Pengaturan desa (nama "Desa Cibuntu", alamat, kontak, visi misi, logo placeholder)
- Carousel, Struktur Organisasi (Kades + staff)
- Program, Pengumuman, Agenda (berbagai kategori + tanggal mendatang)
- Letter types + contoh aplikasi
- PPID, JDIH
- Lembaga (PKK, Karang Taruna, Posyandu, LPM, Satlinmas) + pengurus + kegiatan
- RT/RW + RT dengan data jumlah penduduk
- Berita, Galeri
- Statistik & Demografi penduduk

## Fitur Penting yang Sudah Diimplementasikan

- **Navbar**: Sticky, hover dropdown stabil (Preline + custom JS dengan delay)
- **Semua section non-flat**: Gradient emerald/white, pattern, layered white cards
- **Admin**: Semua CRUD pakai Flux modal pop-up + konfirmasi hapus
- **Surat**: Tab form+tracking, generate PDF via dompdf, edit template, import DOCX
- **Kalender**: FullCalendar di public & admin (filter bulan/kategori, sinkron Livewire)
- **Dynamic name**: Ubah nama desa di Admin → Pengaturan, langsung update di seluruh public + navbar + footer
- **Toast**: Preline/Toastify notification di admin (setelah ubah nama, CRUD, dll)
- **Route organization**: Terpisah di routes/public.php & routes/admin.php

## Catatan Teknis

- Gunakan `php artisan storage:link` untuk gambar
- Untuk testing full: jalankan `npm run dev` di satu terminal + `php artisan serve` atau Herd
- Default login admin sudah tersedia (buat via tinker jika perlu: `php artisan tinker --execute 'User::factory()->admin()->create()'`)
- Semua Livewire anonymous components di resources/views/pages/...

## Akses

- Public: /
- Admin: /admin (login dulu)

Selamat menggunakan Website Desa Digital Cibuntu! 🎉


Seeder sudah realistis:
- Nama desa: Desa Cibuntu
- Data RT/RW, Lembaga, Program, Agenda, Berita, Galeri, Surat sample, Pengumuman, dll.

Jika ingin reset data:

```bash
php artisan migrate:fresh --seed
```

## Struktur Penting

- `routes/public.php` & `routes/admin.php` — menggunakan __DIR__ pattern
- Public views: `resources/views/pages/public/...`
- Admin views: `resources/views/pages/admin/...`
- Semua Livewire menggunakan inline class di blade (SFC style)
- Settings dinamis via `VillageSettings` service (nama desa, logo, dll)

## Catatan UI/UX

- Dropdown navbar menggunakan mouseenter/leave dengan delay (robust)
- Gunakan Preline untuk public components (carousel, overlay/lightbox)
- Gunakan Flux untuk admin (modal, toast, sidebar)
- Setiap section public menggunakan class `section-emerald-*` untuk background layered

## Troubleshooting

- Jika nama desa tidak berubah: `php artisan cache:clear`
- Jika gambar tidak muncul: pastikan `storage:link` dan folder `storage/app/public` writable
- Untuk PDF surat: pastikan dompdf sudah terinstall (sudah ada)

Website siap digunakan untuk Desa Digital Cibuntu!
