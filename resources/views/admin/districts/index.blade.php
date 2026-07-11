@extends('layouts.admin')
@section('title', 'Manajemen Kecamatan')

@section('content')

<div x-data="districtModal()" class="space-y-6">

    {{-- ── Header (Wireframe) ── --}}
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold bg-gray-300 text-transparent rounded w-max">Manajemen Kecamatan</h1>
            <p class="text-sm mt-1 bg-gray-200 text-transparent rounded w-max">Kelola data kecamatan di Kabupaten Badung</p>
        </div>
        <button type="button" @click="openCreate()"
                class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gray-300 border-2 border-dashed border-gray-400
                       text-transparent text-sm font-semibold transition-colors shrink-0">
            <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 16 16">
                <path d="M8 2v12M2 8h12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
            Tambah Kecamatan
        </button>
    </div>

    {{-- ── Flash / Error (Wireframe) ── --}}
    @if (session('success'))
    <div class="flex items-center gap-3 px-4 py-3 rounded-xl bg-gray-100 border-2 border-dashed border-gray-300 text-sm text-transparent">
        <div class="w-4 h-4 shrink-0 bg-gray-300 rounded-full"></div>
        <span class="bg-gray-300 rounded text-transparent">{{ session('success') }}</span>
    </div>
    @endif
    @if ($errors->has('delete'))
    <div class="flex items-center gap-3 px-4 py-3 rounded-xl bg-gray-100 border-2 border-dashed border-gray-300 text-sm text-transparent">
        <div class="w-4 h-4 shrink-0 bg-gray-300 rounded-full"></div>
        <span class="bg-gray-300 rounded text-transparent">{{ $errors->first('delete') }}</span>
    </div>
    @endif
    @if ($errors->any() && ! $errors->has('delete'))
    <div x-init="
        @if(session('modal_mode') === 'edit')
            openEdit({{ session('modal_data', '{}') }})
        @else
            openCreate()
        @endif
    " class="px-4 py-3 rounded-xl bg-gray-100 border-2 border-dashed border-gray-300 text-sm text-transparent">
        <span class="bg-gray-300 rounded">{{ $errors->first() }}</span>
    </div>
    @endif

    {{-- ── Stat Cards (Wireframe) ── --}}
    <div class="grid grid-cols-2 sm:grid-cols-2 gap-4">
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-gray-200 flex items-center justify-center shrink-0">
                <div class="w-6 h-6 bg-gray-300 rounded"></div>
            </div>
            <div>
                <p class="text-3xl font-bold bg-gray-300 text-transparent rounded w-16 mb-1">{{ $stats['total'] }}</p>
                <p class="text-sm bg-gray-200 text-transparent rounded w-28">Total Kecamatan</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-gray-200 flex items-center justify-center shrink-0">
                <div class="w-6 h-6 bg-gray-300 rounded"></div>
            </div>
            <div>
                <p class="text-3xl font-bold bg-gray-300 text-transparent rounded w-20 mb-1">{{ number_format($stats['total_reports']) }}</p>
                <p class="text-sm bg-gray-200 text-transparent rounded w-24">Total Laporan</p>
            </div>
        </div>
    </div>

    {{-- ── Search (Wireframe) ── --}}
    <form method="GET" action="{{ route('admin.districts.index') }}">
        <div class="flex gap-3">
            <div class="flex-1 relative">
                <div class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 bg-gray-300 rounded-full"></div>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama kecamatan atau camat..."
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 text-sm
                              text-transparent placeholder-transparent focus:outline-none">
            </div>
            <button type="submit"
                    class="px-4 py-2.5 rounded-xl bg-gray-300 border-2 border-dashed border-gray-400 text-transparent text-sm font-semibold">
                Cari
            </button>
            @if (request('search'))
            <a href="{{ route('admin.districts.index') }}"
               class="px-4 py-2.5 rounded-xl border-2 border-dashed border-gray-300 bg-gray-200 text-transparent text-sm font-semibold">
                Reset
            </a>
            @endif
        </div>
    </form>

    {{-- ── Cards Grid (Wireframe) ── --}}
    @if ($districts->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach ($districts as $district)
        @php
        $chief = $district->activeChief;
        $chiefName = $chief?->user?->name ?? '—';
        $reportCount = $district->reports_count ?? 0;

        $cardData = json_encode([
            'id'    => $district->id,
            'name'  => $district->name,
            'email' => $district->email,
            'phone' => $district->phone,
        ]);
        @endphp

        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5 flex flex-col gap-4">

            {{-- Card Header --}}
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gray-200 flex items-center justify-center shrink-0">
                        <div class="w-5 h-5 bg-gray-300 rounded"></div>
                    </div>
                    <div>
                        <h3 class="text-base font-bold bg-gray-300 text-transparent rounded w-32 mb-1">{{ $district->name }}</h3>
                        <span class="inline-flex items-center gap-1 text-xs font-semibold px-2 py-0.5 rounded-full bg-gray-200 text-transparent">
                            <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>Aktif
                        </span>
                    </div>
                </div>
            </div>

            {{-- Camat Info --}}
            <div class="space-y-2 mt-2">
                <div>
                    <p class="text-[10px] font-semibold bg-gray-200 text-transparent rounded w-16 mb-1">Camat</p>
                    <p class="text-sm font-semibold bg-gray-300 text-transparent rounded w-40">{{ $chiefName }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-semibold bg-gray-200 text-transparent rounded w-28 mb-1">Alamat & Kontak</p>
                    <div class="flex items-center gap-1.5 text-sm mb-1">
                        <div class="w-3.5 h-3.5 bg-gray-300 rounded-sm shrink-0"></div>
                        <span class="bg-gray-200 text-transparent rounded w-32">{{ $district->phone }}</span>
                    </div>
                    <div class="flex items-center gap-1.5 text-sm">
                        <div class="w-3.5 h-3.5 bg-gray-300 rounded-sm shrink-0"></div>
                        <span class="bg-gray-200 text-transparent rounded w-48">{{ $district->email }}</span>
                    </div>
                </div>
            </div>

            {{-- Stats --}}
            <div class="flex items-center gap-4 pt-3 border-t-2 border-dashed border-gray-200">
                <div>
                    <p class="text-[10px] bg-gray-200 text-transparent rounded w-16 mb-1">Laporan</p>
                    <p class="text-lg font-bold bg-gray-300 text-transparent rounded w-10">{{ number_format($reportCount) }}</p>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex gap-2 pt-1">
                <button type="button" @click="openEdit({{ $cardData }})"
                        class="flex-1 flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl
                               border-2 border-dashed border-gray-300 bg-gray-100 text-transparent text-sm font-semibold">
                    Edit
                </button>
                <button type="button" @click="openDelete({{ $district->id }}, '{{ addslashes($district->name) }}', {{ $reportCount }})"
                        class="flex-1 flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl
                               border-2 border-dashed border-gray-300 bg-gray-100 text-transparent text-sm font-semibold">
                    Hapus
                </button>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="text-center py-16 bg-white rounded-2xl border-2 border-dashed border-gray-300">
        <div class="w-12 h-12 bg-gray-200 rounded mx-auto mb-3"></div>
        <p class="text-sm font-semibold bg-gray-300 text-transparent rounded w-48 mx-auto mb-2">Belum ada kecamatan</p>
        <p class="text-xs bg-gray-200 text-transparent rounded w-64 mx-auto">Klik Tambah Kecamatan untuk menambahkan data baru</p>
    </div>
    @endif


    {{-- ══════════════════════════════════════════════
         MODAL CREATE (Wireframe)
    ══════════════════════════════════════════════ --}}
    <template x-teleport="body">
    <div x-show="openMode === 'create'" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         style="background:rgba(0,0,0,.45);"
         @keydown.escape.window="close()">

        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 shadow-2xl w-full max-w-md" @click.stop>
            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-40">Tambah Kecamatan</h2>
                <button type="button" @click="close()"
                        class="w-8 h-8 rounded-lg bg-gray-200 flex items-center justify-center">
                    <div class="w-4 h-4 bg-gray-400 rounded-sm"></div>
                </button>
            </div>

            <form method="POST" action="{{ route('admin.districts.store') }}">
                @csrf
                <div class="px-6 py-5 space-y-4">
                    <div>
                        <label class="label-sm bg-gray-300 text-transparent rounded w-32 mb-2 block">Nama Kecamatan</label>
                        <input type="text" name="name" required class="input-field-wireframe" placeholder="Nama kecamatan">
                    </div>
                    <div>
                        <label class="label-sm bg-gray-300 text-transparent rounded w-24 mb-2 block">Email Kantor</label>
                        <input type="email" name="email" required class="input-field-wireframe" placeholder="Email">
                    </div>
                    <div>
                        <label class="label-sm bg-gray-300 text-transparent rounded w-28 mb-2 block">Nomor Telepon</label>
                        <input type="text" name="phone" required class="input-field-wireframe" placeholder="Telepon">
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-gray-200 flex gap-3">
                    <button type="button" @click="close()"
                            class="px-5 py-2.5 rounded-xl border-2 border-dashed border-gray-300 bg-gray-100 text-transparent text-sm font-semibold">Batal</button>
                    <button type="submit"
                            class="flex-1 py-2.5 rounded-xl bg-gray-300 border-2 border-dashed border-gray-400 text-transparent text-sm font-semibold">
                        Simpan Kecamatan
                    </button>
                </div>
            </form>
        </div>
    </div>
    </template>


    {{-- ══════════════════════════════════════════════
         MODAL EDIT (Wireframe)
    ══════════════════════════════════════════════ --}}
    <template x-teleport="body">
    <div x-show="openMode === 'edit'" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         style="background:rgba(0,0,0,.45);"
         @keydown.escape.window="close()">

        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 shadow-2xl w-full max-w-md" @click.stop>
            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-48">Edit Kecamatan</h2>
                <button type="button" @click="close()"
                        class="w-8 h-8 rounded-lg bg-gray-200 flex items-center justify-center">
                    <div class="w-4 h-4 bg-gray-400 rounded-sm"></div>
                </button>
            </div>

            <template x-if="editData">
                <form :action="`{{ url('admin/kecamatan') }}/${editData.id}`" method="POST">
                    @csrf @method('PUT')
                    <div class="px-6 py-5 space-y-4">
                        <div>
                            <label class="label-sm bg-gray-300 text-transparent rounded w-32 mb-2 block">Nama Kecamatan</label>
                            <input type="text" name="name" :value="editData.name" required class="input-field-wireframe">
                        </div>
                        <div>
                            <label class="label-sm bg-gray-300 text-transparent rounded w-24 mb-2 block">Email Kantor</label>
                            <input type="email" name="email" :value="editData.email" required class="input-field-wireframe">
                        </div>
                        <div>
                            <label class="label-sm bg-gray-300 text-transparent rounded w-28 mb-2 block">Nomor Telepon</label>
                            <input type="text" name="phone" :value="editData.phone" required class="input-field-wireframe">
                        </div>
                    </div>

                    <div class="px-6 py-4 border-t border-gray-200 flex gap-3">
                        <button type="button" @click="close()"
                                class="px-5 py-2.5 rounded-xl border-2 border-dashed border-gray-300 bg-gray-100 text-transparent text-sm font-semibold">Batal</button>
                        <button type="submit"
                                class="flex-1 py-2.5 rounded-xl bg-gray-300 border-2 border-dashed border-gray-400 text-transparent text-sm font-semibold">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </template>
        </div>
    </div>
    </template>


    {{-- ══════════════════════════════════════════════
         MODAL KONFIRMASI HAPUS (Wireframe)
    ══════════════════════════════════════════════ --}}
    <template x-teleport="body">
    <div x-show="openMode === 'delete'" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         style="background:rgba(0,0,0,.45);"
         @keydown.escape.window="close()">

        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 shadow-2xl w-full max-w-sm" @click.stop>
            <div class="p-6 text-center">
                {{-- Icon warning --}}
                <div class="w-16 h-16 rounded-full bg-gray-200 flex items-center justify-center mx-auto mb-4">
                    <div class="w-8 h-8 bg-gray-300 rounded-sm"></div>
                </div>

                <h3 class="text-base font-bold bg-gray-300 text-transparent rounded w-40 mx-auto mb-2">Hapus Kecamatan?</h3>
                <p class="text-sm bg-gray-200 text-transparent rounded w-full mb-1">Anda akan menghapus kecamatan <span x-text="deleteData?.name"></span></p>

                {{-- Warning jika ada laporan --}}
                <div x-show="deleteData?.reportCount > 0"
                     class="mt-3 px-4 py-3 rounded-xl bg-gray-100 border-2 border-dashed border-gray-300 text-left">
                    <p class="font-semibold mb-1 bg-gray-300 text-transparent rounded w-24">Peringatan</p>
                    <p class="bg-gray-200 text-transparent rounded w-full h-4 mb-1"></p>
                    <p class="bg-gray-200 text-transparent rounded w-3/4 h-4"></p>
                </div>

                <p class="text-xs bg-gray-200 text-transparent rounded w-48 mx-auto mt-4">Tindakan ini tidak dapat dibatalkan</p>
            </div>

            <div class="px-6 pb-6 flex gap-3">
                <button type="button" @click="close()"
                        class="flex-1 py-2.5 rounded-xl border-2 border-dashed border-gray-300 bg-gray-100 text-transparent text-sm font-semibold">
                    Batal
                </button>
                <template x-if="deleteData">
                    <form :action="`{{ url('admin/kecamatan') }}/${deleteData.id}`" method="POST" class="flex-1">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="w-full py-2.5 rounded-xl bg-gray-300 border-2 border-dashed border-gray-400 text-transparent text-sm font-semibold">
                            Ya, Hapus
                        </button>
                    </form>
                </template>
            </div>
        </div>
    </div>
    </template>

</div>

{{-- ── Styles ── --}}
<style>
/* Style input untuk bentuk wireframe (border putus-putus, abu-abu kusam, font transparan) */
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
function districtModal() {
    return {
        openMode:   null,   // null | 'create' | 'edit' | 'delete'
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
        },

        openDelete(id, name, reportCount) {
            this.openMode   = 'delete';
            this.deleteData = { id, name, reportCount };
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