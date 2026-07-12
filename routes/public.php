<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::public.home')->name('home');

Route::livewire('/informasi/profil-desa', 'pages::public.informasi.profil')->name('informasi.profil');
Route::livewire('/informasi/struktur-organisasi', 'pages::public.informasi.struktur')->name('informasi.struktur');
Route::livewire('/informasi/program-desa', 'pages::public.informasi.program')->name('informasi.program');
Route::livewire('/informasi/program-desa/{program}', 'pages::public.informasi.program-show')->name('informasi.program.show');
Route::livewire('/informasi/pengumuman', 'pages::public.informasi.pengumuman')->name('informasi.pengumuman');
Route::livewire('/informasi/agenda-kegiatan', 'pages::public.informasi.agenda')->name('informasi.agenda');
Route::livewire('/informasi/agenda-kegiatan/{event}', 'pages::public.informasi.agenda-show')->name('informasi.agenda.show');
Route::livewire('/informasi/data-penduduk', 'pages::public.informasi.penduduk')->name('informasi.penduduk');

Route::livewire('/layanan/permohonan-surat/ajukan', 'pages::public.layanan.surat-form')->name('layanan.surat.form');
Route::livewire('/layanan/permohonan-surat/{letter}', 'pages::public.layanan.surat-detail')->name('layanan.surat.detail');
Route::livewire('/layanan/permohonan-surat', 'pages::public.layanan.surat')->name('layanan.surat');
Route::livewire('/layanan/ppid', 'pages::public.layanan.ppid')->name('layanan.ppid');
Route::livewire('/layanan/jdih', 'pages::public.layanan.jdih')->name('layanan.jdih');

Route::livewire('/lembaga/rt-rw', 'pages::public.lembaga.rtrw')->name('lembaga.rtrw');
Route::livewire('/lembaga/pkk', 'pages::public.lembaga.pkk')->name('lembaga.pkk');
Route::livewire('/lembaga/karang-taruna', 'pages::public.lembaga.karang-taruna')->name('lembaga.karang-taruna');
Route::livewire('/lembaga/posyandu', 'pages::public.lembaga.posyandu')->name('lembaga.posyandu');
Route::livewire('/lembaga/lpm', 'pages::public.lembaga.lpm')->name('lembaga.lpm');
Route::livewire('/lembaga/satlinmas', 'pages::public.lembaga.satlinmas')->name('lembaga.satlinmas');

Route::livewire('/berita', 'pages::public.berita.index')->name('berita.index');
Route::livewire('/berita/{article}', 'pages::public.berita.show')->name('berita.show');
Route::livewire('/galeri', 'pages::public.galeri.index')->name('galeri.index');
Route::livewire('/kontak', 'pages::public.kontak')->name('kontak');
