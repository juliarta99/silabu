@extends('layouts.app')
@section('title', 'Daftar Laporan — Kecamatan ' . $districtName)

@section('content')

<div class="bg-white min-h-[calc(100vh-68px)] py-16 border-t-2 border-dashed border-gray-200">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 pt-6">

        {{-- ── Header (Wireframe) ── --}}
        <div class="flex items-start justify-between gap-4 mb-6">
            <div>
                <a href="{{ route('district-chief.dashboard') }}"
                   class="inline-flex items-center gap-1.5 text-sm mb-2">
                    <div class="w-3 h-3 bg-gray-300 rounded-sm"></div>
                    <span class="bg-gray-200 text-transparent rounded w-32">Kembali ke Dashboard</span>
                </a>
                <h1 class="text-2xl font-bold bg-gray-300 text-transparent rounded w-48 mb-1">Daftar Laporan</h1>
                <p class="text-sm bg-gray-200 text-transparent rounded w-64">Monitoring laporan Kecamatan {{ $districtName }}</p>
            </div>
        </div>

        {{-- ── Stat Cards (Wireframe) ── --}}
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-2 mb-5">
            @foreach (['Total Laporan', 'Belum Ditugaskan', 'Diproses', 'Selesai', 'Terlambat'] as $lbl)
            <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-3 sm:p-4 last:col-span-2 sm:last:col-span-1">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-[10px] sm:text-xs bg-gray-200 text-transparent rounded w-20">{{ $lbl }}</p>
                    <div class="w-7 h-7 rounded-lg bg-gray-200 flex items-center justify-center shrink-0"></div>
                </div>
                <p class="text-xl sm:text-2xl font-bold bg-gray-300 text-transparent rounded w-12">000</p>
            </div>
            @endforeach
        </div>

        {{-- ── Filter (Wireframe) ── --}}
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-4 mb-5">
            <p class="text-sm font-bold bg-gray-300 text-transparent rounded w-32 mb-3 flex items-center gap-2">Filter & Pencarian</p>
            <form method="GET" action="{{ route('district-chief.reports.index') }}">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 mb-3">
                    <input type="text" placeholder="Cari laporan..." class="col-span-2 sm:col-span-1 input-field-wireframe">
                    <select class="input-field-wireframe"><option>Status</option></select>
                    <select class="input-field-wireframe"><option>Prioritas</option></select>
                    <select class="input-field-wireframe"><option>Kategori</option></select>
                </div>
                <div class="flex items-center justify-between">
                    <p class="text-xs bg-gray-200 text-transparent rounded w-32">Hasil: 0 laporan</p>
                </div>
            </form>
        </div>

        {{-- ── List Laporan (Wireframe) ── --}}
        @if ($reports->count() > 0)
        <div class="flex flex-col gap-3 mb-5">
            @foreach ($reports as $report)
            <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 overflow-hidden">
                <div class="flex">
                    <div class="w-20 sm:w-24 shrink-0 bg-gray-200 min-h-[110px] border-r-2 border-dashed border-gray-300 flex items-center justify-center">
                        <div class="w-6 h-6 bg-gray-300 rounded-sm"></div>
                    </div>
                    <div class="flex-1 min-w-0 p-4">
                        <div class="mb-1.5">
                            <div class="text-sm font-bold bg-gray-300 text-transparent rounded w-3/4 mb-1">
                                {{ $report->title }}
                            </div>
                            <p class="text-xs bg-gray-200 text-transparent rounded w-20">{{ $report->code }}</p>
                        </div>
                        <div class="flex flex-wrap gap-1.5 mb-2.5">
                            <span class="text-xs px-2 py-0.5 rounded-full bg-gray-200 text-transparent">Status Badge</span>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-gray-200 text-transparent">Priority</span>
                        </div>
                        <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs mb-2">
                            <span class="bg-gray-200 text-transparent rounded w-24">Pelapor/Tanggal</span>
                        </div>
                        <div class="flex items-center justify-between gap-2 mt-3 pt-2 border-t-2 border-dashed border-gray-200">
                            <div class="bg-gray-200 text-transparent rounded w-32">Petugas list</div>
                            <div class="bg-gray-300 text-transparent rounded w-20">Lihat Detail</div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-16 bg-white rounded-2xl border-2 border-dashed border-gray-300">
            <div class="w-12 h-12 bg-gray-200 rounded-full mx-auto mb-3"></div>
            <p class="text-sm font-semibold bg-gray-300 text-transparent rounded w-48 mx-auto mb-1">Tidak ada laporan ditemukan</p>
        </div>
        @endif

    </div>
</div>

<style>
.input-field-wireframe { 
    width: 100%; 
    padding: .75rem 1rem; 
    border-radius: .75rem; 
    border: 2px dashed #D1D5DB; 
    background: #F9FAFB; 
    color: transparent; 
    outline: none; 
}
</style>
@endsection