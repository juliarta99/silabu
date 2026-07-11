@extends('layouts.admin')
@section('title', 'Pemetaan Kategori OPD')

@section('content')

<div x-data="mappingModal()" class="space-y-6">

    {{-- ── Header ── --}}
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold bg-gray-300 text-transparent rounded w-max">Pemetaan Kategori OPD</h1>
            <p class="text-sm mt-1 bg-gray-200 text-transparent rounded w-max">Petakan kategori laporan ke OPD yang bertanggung jawab</p>
        </div>
        <button type="button" @click="openAdd()"
                class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gray-300 border-2 border-dashed border-gray-400
                       text-transparent text-sm font-semibold transition-colors shrink-0">
            <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 16 16">
                <path d="M8 2v12M2 8h12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
            Tambah Pemetaan
        </button>
    </div>

    {{-- ── Flash / Error (Wireframe Style) ── --}}
    @if (session('success'))
    <div class="flex items-center gap-3 px-4 py-3 rounded-xl bg-gray-100 border-2 border-dashed border-gray-300 text-sm text-transparent">
        <div class="w-4 h-4 shrink-0 bg-gray-300 rounded-full"></div>
        <span class="bg-gray-300 rounded text-transparent">{{ session('success') }}</span>
    </div>
    @endif
    @if ($errors->any())
    <div class="flex items-center gap-3 px-4 py-3 rounded-xl bg-gray-100 border-2 border-dashed border-gray-300 text-sm text-transparent">
        <div class="w-4 h-4 shrink-0 bg-gray-300 rounded-full"></div>
        <span class="bg-gray-300 rounded text-transparent">{{ $errors->first() }}</span>
    </div>
    @endif

    {{-- ── Stat Cards ── --}}
    <div class="grid grid-cols-3 gap-4">
        @foreach ([
            ['label' => 'Total Pemetaan',          'val' => $stats['total']],
            ['label' => 'Kategori Terpetakan',     'val' => $stats['mapped']],
            ['label' => 'Kategori Belum Dipetakan','val' => $stats['unmapped']],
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

    {{-- ── Search ── --}}
    <form method="GET" action="{{ route('admin.mappings.index') }}">
        <div class="flex gap-3">
            <div class="flex-1 relative">
                <div class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 bg-gray-300 rounded-full"></div>
                <input type="text" name="search" value="{{ $search }}"
                       placeholder="Cari kategori atau OPD..."
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 text-sm
                              text-transparent placeholder-transparent focus:outline-none">
            </div>
            <button type="submit"
                    class="px-4 py-2.5 rounded-xl bg-gray-300 border-2 border-dashed border-gray-400 text-transparent text-sm font-semibold">Cari</button>
            @if ($search)
            <a href="{{ route('admin.mappings.index') }}"
               class="px-4 py-2.5 rounded-xl border-2 border-dashed border-gray-300 bg-gray-200 text-transparent text-sm font-semibold">Reset</a>
            @endif
        </div>
    </form>

    {{-- ── Kategori Belum Dipetakan ── --}}
    @if ($unmapped->count() > 0)
    <div class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-2xl overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200">
            <div class="flex items-center gap-2.5">
                <div class="w-5 h-5 bg-gray-300 rounded-full"></div>
                <div>
                    <p class="text-sm font-bold bg-gray-300 text-transparent rounded w-48 mb-1">Kategori Belum Dipetakan</p>
                    <p class="text-xs bg-gray-200 text-transparent rounded w-64">{{ $unmapped->count() }} kategori belum memiliki OPD penanggung jawab</p>
                </div>
            </div>
        </div>
        <div class="p-4 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
            @foreach ($unmapped as $cat)
            <div class="bg-white rounded-xl border-2 border-dashed border-gray-200 p-3 flex items-center justify-between gap-2">
                <div class="flex items-center gap-2 min-w-0">
                    <div class="w-8 h-8 rounded-lg bg-gray-200 flex items-center justify-center shrink-0">
                        <div class="w-4 h-4 bg-gray-300 rounded-sm"></div>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold bg-gray-300 text-transparent rounded w-20 mb-1 truncate">{{ $cat->name }}</p>
                        <p class="text-[10px] bg-gray-200 text-transparent rounded w-16">ID: KAT-{{ str_pad($cat->id, 3, '0', STR_PAD_LEFT) }}</p>
                    </div>
                </div>
                <button type="button"
                        @click="openAddFor({{ $cat->id }}, '{{ addslashes($cat->name) }}')"
                        class="w-7 h-7 rounded-lg bg-gray-200 flex items-center justify-center shrink-0">
                    <div class="w-3.5 h-3.5 bg-gray-400 rounded-sm"></div>
                </button>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ── Grup per OPD ── --}}
    <div class="space-y-4">
        @foreach ($deptsSorted as $dept)
        @php
        $cats = $grouped->get($dept->id, collect());
        @endphp

        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 overflow-hidden">
            {{-- OPD Header --}}
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200 bg-gray-50">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-gray-200 flex items-center justify-center shrink-0">
                        <div class="w-5 h-5 bg-gray-300 rounded-sm"></div>
                    </div>
                    <div>
                        <p class="text-sm font-bold bg-gray-300 text-transparent rounded w-40 mb-1">{{ $dept->name }}</p>
                        <p class="text-xs bg-gray-200 text-transparent rounded w-20">{{ $dept->code }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <p class="text-2xl font-bold bg-gray-300 text-transparent rounded w-10 ml-auto mb-1">{{ $cats->count() }}</p>
                        <p class="text-xs bg-gray-200 text-transparent rounded w-12">Kategori</p>
                    </div>
                    <button type="button"
                            @click="openAddToDept({{ $dept->id }}, '{{ addslashes($dept->name) }}')"
                            class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-gray-200 border-2 border-dashed border-gray-300
                                   text-transparent text-xs font-semibold">
                        Tambah
                    </button>
                </div>
            </div>

            {{-- Kategori Cards --}}
            @if ($cats->count() > 0)
            <div class="p-4 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
                @foreach ($cats as $cat)
                @php
                $hasActive = $cat->reports()->whereNotIn('status',['completed','rejected'])->count() > 0;
                @endphp
                <div class="border-2 border-dashed border-gray-200 rounded-xl p-3 flex items-center justify-between gap-2 bg-white">
                    <div class="flex items-center gap-2 min-w-0">
                        <div class="w-8 h-8 rounded-lg bg-gray-200 flex items-center justify-center shrink-0">
                            <div class="w-4 h-4 bg-gray-300 rounded-sm"></div>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold bg-gray-300 text-transparent rounded w-20 mb-1 truncate">{{ $cat->name }}</p>
                            <p class="text-[10px] bg-gray-200 text-transparent rounded w-16">ID: KAT-{{ str_pad($cat->id, 3, '0', STR_PAD_LEFT) }}</p>
                        </div>
                    </div>
                    <button type="button"
                            @click="openRemove({{ $cat->id }}, '{{ addslashes($cat->name) }}', {{ $hasActive ? 'true' : 'false' }})"
                            class="w-7 h-7 rounded-lg bg-gray-200 flex items-center justify-center shrink-0">
                        <div class="w-3.5 h-3.5 bg-gray-400 rounded-sm"></div>
                    </button>
                </div>
                @endforeach
            </div>
            @else
            <div class="px-5 py-6 flex flex-col items-center justify-center">
                <div class="bg-gray-200 text-transparent rounded w-48 text-sm">Belum ada kategori dipetakan</div>
            </div>
            @endif
        </div>
        @endforeach
    </div>

    @if ($grouped->count() === 0 && $unmapped->count() === 0)
    <div class="text-center py-16 bg-white rounded-2xl border-2 border-dashed border-gray-300">
        <p class="text-sm font-semibold bg-gray-300 text-transparent rounded w-48 mx-auto mb-2">Tidak ada data pemetaan</p>
        <p class="text-xs bg-gray-200 text-transparent rounded w-64 mx-auto">Tambahkan kategori atau OPD terlebih dahulu</p>
    </div>
    @endif


    {{-- ════ MODAL TAMBAH PEMETAAN (Wireframe) ════ --}}
    <template x-teleport="body">
    <div x-show="openMode === 'add'" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         style="background:rgba(0,0,0,.45);"
         @keydown.escape.window="close()">
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 shadow-2xl w-full max-w-md" @click.stop>

            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-48">Tambah Pemetaan Kategori</h2>
                <button type="button" @click="close()"
                        class="w-8 h-8 rounded-lg bg-gray-200 flex items-center justify-center">
                    <div class="w-4 h-4 bg-gray-400 rounded-sm"></div>
                </button>
            </div>

            <form method="POST" action="{{ route('admin.mappings.store') }}">
                @csrf
                <div class="px-6 py-5 space-y-4">
                    {{-- Info preset --}}
                    <div x-show="presetCatName" class="flex items-center gap-2 px-4 py-3 rounded-xl bg-gray-100 border-2 border-dashed border-gray-200">
                        <div class="w-4 h-4 bg-gray-300 rounded-full shrink-0"></div>
                        <p class="text-xs bg-gray-200 text-transparent rounded w-full">Memetakan kategori: <strong x-text="presetCatName"></strong></p>
                    </div>
                    
                    {{-- Pilih Kategori --}}
                    <div>
                        <label class="label-sm bg-gray-300 text-transparent rounded w-20 mb-2 block">Kategori</label>
                        <select name="category_id" id="map-category-id" required class="input-field-wireframe">
                            <option value="">-- Pilih Kategori --</option>
                        </select>
                    </div>

                    {{-- Pilih OPD --}}
                    <div>
                        <label class="label-sm bg-gray-300 text-transparent rounded w-24 mb-2 block">OPD Tujuan</label>
                        <select name="department_id" id="map-dept-id" required class="input-field-wireframe">
                            <option value="">-- Pilih OPD --</option>
                        </select>
                    </div>

                    <div class="px-4 py-3 rounded-xl bg-gray-100 border-2 border-dashed border-gray-200">
                        <div class="bg-gray-200 text-transparent rounded w-full h-4 mb-1"></div>
                        <div class="bg-gray-200 text-transparent rounded w-3/4 h-4"></div>
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-gray-200 flex gap-3">
                    <button type="button" @click="close()"
                            class="px-5 py-2.5 rounded-xl border-2 border-dashed border-gray-300 bg-gray-100 text-transparent text-sm font-semibold">Batal</button>
                    <button type="submit"
                            class="flex-1 py-2.5 rounded-xl bg-gray-300 border-2 border-dashed border-gray-400 text-transparent text-sm font-semibold">
                        Simpan Pemetaan
                    </button>
                </div>
            </form>
        </div>
    </div>
    </template>

</div>

<style>
/* CSS disesuaikan untuk tampilan kotak-kotak wireframe */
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

<script>
// Logic modal tetap sama agar tetap bisa berfungsi meski tampilannya berupa skeleton
function mappingModal() {
    return {
        openMode:     null,
        removeData:   null,
        presetCatId:  null,
        presetCatName: null,
        presetDeptId:  null,
        presetDeptName: null,

        openAdd() {
            this.openMode      = 'add';
            this.presetCatId   = null;
            this.presetCatName = null;
            this.presetDeptId  = null;
            this.presetDeptName= null;
            this.removeData    = null;
            document.body.style.overflow = 'hidden';
        },
        openAddFor(catId, catName) {
            this.openMode      = 'add';
            this.presetCatId   = catId;
            this.presetCatName = catName;
            document.body.style.overflow = 'hidden';
        },
        openAddToDept(deptId, deptName) {
            this.openMode      = 'add';
            this.presetDeptId  = deptId;
            this.presetDeptName= deptName;
            document.body.style.overflow = 'hidden';
        },
        openRemove(catId, catName, hasActive) {
            this.openMode   = 'remove';
            this.removeData = { id: catId, name: catName, hasActive };
            document.body.style.overflow = 'hidden';
        },
        close() {
            this.openMode      = null;
            document.body.style.overflow = '';
        }
    };
}
</script>

@endsection