@extends('layouts.admin')
@section('title', 'Manajemen Kategori')

@section('content')

@php
// Variabel warna dipertahankan agar tidak error, tapi diabaikan di tampilan wireframe
$colorPalette = [
    'bg-red-50 text-error border-red-100',
    'bg-blue-50 text-blue-600 border-blue-100',
    'bg-green-50 text-success border-green-100',
    'bg-purple-50 text-purple-600 border-purple-100',
    'bg-orange-50 text-orange-600 border-orange-100',
    'bg-teal-50 text-teal-600 border-teal-100',
    'bg-yellow-50 text-yellow-700 border-yellow-100',
    'bg-pink-50 text-pink-600 border-pink-100',
];
$dotColors = ['bg-red-400','bg-blue-400','bg-green-400','bg-purple-400','bg-orange-400','bg-teal-400','bg-yellow-400','bg-pink-400'];
@endphp

<div x-data="categoryModal()" class="space-y-6">

    {{-- ── Header (Wireframe) ── --}}
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold bg-gray-300 text-transparent rounded w-max">Manajemen Kategori</h1>
            <p class="text-sm mt-1 bg-gray-200 text-transparent rounded w-max">Kelola kategori laporan untuk sistem pelaporan</p>
        </div>
        <button type="button" @@click="openCreate()"
                class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gray-300 border-2 border-dashed border-gray-400
                       text-transparent text-sm font-semibold transition-colors shrink-0">
            <div class="w-4 h-4 bg-gray-400 rounded-sm"></div>
            Tambah Kategori
        </button>
    </div>

    {{-- ── Flash / Error (Wireframe) ── --}}
    @if (session('success'))
    <div class="flex items-center gap-3 px-4 py-3 rounded-xl bg-gray-100 border-2 border-dashed border-gray-300 text-sm text-transparent">
        <div class="w-4 h-4 shrink-0 bg-gray-300 rounded-full"></div>
        <span class="bg-gray-300 rounded">{{ session('success') }}</span>
    </div>
    @endif
    @if ($errors->has('delete'))
    <div class="flex items-center gap-3 px-4 py-3 rounded-xl bg-gray-100 border-2 border-dashed border-gray-300 text-sm text-transparent">
        <div class="w-4 h-4 shrink-0 bg-gray-300 rounded-full"></div>
        <span class="bg-gray-300 rounded">{{ $errors->first('delete') }}</span>
    </div>
    @endif
    @if ($errors->any() && !$errors->has('delete'))
    <div x-init="{{ session('modal_mode') === 'edit' ? 'openEditById('.session('modal_cat_id', 0).')' : 'openCreate()' }}"
         class="px-4 py-3 rounded-xl bg-gray-100 border-2 border-dashed border-gray-300 text-sm text-transparent">
        <span class="bg-gray-300 rounded">{{ $errors->first() }}</span>
    </div>
    @endif

    {{-- ── Stat Cards (Wireframe) ── --}}
    <div class="grid grid-cols-3 gap-4">
        @foreach ([
            ['label' => 'Total Kategori',       'val' => $stats['total']],
            ['label' => 'Total Laporan',         'val' => number_format($stats['total_reports'])],
            ['label' => 'Rata-rata per Kategori','val' => $stats['avg_reports']],
        ] as $s)
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-gray-200 flex items-center justify-center shrink-0">
                <div class="w-5 h-5 bg-gray-300 rounded"></div>
            </div>
            <div>
                <p class="text-2xl font-bold bg-gray-300 text-transparent rounded w-12 mb-1">{{ $s['val'] }}</p>
                <p class="text-xs bg-gray-200 text-transparent rounded w-24">{{ $s['label'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    {{-- ── Filter (Wireframe) ── --}}
    <form method="GET" action="{{ route('admin.categories.index') }}">
        <div class="flex gap-3">
            <div class="flex-1 relative">
                <div class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 bg-gray-300 rounded-full"></div>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama atau deskripsi kategori..."
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 text-sm
                              text-transparent placeholder-transparent focus:outline-none">
            </div>
            <select name="department" onchange="this.form.submit()"
                    class="px-3 py-2.5 rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 text-sm text-transparent outline-none">
                <option value="">Semua OPD</option>
                @foreach ($departments as $d)
                <option value="{{ $d->id }}" {{ request('department') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                @endforeach
            </select>
            <button type="submit"
                    class="px-4 py-2.5 rounded-xl bg-gray-300 border-2 border-dashed border-gray-400 text-transparent text-sm font-semibold">Cari</button>
            @if (request()->hasAny(['search','department']))
            <a href="{{ route('admin.categories.index') }}"
               class="px-4 py-2.5 rounded-xl border-2 border-dashed border-gray-300 bg-gray-200 text-transparent text-sm font-semibold">Reset</a>
            @endif
        </div>
    </form>

    {{-- ── Cards Grid (Wireframe) ── --}}
    @if ($categories->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach ($categories as $cat)
        @php
        $hasActive  = $cat->reports()->whereNotIn('status',['completed','rejected'])->count() > 0;

        $cardData = json_encode([
            'id'            => $cat->id,
            'name'          => $cat->name,
            'description'   => $cat->description ?? '',
            'icon'          => $cat->icon ?? '',
            'department_id' => $cat->department_id,
        ]);
        @endphp

        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5 flex flex-col gap-3">

            {{-- Header --}}
            <div class="flex items-start gap-3">
                <div class="w-12 h-12 rounded-xl border-2 border-dashed border-gray-300 bg-gray-100 flex items-center justify-center shrink-0">
                    <div class="w-6 h-6 bg-gray-300 rounded-sm"></div>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="text-base font-bold bg-gray-300 text-transparent rounded w-32 mb-1 truncate">{{ $cat->name }}</h3>
                    <span class="inline-flex items-center gap-1 text-xs font-semibold px-2 py-0.5 rounded-full bg-gray-200 text-transparent">
                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>Aktif
                    </span>
                </div>
            </div>

            {{-- Deskripsi --}}
            <div class="space-y-1 my-1">
                <div class="bg-gray-200 text-transparent rounded w-full h-3"></div>
                <div class="bg-gray-200 text-transparent rounded w-3/4 h-3"></div>
            </div>

            {{-- OPD Badge --}}
            <div class="flex items-center gap-1.5">
                <div class="w-3.5 h-3.5 bg-gray-300 rounded-sm shrink-0"></div>
                <span class="text-xs bg-gray-200 text-transparent rounded w-48">{{ $cat->department?->name ?? '—' }}</span>
            </div>

            {{-- Total Laporan --}}
            <div class="flex items-center justify-between mt-1">
                <div>
                    <p class="text-[10px] font-semibold bg-gray-200 text-transparent rounded w-20 mb-1">Total Laporan</p>
                    <p class="text-xl font-bold bg-gray-300 text-transparent rounded w-10">{{ number_format($cat->reports_count) }}</p>
                </div>
                <div class="w-3 h-3 rounded-full bg-gray-300"></div>
            </div>

            {{-- Actions --}}
            <div class="flex gap-2 pt-2 border-t-2 border-dashed border-gray-200">
                <button type="button" @@click="openEdit({{ $cardData }})"
                        class="flex-1 flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl
                               border-2 border-dashed border-gray-300 bg-gray-100 text-transparent text-sm font-semibold">
                    Edit
                </button>
                <button type="button" @@click="openDelete({{ $cat->id }}, '{{ addslashes($cat->name) }}', {{ $cat->reports_count }}, {{ $hasActive ? 'true' : 'false' }})"
                        class="flex-1 flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl
                               border-2 border-dashed border-gray-300 bg-gray-100 text-transparent text-sm font-semibold">
                    Hapus
                </button>
            </div>

            {{-- Warning laporan aktif --}}
            @if ($hasActive)
            <div class="flex items-start gap-2 px-3 py-2.5 rounded-xl bg-gray-100 border-2 border-dashed border-gray-300 mt-2">
                <div class="w-3.5 h-3.5 bg-gray-300 rounded-full shrink-0 mt-0.5"></div>
                <div class="space-y-1 w-full">
                    <p class="text-[10px] bg-gray-200 text-transparent rounded w-full">Kategori ini tidak dapat dihapus</p>
                    <p class="text-[10px] bg-gray-200 text-transparent rounded w-2/3">karena memiliki laporan aktif</p>
                </div>
            </div>
            @endif

        </div>
        @endforeach
    </div>
    @else
    <div class="text-center py-16 bg-white rounded-2xl border-2 border-dashed border-gray-300">
        <div class="w-12 h-12 bg-gray-200 rounded mx-auto mb-3"></div>
        <p class="text-sm font-semibold bg-gray-300 text-transparent rounded w-32 mx-auto mb-2">Belum ada kategori</p>
        <p class="text-xs bg-gray-200 text-transparent rounded w-64 mx-auto">Klik "Tambah Kategori" untuk menambahkan data baru</p>
    </div>
    @endif


    {{-- ════════════════════════════
         MODAL CREATE (Wireframe)
    ════════════════════════════ --}}
    <template x-teleport="body">
    <div x-show="openMode === 'create'" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         style="background:rgba(0,0,0,.45);"
         @@keydown.escape.window="close()">

        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 shadow-2xl w-full max-w-md" @@click.stop>
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-48">Tambah Kategori Baru</h2>
                <button type="button" @@click="close()"
                        class="w-8 h-8 rounded-lg bg-gray-200 flex items-center justify-center">
                    <div class="w-4 h-4 bg-gray-400 rounded-sm"></div>
                </button>
            </div>

            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <div class="px-6 py-5 space-y-4">
                    <div>
                        <label class="label-sm bg-gray-300 text-transparent rounded w-32 mb-2 block">Nama Kategori</label>
                        <input type="text" name="name" required class="input-field-wireframe" placeholder="Nama Kategori">
                    </div>
                    <div>
                        <label class="label-sm bg-gray-300 text-transparent rounded w-48 mb-2 block">OPD Penanggung Jawab</label>
                        <select name="department_id" required class="input-field-wireframe">
                            <option value="">-- Pilih OPD --</option>
                        </select>
                    </div>
                    <div>
                        <label class="label-sm bg-gray-300 text-transparent rounded w-20 mb-2 block">Deskripsi</label>
                        <textarea name="description" rows="3" class="input-field-wireframe resize-none" placeholder="Deskripsi"></textarea>
                    </div>
                    <div>
                        <label class="label-sm bg-gray-300 text-transparent rounded w-24 mb-2 block">URL Icon</label>
                        <input type="text" name="icon" class="input-field-wireframe" placeholder="URL Icon">
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-gray-200 flex gap-3">
                    <button type="button" @@click="close()"
                            class="px-5 py-2.5 rounded-xl border-2 border-dashed border-gray-300 bg-gray-100 text-transparent text-sm font-semibold">Batal</button>
                    <button type="submit"
                            class="flex-1 py-2.5 rounded-xl border-2 border-dashed border-gray-400 bg-gray-300 text-transparent text-sm font-semibold">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>
    </template>


    {{-- ════════════════════════════
         MODAL EDIT (Wireframe)
    ════════════════════════════ --}}
    <template x-teleport="body">
    <div x-show="openMode === 'edit'" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         style="background:rgba(0,0,0,.45);"
         @@keydown.escape.window="close()">

        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 shadow-2xl w-full max-w-md" @@click.stop>
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-40">Edit Kategori</h2>
                <button type="button" @@click="close()"
                        class="w-8 h-8 rounded-lg bg-gray-200 flex items-center justify-center">
                    <div class="w-4 h-4 bg-gray-400 rounded-sm"></div>
                </button>
            </div>

            <template x-if="editData">
                <form :action="`{{ url('admin/kategori') }}/${editData.id}`" method="POST">
                    @csrf @method('PUT')
                    <div class="px-6 py-5 space-y-4">
                        <div>
                            <label class="label-sm bg-gray-300 text-transparent rounded w-32 mb-2 block">Nama Kategori</label>
                            <input type="text" name="name" :value="editData.name" required class="input-field-wireframe">
                        </div>
                        <div>
                            <label class="label-sm bg-gray-300 text-transparent rounded w-48 mb-2 block">OPD Penanggung Jawab</label>
                            <select name="department_id" id="edit-cat-dept" required class="input-field-wireframe">
                                <option value="">-- Pilih OPD --</option>
                            </select>
                        </div>
                        <div>
                            <label class="label-sm bg-gray-300 text-transparent rounded w-20 mb-2 block">Deskripsi</label>
                            <textarea name="description" id="edit-cat-desc" rows="3" class="input-field-wireframe resize-none"></textarea>
                        </div>
                        <div>
                            <label class="label-sm bg-gray-300 text-transparent rounded w-24 mb-2 block">URL Icon</label>
                            <input type="text" name="icon" id="edit-cat-icon" class="input-field-wireframe">
                        </div>
                    </div>
                    <div class="px-6 py-4 border-t border-gray-200 flex gap-3">
                        <button type="button" @@click="close()" class="px-5 py-2.5 rounded-xl border-2 border-dashed border-gray-300 bg-gray-100 text-transparent text-sm font-semibold">Batal</button>
                        <button type="submit" class="flex-1 py-2.5 rounded-xl border-2 border-dashed border-gray-400 bg-gray-300 text-transparent text-sm font-semibold">Simpan Perubahan</button>
                    </div>
                </form>
            </template>
        </div>
    </div>
    </template>


    {{-- ════════════════════════════
         MODAL HAPUS (Wireframe)
    ════════════════════════════ --}}
    <template x-teleport="body">
    <div x-show="openMode === 'delete'" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         style="background:rgba(0,0,0,.45);"
         @@keydown.escape.window="close()">

        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 shadow-2xl w-full max-w-sm" @@click.stop>
            <div class="p-6 text-center">
                <div class="w-16 h-16 rounded-full bg-gray-200 flex items-center justify-center mx-auto mb-4">
                    <div class="w-8 h-8 bg-gray-300 rounded-sm"></div>
                </div>
                <h3 class="text-base font-bold bg-gray-300 text-transparent rounded w-40 mx-auto mb-2">Hapus Kategori?</h3>
                <p class="text-sm bg-gray-200 text-transparent rounded w-full mb-1">Anda akan menghapus kategori <span x-text="deleteData?.name"></span>.</p>
                <p class="text-sm bg-gray-200 text-transparent rounded w-48 mx-auto mt-1 mb-3">Total laporan terkait: <span x-text="deleteData?.totalReports"></span></p>

                <div x-show="deleteData?.hasActive"
                     class="mt-3 px-4 py-3 rounded-xl bg-gray-100 border-2 border-dashed border-gray-300 text-left">
                    <p class="font-semibold mb-1 bg-gray-300 text-transparent rounded w-32">Tidak dapat dihapus</p>
                    <p class="bg-gray-200 text-transparent rounded w-full h-4 mb-1"></p>
                    <p class="bg-gray-200 text-transparent rounded w-3/4 h-4"></p>
                </div>

                <p class="text-xs bg-gray-200 text-transparent rounded w-48 mx-auto mt-4" x-show="!deleteData?.hasActive">Tindakan ini tidak dapat dibatalkan.</p>
            </div>

            <div class="px-6 pb-6 flex gap-3">
                <button type="button" @@click="close()"
                        class="flex-1 py-2.5 rounded-xl border-2 border-dashed border-gray-300 bg-gray-100 text-transparent text-sm font-semibold">Batal</button>
                <template x-if="deleteData && !deleteData.hasActive">
                    <form :action="`{{ url('admin/kategori') }}/${deleteData.id}`" method="POST" class="flex-1">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="w-full py-2.5 rounded-xl border-2 border-dashed border-gray-400 bg-gray-300 text-transparent text-sm font-semibold">Ya, Hapus</button>
                    </form>
                </template>
                <template x-if="deleteData && deleteData.hasActive">
                    <button type="button" @@click="close()"
                            class="flex-1 py-2.5 rounded-xl border-2 border-dashed border-gray-300 bg-gray-200 text-transparent text-sm font-semibold cursor-not-allowed">
                        Tidak Dapat Dihapus
                    </button>
                </template>
            </div>
        </div>
    </div>
    </template>

</div>

{{-- ── Styles ── --}}
<style>
.input-field-wireframe { 
    width: 100%; 
    padding: .75rem 1rem; 
    border-radius: .75rem; 
    border: 2px dashed #D1D5DB; 
    background: #F3F4F6; 
    color: transparent; 
    outline: none; 
}
[x-cloak] { display:none !important; }
</style>

{{-- ── Alpine ── --}}
<script>
function categoryModal() {
    return {
        openMode:   null,
        editData:   null,
        deleteData: null,

        openCreate() {
            this.openMode   = 'create';
            this.editData   = null;
            this.deleteData = null;
            document.body.style.overflow = 'hidden';
        },

        openEdit(data) {
            this.openMode   = 'edit';
            this.editData   = data;
            this.deleteData = null;
            document.body.style.overflow = 'hidden';

            this.$nextTick(() => {
                this.$nextTick(() => {
                    const dept = document.getElementById('edit-cat-dept');
                    const desc = document.getElementById('edit-cat-desc');
                    const icon = document.getElementById('edit-cat-icon');

                    // Data value setting is maintained for functionality testing
                    // Even if the visual is just skeleton elements
                    if (dept) dept.value = data.department_id || '';
                    if (desc) desc.value = data.description  || '';
                    if (icon) icon.value = data.icon         || '';
                });
            });
        },

        openDelete(id, name, totalReports, hasActive) {
            this.openMode   = 'delete';
            this.deleteData = { id, name, totalReports, hasActive };
            this.editData   = null;
            document.body.style.overflow = 'hidden';
        },

        close() {
            this.openMode   = null;
            this.editData   = null;
            this.deleteData = null;
            document.body.style.overflow = '';
        },
    };
}
</script>

@endsection