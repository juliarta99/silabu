@extends('layouts.app')
@section('title', 'Dashboard Eksekutif — SILABU (Wireframe)')

@section('content')

@php
// Variabel bawaan dipertahankan untuk mengamankan loop dan fungsionalitas, 
// namun output visualnya disamarkan menjadi wireframe di bagian render.
$presets = [
    ''           => 'Semua Periode',
    'today'      => 'Hari Ini',
    '7days'      => '7 Hari Terakhir',
    '30days'     => '30 Hari Terakhir',
    'this_month' => 'Bulan Ini',
    'last_month' => 'Bulan Lalu',
    'this_year'  => 'Tahun Ini',
    'custom'     => 'Kustom...',
];
@endphp

{{-- ════ HERO (Wireframe) ════ --}}
<div class="bg-gray-800 border-b-2 border-dashed border-gray-600">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-20 pb-8">
        <div class="flex items-start justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5 mb-2">
                    <div class="w-6 h-6 bg-gray-600 rounded-sm shrink-0"></div>
                    <h1 class="text-xl sm:text-2xl font-bold bg-gray-600 text-transparent rounded w-64">Dashboard Eksekutif</h1>
                </div>
                <p class="text-sm bg-gray-700 text-transparent rounded w-48">Kabupaten Badung — SILABU Analytics</p>
            </div>
            {{-- Profil Bupati --}}
            <div class="shrink-0 text-right bg-gray-700/50 border border-dashed border-gray-600 rounded-2xl px-4 py-3">
                <p class="text-xs bg-gray-600 text-transparent rounded w-20 ml-auto mb-1">Selamat datang,</p>
                <p class="text-sm font-bold bg-gray-500 text-transparent rounded w-32 ml-auto mb-1">Nama Bupati</p>
                <p class="text-xs bg-gray-600 text-transparent rounded w-36 ml-auto">Bupati Badung • Periode</p>
            </div>
        </div>
    </div>
</div>

