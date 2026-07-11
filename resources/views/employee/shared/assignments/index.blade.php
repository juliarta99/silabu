@extends('layouts.app')
@section('title', 'Penugasan Petugas — SILABU')

@section('content')

<script type="application/json" id="assignment-reports-data">{!! json_encode($reportsData, JSON_HEX_TAG) !!}</script>
<script type="application/json" id="assignment-officers-data">{!! json_encode($officersData, JSON_HEX_TAG) !!}</script>

<div class="bg-white min-h-[calc(100vh-68px)] py-16 border-t-2 border-dashed border-gray-200"
    x-data="{
        allReports: [], allOfficers: [],
        reportSearch: '', reportPage: 1, reportPerPage: 5,
        officerSearch: '', officerPage: 1, officerPerPage: 5,
        selectedReport: null, selectedOfficers: [], priority: '', estDays: 3, notes: '',
        
        init() {
            try { this.allReports = JSON.parse(document.getElementById('assignment-reports-data').textContent); } catch (e) { this.allReports = []; }
            try { this.allOfficers = JSON.parse(document.getElementById('assignment-officers-data').textContent); } catch (e) { this.allOfficers = []; }
        },
        selectReport(report) { this.selectedReport = report; },
        toggleOfficer(empId) { /* Logic tetap sama */ },
        isSelected(empId) { return false; },
        get filteredReports() { return this.allReports; },
        get paginatedReports() { return this.allReports.slice(0, 5); },
        get filteredOfficers() { return this.allOfficers; },
        get paginatedOfficers() { return this.allOfficers.slice(0, 5); },
        get newOfficers() { return []; },
        get estimasiLabel() { return '0 hari kerja'; }
    }">
    
    <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-6">

        {{-- ── Header (Wireframe) ── --}}
        <div class="mb-6">
            <div class="inline-flex items-center gap-1.5 text-sm mb-2">
                <div class="w-4 h-4 bg-gray-300 rounded-sm"></div>
                <span class="bg-gray-200 text-transparent rounded w-32">Kembali ke Dashboard</span>
            </div>
            <h1 class="text-2xl font-bold bg-gray-300 text-transparent rounded w-48 mb-1">Penugasan Petugas</h1>
            <p class="text-sm bg-gray-200 text-transparent rounded w-64">Monitoring seluruh penugasan petugas</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <div class="lg:col-span-2 space-y-5">
                
                {{-- ── Pilih Laporan (Wireframe) ── --}}
                <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5">
                    <h2 class="text-sm font-bold bg-gray-300 text-transparent rounded w-32 mb-4">Pilih Laporan</h2>
                    <div class="w-full h-10 bg-gray-100 rounded-xl border-2 border-dashed border-gray-200 mb-3"></div>
                    <div class="space-y-3">
                        @foreach (range(1, 3) as $i)
                        <div class="h-20 bg-gray-50 border-2 border-dashed border-gray-200 rounded-xl"></div>
                        @endforeach
                    </div>
                </div>

                {{-- ── Pilih Petugas (Wireframe) ── --}}
                <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5">
                    <h2 class="text-sm font-bold bg-gray-300 text-transparent rounded w-32 mb-4">Pilih Petugas</h2>
                    <div class="w-full h-10 bg-gray-100 rounded-xl border-2 border-dashed border-gray-200 mb-4"></div>
                    <div class="space-y-3">
                        @foreach (range(1, 3) as $i)
                        <div class="h-16 bg-gray-50 border-2 border-dashed border-gray-200 rounded-xl"></div>
                        @endforeach
                    </div>
                </div>

                {{-- ── Detail Penugasan (Wireframe) ── --}}
                <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5">
                    <h2 class="text-sm font-bold bg-gray-300 text-transparent rounded w-32 mb-4">Detail Penugasan</h2>
                    <div class="space-y-4">
                        <div class="w-full h-10 bg-gray-100 rounded-xl border-2 border-dashed border-gray-200"></div>
                        <div class="w-full h-10 bg-gray-100 rounded-xl border-2 border-dashed border-gray-200"></div>
                        <div class="w-full h-24 bg-gray-100 rounded-xl border-2 border-dashed border-gray-200"></div>
                    </div>
                </div>
            </div>

            {{-- ── Kolom Kanan: Ringkasan (Wireframe) ── --}}
            <div class="lg:sticky lg:top-24 self-start">
                <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5">
                    <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-40 mb-4">Ringkasan Penugasan</h2>
                    <div class="mb-4 pb-4 border-b-2 border-dashed border-gray-200">
                        <div class="w-full h-16 bg-gray-100 rounded-xl border-2 border-dashed border-gray-200"></div>
                    </div>
                    <div class="mb-4 pb-4 border-b-2 border-dashed border-gray-200">
                        <div class="w-full h-16 bg-gray-100 rounded-xl border-2 border-dashed border-gray-200"></div>
                    </div>
                    <div class="h-12 bg-gray-300 rounded-xl mt-6"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.input-field-wireframe { 
    width: 100%; padding: .75rem 1rem; border-radius: .75rem; 
    border: 2px dashed #D1D5DB; background: #F9FAFB; color: transparent; 
}
[x-cloak] { display:none !important; }
</style>
@endsection