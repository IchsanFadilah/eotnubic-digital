<?php

use App\Services\VillageSettings;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;

function registerPublicStubRoutes(): void
{
    $stubRoutes = [
        'informasi.profil' => '/informasi/profil',
        'informasi.struktur' => '/informasi/struktur',
        'informasi.program' => '/informasi/program',
        'informasi.pengumuman' => '/informasi/pengumuman',
        'informasi.agenda' => '/informasi/agenda',
        'informasi.penduduk' => '/informasi/penduduk',
        'layanan.surat' => '/layanan/surat',
        'layanan.surat.form' => '/layanan/permohonan-surat/ajukan',
        'layanan.ppid' => '/layanan/ppid',
        'layanan.jdih' => '/layanan/jdih',
        'lembaga.rtrw' => '/lembaga/rtrw',
        'lembaga.pkk' => '/lembaga/pkk',
        'lembaga.karang-taruna' => '/lembaga/karang-taruna',
        'lembaga.posyandu' => '/lembaga/posyandu',
        'lembaga.lpm' => '/lembaga/lpm',
        'lembaga.satlinmas' => '/lembaga/satlinmas',
        'berita.index' => '/berita',
        'galeri.index' => '/galeri',
        'kontak' => '/kontak',
    ];

    foreach ($stubRoutes as $name => $uri) {
        Route::get($uri, fn () => '')->name($name);
    }

    Route::getRoutes()->refreshNameLookups();
}

it('registers public assets in vite config', function () {
    $manifestPath = public_path('build/manifest.json');

    expect(file_exists($manifestPath))->toBeTrue();

    $manifest = json_decode(file_get_contents($manifestPath), true);

    expect($manifest)->toHaveKeys([
        'resources/css/public.css',
        'resources/js/public.js',
    ]);
});

it('renders public layout with village settings', function () {
    registerPublicStubRoutes();

    $villageSettings = app(VillageSettings::class);

    $view = Blade::render(
        '<x-layouts::public title="Beranda"><p>Konten halaman publik.</p></x-layouts::public>',
        ['villageSettings' => $villageSettings],
    );

    expect($view)
        ->toContain($villageSettings->villageName())
        ->toContain('Portal Resmi')
        ->toContain('data-public-navbar-dropdown');
});

it('renders section component variants', function (string $variant, string $expectedClass) {
    $view = Blade::render(
        '<x-public.section :variant="$variant" title="Judul"><p>Konten</p></x-public.section>',
        ['variant' => $variant],
    );

    expect($view)->toContain($expectedClass);
})->with([
    ['gradient', 'section-emerald-gradient'],
    ['pattern', 'section-emerald-pattern'],
    ['layered', 'section-layered'],
    ['white-card', 'section-white-card'],
]);

it('renders section with custom max width per page', function () {
    $view = Blade::render(
        '<x-public.section variant="gradient" max-width="max-w-4xl"><p>Konten sempit</p></x-public.section>',
    );

    expect($view)
        ->toContain('max-w-4xl')
        ->not->toContain('max-w-7xl');
});

it('renders modern head of village greeting component', function () {
    $member = (object) [
        'name' => 'H. Ahmad Suryadi',
        'position' => 'Kepala Desa',
        'photo_path' => null,
        'bio' => 'Selamat datang di portal resmi desa kami.',
    ];

    $view = Blade::render(
        '<x-public.head-of-village-greeting :member="$member" village-name="Desa Cibuntu" />',
        ['member' => $member],
    );

    expect($view)
        ->toContain('Kata Sambutan Kepala Desa')
        ->toContain('H. Ahmad Suryadi')
        ->toContain('Sambutan Resmi')
        ->toContain('Selamat datang di portal resmi desa kami.');
});

it('renders section with custom container class', function () {
    $view = Blade::render(
        '<x-public.section variant="pattern" max-width="max-w-full" container-class="px-8"><p>Konten lebar</p></x-public.section>',
    );

    expect($view)
        ->toContain('max-w-full')
        ->toContain('px-8');
});

it('registers all public routes', function () {
    $routes = [
        'home',
        'informasi.profil',
        'informasi.struktur',
        'informasi.program',
        'informasi.pengumuman',
        'informasi.agenda',
        'informasi.penduduk',
        'layanan.surat',
        'layanan.surat.form',
        'layanan.ppid',
        'layanan.jdih',
        'lembaga.rtrw',
        'lembaga.pkk',
        'lembaga.karang-taruna',
        'lembaga.posyandu',
        'lembaga.lpm',
        'lembaga.satlinmas',
        'berita.index',
        'galeri.index',
        'kontak',
    ];

    foreach ($routes as $name) {
        expect(route($name))->toBeString();
    }
});

it('renders ajukan surat page with exact profil-style tabs and clean layout', function () {
    // Default = Form tab
    $response = $this->get(route('layanan.surat.form'));

    $response->assertOk();

    // Exact tab labels matching Profil Desa style
    $response->assertSee('Form Pengajuan');
    $response->assertSee('Lacak Status');

    // Prominent back button
    $response->assertSee('Kembali ke Daftar Jenis Surat');

    // Key form fields (default tab)
    $response->assertSee('Jenis Surat');
    $response->assertSee('Nama Lengkap');
    $response->assertSee('NIK');

    // Test track tab via query param
    $trackResponse = $this->get(route('layanan.surat.form', ['tab' => 'track']));
    $trackResponse->assertOk();
    $trackResponse->assertSee('Masukkan Nomor Tracking');
    $trackResponse->assertSee('Lacak');
});
