<?php

use App\Enums\LetterApplicationStatus;
use App\Models\LetterApplication;
use App\Models\LetterTemplate;
use App\Models\LetterType;
use App\Services\LetterPdfService;
use App\Services\LetterTemplateImporter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new
#[Layout('layouts.admin')]
#[Title('Permohonan Surat')]
class extends Component {
    use WithFileUploads;

    public string $filterStatus = '';
    public string $search = '';

    // Application detail / action
    public ?int $selectedApplicationId = null;
    public bool $showDetailModal = false;
    public string $adminNotes = '';
    public string $rejectionReason = '';

    // PDF generate
    public bool $showGenerateModal = false;
    public ?int $generateForId = null;

    // Template editor
    public bool $showTemplateModal = false;
    public ?int $templateTypeId = null;
    public string $templateContent = '';

    // Import DOCX
    public $importDocxFile;
    public ?int $importForTypeId = null;
    public bool $showImportModal = false;

    // CRUD LetterType simple
    public bool $showTypeModal = false;
    public ?int $editingTypeId = null;
    public string $typeName = '';
    public string $typeDescription = '';
    public string $typePersyaratan = '';
    public string $typeProsedur = '';
    public bool $typeIsActive = true;

    public string $confirmDeleteId = '';
    public bool $showDeleteModal = false;
    public string $deleteType = 'application';

