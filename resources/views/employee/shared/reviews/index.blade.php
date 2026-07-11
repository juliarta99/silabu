@extends('layouts.app')
@section('title', 'Performa Instansi — SILABU')

@section('content')

<div class="bg-white min-h-[calc(100vh-68px)] py-16 border-t-2 border-dashed border-gray-200">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 pt-6">

        {{-- ── Header (Wireframe) ── --}}
        <div class="flex items-start justify-between gap-4 mb-6">
            <div>
                <a href="{{ route('employee.supervisor.dashboard') }}"
                   class="inline-flex items-center gap-1.5 text-sm mb-2">
                    <div class="w-3 h-3 bg-gray-300 rounded-sm"></div>
                    <span class="bg-gray-200 text-transparent rounded w-32">Kembali ke Dashboard</span>
                </a>
                <h1 class="text-2xl font-bold bg-gray-300 text-transparent rounded w-48 mb-1">Performa Instansi</h1>
                <p class="text-sm bg-gray-200 text-transparent rounded w-40">Analitik kinerja</p>
            </div>
            <div class="shrink-0 flex items-center gap-2 px-4 py-2.5 rounded-xl border-2 border-dashed border-gray-400 bg-gray-100 text-transparent text-sm font-semibold">
                <div class="w-4 h-4 bg-gray-300 rounded-sm"></div>
                Export Laporan
            </div>
        </div>

        {{-- ── Stat Row (Wireframe) ── --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 mb-5">
            @foreach (['Total Laporan', 'Tingkat Penyelesaian', 'Rata-rata Waktu', 'Tingkat Kepuasan'] as $lbl)
            <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-3 sm:p-4">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-[10px] sm:text-xs bg-gray-200 text-transparent rounded w-20">{{ $lbl }}</p>
                    <div class="w-7 h-7 rounded-lg bg-gray-200"></div>
                </div>
                <p class="text-xl sm:text-2xl font-bold bg-gray-300 text-transparent rounded w-16">000</p>
            </div>
            @endforeach
        </div>

        {{-- ── Filter (Wireframe) ── --}}
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-4 mb-5">
            <p class="text-sm font-bold bg-gray-300 text-transparent rounded w-40 mb-3">Filter Periode & Instansi</p>
            <form method="GET" action="#">
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 mb-3">
                    <div class="h-10 bg-gray-50 border-2 border-dashed border-gray-200 rounded-xl"></div>
                    <div class="h-10 bg-gray-50 border-2 border-dashed border-gray-200 rounded-xl"></div>
                    <div class="h-10 bg-gray-50 border-2 border-dashed border-gray-200 rounded-xl"></div>
                </div>
            </form>
        </div>

        {{-- ── Tren Laporan (Wireframe) ── --}}
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-4 sm:p-6 mb-5">
            <h2 class="text-sm font-bold bg-gray-300 text-transparent rounded w-48 mb-6">Tren 6 Bulan</h2>
            <div class="w-full h-36 bg-gray-50 border-2 border-dashed border-gray-200 rounded-xl flex items-center justify-center text-gray-400 font-semibold uppercase tracking-widest">
                CHART PLACEHOLDER
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5">
            {{-- Performa per Kategori (Wireframe) --}}
            <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-4 sm:p-6">
                <h2 class="text-sm font-bold bg-gray-300 text-transparent rounded w-40 mb-6">Performa per Kategori</h2>
                <div class="space-y-5">
                    @foreach (range(1, 3) as $i)
                        <div>
                            <div class="flex justify-between items-baseline mb-1.5">
                                <span class="text-sm bg-gray-200 text-transparent rounded w-24">Kategori</span>
                                <span class="text-xs bg-gray-100 text-transparent rounded w-16">00/00</span>
                            </div>
                            <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full bg-gray-300 rounded-full" style="width: {{ rand(40, 90) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Performa per Kecamatan (Wireframe) --}}
            <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-4 sm:p-6">
                <h2 class="text-sm font-bold bg-gray-300 text-transparent rounded w-40 mb-6">Performa per Kecamatan</h2>
                <div class="space-y-3">
                    @foreach (range(1, 3) as $i)
                        <div class="border-2 border-dashed border-gray-200 rounded-xl p-4 bg-gray-50">
                            <div class="flex justify-between items-center mb-3">
                                <span class="text-sm bg-gray-300 text-transparent rounded w-32">Nama Kecamatan</span>
                                <span class="text-xs bg-gray-200 text-transparent rounded w-16">0/0 laporan</span>
                            </div>
                            <div class="grid grid-cols-3 gap-2 text-sm">
                                <div class="bg-gray-100 h-8 rounded-lg"></div>
                                <div class="bg-gray-100 h-8 rounded-lg"></div>
                                <div class="bg-gray-100 h-8 rounded-lg"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ── Review & Ulasan Masyarakat (Wireframe) ── --}}
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-4 sm:p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-sm font-bold bg-gray-300 text-transparent rounded w-48">Review & Ulasan</h2>
                <div class="bg-gray-100 rounded-xl px-4 py-2 w-32 h-10"></div>
            </div>

            {{-- Daftar Review Mockup --}}
            <div class="divide-y-2 divide-dashed divide-gray-100">
                @foreach (range(1, 2) as $i)
                    <div class="py-4">
                        <div class="flex items-start justify-between gap-4 mb-2">
                            <div class="bg-gray-200 text-transparent rounded w-32 h-4"></div>
                            <div class="bg-gray-100 text-transparent rounded w-16 h-3"></div>
                        </div>
                        <div class="bg-gray-100 text-transparent rounded w-full h-3 mb-1"></div>
                        <div class="bg-gray-100 text-transparent rounded w-1/2 h-3 mb-3"></div>
                        <div class="flex gap-2">
                            <div class="bg-gray-200 text-transparent rounded-full w-20 h-5"></div>
                            <div class="bg-gray-200 text-transparent rounded-full w-20 h-5"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</div>

@endsection