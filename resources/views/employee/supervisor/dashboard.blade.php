@extends('layouts.app')
@section('title', 'Dashboard Kepala Dinas — SILABU')

@section('content')

{{-- ════ HERO HEADER (Wireframe) ════ --}}
<div class="bg-gray-100 border-b-2 border-dashed border-gray-300">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-20 pb-8">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold bg-gray-300 text-transparent rounded w-64 mb-2">Dashboard Kepala Dinas</h1>
                <p class="text-sm bg-gray-200 text-transparent rounded w-80">Pantau performa dan laporan dinas secara real-time</p>
            </div>
            <div class="shrink-0 text-right bg-white border-2 border-dashed border-gray-300 rounded-2xl px-4 py-3">
                <p class="text-xs bg-gray-200 text-transparent rounded w-24 ml-auto mb-1">Selamat datang,</p>
                <p class="text-sm font-bold bg-gray-300 text-transparent rounded w-32 ml-auto mb-1">{{ $user->name }}</p>
                <p class="text-xs bg-gray-200 text-transparent rounded w-20 ml-auto">Kepala Dinas</p>
            </div>
        </div>
    </div>
</div>

<div class="bg-white min-h-[calc(100vh-68px)] pb-10 border-t border-gray-200">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">

        {{-- ════ KPI ROW 1 (Wireframe) ════ --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-5 mb-4">
            @foreach (['Total Laporan', 'Sedang Diproses', 'Selesai Bulan Ini', 'Terlambat'] as $lbl)
            <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-4 sm:p-5">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-9 h-9 rounded-xl bg-gray-200 flex items-center justify-center">
                        <div class="w-5 h-5 bg-gray-300 rounded-sm"></div>
                    </div>
                </div>
                <p class="text-2xl sm:text-3xl font-bold bg-gray-300 text-transparent rounded w-16 mb-1">000</p>
                <p class="text-xs bg-gray-200 text-transparent rounded w-24">{{ $lbl }}</p>
            </div>
            @endforeach
        </div>

        {{-- ════ KPI ROW 2 (Wireframe) ════ --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-5">
            @foreach(['Rata-rata Waktu', 'Tingkat Kepuasan', 'Tingkat Kepatuhan', 'SLA Compliance'] as $lbl)
            <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-4 sm:p-5">
                <p class="text-xs bg-gray-200 text-transparent rounded w-32 mb-2">{{ $lbl }}</p>
                <p class="text-2xl sm:text-3xl font-bold bg-gray-300 text-transparent rounded w-20">000</p>
            </div>
            @endforeach
        </div>

        {{-- ════ AKSI CEPAT (Wireframe) ════ --}}
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5 mb-5">
            <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-32 mb-4">Aksi Cepat</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                @foreach (['Semua Laporan', 'Penugasan', 'Peta Sebaran', 'Performa'] as $lbl)
                <div class="flex items-center gap-3 px-4 py-3.5 rounded-xl border-2 border-dashed border-gray-200 bg-gray-50">
                    <div class="w-8 h-8 rounded-lg bg-gray-200 flex items-center justify-center shrink-0">
                        <div class="w-4 h-4 bg-gray-300 rounded-sm"></div>
                    </div>
                    <div>
                        <p class="text-sm font-semibold bg-gray-300 text-transparent rounded w-24 mb-1">{{ $lbl }}</p>
                        <p class="text-xs bg-gray-200 text-transparent rounded w-20">Placeholder</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- ════ MAIN GRID (Wireframe) ════ --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <div class="lg:col-span-2 space-y-5">
                {{-- Grafik Performa Dinas --}}
                <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5">
                    <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-64 mb-5">Laporan Performa Dinas</h2>
                    <div class="w-full h-56 bg-gray-50 border-2 border-dashed border-gray-200 rounded-xl flex items-center justify-center text-gray-400 font-semibold uppercase tracking-widest">
                        CHART PLACEHOLDER
                    </div>
                </div>

                {{-- Statistik Kategori --}}
                <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5">
                    <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-48 mb-4">Statistik per Kategori</h2>
                    <div class="space-y-4">
                        @foreach (range(1, 3) as $i)
                        <div>
                            <div class="flex justify-between items-baseline mb-1.5">
                                <span class="text-sm bg-gray-200 text-transparent rounded w-32">Kategori Placeholder</span>
                                <span class="text-xs bg-gray-200 text-transparent rounded w-16">00/00</span>
                            </div>
                            <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full bg-gray-300 rounded-full" style="width: {{ rand(40, 90) }}%"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="space-y-5">
                {{-- Profil --}}
                <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-gray-200 mx-auto mb-3"></div>
                    <h3 class="text-sm font-bold bg-gray-300 text-transparent rounded w-32 mx-auto mb-1">Nama Kepala Dinas</h3>
                    <p class="text-xs bg-gray-200 text-transparent rounded w-24 mx-auto mb-1">NIP: 00000</p>
                    <p class="text-xs font-medium bg-gray-200 text-transparent rounded w-20 mx-auto">Kepala Dinas</p>
                </div>

                {{-- Laporan Perhatian --}}
                <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5">
                    <h2 class="text-sm font-bold bg-gray-300 text-transparent rounded w-48 mb-4">Laporan Perlu Perhatian</h2>
                    <div class="space-y-3">
                        @foreach (range(1, 2) as $i)
                        <div class="p-3.5 rounded-xl border-2 border-dashed border-gray-200 bg-gray-50">
                            <div class="w-20 h-3 bg-gray-200 rounded mb-2"></div>
                            <div class="w-full h-4 bg-gray-300 rounded mb-1"></div>
                            <div class="w-1/2 h-3 bg-gray-200 rounded"></div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Top Petugas --}}
                <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5">
                    <h2 class="text-sm font-bold bg-gray-300 text-transparent rounded w-40 mb-4">Top Petugas</h2>
                    <div class="space-y-4">
                        @foreach (range(1, 3) as $i)
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-gray-200 shrink-0"></div>
                            <div class="flex-1">
                                <div class="w-24 h-4 bg-gray-300 rounded mb-1"></div>
                                <div class="w-16 h-3 bg-gray-200 rounded"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection