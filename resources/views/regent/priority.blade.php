@extends('layouts.app')
@section('title', 'Analisis & Rekomendasi — Kabupaten Badung')

@section('content')

@php
// Config dipertahankan agar tidak terjadi error logic, warna akan diabaikan pada class HTML
$insightTypeConfig = [
    'warning' => ['bg' => 'bg-red-50',   'border' => 'border-red-200',  'icon_bg' => 'bg-red-100',   'icon_clr' => 'text-error',    'badge' => 'bg-red-100 text-error',     'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'],
    'info'    => ['bg' => 'bg-blue-50',  'border' => 'border-blue-200', 'icon_bg' => 'bg-blue-100',  'icon_clr' => 'text-blue-600', 'badge' => 'bg-blue-100 text-blue-700', 'icon' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
    'success' => ['bg' => 'bg-green-50', 'border' => 'border-green-200','icon_bg' => 'bg-green-100', 'icon_clr' => 'text-success',  'badge' => 'bg-green-100 text-success', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
];
@endphp

<div class="bg-white min-h-[calc(100vh-68px)] py-10 border-t-2 border-dashed border-gray-200">

    {{-- ── Hero (Wireframe) ── --}}
    <div class="bg-gray-100 border-b-2 border-dashed border-gray-300">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 pt-20 pb-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <a href="{{ route('regent.dashboard') }}"
                       class="inline-flex items-center gap-1.5 text-xs mb-2">
                        <div class="w-3 h-3 bg-gray-300 rounded-sm"></div>
                        <span class="bg-gray-200 text-transparent rounded w-32">Kembali ke Dashboard</span>
                    </a>
                    <h1 class="text-xl sm:text-2xl font-bold flex items-center gap-2.5 bg-gray-300 text-transparent rounded w-max mb-1">
                        <div class="w-6 h-6 bg-gray-400 rounded-sm shrink-0"></div>
                        Analisis Data & Rekomendasi
                    </h1>
                    <div class="flex items-center gap-2">
                        <p class="text-sm bg-gray-200 text-transparent rounded w-64">Insight berbasis data untuk prioritas</p>
                        <span class="text-xs bg-gray-300 text-transparent px-2 py-0.5 rounded-full w-24">Kab Badung</span>
                    </div>
                </div>
                
                {{-- ACTIONS: Filter Bulan & Export --}}
                <div class="flex items-center gap-3">
                    <form method="GET" action="{{ route('regent.reports.priority') }}" class="shrink-0" x-data>
                        <select name="month" @change="$el.closest('form').submit()"
                                class="bg-gray-200 border-2 border-dashed border-gray-400 text-transparent text-sm font-medium rounded-xl px-3 py-2.5 outline-none w-32">
                            <option value="">Semua Waktu</option>
                            @foreach($availableMonths as $am)
                                <option value="{{ $am['value'] }}" {{ request('month') == $am['value'] ? 'selected' : '' }}>
                                    {{ $am['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </form>

                    <a href="{{ route('regent.reports.priority.export', ['month' => request('month')]) }}"
                       class="shrink-0 flex items-center gap-2 px-4 py-2.5 rounded-xl border-2 border-dashed border-gray-400 bg-gray-200 text-transparent text-sm font-semibold">
                        <div class="w-4 h-4 bg-gray-300 rounded-sm"></div>
                        Export CSV
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 pt-5 space-y-5">

        {{-- ══════ KEY INSIGHTS (AI) (Wireframe) ══════ --}}
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 overflow-hidden">
            <div class="flex items-center justify-between px-5 pt-5 pb-3 border-b-2 border-dashed border-gray-200">
                <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-48 flex items-center gap-2">
                    Key Insights
                </h2>
                <div class="flex items-center gap-3">
                    <span class="flex items-center gap-1 bg-gray-200 text-transparent rounded w-32 h-4"></span>
                    <a href="#" class="flex items-center gap-1 bg-gray-300 text-transparent rounded w-20 h-4"></a>
                </div>
            </div>

            <div class="p-5 space-y-4">
                @php $insightData = $insights['insights'] ?? []; @endphp

                @if (count($insightData) > 0)
                    @foreach ($insightData as $insight)
                    <div class="flex items-start gap-4 p-4 rounded-xl border-2 border-dashed border-gray-200 bg-gray-50">
                        <div class="w-9 h-9 rounded-xl bg-gray-200 shrink-0 mt-0.5"></div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-2 mb-1">
                                <p class="text-sm font-bold bg-gray-300 text-transparent rounded w-48 h-4">{{ $insight['title'] ?? '' }}</p>
                                @if (!empty($insight['data_point']))
                                <span class="shrink-0 bg-gray-200 text-transparent rounded-full px-2 py-0.5 w-16 h-4"></span>
                                @endif
                            </div>
                            <div class="space-y-1 mb-1.5">
                                <p class="bg-gray-200 text-transparent rounded w-full h-3"></p>
                                <p class="bg-gray-200 text-transparent rounded w-11/12 h-3"></p>
                            </div>
                            <div class="space-y-1">
                                <p class="bg-gray-100 text-transparent rounded w-full h-2.5"></p>
                                <p class="bg-gray-100 text-transparent rounded w-4/5 h-2.5"></p>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    @if (!empty($insights['rekomendasi_utama']))
                    <div class="flex items-start gap-3 px-4 py-3.5 rounded-xl border-2 border-dashed border-gray-300 bg-gray-100 mt-4">
                        <div class="w-4 h-4 bg-gray-300 rounded-sm shrink-0 mt-0.5"></div>
                        <div class="w-full">
                            <p class="text-xs font-bold bg-gray-300 text-transparent rounded w-32 h-3 mb-1">Rekomendasi Utama</p>
                            <div class="space-y-1">
                                <p class="bg-gray-200 text-transparent rounded w-full h-3"></p>
                                <p class="bg-gray-200 text-transparent rounded w-5/6 h-3"></p>
                            </div>
                        </div>
                    </div>
                    @endif
                @else
                <div class="text-center py-8">
                    <p class="text-sm bg-gray-200 text-transparent rounded w-48 h-4 mx-auto">Insight tidak tersedia</p>
                </div>
                @endif

                <div class="flex items-center justify-between pt-2 border-t-2 border-dashed border-gray-200 mt-2">
                    <span class="bg-gray-200 text-transparent rounded w-40 h-3">Dibuat: Timestamp</span>
                </div>
            </div>
        </div>

        {{-- ══════ KATEGORI LAPORAN TERBANYAK (Wireframe) ══════ --}}
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5">
            <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-64 mb-4 flex items-center gap-2">
                Kategori Laporan Terbanyak
            </h2>
            <div class="space-y-4">
                @foreach ($kategoriRaw as $idx => $kat)
                <div class="border-2 border-dashed border-gray-200 rounded-xl p-4 bg-gray-50">
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-gray-200 shrink-0"></div>
                            <div>
                                <p class="text-sm font-bold bg-gray-300 text-transparent rounded w-40 h-4 mb-1">{{ $kat['nama'] }}</p>
                                <p class="text-xs bg-gray-200 text-transparent rounded w-32 h-3">{{ $kat['pct_of_total'] }}% dari total</p>
                            </div>
                        </div>
                        <span class="text-sm font-bold bg-gray-300 text-transparent rounded w-24 h-4">Completion</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-1.5 mb-3">
                        <div class="h-1.5 rounded-full bg-gray-400" style="width:{{ $kat['completion'] }}%"></div>
                    </div>
                    <div class="grid grid-cols-4 gap-3 text-center">
                        <div>
                            <p class="bg-gray-200 text-transparent rounded w-12 h-3 mx-auto mb-1">Selesai</p>
                            <p class="bg-gray-300 text-transparent rounded w-8 h-4 mx-auto">{{ $kat['selesai'] }}</p>
                        </div>
                        <div>
                            <p class="bg-gray-200 text-transparent rounded w-16 h-3 mx-auto mb-1">Terlambat</p>
                            <p class="bg-gray-300 text-transparent rounded w-8 h-4 mx-auto">{{ $kat['terlambat'] }}</p>
                        </div>
                        <div>
                            <p class="bg-gray-200 text-transparent rounded w-16 h-3 mx-auto mb-1">Rata-rata</p>
                            <p class="bg-gray-300 text-transparent rounded w-10 h-4 mx-auto">{{ $kat['avg_hari'] }}</p>
                        </div>
                        <div>
                            <p class="bg-gray-200 text-transparent rounded w-10 h-3 mx-auto mb-1">Total</p>
                            <p class="bg-gray-300 text-transparent rounded w-8 h-4 mx-auto">{{ $kat['total'] }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- ══════ DINAS PALING BANYAK TERLAMBAT (Wireframe) ══════ --}}
        @if ($dinasTerlambat->count() > 0)
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5">
            <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-64 mb-4 flex items-center gap-2">
                Dinas Terlambat
            </h2>
            <div class="space-y-3">
                @foreach ($dinasTerlambat as $idx => $dinas)
                <div class="border-2 border-dashed border-gray-200 rounded-xl p-4 bg-gray-50">
                    <div class="flex items-start justify-between gap-3 mb-2">
                        <div class="flex items-center gap-3">
                            <div class="w-7 h-7 rounded-full bg-gray-200 shrink-0"></div>
                            <p class="text-sm font-bold bg-gray-300 text-transparent rounded w-48 h-4">{{ $dinas['nama'] }}</p>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="text-sm font-bold bg-gray-300 text-transparent rounded w-10 h-4 ml-auto mb-1">{{ $dinas['pct_terlambat'] }}</p>
                            <p class="text-xs bg-gray-200 text-transparent rounded w-20 h-3 ml-auto">{{ $dinas['terlambat'] }}/{{ $dinas['total'] }}</p>
                        </div>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-1.5 mb-3">
                        <div class="h-1.5 rounded-full bg-gray-400" style="width:{{ min(100, $dinas['pct_terlambat']) }}%"></div>
                    </div>
                    <div class="grid grid-cols-3 gap-3 text-center text-xs">
                        <div>
                            <p class="bg-gray-200 text-transparent rounded w-20 h-3 mx-auto mb-1">Rata Waktu</p>
                            <p class="bg-gray-300 text-transparent rounded w-12 h-4 mx-auto">{{ $dinas['avg_hari'] }}</p>
                        </div>
                        <div>
                            <p class="bg-gray-200 text-transparent rounded w-20 h-3 mx-auto mb-1">Total Laporan</p>
                            <p class="bg-gray-300 text-transparent rounded w-12 h-4 mx-auto">{{ $dinas['total'] }}</p>
                        </div>
                        <div>
                            <p class="bg-gray-200 text-transparent rounded w-24 h-3 mx-auto mb-1">Petugas Aktif</p>
                            <p class="bg-gray-300 text-transparent rounded w-12 h-4 mx-auto">{{ $dinas['petugas_aktif'] }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- ══════ DISTRIBUSI PER KECAMATAN (Wireframe) ══════ --}}
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5">
            <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-48 mb-4 flex items-center gap-2">
                Distribusi per Kecamatan
            </h2>
            <div class="space-y-3.5">
                @foreach ($distrikStats as $idx => $dist)
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <div class="flex items-center gap-2">
                            <span class="text-xs bg-gray-200 text-transparent rounded w-6 h-3">#{{ $idx + 1 }}</span>
                            <span class="text-sm font-semibold bg-gray-300 text-transparent rounded w-32 h-4">{{ $dist['nama'] }}</span>
                            <span class="text-xs bg-gray-200 text-transparent rounded w-16 h-3">{{ $dist['selesai'] }}/{{ $dist['total'] }}</span>
                        </div>
                        <span class="text-sm font-bold bg-gray-300 text-transparent rounded w-10 h-4">{{ $dist['pct'] }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="h-2 rounded-full bg-gray-400" style="width:{{ $dist['pct'] }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- ══════ TREND 6 BULAN (Wireframe) ══════ --}}
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5 mb-10">
            <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-48 mb-4 flex items-center gap-2">
                Trend 6 Bulan Terakhir
            </h2>
            <div class="space-y-2.5">
                @php $trendMax = max($trend->max('total'), 1); @endphp
                @foreach ($trend as $t)
                @php
                $tWidth = round(($t['total'] / $trendMax) * 100);
                $sWidth = $t['total'] > 0 ? round(($t['selesai'] / $t['total']) * 100) : 0;
                @endphp
                <div class="flex items-center gap-4">
                    <span class="text-xs bg-gray-200 text-transparent rounded w-16 h-4 shrink-0">{{ $t['bulan_short'] }}</span>
                    <div class="flex-1">
                        <div class="w-full bg-gray-100 rounded-full h-5 overflow-hidden">
                            <div class="h-5 rounded-full bg-gray-300" style="width:{{ $tWidth }}%">
                                <div class="h-5 rounded-full bg-gray-400" style="width:{{ $sWidth }}%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="w-64 shrink-0 flex items-center gap-3 text-xs">
                        <span class="bg-gray-200 text-transparent rounded w-16 h-3">Total {{ $t['total'] }}</span>
                        <span class="bg-gray-200 text-transparent rounded w-16 h-3">Selesai {{ $t['selesai'] }}</span>
                        <span class="bg-gray-200 text-transparent rounded w-20 h-3">Terlambat {{ $t['terlambat'] }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</div>
@endsection