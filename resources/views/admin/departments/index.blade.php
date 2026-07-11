@extends('layouts.admin')
@section('title', 'Manajemen OPD')

@section('content')

<div x-data="deptModal()" class="space-y-6">

    {{-- ── Header (Wireframe) ── --}}
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold bg-gray-300 text-transparent rounded w-max">Manajemen OPD</h1>
            <p class="text-sm mt-1 bg-gray-200 text-transparent rounded w-max">Kelola Organisasi Perangkat Daerah dan Kepala Dinas</p>
        </div>
        <button type="button" @@click="openCreate()"
                class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gray-300 border-2 border-dashed border-gray-400
                       text-transparent text-sm font-semibold transition-colors shrink-0">
            <div class="w-4 h-4 bg-gray-400 rounded-sm"></div>
            Tambah OPD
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
        <span class="bg-gray-300 rounded">{{ $errors->first('delete') }}</span>
    </div>
    @endif
    @if ($errors->has('head_error'))
    <div x-init="openHeadById({{ session('modal_dept_id', 0) }})"
         class="px-4 py-3 rounded-xl bg-gray-100 border-2 border-dashed border-gray-300 text-sm text-transparent">
        <span class="bg-gray-300 rounded">{{ $errors->first('head_error') }}</span>
    </div>
    @endif
    @if ($errors->any() && !$errors->has('delete') && !$errors->has('head_error'))
    <div x-init="{{ session('modal_mode') === 'edit' ? 'openEditById('.session('modal_dept_id',0).')' : 'openCreate()' }}"
         class="px-4 py-3 rounded-xl bg-gray-100 border-2 border-dashed border-gray-300 text-sm text-transparent">
        <span class="bg-gray-300 rounded">{{ $errors->first() }}</span>
    </div>
    @endif

    {{-- ── Stat Cards (Wireframe) ── --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        @foreach ([
            ['label' => 'Total OPD',        'val' => $stats['total']],
            ['label' => 'Total Petugas',    'val' => $stats['total_petugas']],
            ['label' => 'OPD Aktif',        'val' => $stats['aktif']],
            ['label' => 'Belum Ada Kadis',  'val' => $stats['belum_kadis']],
        ] as $s)
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-4 sm:p-5 flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-gray-200 flex items-center justify-center shrink-0">
                <div class="w-5 h-5 bg-gray-300 rounded"></div>
            </div>
            <div>
                <p class="text-2xl font-bold bg-gray-300 text-transparent rounded w-10 mb-1">{{ $s['val'] }}</p>
                <p class="text-xs bg-gray-200 text-transparent rounded w-20">{{ $s['label'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    {{-- ── Search (Wireframe) ── --}}
    <form method="GET" action="{{ route('admin.departments.index') }}">
        <div class="flex gap-3">
            <div class="flex-1 relative">
                <div class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 bg-gray-300 rounded-full"></div>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama OPD atau kepala dinas..."
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 text-sm
                              text-transparent placeholder-transparent focus:outline-none">
            </div>
            <button type="submit"
                    class="px-4 py-2.5 rounded-xl bg-gray-300 border-2 border-dashed border-gray-400 text-transparent text-sm font-semibold">Cari</button>
            @if (request('search'))
            <a href="{{ route('admin.departments.index') }}"
               class="px-4 py-2.5 rounded-xl border-2 border-dashed border-gray-300 bg-gray-200 text-transparent text-sm font-semibold">Reset</a>
            @endif
        </div>
    </form>

    {{-- ── Cards Grid (Wireframe) ── --}}
    @if ($departments->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        @foreach ($departments as $dept)
        @php
        $head    = $dept->headOfDepartment;
        $hasHead = $head !== null;

        $editData = json_encode([
            'id'      => $dept->id,
            'name'    => $dept->name,
            'code'    => $dept->code,
            'phone'   => $dept->phone,
            'email'   => $dept->email,
            'address' => $dept->address ?? '',
        ]);

        $headData = json_encode([
            'id'      => $dept->id,
            'name'    => $dept->name,
            'hasHead' => $hasHead,
            'headName'=> $head?->user?->name ?? '',
        ]);
        @endphp

        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5 flex flex-col gap-3">

            {{-- Header --}}
            <div class="flex items-start justify-between gap-3">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-1">
                        <h3 class="text-base font-bold bg-gray-300 text-transparent rounded w-48 truncate">{{ $dept->name }}</h3>
                        <div class="w-8 h-8 rounded-lg bg-gray-200 flex items-center justify-center shrink-0">
                            <div class="w-4 h-4 bg-gray-300 rounded"></div>
                        </div>
                    </div>
                    <p class="text-xs bg-gray-200 text-transparent rounded w-16 mb-1">{{ $dept->code }}</p>
                    <span class="inline-flex items-center gap-1 text-xs font-semibold px-2 py-0.5 rounded-full mt-1 bg-gray-200 text-transparent">
                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                        Status OPD
                    </span>
                </div>
            </div>

            {{-- Kepala Dinas --}}
            <div class="mt-1">
                <p class="text-[10px] font-semibold bg-gray-200 text-transparent rounded w-20 mb-1">Kepala Dinas</p>
                <p class="text-sm font-bold bg-gray-300 text-transparent rounded w-32 mb-1">{{ $hasHead ? $head->user->name : 'Belum ditugaskan' }}</p>
                <p class="text-xs bg-gray-200 text-transparent rounded w-24">NIP: XXXXXXX</p>
            </div>

            {{-- Alamat & Kontak --}}
            <div class="space-y-2 mt-1">
                @if ($dept->address)
                <div>
                    <p class="text-[10px] font-semibold bg-gray-200 text-transparent rounded w-12 mb-1">Alamat</p>
                    <p class="text-sm bg-gray-200 text-transparent rounded w-full">{{ $dept->address }}</p>
                </div>
                @endif
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <p class="text-[10px] font-semibold bg-gray-200 text-transparent rounded w-16 mb-1">Telepon</p>
                        <p class="text-sm bg-gray-200 text-transparent rounded w-24">{{ $dept->phone }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold bg-gray-200 text-transparent rounded w-12 mb-1">Email</p>
                        <p class="text-sm bg-gray-200 text-transparent rounded w-32 truncate">{{ $dept->email }}</p>
                    </div>
                </div>
            </div>

            {{-- Stats --}}
            <div class="flex items-center gap-6 pt-3 pb-1 border-t-2 border-dashed border-gray-200">
                <div class="flex items-center gap-1.5">
                    <div class="w-4 h-4 bg-gray-300 rounded-full"></div>
                    <div>
                        <p class="text-[10px] bg-gray-200 text-transparent rounded w-12 mb-0.5">Petugas</p>
                        <p class="text-sm font-bold bg-gray-300 text-transparent rounded w-6">{{ $dept->total_petugas }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-1.5">
                    <div class="w-4 h-4 bg-gray-300 rounded"></div>
                    <div>
                        <p class="text-[10px] bg-gray-200 text-transparent rounded w-12 mb-0.5">Kategori</p>
                        <p class="text-sm font-bold bg-gray-300 text-transparent rounded w-6">{{ $dept->categories_count }}</p>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex gap-2 mt-1">
                <button type="button" @@click="openHead({{ $headData }})"
                        class="flex-1 items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-sm font-semibold
                               border-2 border-dashed border-gray-300 bg-gray-100 text-transparent">
                    Tugaskan Kadis
                </button>
                <button type="button" @@click="openEdit({{ $editData }})"
                        class="flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-sm font-semibold
                               border-2 border-dashed border-gray-300 bg-gray-100 text-transparent">
                    Edit
                </button>
                <button type="button" @@click="openDelete({{ $dept->id }}, '{{ addslashes($dept->name) }}')"
                        class="flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-sm font-semibold
                               border-2 border-dashed border-gray-300 bg-gray-100 text-transparent">
                    Hapus
                </button>
            </div>

        </div>
        @endforeach
    </div>
    @else
    <div class="text-center py-16 bg-white rounded-2xl border-2 border-dashed border-gray-300">
        <div class="w-12 h-12 bg-gray-200 rounded mx-auto mb-3"></div>
        <p class="text-sm font-semibold bg-gray-300 text-transparent rounded w-32 mx-auto mb-2">Belum ada OPD</p>
        <p class="text-xs bg-gray-200 text-transparent rounded w-64 mx-auto">Klik "Tambah OPD" untuk menambahkan data baru</p>
    </div>
    @endif


    {{-- ════ MODAL TAMBAH OPD (Wireframe) ════ --}}
    <template x-teleport="body">
    <div x-show="openMode === 'create'" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         style="background:rgba(0,0,0,.45);"
         @@keydown.escape.window="close()">
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 shadow-2xl w-full max-w-lg" @@click.stop>

            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-40">Tambah OPD Baru</h2>
                <button type="button" @@click="close()" class="w-8 h-8 rounded-lg bg-gray-200 flex items-center justify-center">
                    <div class="w-4 h-4 bg-gray-400 rounded-sm"></div>
                </button>
            </div>

            <form method="POST" action="{{ route('admin.departments.store') }}">
                @csrf
                <div class="px-6 py-5 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <label class="label-sm bg-gray-300 text-transparent rounded w-24 mb-2 block">Nama OPD</label>
                            <input type="text" name="name" required class="input-field-wireframe" placeholder="Nama">
                        </div>
                        <div>
                            <label class="label-sm bg-gray-300 text-transparent rounded w-20 mb-2 block">Kode OPD</label>
                            <input type="text" name="code" required class="input-field-wireframe" placeholder="Kode">
                        </div>
                        <div>
                            <label class="label-sm bg-gray-300 text-transparent rounded w-28 mb-2 block">Nomor Telepon</label>
                            <input type="text" name="phone" required class="input-field-wireframe" placeholder="Telepon">
                        </div>
                        <div class="col-span-2">
                            <label class="label-sm bg-gray-300 text-transparent rounded w-24 mb-2 block">Email Kantor</label>
                            <input type="email" name="email" required class="input-field-wireframe" placeholder="Email">
                        </div>
                        <div class="col-span-2">
                            <label class="label-sm bg-gray-300 text-transparent rounded w-16 mb-2 block">Alamat</label>
                            <input type="text" name="address" class="input-field-wireframe" placeholder="Alamat">
                        </div>
                    </div>
                    <div class="px-4 py-3 rounded-xl bg-gray-100 border-2 border-dashed border-gray-200">
                        <p class="bg-gray-200 text-transparent rounded w-full h-4 mb-1"></p>
                        <p class="bg-gray-200 text-transparent rounded w-1/2 h-4"></p>
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-gray-200 flex gap-3">
                    <button type="button" @@click="close()" class="px-5 py-2.5 rounded-xl border-2 border-dashed border-gray-300 bg-gray-100 text-transparent text-sm font-semibold">Batal</button>
                    <button type="submit" class="flex-1 py-2.5 rounded-xl border-2 border-dashed border-gray-400 bg-gray-300 text-transparent text-sm font-semibold">Simpan OPD</button>
                </div>
            </form>
        </div>
    </div>
    </template>


    {{-- ════ MODAL EDIT OPD (Wireframe) ════ --}}
    <template x-teleport="body">
    <div x-show="openMode === 'edit'" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         style="background:rgba(0,0,0,.45);"
         @@keydown.escape.window="close()">
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 shadow-2xl w-full max-w-lg" @@click.stop>

            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-48">Edit OPD</h2>
                <button type="button" @@click="close()" class="w-8 h-8 rounded-lg bg-gray-200 flex items-center justify-center">
                    <div class="w-4 h-4 bg-gray-400 rounded-sm"></div>
                </button>
            </div>

            <template x-if="editData">
                <form :action="`{{ url('admin/opd') }}/${editData.id}`" method="POST">
                    @csrf @method('PUT')
                    <div class="px-6 py-5 space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="col-span-2">
                                <label class="label-sm bg-gray-300 text-transparent rounded w-24 mb-2 block">Nama OPD</label>
                                <input type="text" name="name" :value="editData.name" required class="input-field-wireframe">
                            </div>
                            <div>
                                <label class="label-sm bg-gray-300 text-transparent rounded w-20 mb-2 block">Kode OPD</label>
                                <input type="text" name="code" id="edit-dept-code" required class="input-field-wireframe">
                            </div>
                            <div>
                                <label class="label-sm bg-gray-300 text-transparent rounded w-28 mb-2 block">Nomor Telepon</label>
                                <input type="text" name="phone" id="edit-dept-phone" required class="input-field-wireframe">
                            </div>
                            <div class="col-span-2">
                                <label class="label-sm bg-gray-300 text-transparent rounded w-24 mb-2 block">Email Kantor</label>
                                <input type="email" name="email" id="edit-dept-email" required class="input-field-wireframe">
                            </div>
                            <div class="col-span-2">
                                <label class="label-sm bg-gray-300 text-transparent rounded w-16 mb-2 block">Alamat</label>
                                <input type="text" name="address" id="edit-dept-address" class="input-field-wireframe">
                            </div>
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


    {{-- ════ MODAL TUGASKAN / UBAH KADIS (Wireframe) ════ --}}
    <template x-teleport="body">
    <div x-show="openMode === 'head'" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         style="background:rgba(0,0,0,.45);"
         @@keydown.escape.window="close()">
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 shadow-2xl w-full max-w-lg" @@click.stop>

            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <div>
                    <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-40 mb-1">Tugaskan Kadis</h2>
                    <p class="text-xs bg-gray-200 text-transparent rounded w-32" x-text="headData?.name"></p>
                </div>
                <button type="button" @@click="close()" class="w-8 h-8 rounded-lg bg-gray-200 flex items-center justify-center">
                    <div class="w-4 h-4 bg-gray-400 rounded-sm"></div>
                </button>
            </div>

            <template x-if="headData">
                <form :action="`{{ url('admin/opd') }}/${headData.id}/kadis`" method="POST"
                      x-data="{ mode: 'existing' }">
                    @csrf
                    <div class="px-6 py-5 space-y-4">

                        {{-- Kadis saat ini --}}
                        <div x-show="headData.hasHead"
                             class="flex items-center gap-3 px-4 py-3 rounded-xl bg-gray-50 border-2 border-dashed border-gray-200">
                            <div class="w-9 h-9 rounded-full bg-gray-200 flex items-center justify-center shrink-0"></div>
                            <div>
                                <p class="text-[10px] bg-gray-200 text-transparent rounded w-24 mb-1">Kadis Saat Ini</p>
                                <p class="text-sm font-bold bg-gray-300 text-transparent rounded w-32" x-text="headData.headName"></p>
                            </div>
                        </div>

                        {{-- Tab mode --}}
                        <div class="flex gap-2 p-1 bg-gray-100 border-2 border-dashed border-gray-300 rounded-xl">
                            <button type="button" @@click="mode = 'existing'"
                                    :class="mode === 'existing' ? 'bg-gray-300' : 'bg-transparent'"
                                    class="flex-1 py-2 rounded-lg text-sm font-semibold text-transparent transition-all">
                                Pilih dari Pegawai
                            </button>
                            <button type="button" @@click="mode = 'new'"
                                    :class="mode === 'new' ? 'bg-gray-300' : 'bg-transparent'"
                                    class="flex-1 py-2 rounded-lg text-sm font-semibold text-transparent transition-all">
                                Tambah Pegawai Baru
                            </button>
                        </div>

                        <input type="hidden" name="mode" :value="mode">

                        {{-- Mode: pilih pegawai existing --}}
                        <div x-show="mode === 'existing'" class="space-y-3">
                            <div>
                                <label class="label-sm bg-gray-300 text-transparent rounded w-32 mb-2 block">Pilih Pegawai</label>
                                <select name="employee_user_id" id="head-user-select" class="input-field-wireframe">
                                    <option value="">-- Pilih Kepala Dinas --</option>
                                </select>
                                <p class="text-xs bg-gray-200 text-transparent rounded w-64 mt-2">Hanya menampilkan pegawai</p>
                            </div>
                        </div>

                        {{-- Mode: buat pegawai baru --}}
                        <div x-show="mode === 'new'" class="space-y-3">
                            <div>
                                <label class="label-sm bg-gray-300 text-transparent rounded w-32 mb-2 block">Nama Lengkap</label>
                                <input type="text" name="name" class="input-field-wireframe">
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="label-sm bg-gray-300 text-transparent rounded w-16 mb-2 block">NIP</label>
                                    <input type="text" name="nip" class="input-field-wireframe">
                                </div>
                                <div>
                                    <label class="label-sm bg-gray-300 text-transparent rounded w-28 mb-2 block">Password Awal</label>
                                    <input type="password" name="password" class="input-field-wireframe">
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="label-sm bg-gray-300 text-transparent rounded w-16 mb-2 block">Email</label>
                                    <input type="email" name="email" class="input-field-wireframe">
                                </div>
                                <div>
                                    <label class="label-sm bg-gray-300 text-transparent rounded w-20 mb-2 block">Nomor HP</label>
                                    <input type="text" name="phone" class="input-field-wireframe">
                                </div>
                            </div>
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


    {{-- ════ MODAL HAPUS (Wireframe) ════ --}}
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
                <h3 class="text-base font-bold bg-gray-300 text-transparent rounded w-32 mx-auto mb-2">Hapus OPD?</h3>
                <p class="text-sm bg-gray-200 text-transparent rounded w-full mb-1">Anda akan menghapus OPD <span x-text="deleteData?.name"></span></p>
                <p class="text-xs bg-gray-200 text-transparent rounded w-48 mx-auto mt-3">Semua kategori dan data terkait akan ikut terhapus</p>
            </div>
            <div class="px-6 pb-6 flex gap-3">
                <button type="button" @@click="close()" class="flex-1 py-2.5 rounded-xl border-2 border-dashed border-gray-300 bg-gray-100 text-transparent text-sm font-semibold">Batal</button>
                <template x-if="deleteData">
                    <form :action="`{{ url('admin/opd') }}/${deleteData.id}`" method="POST" class="flex-1">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full py-2.5 rounded-xl border-2 border-dashed border-gray-400 bg-gray-300 text-transparent text-sm font-semibold">Ya, Hapus</button>
                    </form>
                </template>
            </div>
        </div>
    </div>
    </template>

</div>

<style>
/* Style input untuk bentuk wireframe */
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
function deptModal() {
    return {
        openMode:   null,
        editData:   null,
        headData:   null,
        deleteData: null,

        openCreate() {
            this.openMode = 'create'; this.editData = null; this.headData = null; this.deleteData = null;
            document.body.style.overflow = 'hidden';
        },

        openEdit(data) {
            this.openMode = 'edit'; this.editData = data; this.headData = null; this.deleteData = null;
            document.body.style.overflow = 'hidden';
            this.$nextTick(() => {
                this.$nextTick(() => {
                    const set = (id, val) => { const el = document.getElementById(id); if (el) el.value = val || ''; };
                    set('edit-dept-code',    data.code);
                    set('edit-dept-phone',   data.phone);
                    set('edit-dept-email',   data.email);
                    set('edit-dept-address', data.address);
                });
            });
        },

        openEditById(id) { /* fallback saat error redirect */ },

        openHead(data) {
            this.openMode = 'head'; this.headData = data; this.editData = null; this.deleteData = null;
            document.body.style.overflow = 'hidden';
        },

        openHeadById(id) { /* fallback */ },

        openDelete(id, name) {
            this.openMode = 'delete'; this.deleteData = { id, name }; this.editData = null; this.headData = null;
            document.body.style.overflow = 'hidden';
        },

        close() {
            this.openMode = null; this.editData = null; this.headData = null; this.deleteData = null;
            document.body.style.overflow = '';
        },
    };
}
</script>

@endsection