<?php

use App\Services\VillageSettings;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new
#[Layout('layouts.admin')]
#[Title('Pengaturan Umum')]
class extends Component {
    use WithFileUploads;

    public string $village_name = '';
    public string $tagline = '';
    public string $address = '';
    public string $phone = '';
    public string $email = '';
    public string $office_hours = '';
    public string $profile_content = '';
    public string $vision = '';
    public string $mission = '';
    public string $sejarah = '';
    public string $geografis = '';
    public string $map_embed = '';

    // Geografis tambahan
    public string $luas_wilayah = '';
    public string $batas_utara = '';
    public string $batas_selatan = '';
    public string $batas_barat = '';
    public string $batas_timur = '';

    // Lokasi administratif
    public string $kecamatan = 'Ciampea';
    public string $kabupaten = 'Bogor';
    public string $provinsi = 'Jawa Barat';

    // Tujuan Kerja (beranda)
    public string $tujuan_kerja_ringkasan = '';
    public string $tujuan_kerja_card_title = '';
    public string $tujuan_kerja_card_content = '';

    public $logo;
    public $favicon;
    public $village_photo;

    public string $current_logo = '';
    public string $current_favicon = '';
    public string $current_village_photo = '';

    public bool $showSuccess = false;

    public function mount(): void
    {
        $settings = app(VillageSettings::class);

        $this->village_name = $settings->villageName();
        $this->tagline = $settings->get('tagline', '');
        $this->address = $settings->address() ?? '';
        $this->phone = $settings->get('phone', '');
        $this->email = $settings->get('email', '');
        $this->office_hours = $settings->get('office_hours', '');
        $this->profile_content = $settings->get('profile_content', '');
        $this->vision = $settings->get('vision', '');
        $this->mission = $settings->get('mission', '');
        $this->sejarah = $settings->get('sejarah', '');
        $this->geografis = $settings->get('geografis', '');
        $this->map_embed = $settings->get('map_embed', '');

        $this->luas_wilayah = $settings->get('luas_wilayah', '');
        $this->batas_utara = $settings->get('batas_utara', '');
        $this->batas_selatan = $settings->get('batas_selatan', '');
        $this->batas_barat = $settings->get('batas_barat', '');
        $this->batas_timur = $settings->get('batas_timur', '');

        $this->kecamatan = $settings->get('kecamatan', 'Ciampea');
        $this->kabupaten = $settings->get('kabupaten', 'Bogor');
        $this->provinsi = $settings->get('provinsi', 'Jawa Barat');

        $this->tujuan_kerja_ringkasan = $settings->get('tujuan_kerja_ringkasan', '');
        $this->tujuan_kerja_card_title = $settings->get('tujuan_kerja_card_title', '');
        $this->tujuan_kerja_card_content = $settings->get('tujuan_kerja_card_content', '');

        $logoPath = $settings->logo();
        $this->current_logo = $logoPath ? Storage::disk('public')->url($logoPath) : '';

        $faviconPath = $settings->favicon();
        $this->current_favicon = $faviconPath ? Storage::disk('public')->url($faviconPath) : '';

        $photoPath = $settings->villagePhoto();
        $this->current_village_photo = $photoPath ? Storage::disk('public')->url($photoPath) : '';
    }

