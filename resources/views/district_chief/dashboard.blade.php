@extends('layouts.app')
@section('title', 'Dashboard Camat — ' . $districtName)

@section('content')

@php
// Variabel config tetap dipertahankan agar Blade tidak error,
// namun warna/labelnya akan diabaikan dan diganti dengan style wireframe.
$priorityConfig = [
    'critical' => ['label' => 'Darurat'],
    'high'     => ['label' => 'Tinggi'],
    'medium'   => ['label' => 'Sedang'],
    'low'      => ['label' => 'Rendah'],
];
$statusConfig = [
    'pending'               => ['label' => 'Belum Ditugaskan'],
    'in_progress'           => ['label' => 'Diproses'],
    'waiting_for_materials' => ['label' => 'Menunggu Material'],
    'under_review'          => ['label' => 'Ditinjau'],
    'completed'             => ['label' => 'Selesai'],
];
@endphp

{{-- ════ HERO HEADER (Wireframe) ════ --}}
<div class="bg-gray-100 border-b-2 border-dashed border-gray-300">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-20 pb-8">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold bg-gray-300 text-transparent rounded w-64 mb-2">Dashboard Camat</h1>
                <p class="text-sm bg-gray-200 text-transparent rounded w-80">Pantau performa dan laporan kecamatan secara real-time</p>
            </div>
            <div class="shrink-0 text-right bg-white border-2 border-dashed border-gray-300 rounded-2xl px-4 py-3">
                <p class="text-xs bg-gray-200 text-transparent rounded w-24 ml-auto mb-1">Selamat datang,</p>
                <p class="text-sm font-bold bg-gray-300 text-transparent rounded w-32 ml-auto mb-1">{{ $user->name }}</p>
                <p class="text-xs bg-gray-200 text-transparent rounded w-16 ml-auto">Camat</p>
            </div>
        </div>
    </div>
</div>

