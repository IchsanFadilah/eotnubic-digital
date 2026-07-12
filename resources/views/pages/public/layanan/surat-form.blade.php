<?php

use App\Enums\LetterApplicationStatus;
use App\Models\LetterApplication;
use App\Models\LetterType;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new
    #[Layout('layouts.public')]
    #[Title('Ajukan Permohonan Surat')]
    class extends Component {
        public string $activeTab = 'form';

        public ?int $letter_type_id = null;

        public string $applicant_name = '';

        public string $applicant_nik = '';

        public string $applicant_phone = '';

        public string $applicant_address = '';

        public string $purpose = '';

        public string $tracking_number = '';

        public ?LetterApplication $trackedApplication = null;

        public ?string $submittedTrackingNumber = null;

        #[Computed]
        public function letterTypes()
        {
            return LetterType::query()->active()->orderBy('name')->get();
        }

        #[Computed]
        public function selectedType(): ?LetterType
        {
            if (!$this->letter_type_id) {
                return null;
            }

            return $this->letterTypes->firstWhere('id', $this->letter_type_id);
        }

        public function mount(): void
        {
            if ($jenis = request()->query('jenis')) {
                $type = LetterType::query()
                    ->active()
                    ->where('slug', $jenis)
                    ->first();

                if ($type) {
                    $this->letter_type_id = $type->id;
                    $this->activeTab = 'form';
                }
            }

            if ($tab = request()->query('tab')) {
                if (in_array($tab, ['form', 'track'])) {
                    $this->activeTab = $tab;
                }
            }
        }

        public function submitApplication(): void
        {
            $validated = $this->validate([
                'letter_type_id' => ['required', 'exists:letter_types,id'],
                'applicant_name' => ['required', 'string', 'max:255'],
                'applicant_nik' => ['required', 'string', 'size:16'],
                'applicant_phone' => ['required', 'string', 'max:20'],
                'applicant_address' => ['required', 'string'],
                'purpose' => ['required', 'string'],
            ], [
                'letter_type_id.required' => 'Pilih jenis surat.',
                'applicant_nik.size' => 'NIK harus 16 digit.',
            ]);

            $application = LetterApplication::query()->create([
                ...$validated,
                'tracking_number' => LetterApplication::generateTrackingNumber(),
                'status' => LetterApplicationStatus::Pending,
            ]);

            $this->submittedTrackingNumber = $application->tracking_number;
            $this->reset(['letter_type_id', 'applicant_name', 'applicant_nik', 'applicant_phone', 'applicant_address', 'purpose']);
            $this->activeTab = 'track';
            $this->tracking_number = $application->tracking_number;
            $this->trackApplication();
        }

        public function trackApplication(): void
        {
            $this->validate([
                'tracking_number' => ['required', 'string'],
            ], [
                'tracking_number.required' => 'Masukkan nomor tracking.',
            ]);

            $this->trackedApplication = LetterApplication::query()
                ->with('letterType')
                ->where('tracking_number', strtoupper(trim($this->tracking_number)))
                ->first();
        }

        public function switchToForm(): void
        {
            $this->activeTab = 'form';
            $this->trackedApplication = null;
            $this->submittedTrackingNumber = null;
        }
    }; ?>