    public function saveGeneral(): void
    {
        $validated = $this->validate([
            'village_name' => ['required', 'string', 'max:100'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'office_hours' => ['nullable', 'string', 'max:255'],
            'kecamatan' => ['nullable', 'string', 'max:100'],
            'kabupaten' => ['nullable', 'string', 'max:100'],
            'provinsi' => ['nullable', 'string', 'max:100'],
        ]);

        $settings = app(VillageSettings::class);

        $settings->set('village_name', $validated['village_name']);
        $settings->set('tagline', $validated['tagline']);
        $settings->set('address', $validated['address']);
        $settings->set('phone', $validated['phone']);
        $settings->set('email', $validated['email']);
        $settings->set('office_hours', $validated['office_hours']);
        $settings->set('kecamatan', $validated['kecamatan']);
        $settings->set('kabupaten', $validated['kabupaten']);
        $settings->set('provinsi', $validated['provinsi']);

        $this->toast('Pengaturan umum berhasil disimpan.', 'success');
    }

    public function saveProfile(): void
    {
        $validated = $this->validate([
            'profile_content' => ['nullable', 'string'],
            'vision' => ['nullable', 'string'],
            'mission' => ['nullable', 'string'],
            'sejarah' => ['nullable', 'string'],
            'geografis' => ['nullable', 'string'],
            'map_embed' => ['nullable', 'string'],
            'luas_wilayah' => ['nullable', 'string', 'max:100'],
            'batas_utara' => ['nullable', 'string'],
            'batas_selatan' => ['nullable', 'string'],
            'batas_barat' => ['nullable', 'string'],
            'batas_timur' => ['nullable', 'string'],
            'kecamatan' => ['nullable', 'string', 'max:100'],
            'kabupaten' => ['nullable', 'string', 'max:100'],
            'provinsi' => ['nullable', 'string', 'max:100'],
        ]);

        $settings = app(VillageSettings::class);

        $settings->set('profile_content', $validated['profile_content']);
        $settings->set('vision', $validated['vision']);
        $settings->set('mission', $validated['mission']);
        $settings->set('sejarah', $validated['sejarah']);
        $settings->set('geografis', $validated['geografis']);
        $settings->set('map_embed', $validated['map_embed']);

        $settings->set('luas_wilayah', $validated['luas_wilayah']);
        $settings->set('batas_utara', $validated['batas_utara']);
        $settings->set('batas_selatan', $validated['batas_selatan']);
        $settings->set('batas_barat', $validated['batas_barat']);
        $settings->set('batas_timur', $validated['batas_timur']);

        $settings->set('kecamatan', $validated['kecamatan']);
        $settings->set('kabupaten', $validated['kabupaten']);
        $settings->set('provinsi', $validated['provinsi']);

        $this->toast('Profil dan konten desa berhasil diperbarui.', 'success');
    }

    public function saveTujuanKerja(): void
    {
        $validated = $this->validate([
            'tujuan_kerja_ringkasan' => ['nullable', 'string'],
            'tujuan_kerja_card_title' => ['nullable', 'string', 'max:100'],
            'tujuan_kerja_card_content' => ['nullable', 'string'],
        ]);

        $settings = app(VillageSettings::class);

        $settings->set('tujuan_kerja_ringkasan', $validated['tujuan_kerja_ringkasan']);
        $settings->set('tujuan_kerja_card_title', $validated['tujuan_kerja_card_title']);
        $settings->set('tujuan_kerja_card_content', $validated['tujuan_kerja_card_content']);

        $this->toast('Pengaturan Tujuan Kerja berhasil disimpan.', 'success');
    }

    public function uploadLogo(): void
    {
        $this->validate([
            'logo' => ['required', 'image', 'max:2048'],
        ]);

        $settings = app(VillageSettings::class);
        $path = $this->logo->store('logos', 'public');

        // delete old if exists
        if ($old = $settings->logo()) {
            Storage::disk('public')->delete($old);
        }

        $settings->set('logo', $path);
        $this->current_logo = Storage::disk('public')->url($path);
        $this->logo = null;

        $this->toast('Logo desa berhasil diperbarui. Perubahan akan terlihat di seluruh situs.', 'success');
    }

    public function uploadFavicon(): void
    {
        $this->validate([
            'favicon' => ['required', 'image', 'max:512'],
        ]);

        $settings = app(VillageSettings::class);
        $path = $this->favicon->store('favicons', 'public');

        if ($old = $settings->favicon()) {
            Storage::disk('public')->delete($old);
        }

        $settings->set('favicon', $path);
        $this->current_favicon = Storage::disk('public')->url($path);
        $this->favicon = null;

        $this->toast('Favicon berhasil diperbarui.', 'success');
    }

    public function removeLogo(): void
    {
        $settings = app(VillageSettings::class);
        if ($path = $settings->logo()) {
            Storage::disk('public')->delete($path);
        }
        $settings->set('logo', null);
        $this->current_logo = '';
        $this->toast('Logo dihapus.', 'success');
    }

    public function removeFavicon(): void
    {
        $settings = app(VillageSettings::class);
        if ($path = $settings->favicon()) {
            Storage::disk('public')->delete($path);
        }
        $settings->set('favicon', null);
        $this->current_favicon = '';
        $this->toast('Favicon dihapus.', 'success');
    }

    public function uploadVillagePhoto(): void
    {
        $this->validate([
            'village_photo' => ['required', 'image', 'max:5120'],
        ]);

        $settings = app(VillageSettings::class);
        $path = $this->village_photo->store('village-photos', 'public');

        if ($old = $settings->villagePhoto()) {
            Storage::disk('public')->delete($old);
        }

        $settings->set('village_photo', $path);
        $this->current_village_photo = Storage::disk('public')->url($path);
        $this->village_photo = null;

        $this->toast('Foto desa berhasil diperbarui.', 'success');
    }

    public function removeVillagePhoto(): void
    {
        $settings = app(VillageSettings::class);
        if ($path = $settings->villagePhoto()) {
            Storage::disk('public')->delete($path);
        }
        $settings->set('village_photo', null);
        $this->current_village_photo = '';
        $this->toast('Foto desa dihapus.', 'success');
    }

    protected function toast(string $message, string $type = 'success'): void
    {
        $this->dispatch('toast', message: $message, type: $type);
    }
}; ?>

<div class="space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-emerald-950">Pengaturan Umum</h1>
            <p class="text-sm text-zinc-500">Kelola identitas desa, logo, dan informasi global. Nama desa akan berubah di seluruh situs publik.</p>
        </div>
    </div>