<div class="bg-white min-h-[calc(100vh-68px)] pb-10 border-t border-gray-200">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">

        {{-- ════ KPI ROW 1 (Wireframe) ════ --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-5 mb-4">
            @foreach(['Total Laporan', 'Sedang Diproses', 'Selesai Bulan Ini', 'Terlambat'] as $lbl)
            <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-4 sm:p-5">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-9 h-9 rounded-xl bg-gray-200 flex items-center justify-center">
                        <div class="w-4 h-4 bg-gray-300 rounded-sm"></div>
                    </div>
                    <div class="w-10 h-4 bg-gray-200 rounded"></div>
                </div>
                <p class="text-2xl sm:text-3xl font-bold bg-gray-300 text-transparent rounded w-16 mb-1">00</p>
                <p class="text-xs bg-gray-200 text-transparent rounded w-24">{{ $lbl }}</p>
            </div>
            @endforeach
        </div>

        {{-- ════ KPI ROW 2 (Warna disamarkan) ════ --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-5">
            @foreach(['Rata-rata Waktu Selesai', 'Tingkat Kepuasan', 'Tingkat Kepatuhan', 'SLA Compliance'] as $lbl)
            <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-4 sm:p-5">
                <p class="text-xs bg-gray-200 text-transparent rounded w-32 mb-2">{{ $lbl }}</p>
                <p class="text-2xl sm:text-3xl font-bold bg-gray-300 text-transparent rounded w-20">000</p>
            </div>
            @endforeach
        </div>

        {{-- ════ AKSI CEPAT (Wireframe) ════ --}}
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5 mb-5">
            <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-32 mb-4">Aksi Cepat</h2>
            <div class="grid grid-cols-3 gap-3">
                @foreach (['Komparasi Instansi', 'Rekomendasi', 'Peta Kabupaten'] as $lbl)
                <div class="flex items-center gap-3 px-4 py-3.5 rounded-xl border-2 border-dashed border-gray-200 bg-gray-50">
                    <div class="w-8 h-8 rounded-lg bg-gray-200 flex items-center justify-center shrink-0">
                        <div class="w-4 h-4 bg-gray-300 rounded-sm"></div>
                    </div>
                    <div>
                        <p class="text-sm font-semibold bg-gray-300 text-transparent rounded w-32 mb-1">{{ $lbl }}</p>
                        <p class="text-xs bg-gray-200 text-transparent rounded w-24">Sub text placeholder</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- ════ MAIN GRID (Wireframe) ════ --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

            {{-- ── KOLOM KIRI (2/3) ── --}}
            <div class="lg:col-span-2 space-y-5">

                {{-- Grafik Bar 6 Bulan --}}
                <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5">
                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-64">Laporan Performa Kecamatan</h2>
                        <div class="w-20 h-4 bg-gray-200 rounded"></div>
                    </div>
                    <div class="w-full h-56 bg-gray-50 rounded-xl border-2 border-dashed border-gray-200 flex items-center justify-center">
                        <span class="text-gray-400 text-sm font-semibold tracking-widest uppercase">CHART PLACEHOLDER</span>
                    </div>
                </div>

                {{-- Kategori Masalah Terbanyak --}}
                <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5">
                    <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-56 mb-4">Kategori Masalah Terbanyak</h2>
                    <div class="space-y-4">
                        @foreach ($kategoriStats as $kat)
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-semibold bg-gray-200 text-transparent rounded w-40">{{ $kat->name }}</span>
                                <div class="text-right flex items-center gap-2">
                                    <span class="text-xs bg-gray-200 text-transparent rounded w-16">00 laporan</span>
                                    <span class="text-sm font-bold bg-gray-300 text-transparent rounded w-8">0%</span>
                                </div>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div class="h-2 rounded-full bg-gray-300" style="width: {{ rand(30, 90) }}%"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Tren Bulanan (Line Chart) --}}
                <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5">
                    <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-40 mb-5">Tren Bulanan</h2>
                    <div class="w-full h-48 bg-gray-50 rounded-xl border-2 border-dashed border-gray-200 flex items-center justify-center">
                        <span class="text-gray-400 text-sm font-semibold tracking-widest uppercase">LINE CHART PLACEHOLDER</span>
                    </div>
                </div>

            </div>

            {{-- ── KOLOM KANAN (1/3) ── --}}
            <div class="space-y-5">

                {{-- Profil Camat --}}
                <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-gray-200 mx-auto mb-3"></div>
                    <h3 class="text-sm font-bold bg-gray-300 text-transparent rounded w-32 mx-auto mb-1">{{ $user->name }}</h3>
                    <p class="text-xs bg-gray-200 text-transparent rounded w-24 mx-auto mb-1">NIP: 00000</p>
                    <p class="text-xs font-medium bg-gray-200 text-transparent rounded w-16 mx-auto">Camat</p>

                    <div class="border-t-2 border-dashed border-gray-200 mt-4 pt-4 text-left space-y-3">
                        <div>
                            <p class="text-xs bg-gray-200 text-transparent rounded w-16 mb-1">Wilayah</p>
                            <p class="text-sm font-bold bg-gray-300 text-transparent rounded w-40">Kecamatan {{ $districtName }}</p>
                        </div>
                        <div>
                            <p class="text-xs bg-gray-200 text-transparent rounded w-24 mb-1">Menjabat sejak</p>
                            <p class="text-sm font-semibold bg-gray-300 text-transparent rounded w-16">Tahun</p>
                        </div>
                    </div>
                </div>

                {{-- Laporan Perlu Perhatian --}}
                <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-sm font-bold bg-gray-300 text-transparent rounded w-48">Laporan Perlu Perhatian</h2>
                        <div class="w-16 h-4 bg-gray-200 rounded"></div>
                    </div>

                    @if ($urgentReports->count() > 0)
                    <div class="space-y-3">
                        @foreach ($urgentReports as $report)
                        <div class="block p-3.5 rounded-xl border-2 border-dashed border-gray-200 bg-gray-50">
                            <div class="flex items-start gap-2 mb-1">
                                <div class="w-2 h-2 rounded-full bg-gray-300 shrink-0 mt-1"></div>
                                <p class="text-xs bg-gray-200 text-transparent rounded w-20">{{ $report->code }}</p>
                            </div>
                            <p class="text-sm font-bold bg-gray-300 text-transparent rounded w-full h-4 mb-1 ml-4"></p>
                            <p class="text-xs bg-gray-200 text-transparent rounded w-3/4 h-3 mb-2 ml-4"></p>
                            <div class="flex flex-wrap gap-1.5 ml-4">
                                <span class="text-xs px-2 py-0.5 rounded-full bg-gray-200 text-transparent w-20 h-4"></span>
                                <span class="text-xs px-2 py-0.5 rounded-full bg-gray-200 text-transparent w-16 h-4"></span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-8">
                        <div class="w-8 h-8 bg-gray-200 rounded-full mx-auto mb-2"></div>
                        <p class="text-sm bg-gray-300 text-transparent rounded w-32 mx-auto">Tidak ada laporan</p>
                    </div>
                    @endif
                </div>

                {{-- Top Petugas Bulan Ini --}}
                <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5">
                    <h2 class="text-sm font-bold bg-gray-300 text-transparent rounded w-48 mb-4">Top Petugas Bulan Ini</h2>
                    
                    @if ($topOfficers->count() > 0)
                    <div class="space-y-4">
                        @foreach ($topOfficers as $idx => $officer)
                        <div class="flex items-center gap-3">
                            <span class="bg-gray-200 text-transparent rounded w-6 h-4 shrink-0">#</span>
                            <div class="w-9 h-9 rounded-full bg-gray-200 shrink-0"></div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold bg-gray-300 text-transparent rounded w-32 h-4 mb-1">{{ $officer->name }}</p>
                                <p class="text-xs bg-gray-200 text-transparent rounded w-24 h-3 mb-1">00/00 tugas</p>
                                <p class="text-xs bg-gray-200 text-transparent rounded w-20 h-3">00% kepuasan</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-sm bg-gray-300 text-transparent rounded w-40 mx-auto py-4 text-center">Belum ada data bulan ini</p>
                    @endif
                </div>

                {{-- Periode Laporan --}}
                <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5">
                    <h2 class="text-sm font-bold bg-gray-300 text-transparent rounded w-32 mb-4">Periode Laporan</h2>
                    <p class="text-lg font-bold bg-gray-300 text-transparent rounded w-32 mx-auto mb-1">Bulan Tahun</p>
                    <p class="text-xs bg-gray-200 text-transparent rounded w-20 mx-auto mb-4">Periode aktif</p>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between px-4 py-3 rounded-xl border-2 border-dashed border-gray-200 bg-gray-50">
                            <div>
                                <p class="text-xs bg-gray-200 text-transparent rounded w-16 mb-1">Bulan Ini</p>
                                <p class="text-xl font-bold bg-gray-300 text-transparent rounded w-10">000</p>
                            </div>
                            <div class="w-5 h-5 bg-gray-300 rounded"></div>
                        </div>
                        <div class="flex items-center justify-between px-4 py-3 rounded-xl border-2 border-dashed border-gray-200 bg-gray-50">
                            <div>
                                <p class="text-xs bg-gray-200 text-transparent rounded w-16 mb-1">Bulan Lalu</p>
                                <p class="text-xl font-bold bg-gray-300 text-transparent rounded w-10">000</p>
                            </div>
                            <div class="w-5 h-5 bg-gray-300 rounded"></div>
                        </div>
                        <div class="px-4 py-3 rounded-xl border-2 border-dashed border-gray-200 bg-gray-50">
                            <p class="text-xs bg-gray-200 text-transparent rounded w-24 mb-1">Rata-rata per Bulan</p>
                            <p class="text-xl font-bold bg-gray-300 text-transparent rounded w-12">000</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection