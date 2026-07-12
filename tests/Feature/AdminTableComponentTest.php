<?php

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Blade;

it('renders admin data table with pagination info', function () {
    $paginator = new LengthAwarePaginator(
        items: collect([['id' => 1, 'name' => 'Test']]),
        total: 25,
        perPage: 10,
        currentPage: 1,
    );

    $view = Blade::render(
        '<x-admin.data-table :paginate="$paginator">
            <thead><tr><th>Nama</th></tr></thead>
            <tbody><tr><td>Test</td></tr></tbody>
        </x-admin.data-table>',
        ['paginator' => $paginator],
    );

    expect($view)
        ->toContain('admin-data-table')
        ->toContain('Menampilkan 1–1 dari 25 data')
        ->toContain('Halaman 1 / 3');
});

it('renders admin data table empty state', function () {
    $paginator = new LengthAwarePaginator(
        items: collect(),
        total: 0,
        perPage: 10,
        currentPage: 1,
    );

    $view = Blade::render(
        '<x-admin.data-table :paginate="$paginator" empty="Belum ada data." />',
        ['paginator' => $paginator],
    );

    expect($view)
        ->toContain('Belum ada data.')
        ->toContain('admin-data-table');
});

it('renders admin stat card with proper hierarchy and link', function () {
    $view = Blade::render(
        '<x-admin.stat-card label="Total Berita" value="42" icon="newspaper" color="emerald" href="/admin/berita" description="dipublikasikan" />'
    );

    expect($view)
        ->toContain('Total Berita')
        ->toContain('42')
        ->toContain('dipublikasikan')
        ->toContain('href="/admin/berita"');
});

it('renders admin section header with actions slot', function () {
    $view = Blade::render(
        '<x-admin.section-header title="Aktivitas" description="Terbaru">
            <x-slot:actions>
                <button>Action</button>
            </x-slot:actions>
        </x-admin.section-header>'
    );

    expect($view)
        ->toContain('Aktivitas')
        ->toContain('Terbaru')
        ->toContain('<button>Action</button>');
});

it('renders admin page header with actions', function () {
    $view = Blade::render(
        '<x-admin.page-header title="Dashboard" description="Ringkasan" icon="home">
            <x-slot:actions>
                <button>Action</button>
            </x-slot:actions>
        </x-admin.page-header>'
    );

    expect($view)
        ->toContain('Dashboard')
        ->toContain('Ringkasan')
        ->toContain('<button>Action</button>');
});

it('renders admin card and empty state', function () {
    $card = Blade::render('<x-admin.card title="Test Card">Content here</x-admin.card>');
    expect($card)->toContain('Test Card')->toContain('Content here');

    $empty = Blade::render('<x-admin.empty-state title="Kosong" description="Tidak ada data" />');
    expect($empty)->toContain('Kosong')->toContain('Tidak ada data');
});
