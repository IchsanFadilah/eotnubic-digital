<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/dashboard');
    Route::livewire('/dashboard', 'pages::admin.dashboard')->name('dashboard');
    Route::livewire('/pengaturan', 'pages::admin.settings')->name('settings');
    Route::livewire('/struktur-organisasi', 'pages::admin.organization')->name('organization');
    Route::livewire('/program-desa', 'pages::admin.programs')->name('programs');
    Route::livewire('/tujuan-kerja', 'pages::admin.goals')->name('goals');
    Route::livewire('/pengumuman', 'pages::admin.announcements')->name('announcements');
    Route::livewire('/agenda', 'pages::admin.agenda')->name('agenda');
    Route::livewire('/data-penduduk', 'pages::admin.population')->name('population');
    Route::livewire('/permohonan-surat', 'pages::admin.letters')->name('letters');
    Route::livewire('/ppid', 'pages::admin.ppid')->name('ppid');
    Route::livewire('/jdih', 'pages::admin.jdih')->name('jdih');
    // Dedicated per-lembaga management
    Route::livewire('/lembaga/pkk', 'pages::admin.lembaga.pkk')->name('lembaga.pkk');
    Route::livewire('/lembaga/karang-taruna', 'pages::admin.lembaga.karang-taruna')->name('lembaga.karang-taruna');
    Route::livewire('/lembaga/posyandu', 'pages::admin.lembaga.posyandu')->name('lembaga.posyandu');
    Route::livewire('/lembaga/lpm', 'pages::admin.lembaga.lpm')->name('lembaga.lpm');
    Route::livewire('/lembaga/satlinmas', 'pages::admin.lembaga.satlinmas')->name('lembaga.satlinmas');
    Route::livewire('/rt-rw', 'pages::admin.rtrw')->name('rtrw');
    Route::livewire('/berita', 'pages::admin.news')->name('news');
    Route::livewire('/galeri', 'pages::admin.gallery')->name('gallery');
    Route::livewire('/potensi', 'pages::admin.potensi')->name('potensi');
    Route::livewire('/kontak', 'pages::admin.contacts')->name('contacts');
    Route::livewire('/carousel', 'pages::admin.carousel')->name('carousel');
});