    {{-- General Info --}}
    <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-sm">
        <div class="mb-5 flex items-center gap-3">
            <div class="flex size-9 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                <flux:icon name="cog-6-tooth" class="size-5" />
            </div>
            <div>
                <h2 class="text-lg font-semibold text-emerald-900">Informasi Dasar Desa</h2>
                <p class="text-xs text-emerald-600">Perubahan langsung terlihat di navbar, footer, dan seluruh halaman publik.</p>
            </div>
        </div>

        <form wire:submit="saveGeneral" class="space-y-5">
            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-zinc-700">Nama Desa <span class="text-red-500">*</span></label>
                    <flux:input wire:model="village_name" type="text" class="w-full" placeholder="Desa Cibuntu" />
                    <p class="mt-1 text-xs text-emerald-600">Ini adalah nama yang ditampilkan di seluruh website publik.</p>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-zinc-700">Tagline / Slogan</label>
                    <flux:input wire:model="tagline" type="text" class="w-full" placeholder="Desa Mandiri, Sejahtera, dan Berbudaya" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-zinc-700">Kecamatan</label>
                    <flux:input wire:model="kecamatan" type="text" class="w-full" placeholder="Ciampea" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-zinc-700">Kabupaten</label>
                    <flux:input wire:model="kabupaten" type="text" class="w-full" placeholder="Bogor" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-zinc-700">Provinsi</label>
                    <flux:input wire:model="provinsi" type="text" class="w-full" placeholder="Jawa Barat" />
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-zinc-700">Alamat Lengkap</label>
                <flux:textarea wire:model="address" rows="2" class="w-full" placeholder="Jl. Raya Desa No. 1, ..." />
            </div>

            <div class="grid gap-5 md:grid-cols-3">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-zinc-700">Telepon</label>
                    <flux:input wire:model="phone" type="text" class="w-full" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-zinc-700">Email</label>
                    <flux:input wire:model="email" type="email" class="w-full" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-zinc-700">Jam Pelayanan</label>
                    <flux:input wire:model="office_hours" type="text" class="w-full" placeholder="Senin – Jumat: 08.00 – 15.00 WIB" />
                </div>
            </div>

            <div class="pt-2">
                <flux:button type="submit" variant="primary" icon="check" class="bg-emerald-600 hover:bg-emerald-700">
                    Simpan Informasi Dasar
                </flux:button>
            </div>
        </form>
    </div>

    {{-- Logo & Favicon --}}
    <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-sm">
        <div class="mb-5 flex items-center gap-3">
            <div class="flex size-9 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                <flux:icon name="photo" class="size-5" />
            </div>
            <div>
                <h2 class="text-lg font-semibold text-emerald-900">Logo, Favicon &amp; Foto Desa</h2>
                <p class="text-xs text-emerald-600">Format: PNG/JPG. Logo &amp; Foto max 5MB, Favicon max 512KB. Foto desa akan ditampilkan di halaman Profil.</p>
            </div>
        </div>

