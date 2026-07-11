@extends('layouts.app')
@section('title', 'Kelola Instansi — SILABU')

@section('content')

<script type="application/json" id="instansi-supervisors-data">{!! json_encode($supervisorsData, JSON_HEX_TAG) !!}</script>
<script type="application/json" id="instansi-officers-data">{!! json_encode($officersData, JSON_HEX_TAG) !!}</script>

<div class="bg-white min-h-[calc(100vh-68px)] py-16 border-t-2 border-dashed border-gray-200"
    x-data='{
        isKadis: @json($isKadis),
        supervisors: [], officers: [],
        supervisorSearch: "", officerSearch: "",
        infoModalOpen: false, employeeModalOpen: false, deleteModalOpen: false,
        employeeModalMode: "add",
        infoForm: { name: "", phone: "", email: "", address: "", kadis_name: "", kadis_nip: "" },
        employeeForm: { id: null, position: "field_officer", name: "", nip: "", phone: "", email: "", status: "active" },
        deleteTarget: null,
        
        init() {
            try { this.supervisors = JSON.parse(document.getElementById("instansi-supervisors-data").textContent); } catch(e) { this.supervisors = []; }
            try { this.officers = JSON.parse(document.getElementById("instansi-officers-data").textContent); } catch(e) { this.officers = []; }
        },
        get filteredSupervisors() { return this.supervisors; },
        get filteredOfficers() { return this.officers; },
        openAddSupervisor() { this.employeeModalOpen = true; },
        openAddOfficer() { this.employeeModalOpen = true; },
        openEdit(p, pos) { this.employeeModalOpen = true; },
        confirmDelete(p, pos) { this.deleteModalOpen = true; },
        get employeeModalTitle() { return "Edit/Tambah Pegawai"; },
        closeAll() { this.infoModalOpen = false; this.employeeModalOpen = false; this.deleteModalOpen = false; }
    }'>
    
    <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-6">

        {{-- ── Header (Wireframe) ── --}}
        <div class="mb-6">
            <div class="inline-flex items-center gap-1.5 text-sm mb-2">
                <div class="w-4 h-4 bg-gray-300 rounded-sm"></div>
                <span class="bg-gray-200 text-transparent rounded w-32">Kembali ke Dashboard</span>
            </div>
            <h1 class="text-2xl font-bold bg-gray-300 text-transparent rounded w-48 mb-1">Kelola Instansi</h1>
            <p class="text-sm bg-gray-200 text-transparent rounded w-64">Manajemen data instansi dan petugas</p>
        </div>

        <div class="space-y-5">
            {{-- ── Informasi Instansi (Wireframe) ── --}}
            <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-sm font-bold bg-gray-300 text-transparent rounded w-40 flex items-center gap-2">Informasi Instansi</h2>
                    <div class="bg-gray-200 text-transparent rounded w-20 h-8"></div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-4">
                    @foreach(['Nama Instansi', 'Kepala Dinas', 'NIP Kadis', 'Supervisor', 'Telepon', 'Email', 'Alamat'] as $item)
                    <div>
                        <p class="text-xs bg-gray-200 text-transparent rounded w-20 mb-1">{{ $item }}</p>
                        <p class="text-sm font-bold bg-gray-300 text-transparent rounded w-48">Placeholder Text</p>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- ── Daftar Supervisor & Petugas (Wireframe) ── --}}
            @foreach(['Daftar Supervisor', 'Daftar Petugas'] as $title)
            <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-sm font-bold bg-gray-300 text-transparent rounded w-40">{{ $title }}</h2>
                    <div class="w-32 h-10 bg-gray-200 rounded-xl"></div>
                </div>
                <div class="w-full h-12 bg-gray-50 border-2 border-dashed border-gray-200 rounded-xl mb-4"></div>
                <div class="w-full h-40 bg-gray-50 border-2 border-dashed border-gray-200 rounded-xl"></div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- ════ MODALS (Wireframe) ════ --}}
    <template x-teleport="body">
        <div x-show="infoModalOpen || employeeModalOpen || deleteModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/20">
            <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 shadow-xl w-full max-w-lg p-6">
                <div class="w-full h-6 bg-gray-300 rounded mb-6"></div>
                <div class="space-y-4">
                    <div class="w-full h-10 bg-gray-100 rounded-xl border-2 border-dashed border-gray-200"></div>
                    <div class="w-full h-10 bg-gray-100 rounded-xl border-2 border-dashed border-gray-200"></div>
                    <div class="w-full h-10 bg-gray-100 rounded-xl border-2 border-dashed border-gray-200"></div>
                </div>
                <div class="flex gap-3 mt-8">
                    <div class="flex-1 h-12 bg-gray-200 rounded-xl"></div>
                    <div class="flex-1 h-12 bg-gray-300 rounded-xl"></div>
                </div>
            </div>
        </div>
    </template>
</div>

<style>
.input-field-wireframe { 
    width: 100%; padding: .75rem 1rem; border-radius: .75rem; 
    border: 2px dashed #D1D5DB; background: #F9FAFB; color: transparent; 
}
[x-cloak] { display:none !important; }
</style>
@endsection