<div class="bg-gray-100 min-h-[calc(100vh-68px)] py-10"
     x-data="{ showCustomDate: {{ ($activePreset === 'custom' || ($dateFrom && !$activePreset)) ? 'true' : 'false' }} }">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">

        {{-- ════ Filter Periode (Wireframe) ════ --}}
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 shadow-sm p-4 -mt-3 mb-8 relative z-10">
            <form method="GET" action="{{ route('regent.dashboard') }}" class="flex flex-wrap items-end gap-3">

                {{-- Preset --}}
                <div class="flex-1 min-w-[160px]">
                    <label class="block text-xs font-medium bg-gray-300 text-transparent rounded w-16 mb-1.5">Periode</label>
                    <select name="preset"
                            class="w-full px-3 py-2.5 rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 text-sm text-transparent outline-none cursor-pointer"
                            x-on:change="
                                showCustomDate = ($event.target.value === 'custom');
                                if ($event.target.value !== 'custom') $el.form.submit();
                            ">
                        @foreach ($presets as $val => $lbl)
                        <option value="{{ $val }}" {{ $activePreset === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Custom date --}}
                <div x-show="showCustomDate" x-cloak class="flex items-end gap-2 flex-wrap">
                    <div>
                        <label class="block text-xs font-medium bg-gray-300 text-transparent rounded w-10 mb-1.5">Dari</label>
                        <input type="date" name="date_from" value="{{ $dateFrom ?? '' }}" max="{{ date('Y-m-d') }}"
                               class="px-3 py-2.5 rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 text-sm text-transparent outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium bg-gray-300 text-transparent rounded w-12 mb-1.5">Sampai</label>
                        <input type="date" name="date_to" value="{{ $dateTo ?? '' }}" max="{{ date('Y-m-d') }}"
                               class="px-3 py-2.5 rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 text-sm text-transparent outline-none">
                    </div>
                    <button type="submit"
                            class="px-4 py-2.5 rounded-xl bg-gray-300 border-2 border-dashed border-gray-400 text-transparent text-sm font-semibold">
                        Terapkan
                    </button>
                </div>

                {{-- Info periode + reset --}}
                <div class="flex items-center gap-3 ml-auto">
                    <div class="text-right">
                        <p class="text-[10px] bg-gray-200 text-transparent rounded w-24 ml-auto mb-1">Menampilkan data</p>
                        <p class="text-xs font-semibold bg-gray-300 text-transparent rounded w-32 ml-auto">Label Periode</p>
                    </div>
                </div>

            </form>
        </div>

        {{-- ════ KPI Cards (Wireframe) ════ --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 -mt-5 mb-5">
            @foreach (['Total Laporan', 'Selesai Bulan Ini', 'Sedang Diproses', 'Tingkat Kepuasan'] as $kpiTitle)
            <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-4 sm:p-5">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-xs bg-gray-200 text-transparent rounded w-24">{{ $kpiTitle }}</p>
                    <div class="w-8 h-8 rounded-xl bg-gray-200 flex items-center justify-center">
                        <div class="w-4 h-4 bg-gray-300 rounded"></div>
                    </div>
                </div>
                <p class="text-2xl sm:text-3xl font-bold bg-gray-300 text-transparent rounded w-20 mb-2">00,000</p>
                <p class="text-xs bg-gray-200 text-transparent rounded w-28">↗ 00% vs bulan lalu</p>
            </div>
            @endforeach
        </div>

        {{-- ════ AKSI CEPAT (Wireframe) ════ --}}
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5 mb-5">
            <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-28 mb-4">Aksi Cepat</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                @foreach (['Komparasi Instansi', 'Rekomendasi Prioritas', 'Peta Kabupaten'] as $actionTitle)
                <div class="flex items-center gap-3 px-4 py-3.5 rounded-xl border-2 border-dashed border-gray-200 bg-gray-50">
                    <div class="w-8 h-8 rounded-lg bg-gray-200 flex items-center justify-center shrink-0">
                        <div class="w-4 h-4 bg-gray-300 rounded"></div>
                    </div>
                    <div class="w-full">
                        <p class="text-sm font-semibold bg-gray-300 text-transparent rounded w-32 mb-1">{{ $actionTitle }}</p>
                        <p class="text-xs bg-gray-200 text-transparent rounded w-24">Sub keterangan</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- ════ MAIN GRID (Wireframe) ════ --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5">

            {{-- Top Performing OPD --}}
            <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 bg-gray-300 rounded shrink-0"></div>
                        <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-44">Top Performing OPD</h2>
                    </div>
                    <div class="bg-gray-200 text-transparent rounded w-20 text-xs">Lihat Semua →</div>
                </div>
                <div class="space-y-4">
                    @foreach (range(1, 3) as $idx)
                    <div class="border-2 border-dashed border-gray-200 rounded-xl p-4">
                        <div class="flex items-start justify-between gap-2 mb-2">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-xl bg-gray-300 flex items-center justify-center shrink-0"></div>
                                <div>
                                    <p class="text-[10px] bg-gray-200 text-transparent rounded w-16 mb-1">#0 OPD</p>
                                    <p class="text-sm font-bold bg-gray-300 text-transparent rounded w-40">Nama Instansi Daerah</p>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="text-sm font-bold bg-gray-300 text-transparent rounded w-10 ml-auto mb-1">00%</p>
                                <p class="text-[10px] bg-gray-200 text-transparent rounded w-14">Completion</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-4 gap-2 text-center text-xs mb-2.5">
                            <div><p class="bg-gray-200 text-transparent rounded mx-auto w-8 mb-1">Total</p><p class="bg-gray-300 text-transparent rounded mx-auto w-6">00</p></div>
                            <div><p class="bg-gray-200 text-transparent rounded mx-auto w-10 mb-1">Selesai</p><p class="bg-gray-300 text-transparent rounded mx-auto w-6">00</p></div>
                            <div><p class="bg-gray-200 text-transparent rounded mx-auto w-12 mb-1">Rata-rata</p><p class="bg-gray-300 text-transparent rounded mx-auto w-8">0 hari</p></div>
                            <div><p class="bg-gray-200 text-transparent rounded mx-auto w-12 mb-1">Kepuasan</p><p class="bg-gray-300 text-transparent rounded mx-auto w-8">00%</p></div>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-1.5">
                            <div class="h-1.5 rounded-full bg-gray-400 w-3/4"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- OPD Perlu Perhatian --}}
            <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 bg-gray-300 rounded shrink-0"></div>
                        <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-44">OPD Perlu Perhatian</h2>
                    </div>
                    <div class="bg-gray-200 text-transparent rounded w-28 text-xs">Lihat Rekomendasi →</div>
                </div>

                <div class="space-y-4">
                    @foreach (range(1, 3) as $idx)
                    <div class="border-2 border-dashed border-gray-200 bg-gray-50 rounded-xl p-4">
                        <div class="flex items-start justify-between gap-2 mb-2">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-xl bg-gray-300 flex items-center justify-center shrink-0"></div>
                                <div>
                                    <p class="text-[10px] bg-gray-200 text-transparent rounded w-16 mb-1">#0 OPD</p>
                                    <p class="text-sm font-bold bg-gray-300 text-transparent rounded w-40">Nama Instansi Daerah</p>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="text-sm font-bold bg-gray-300 text-transparent rounded w-10 ml-auto mb-1">00%</p>
                                <p class="text-[10px] bg-gray-200 text-transparent rounded w-14">Completion</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-4 gap-2 text-center text-xs mb-2.5">
                            <div><p class="bg-gray-200 text-transparent rounded mx-auto w-8 mb-1">Total</p><p class="bg-gray-300 text-transparent rounded mx-auto w-6">00</p></div>
                            <div><p class="bg-gray-200 text-transparent rounded mx-auto w-10 mb-1">Selesai</p><p class="bg-gray-300 text-transparent rounded mx-auto w-6">00</p></div>
                            <div><p class="bg-gray-200 text-transparent rounded mx-auto w-12 mb-1">Rata-rata</p><p class="bg-gray-300 text-transparent rounded mx-auto w-8">0 hari</p></div>
                            <div><p class="bg-gray-200 text-transparent rounded mx-auto w-12 mb-1">Kepuasan</p><p class="bg-gray-300 text-transparent rounded mx-auto w-8">00%</p></div>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-1.5 mb-2.5">
                            <div class="h-1.5 rounded-full bg-gray-400 w-1/3"></div>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <div class="w-3 h-3 bg-gray-300 rounded-full shrink-0"></div>
                            <p class="text-xs bg-gray-200 text-transparent rounded w-48">Masalah terdeteksi pada sistem</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>

        {{-- ════ ROW 2: Kecamatan + Kategori (Wireframe) ════ --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5">

            {{-- Performa per Kecamatan --}}
            <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5">
                <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-48 mb-4">Performa per Kecamatan</h2>
                <div class="space-y-4">
                    @foreach (range(1, 5) as $idx)
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-semibold bg-gray-300 text-transparent rounded w-28">Nama Kecamatan</span>
                                <div class="w-4 h-4 bg-gray-200 rounded"></div>
                            </div>
                            <span class="text-sm font-bold bg-gray-300 text-transparent rounded w-10">00%</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-2 mb-1">
                            <div class="h-2 rounded-full bg-gray-400 w-2/3"></div>
                        </div>
                        <p class="text-xs bg-gray-200 text-transparent rounded w-36">00 dari 000 laporan</p>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Kategori Laporan Terbanyak --}}
            <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5">
                <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-52 mb-4">Kategori Laporan Terbanyak</h2>
                <div class="space-y-4">
                    @foreach (range(1, 5) as $idx)
                    <div class="flex items-center gap-4">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-sm font-semibold bg-gray-300 text-transparent rounded w-36 truncate">Kategori Masalah</span>
                                <div class="flex items-center gap-1">
                                    <span class="text-sm font-bold bg-gray-300 text-transparent rounded w-10">000</span>
                                    <span class="text-xs bg-gray-200 text-transparent rounded w-8">(00%)</span>
                                </div>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div class="h-2 rounded-full bg-gray-400 w-1/2"></div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>

        {{-- ════ Bottom Stats (Wireframe) ════ --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-gray-700 border-2 border-dashed border-gray-500 rounded-2xl p-6 flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-gray-600 flex items-center justify-center shrink-0">
                    <div class="w-6 h-6 bg-gray-400 rounded"></div>
                </div>
                <div>
                    <p class="text-sm bg-gray-600 text-transparent rounded w-36 mb-1">Total OPD Terdaftar</p>
                    <p class="text-4xl font-bold bg-gray-500 text-transparent rounded w-16 mb-2">00</p>
                    <p class="text-xs bg-gray-600 text-transparent rounded w-56">Seluruh instansi terintegrasi dengan sistem</p>
                </div>
            </div>
            <div class="bg-gray-700 border-2 border-dashed border-gray-500 rounded-2xl p-6 flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-gray-600 flex items-center justify-center shrink-0">
                    <div class="w-6 h-6 bg-gray-400 rounded"></div>
                </div>
                <div>
                    <p class="text-sm bg-gray-600 text-transparent rounded w-40 mb-1">Total Petugas Lapangan</p>
                    <p class="text-4xl font-bold bg-gray-500 text-transparent rounded w-20 mb-2">000</p>
                    <p class="text-xs bg-gray-600 text-transparent rounded w-52">Siap melayani masyarakat di lapangan</p>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
/* Memastikan agar form interaktif wireframe tetap terlihat bersih */
[x-cloak] { display: none !important; }
</style>

@endsection