        <div class="grid gap-8 md:grid-cols-2">
            <!-- Logo -->
            <div>
                <p class="mb-2 text-sm font-semibold text-emerald-800">Logo Desa</p>
                @if ($current_logo)
                    <div class="mb-3 flex items-center gap-4">
                        <img src="{{ $current_logo }}" alt="Logo saat ini" class="h-20 w-20 rounded-2xl border border-emerald-200 object-cover shadow-sm">
                        <div>
                            <flux:button wire:click="removeLogo" variant="danger" size="sm" icon="trash">Hapus Logo</flux:button>
                        </div>
                    </div>
                @else
                    <div class="mb-3 flex h-20 w-20 items-center justify-center rounded-2xl border border-dashed border-emerald-300 bg-emerald-50 text-xs text-emerald-500">Belum ada logo</div>
                @endif

                <div class="flex items-center gap-2">
                    <input type="file" wire:model="logo" accept="image/*" class="block w-full text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-2 file:text-sm file:font-medium file:text-emerald-700">
                    <flux:button wire:click="uploadLogo" wire:loading.attr="disabled" variant="primary" size="sm">Upload</flux:button>
                </div>
                @error('logo') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- Favicon -->
            <div>
                <p class="mb-2 text-sm font-semibold text-emerald-800">Favicon</p>
                @if ($current_favicon)
                    <div class="mb-3 flex items-center gap-4">
                        <img src="{{ $current_favicon }}" alt="Favicon" class="h-12 w-12 rounded-xl border border-emerald-200 object-cover">
                        <div>
                            <flux:button wire:click="removeFavicon" variant="danger" size="sm" icon="trash">Hapus</flux:button>
                        </div>
                    </div>
                @else
                    <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-xl border border-dashed border-emerald-300 bg-emerald-50 text-xs text-emerald-500">Belum ada</div>
                @endif

                <div class="flex items-center gap-2">
                    <input type="file" wire:model="favicon" accept="image/*" class="block w-full text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-2 file:text-sm file:font-medium file:text-emerald-700">
                    <flux:button wire:click="uploadFavicon" wire:loading.attr="disabled" variant="primary" size="sm">Upload</flux:button>
                </div>
                @error('favicon') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <!-- Foto Desa -->
        <div class="mt-8 pt-6 border-t border-emerald-100">
            <p class="mb-2 text-sm font-semibold text-emerald-800">Foto Desa</p>
            @if ($current_village_photo)
                <div class="mb-3">
                    <img src="{{ $current_village_photo }}" alt="Foto Desa saat ini" class="w-full max-w-md aspect-video object-cover rounded-2xl border border-emerald-200 shadow-sm">
                    <div class="mt-2">
                        <flux:button wire:click="removeVillagePhoto" variant="danger" size="sm" icon="trash">Hapus Foto Desa</flux:button>
                    </div>
                </div>
            @else
                <div class="mb-3 flex h-32 w-full max-w-md items-center justify-center rounded-2xl border border-dashed border-emerald-300 bg-emerald-50 text-xs text-emerald-500">
                    Belum ada foto desa
                </div>
            @endif

            <div class="flex items-center gap-2 max-w-md">
                <input type="file" wire:model="village_photo" accept="image/*" class="block w-full text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-2 file:text-sm file:font-medium file:text-emerald-700">
                <flux:button wire:click="uploadVillagePhoto" wire:loading.attr="disabled" variant="primary" size="sm">Upload</flux:button>
            </div>
            @error('village_photo') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            <p class="mt-1 text-xs text-emerald-600">Foto ini akan ditampilkan secara menarik di tab Informasi Umum pada halaman Profil Desa.</p>
        </div>
    </div>

    {{-- Profil & Visi Misi --}}
    <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-lg font-semibold text-emerald-900">Profil, Visi &amp; Misi</h2>