<div>
    <x-public.page-header
        title="Ajukan Permohonan Surat"
        subtitle="Isi formulir pengajuan atau lacak status permohonan surat Anda"
        :breadcrumbs="[['label' => 'Beranda', 'route' => 'home'], ['label' => 'Layanan Surat', 'route' => 'layanan.surat']]" />

    <x-public.section variant="gradient" max-width="max-w-4xl">
        {{-- Prominent Back Button --}}
        <div class="mb-6">
            <a href="{{ route('layanan.surat') }}"
                class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-700 hover:text-emerald-900 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Daftar Jenis Surat
            </a>
        </div>

        {{-- Tabs Navigation — Exactly matching Profil Desa style (centered eye-catching pills) --}}
        <div class="mb-8 flex justify-center">
            <div class="inline-flex items-center gap-1 rounded-2xl bg-white p-1 shadow-sm ring-1 ring-emerald-100">
                <button
                    type="button"
                    wire:click="$set('activeTab', 'form')"
                    class="inline-flex items-center gap-2 px-5 py-2 text-sm font-semibold rounded-xl transition-all {{ $activeTab === 'form' ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 text-white shadow-lg' : 'text-emerald-700 hover:bg-emerald-50 hover:text-emerald-800' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-text-icon lucide-file-text size-5">
                        <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z" />
                        <path d="M14 2v4a2 2 0 0 0 2 2h4" />
                        <path d="M10 9H8" />
                        <path d="M16 13H8" />
                        <path d="M16 17H8" />
                    </svg>
                    Form Pengajuan
                </button>
                <button
                    type="button"
                    wire:click="$set('activeTab', 'track')"
                    class="inline-flex items-center gap-2 px-5 py-2 text-sm font-semibold rounded-xl transition-all {{ $activeTab === 'track' ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 text-white shadow-lg' : 'text-emerald-700 hover:bg-emerald-50 hover:text-emerald-800' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search-icon lucide-search size-5">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                    Lacak Status
                </button>
            </div>
        </div>

        {{-- FORM TAB --}}
        @if ($activeTab === 'form')
        @if ($this->selectedType)
        <div class="mb-6 flex items-center gap-3 rounded-xl border border-emerald-100 bg-white/70 px-4 py-3">
            <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V19.5a2.25 2.25 0 002.25 2.25h.75" />
                </svg>
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[10px] font-semibold uppercase tracking-[1px] text-emerald-600">Jenis Surat Dipilih</div>
                <div class="font-semibold text-emerald-900">{{ $this->selectedType->name }}</div>
            </div>
            <a href="{{ route('layanan.surat.form') }}" wire:navigate
                class="text-xs font-medium text-emerald-600 hover:text-emerald-700 underline underline-offset-2">Ganti</a>
        </div>
        @endif

        <form wire:submit="submitApplication" class="space-y-6">
            <div class="grid grid-cols-1 gap-x-6 gap-y-5 md:grid-cols-2">
                {{-- Jenis Surat --}}
                <div class="md:col-span-2">
                    <label class="mb-1.5 block text-sm font-semibold text-emerald-800">Jenis Surat</label>
                    <x-public.advanced-select
                        wire:model="letter_type_id"
                        placeholder="Pilih jenis surat..."
                        :has-search="true"
                        search-placeholder="Cari jenis surat..."
                    >
                        <option value="">-- Pilih Jenis Surat --</option>
                        @foreach ($this->letterTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                        @endforeach
                    </x-public.advanced-select>
                    @error('letter_type_id')
                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nama --}}
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-emerald-800">Nama Lengkap</label>
                    <input type="text"
                        wire:model="applicant_name"
                        placeholder="Nama lengkap sesuai KTP"
                        class="w-full rounded-xl border border-emerald-200 bg-white px-4 py-2.5 text-sm placeholder:text-gray-400 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    @error('applicant_name')
                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- NIK --}}
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-emerald-800">NIK</label>
                    <input type="text"
                        wire:model="applicant_nik"
                        maxlength="16"
                        placeholder="16 digit NIK"
                        class="w-full rounded-xl border border-emerald-200 bg-white px-4 py-2.5 font-mono text-sm placeholder:text-gray-400 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    @error('applicant_nik')
                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Telepon --}}
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-emerald-800">No. Telepon / WA</label>
                    <input type="tel"
                        wire:model="applicant_phone"
                        placeholder="08xxxxxxxxxx"
                        class="w-full rounded-xl border border-emerald-200 bg-white px-4 py-2.5 text-sm placeholder:text-gray-400 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    @error('applicant_phone')
                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Alamat --}}
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-emerald-800">Alamat Lengkap</label>
                    <textarea wire:model="applicant_address"
                        rows="2"
                        placeholder="Alamat domisili lengkap"
                        class="w-full rounded-xl border border-emerald-200 bg-white px-4 py-2.5 text-sm placeholder:text-gray-400 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500"></textarea>
                    @error('applicant_address')
                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Keperluan --}}
                <div class="md:col-span-2">
                    <label class="mb-1.5 block text-sm font-semibold text-emerald-800">Keperluan / Keterangan</label>
                    <textarea wire:model="purpose"
                        rows="3"
                        placeholder="Jelaskan keperluan surat (contoh: untuk keperluan beasiswa, pendaftaran kerja, dll)"
                        class="w-full rounded-xl border border-emerald-200 bg-white px-4 py-2.5 text-sm placeholder:text-gray-400 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500"></textarea>
                    @error('purpose')
                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="pt-2">
                <button type="submit"
                    class="w-full rounded-2xl bg-gradient-to-r from-emerald-600 to-emerald-700 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:from-emerald-700 hover:to-emerald-800 disabled:opacity-70"
                    wire:loading.attr="disabled">
                    <span wire:loading.remove>Kirim Permohonan Surat</span>
                    <span wire:loading>Memproses Permohonan...</span>
                </button>
                <p class="mt-2 text-center text-[11px] text-emerald-600">Layanan gratis • Proses cepat • Transparan</p>
            </div>
        </form>

        {{-- TRACK TAB --}}
        @else
        <div class="mx-auto max-w-xl">
            @if ($submittedTrackingNumber)
            <div class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-4">
                <div class="mt-0.5 flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-emerald-600 text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7" />
                    </svg>
                </div>
                <div class="text-sm leading-snug">
                    <span class="font-semibold text-emerald-800">Permohonan berhasil dikirim!</span><br>
                    Nomor tracking Anda: <span class="font-mono font-bold text-emerald-900">{{ $submittedTrackingNumber }}</span>
                </div>
            </div>
            @endif

            <div class="mb-5">
                <label class="mb-1.5 block text-sm font-semibold text-emerald-800">Masukkan Nomor Tracking</label>
                <div class="flex gap-2">
                    <input type="text"
                        wire:model="tracking_number"
                        placeholder="SRT-20260708-ABCD"
                        class="flex-1 rounded-2xl border border-emerald-200 bg-white px-4 py-3 font-mono text-sm uppercase placeholder:text-gray-400 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    <button type="button"
                        wire:click="trackApplication"
                        class="shrink-0 rounded-2xl bg-emerald-600 px-7 text-sm font-semibold text-white transition hover:bg-emerald-700">
                        Lacak
                    </button>
                </div>
                @error('tracking_number')
                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            @if ($trackedApplication)
            <div class="space-y-5">
                {{-- Status + Tracking Header --}}
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-emerald-100 pb-4">
                    <div>
                        <div class="text-[10px] font-semibold uppercase tracking-widest text-emerald-600">Status Permohonan</div>
                        <div class="mt-1">
                            <span @class([ 'inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold' , 'bg-amber-100 text-amber-700'=> $trackedApplication->status === \App\Enums\LetterApplicationStatus::Pending,
                                'bg-sky-100 text-sky-700' => $trackedApplication->status === \App\Enums\LetterApplicationStatus::Processing,
                                'bg-emerald-100 text-emerald-700' => in_array($trackedApplication->status, [\App\Enums\LetterApplicationStatus::Approved, \App\Enums\LetterApplicationStatus::Completed]),
                                'bg-red-100 text-red-700' => $trackedApplication->status === \App\Enums\LetterApplicationStatus::Rejected,
                                ])>
                                {{ $trackedApplication->status->label() }}
                            </span>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-[10px] font-semibold uppercase tracking-widest text-emerald-600">Nomor Tracking</div>
                        <div class="mt-0.5 font-mono text-base font-bold text-emerald-900">{{ $trackedApplication->tracking_number }}</div>
                    </div>
                </div>

                {{-- Detail Grid (clean, no heavy cards) --}}
                <div class="grid grid-cols-1 gap-x-8 gap-y-4 text-sm sm:grid-cols-2">
                    <div>
                        <div class="text-xs font-medium text-emerald-600">Jenis Surat</div>
                        <div class="mt-0.5 font-semibold text-emerald-900">{{ $trackedApplication->letterType->name }}</div>
                    </div>
                    <div>
                        <div class="text-xs font-medium text-emerald-600">Nama Pemohon</div>
                        <div class="mt-0.5 font-medium text-gray-800">{{ $trackedApplication->applicant_name }}</div>
                    </div>
                    <div>
                        <div class="text-xs font-medium text-emerald-600">NIK</div>
                        <div class="mt-0.5 font-mono text-gray-800">{{ $trackedApplication->applicant_nik }}</div>
                    </div>
                    <div>
                        <div class="text-xs font-medium text-emerald-600">Tanggal Pengajuan</div>
                        <div class="mt-0.5 text-gray-800">{{ $trackedApplication->created_at->translatedFormat('d F Y H:i') }}</div>
                    </div>
                    @if ($trackedApplication->processed_at)
                    <div>
                        <div class="text-xs font-medium text-emerald-600">Tanggal Diproses</div>
                        <div class="mt-0.5 text-gray-800">{{ $trackedApplication->processed_at->translatedFormat('d F Y') }}</div>
                    </div>
                    @endif
                </div>

                @if ($trackedApplication->pdf_path)
                <div class="border-t border-emerald-100 pt-4">
                    <a href="{{ Storage::disk('public')->url($trackedApplication->pdf_path) }}"
                        target="_blank"
                        class="inline-flex items-center gap-2 rounded-2xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Unduh Surat PDF
                    </a>
                </div>
                @endif

                @if ($trackedApplication->status === \App\Enums\LetterApplicationStatus::Rejected && $trackedApplication->rejection_reason)
                <div class="border-l-4 border-red-400 bg-red-50 px-4 py-3 text-sm">
                    <div class="font-semibold text-red-700">Alasan Penolakan</div>
                    <div class="mt-1 text-red-600">{{ $trackedApplication->rejection_reason }}</div>
                </div>
                @endif

                <div class="pt-2">
                    <button type="button" wire:click="switchToForm"
                        class="text-sm font-medium text-emerald-700 underline underline-offset-2 hover:text-emerald-800">
                        Ajukan Surat Lain
                    </button>
                </div>
            </div>
            @elseif (filled($tracking_number))
            <div class="py-9 text-center">
                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <p class="text-sm font-medium text-gray-600">Permohonan dengan nomor tersebut tidak ditemukan.</p>
                <button type="button" wire:click="switchToForm" class="mt-4 text-sm font-semibold text-emerald-700 hover:underline">Kembali ke Form Pengajuan</button>
            </div>
            @endif
        </div>
        @endif
    </x-public.section>
</div>