    public string $activeTab = 'permohonan';

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string'],
        ];
    }

    #[Computed]
    public function applications()
    {
        $q = LetterApplication::query()->with(['letterType', 'processedByUser'])->latest();

        if ($this->filterStatus) {
            $q->where('status', $this->filterStatus);
        }
        if ($this->search) {
            $q->where(function ($qq) {
                $qq->where('applicant_name', 'like', "%{$this->search}%")
                   ->orWhere('tracking_number', 'like', "%{$this->search}%");
            });
        }

        return $q->get();
    }

    #[Computed]
    public function letterTypes()
    {
        return LetterType::query()->orderBy('name')->get();
    }

    #[Computed]
    public function templates()
    {
        return LetterTemplate::query()->with('letterType')->get();
    }

    public function selectApplication(int $id): void
    {
        $app = LetterApplication::with('letterType')->findOrFail($id);
        $this->selectedApplicationId = $id;
        $this->adminNotes = $app->admin_notes ?? '';
        $this->rejectionReason = $app->rejection_reason ?? '';
        $this->showDetailModal = true;
    }

    public function updateStatus(string $status): void
    {
        $app = LetterApplication::findOrFail($this->selectedApplicationId);
        $app->status = LetterApplicationStatus::from($status);
        $app->processed_by = Auth::id();
        $app->processed_at = now();

        if ($status === 'rejected' && $this->rejectionReason) {
            $app->rejection_reason = $this->rejectionReason;
        }

        $app->admin_notes = $this->adminNotes;
        $app->save();

        $this->toast('Status permohonan diperbarui menjadi ' . $app->status->label());
        $this->showDetailModal = false;
    }

    public function openGenerate(int $id): void
    {
        $this->generateForId = $id;
        $this->showGenerateModal = true;
    }

    public function generatePdf(): void
    {
        $app = LetterApplication::with('letterType')->findOrFail($this->generateForId);
        $template = LetterTemplate::where('letter_type_id', $app->letter_type_id)->first();

        if (! $template) {
            $this->toast('Template surat untuk jenis ini belum dibuat. Silakan buat template terlebih dahulu.', 'error');
            $this->showGenerateModal = false;
            return;
        }

        $service = app(LetterPdfService::class);
        $path = $service->generate($app, $template);

        $app->pdf_path = $path;
        $app->status = LetterApplicationStatus::Completed;
        $app->processed_by = Auth::id();
        $app->processed_at = now();
        $app->save();

        $this->toast('Surat PDF berhasil dibuat dan ditandai selesai.');
        $this->showGenerateModal = false;
        $this->generateForId = null;
    }

    public function openTemplateEditor(?int $typeId = null): void
    {
        $this->templateTypeId = $typeId;
        $template = $typeId ? LetterTemplate::where('letter_type_id', $typeId)->first() : null;
        $this->templateContent = $template?->content ?? $this->getDefaultTemplate();
        $this->showTemplateModal = true;
    }

    public function saveTemplate(): void
    {
        $this->validate([
            'templateTypeId' => ['required', 'exists:letter_types,id'],
            'templateContent' => ['required', 'string', 'min:20'],
        ]);

        LetterTemplate::updateOrCreate(
            ['letter_type_id' => $this->templateTypeId],
            [
                'content' => $this->templateContent,
                'updated_by' => Auth::id(),
            ]
        );

        $this->toast('Template surat berhasil disimpan.');
        $this->showTemplateModal = false;
    }

    public function openImport(int $typeId): void
    {
        $this->importForTypeId = $typeId;
        $this->importDocxFile = null;
        $this->showImportModal = true;
    }

    public function importDocxTemplate(): void
    {
        $this->validate([
            'importDocxFile' => ['required', 'file', 'mimes:docx', 'max:5120'],
            'importForTypeId' => ['required', 'exists:letter_types,id'],
        ]);

        try {
            $importer = app(LetterTemplateImporter::class);
            $html = $importer->importFromDocx($this->importDocxFile);

            LetterTemplate::updateOrCreate(
                ['letter_type_id' => $this->importForTypeId],
                ['content' => $html, 'updated_by' => Auth::id()]
            );

            $this->toast('Template berhasil diimpor dari DOCX.');
            $this->showImportModal = false;
        } catch (\Throwable $e) {
            $this->toast('Gagal mengimpor: ' . $e->getMessage(), 'error');
        }
    }

    // Letter Type CRUD
    public function openTypeCreate(): void
    {
        $this->resetTypeForm();
        $this->showTypeModal = true;
    }

    public function openTypeEdit(int $id): void
    {
        $t = LetterType::findOrFail($id);
        $this->editingTypeId = $id;
        $this->typeName = $t->name;
        $this->typeDescription = $t->description ?? '';
        $this->typePersyaratan = $t->persyaratan ?? '';
        $this->typeProsedur = $t->prosedur ?? '';
        $this->typeIsActive = $t->is_active ?? true;
        $this->showTypeModal = true;
    }

    public function saveType(): void
    {
        $data = $this->validate([
            'typeName' => 'required|string|max:255',
            'typeDescription' => 'nullable|string',
            'typePersyaratan' => 'nullable|string',
            'typeProsedur' => 'nullable|string',
        ]);

        if ($this->editingTypeId) {
            LetterType::find($this->editingTypeId)->update([
                'name' => $data['typeName'],
                'description' => $data['typeDescription'],
                'persyaratan' => $data['typePersyaratan'],
                'prosedur' => $data['typeProsedur'],
                'is_active' => $this->typeIsActive,
            ]);
        } else {
            LetterType::create([
                'name' => $data['typeName'],
                'slug' => \Illuminate\Support\Str::slug($data['typeName']),
                'description' => $data['typeDescription'],
                'persyaratan' => $data['typePersyaratan'],
                'prosedur' => $data['typeProsedur'],
                'is_active' => $this->typeIsActive,
            ]);
        }

        $this->toast('Jenis surat disimpan.');
        $this->showTypeModal = false;
        $this->resetTypeForm();
    }

    public function confirmDeleteApplication(int $id): void
    {
        $this->confirmDeleteId = $id;
        $this->deleteType = 'application';
        $this->showDeleteModal = true;
    }

    public function confirmDeleteType(int $id): void
    {
        $this->confirmDeleteId = $id;
        $this->deleteType = 'type';
        $this->showDeleteModal = true;
    }

    public function deleteConfirmed(): void
    {
        if ($this->deleteType === 'application') {
            $app = LetterApplication::find($this->confirmDeleteId);
            if ($app && $app->pdf_path) Storage::disk('public')->delete($app->pdf_path);
            $app?->delete();
            $this->toast('Permohonan dihapus.');
        } else {
            LetterType::find($this->confirmDeleteId)?->delete();
            $this->toast('Jenis surat dihapus.');
        }
        $this->showDeleteModal = false;
        $this->confirmDeleteId = '';
    }

    private function resetTypeForm(): void
    {
        $this->editingTypeId = null;
        $this->typeName = '';
        $this->typeDescription = '';
        $this->typePersyaratan = '';
        $this->typeProsedur = '';
        $this->typeIsActive = true;
    }

    private function getDefaultTemplate(): string
    {
        return '<h2 style="text-align:center">PEMERINTAH DESA {{desa}}</h2>
<p style="text-align:center">Kecamatan Ciampea, Kabupaten Bogor</p>
<hr>
<p>Nomor : {{nomor}}</p>
<p>Kepada Yth,<br>{{nama}}<br>di Tempat</p>
<p>Dengan ini menerangkan bahwa:</p>
<p>Nama : {{nama}}<br>NIK : {{nik}}</p>
<p>Benar bahwa yang bersangkutan adalah warga Desa Cibuntu.</p>
<p>Surat ini dibuat untuk keperluan: {{keperluan}}.</p>
<p>Demikian surat keterangan ini dibuat dengan sebenarnya.</p>
<p style="text-align:right">Cibuntu, {{tanggal}}<br>Kepala Desa<br><br><br><br><strong>____________________</strong></p>';
    }

    protected function toast(string $message, string $type = 'success'): void
    {
        $this->dispatch('toast', message: $message, type: $type);
    }
}; ?>