        <form wire:submit="saveProfile" class="space-y-5">
            <div>
                <label class="mb-1.5 block text-sm font-medium text-zinc-700">Konten Profil Desa (HTML)</label>
                <flux:textarea wire:model="profile_content" rows="6" class="w-full font-mono text-sm" />
            </div>

            <div class="grid gap-5 lg:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-zinc-700">Visi</label>
                    <flux:textarea wire:model="vision" rows="3" class="w-full" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-zinc-700">Misi (satu baris per poin)</label>
                    <flux:textarea wire:model="mission" rows="3" class="w-full" />
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-zinc-700">Sejarah Desa (HTML)</label>
                <flux:textarea wire:model="sejarah" rows="6" class="w-full font-mono text-sm" />
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-zinc-700">Geografis Desa (HTML)</label>
                <flux:textarea wire:model="geografis" rows="6" class="w-full font-mono text-sm" />
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-zinc-700">Embed Peta (Google Maps iframe)</label>
                <flux:textarea wire:model="map_embed" rows="3" class="w-full font-mono text-xs" placeholder="<iframe ...>" />
            </div>

            {{-- Detail Wilayah & Batas --}}
            <div class="pt-4 border-t border-emerald-100">
                <div class="mb-3">
                    <h4 class="text-sm font-semibold text-emerald-800">Detail Wilayah &amp; Perbatasan</h4>
                    <p class="text-xs text-zinc-500">Data ini akan ditampilkan di tab Geografis Desa dengan layout dua tab.</p>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-zinc-700">Luas Wilayah</label>
                        <flux:input wire:model="luas_wilayah" placeholder="Contoh: 312,4 Ha" class="w-full" />
                    </div>
                    <div></div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-zinc-700">Batas Utara</label>
                        <flux:input wire:model="batas_utara" placeholder="Contoh: Desa X / Sungai Y" class="w-full" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-zinc-700">Batas Selatan</label>
                        <flux:input wire:model="batas_selatan" placeholder="Contoh: Desa Z" class="w-full" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-zinc-700">Batas Barat</label>
                        <flux:input wire:model="batas_barat" placeholder="Contoh: Kecamatan A" class="w-full" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-zinc-700">Batas Timur</label>
                        <flux:input wire:model="batas_timur" placeholder="Contoh: Desa B" class="w-full" />
                    </div>
                </div>
            </div>

            <div>
                <flux:button type="submit" variant="primary" icon="check" class="bg-emerald-600 hover:bg-emerald-700">
                    Simpan Profil Desa
                </flux:button>
            </div>
        </form>
    </div>

    {{-- Tujuan Kerja Section --}}
    <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-sm">
        <div class="mb-5 flex items-center gap-3">
            <div class="flex size-9 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                <flux:icon name="flag" class="size-5" />
            </div>
            <div>
                <h2 class="text-lg font-semibold text-emerald-900">Tujuan Kerja (Beranda)</h2>
                <p class="text-xs text-emerald-600">Isi konten ringkasan dan kartu tambahan yang tampil di tab Tujuan Kerja pada halaman utama.</p>
            </div>
        </div>

        <form wire:submit="saveTujuanKerja" class="space-y-5">
            <div>
                <label class="mb-1.5 block text-sm font-medium text-zinc-700">Ringkasan Tujuan Kerja</label>
                <flux:textarea wire:model="tujuan_kerja_ringkasan" rows="4" class="w-full" placeholder="Tujuan kerja desa difokuskan pada..." />
                <p class="mt-1 text-xs text-zinc-500">Teks ini muncul di kartu ringkasan paling atas pada tab Tujuan Kerja.</p>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-zinc-700">Judul Kartu Bawah</label>
                    <flux:input wire:model="tujuan_kerja_card_title" type="text" class="w-full" placeholder="Komitmen Kami" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-zinc-700">Isi Kartu Bawah</label>
                    <flux:textarea wire:model="tujuan_kerja_card_content" rows="2" class="w-full" placeholder="Seluruh tujuan..." />
                </div>
            </div>

            <div>
                <flux:button type="submit" variant="primary" icon="check" class="bg-emerald-600 hover:bg-emerald-700">
                    Simpan Tujuan Kerja
                </flux:button>
            </div>
        </form>
    </div>
</div>