<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-emerald-950">Manajemen Permohonan Surat</h1>
        <p class="text-sm text-zinc-500">Kelola pengajuan, workflow status, generate PDF, dan template surat.</p>
    </div>

    {{-- Tabs --}}
    <div class="border-b border-emerald-200">
        <nav class="flex -mb-px space-x-6" aria-label="Tabs">
            <button
                type="button"
                wire:click="$set('activeTab', 'permohonan')"
                class="px-1 py-3 text-sm font-medium border-b-2 transition-colors focus:outline-none {{ $activeTab === 'permohonan' ? 'border-emerald-600 text-emerald-700' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                Permohonan Surat
            </button>
            <button
                type="button"
                wire:click="$set('activeTab', 'templates')"
                class="px-1 py-3 text-sm font-medium border-b-2 transition-colors focus:outline-none {{ $activeTab === 'templates' ? 'border-emerald-600 text-emerald-700' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                Jenis Surat &amp; Template
            </button>
        </nav>
    </div>

    @if ($activeTab === 'permohonan')
        {{-- Filters --}}
        <div class="flex flex-wrap items-center gap-3">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama atau nomor tracking..." class="rounded-xl border border-emerald-200 px-4 py-2 text-sm w-72">
            <select wire:model.live="filterStatus" class="rounded-xl border border-emerald-200 bg-white px-3 py-2 text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                <option value="">Semua Status</option>
                @foreach (LetterApplicationStatus::cases() as $s)
                    <option value="{{ $s->value }}">{{ $s->label() }}</option>
                @endforeach
            </select>
        </div>

        {{-- Applications Table --}}
        <div class="rounded-2xl border border-emerald-100 bg-white overflow-hidden">
            <table class="min-w-full text-sm">
                <thead class="bg-emerald-50 text-emerald-700">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Tracking</th>
                        <th class="px-4 py-3 text-left font-semibold">Pemohon</th>
                        <th class="px-4 py-3 text-left font-semibold">Jenis</th>
                        <th class="px-4 py-3 text-left font-semibold">Status</th>
                        <th class="px-4 py-3 text-left font-semibold">Tanggal</th>
                        <th class="w-px px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($this->applications as $app)
                        <tr class="hover:bg-emerald-50/50">
                            <td class="px-4 py-3 font-mono text-xs font-semibold text-emerald-800">{{ $app->tracking_number }}</td>
                            <td class="px-4 py-3">{{ $app->applicant_name }}</td>
                            <td class="px-4 py-3">{{ $app->letterType?->name }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ match($app->status->value) { 'pending' => 'bg-amber-100 text-amber-700', 'processing' => 'bg-blue-100 text-blue-700', 'approved' => 'bg-emerald-100 text-emerald-700', 'rejected' => 'bg-red-100 text-red-700', default => 'bg-gray-100' } }}">
                                    {{ $app->status->label() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs text-zinc-500">{{ $app->created_at->diffForHumans() }}</td>
                            <td class="px-4 py-2.5 text-right">
                                <div class="flex justify-end gap-1">
                                    <flux:button size="sm" wire:click="selectApplication({{ $app->id }})" variant="ghost">Detail</flux:button>
                                    @if ($app->status->value !== 'completed')
                                        <flux:button size="sm" wire:click="openGenerate({{ $app->id }})" variant="primary" class="bg-emerald-600">Generate PDF</flux:button>
                                    @endif
                                    @if ($app->pdf_path)
                                        <a href="{{ Storage::disk('public')->url($app->pdf_path) }}" target="_blank" class="inline-flex items-center rounded-lg border px-2 text-xs text-emerald-700 hover:bg-emerald-50">PDF</a>
                                    @endif
                                    <flux:button size="sm" wire:click="confirmDeleteApplication({{ $app->id }})" variant="ghost" class="text-red-600">Hapus</flux:button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-8 text-center text-sm text-zinc-500">Tidak ada permohonan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif

    @if ($activeTab === 'templates')
        <div class="flex gap-2 mb-4">
            <flux:button wire:click="openTypeCreate" variant="ghost" size="sm">+ Jenis Surat</flux:button>
            <flux:button wire:click="openTemplateEditor" variant="ghost" size="sm">Edit Template Umum</flux:button>
        </div>

        {{-- Templates & Types --}}
        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-2xl border bg-white p-5">
                <div class="flex justify-between mb-3">
                    <div class="font-semibold text-emerald-800">Jenis Surat &amp; Template</div>
                </div>
                <div class="space-y-2 text-sm">
                    @foreach ($this->letterTypes as $type)
                        <div class="flex items-center justify-between rounded-xl border px-3 py-2">
                            <div>
                                <div class="font-medium">{{ $type->name }}</div>
                                <div class="text-xs text-zinc-500">{{ $type->description }}</div>
                            </div>
                            <div class="flex gap-1.5">
                                <flux:button size="sm" wire:click="openTemplateEditor({{ $type->id }})" variant="ghost">Template</flux:button>
                                <flux:button size="sm" wire:click="openImport({{ $type->id }})" variant="ghost">Import DOCX</flux:button>
                                <flux:button size="sm" wire:click="openTypeEdit({{ $type->id }})" variant="ghost">Edit</flux:button>
                                <flux:button size="sm" wire:click="confirmDeleteType({{ $type->id }})" variant="ghost" class="text-red-600">×</flux:button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-2xl border bg-white p-5">
                <div class="font-semibold text-emerald-800 mb-2">Template yang Sudah Ada</div>
                @forelse ($this->templates as $tpl)
                    <div class="mb-2 rounded-lg border px-3 py-2 text-sm flex justify-between">
                        <div>{{ $tpl->letterType?->name }}</div>
                        <flux:button size="xs" wire:click="openTemplateEditor({{ $tpl->letter_type_id }})">Edit</flux:button>
                    </div>
                @empty
                    <p class="text-xs text-zinc-500">Belum ada template. Buat melalui tombol di atas.</p>
                @endforelse
            </div>
        </div>
    @endif

    {{-- Detail Modal --}}
    <flux:modal wire:model="showDetailModal" class="max-w-xl">
        @php $app = $selectedApplicationId ? LetterApplication::with('letterType')->find($selectedApplicationId) : null; @endphp
        @if ($app)
        <div class="p-6 space-y-4">
            <h3 class="font-semibold text-lg">Detail Permohonan — {{ $app->tracking_number }}</h3>
            <div class="text-sm grid grid-cols-2 gap-x-4 gap-y-2">
                <div><span class="text-zinc-500">Pemohon:</span> <strong>{{ $app->applicant_name }}</strong></div>
                <div><span class="text-zinc-500">NIK:</span> {{ $app->applicant_nik }}</div>
                <div><span class="text-zinc-500">Jenis:</span> {{ $app->letterType?->name }}</div>
                <div><span class="text-zinc-500">Status:</span> <span class="font-semibold">{{ $app->status->label() }}</span></div>
            </div>

            <div>
                <label class="text-xs font-medium">Catatan Admin</label>
                <flux:textarea wire:model="adminNotes" rows="2" class="w-full" />
            </div>

            @if ($app->status->value === 'rejected')
                <div>
                    <label class="text-xs font-medium text-red-600">Alasan Penolakan</label>
                    <flux:textarea wire:model="rejectionReason" rows="2" class="w-full border-red-300" />
                </div>
            @endif

            <div class="flex flex-wrap gap-2 pt-3 border-t">
                <flux:button wire:click="updateStatus('processing')" size="sm" variant="ghost">Diproses</flux:button>
                <flux:button wire:click="updateStatus('approved')" size="sm" variant="ghost">Disetujui</flux:button>
                <flux:button wire:click="updateStatus('rejected')" size="sm" variant="ghost" class="text-red-600">Tolak</flux:button>
                <flux:button wire:click="updateStatus('completed')" size="sm" variant="primary" class="bg-emerald-600">Selesai</flux:button>
                <flux:button wire:click="$set('showDetailModal', false)" variant="ghost" size="sm" class="ml-auto">Tutup</flux:button>
            </div>
        </div>
        @endif
    </flux:modal>

    {{-- Generate PDF Modal --}}
    <flux:modal wire:model="showGenerateModal" class="max-w-sm">
        <div class="p-6 text-center">
            <h3 class="font-semibold">Generate Surat PDF?</h3>
            <p class="mt-1 text-sm text-zinc-600">Akan menggunakan template yang tersimpan dan menandai sebagai selesai.</p>
            <div class="mt-4 flex justify-center gap-3">
                <flux:button wire:click="$set('showGenerateModal', false)" variant="ghost">Batal</flux:button>
                <flux:button wire:click="generatePdf" variant="primary" class="bg-emerald-600">Ya, Generate PDF</flux:button>
            </div>
        </div>
    </flux:modal>

    {{-- Template Editor --}}
    <flux:modal wire:model="showTemplateModal" class="max-w-3xl">
        <div class="p-6">
            <h3 class="font-semibold mb-3">Editor Template Surat</h3>
            <p class="text-xs mb-3 text-zinc-500">Gunakan placeholder: <code>@{{nama}}</code>, <code>@{{nik}}</code>, <code>@{{keperluan}}</code>, <code>@{{tanggal}}</code>, <code>@{{desa}}</code>, <code>@{{nomor}}</code></p>

            <x-admin.select wire:model="templateTypeId" label="Jenis Surat" class="mb-3">
                <option value="">-- Pilih Jenis Surat --</option>
                @foreach ($this->letterTypes as $t)
                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                @endforeach
            </x-admin.select>

            <flux:textarea wire:model="templateContent" rows="14" class="w-full font-mono text-xs" />

            <div class="mt-4 flex gap-2 justify-end">
                <flux:button wire:click="$set('showTemplateModal', false)" variant="ghost">Batal</flux:button>
                <flux:button wire:click="saveTemplate" variant="primary" class="bg-emerald-600">Simpan Template</flux:button>
            </div>
        </div>
    </flux:modal>

    {{-- Import DOCX Modal --}}
    <flux:modal wire:model="showImportModal" class="max-w-md">
        <div class="p-6">
            <h3 class="font-semibold">Import Template dari DOCX</h3>
            <input type="file" wire:model="importDocxFile" accept=".docx" class="mt-3 block w-full text-sm">
            @error('importDocxFile') <div class="text-xs text-red-600 mt-1">{{ $message }}</div> @enderror

            <div class="mt-5 flex justify-end gap-2">
                <flux:button wire:click="$set('showImportModal', false)" variant="ghost">Batal</flux:button>
                <flux:button wire:click="importDocxTemplate" variant="primary">Import &amp; Simpan</flux:button>
            </div>
        </div>
    </flux:modal>

    {{-- Type Modal & Delete Modal --}}
    <flux:modal wire:model="showTypeModal" class="max-w-md">
        <div class="p-6">
            <h3 class="font-semibold">{{ $editingTypeId ? 'Edit' : 'Tambah' }} Jenis Surat</h3>
            <div class="space-y-4 mt-4">
                <div>
                    <label class="text-xs">Nama Jenis Surat</label>
                    <flux:input wire:model="typeName" class="w-full" />
                </div>
                <div>
                    <label class="text-xs">Deskripsi</label>
                    <flux:textarea wire:model="typeDescription" class="w-full" />
                </div>
                <div>
                    <label class="text-xs">Persyaratan (HTML atau list)</label>
                    <flux:textarea wire:model="typePersyaratan" rows="4" class="w-full font-mono text-xs" />
                </div>
                <div>
                    <label class="text-xs">Prosedur (HTML atau list)</label>
                    <flux:textarea wire:model="typeProsedur" rows="4" class="w-full font-mono text-xs" />
                </div>
                <div>
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" wire:model="typeIsActive" class="rounded text-emerald-600"> Aktif (tampil di halaman public)
                    </label>
                </div>
            </div>
            <div class="flex justify-end gap-2 mt-5">
                <flux:button wire:click="$set('showTypeModal', false)" variant="ghost">Batal</flux:button>
                <flux:button wire:click="saveType" variant="primary" class="bg-emerald-600">Simpan</flux:button>
            </div>
        </div>
    </flux:modal>

    <flux:modal wire:model="showDeleteModal" class="max-w-sm">
        <div class="p-6 text-center">
            <p class="font-semibold">Konfirmasi Hapus</p>
            <p class="text-sm text-zinc-600 mt-1">Tindakan tidak dapat dikembalikan.</p>
            <div class="mt-4 flex justify-center gap-3">
                <flux:button wire:click="$set('showDeleteModal', false)" variant="ghost">Batal</flux:button>
                <flux:button wire:click="deleteConfirmed" variant="danger">Hapus</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
