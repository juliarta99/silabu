@extends('layouts.app')
@section('title', 'Komparasi Instansi — Kabupaten Badung')

@section('content')

@php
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
$currentPreset = $activePreset ?? '';
@endphp

<div class="bg-white min-h-[calc(100vh-68px)] py-16 border-t-2 border-dashed border-gray-200"
     x-data="{ showCustomDate: {{ ($activePreset === 'custom' || ($dateFrom && !$activePreset)) ? 'true' : 'false' }} }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-6">

        {{-- ── Header (Wireframe) ── --}}
        <div class="flex items-start justify-between gap-4 mb-6">
            <div>
                <a href="{{ route('regent.dashboard') }}"
                   class="inline-flex items-center gap-1.5 text-sm mb-2">
                    <div class="w-3 h-3 bg-gray-300 rounded-sm"></div>
                    <span class="bg-gray-200 text-transparent rounded w-32">Kembali ke Dashboard</span>
                </a>
                <h1 class="text-2xl font-bold bg-gray-300 text-transparent rounded w-64 mb-1">Komparasi Instansi</h1>
                <p class="text-sm bg-gray-200 text-transparent rounded w-80">Perbandingan performa seluruh OPD Kabupaten Badung</p>
            </div>
            <a href="#" class="shrink-0 flex items-center gap-2 px-4 py-2.5 rounded-xl border-2 border-dashed border-gray-400 bg-gray-100 text-transparent text-sm font-semibold">
                <div class="w-4 h-4 bg-gray-300 rounded-sm"></div>
                Export Excel
            </a>
        </div>

        {{-- ── KPI Summary (Wireframe) ── --}}
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5 mb-5">
            @foreach (['Total OPD', 'Rata-rata Completion', 'Rata-rata Waktu', 'Rata-rata Kepuasan', 'Perlu Perhatian'] as $lbl)
            <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-3 sm:p-4 last:col-span-2 sm:last:col-span-1">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-[10px] sm:text-xs bg-gray-200 text-transparent rounded w-24">{{ $lbl }}</p>
                    <div class="w-7 h-7 rounded-lg bg-gray-200 flex items-center justify-center shrink-0">
                        <div class="w-3.5 h-3.5 bg-gray-300 rounded-sm"></div>
                    </div>
                </div>
                <p class="text-lg sm:text-xl font-bold bg-gray-300 text-transparent rounded w-16">000</p>
            </div>
            @endforeach
        </div>

        {{-- ── Filter & Pengurutan (Wireframe) ── --}}
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5 mb-5">
            <h2 class="text-sm font-bold bg-gray-300 text-transparent rounded w-40 mb-4 flex items-center gap-2">
                Filter & Pengurutan
            </h2>
            <form method="GET" action="{{ route('regent.reports.compare') }}">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-4">
                    <div>
                        <label class="block text-xs font-medium bg-gray-200 text-transparent rounded w-16 mb-1.5">Periode</label>
                        <select name="preset" class="input-field-wireframe"
                                x-on:change="
                                    showCustomDate = ($event.target.value === 'custom');
                                    if ($event.target.value !== 'custom') $el.form.submit();
                                ">
                            @foreach ($presets as $val => $lbl)
                            <option value="{{ $val }}" {{ $currentPreset === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium bg-gray-200 text-transparent rounded w-32 mb-1.5">Urutkan Berdasarkan</label>
                        <select name="sort_by" class="input-field-wireframe" onchange="this.form.submit()">
                            <option value="">Semua Opsi</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium bg-gray-200 text-transparent rounded w-16 mb-1.5">Urutan</label>
                        <select name="sort_dir" class="input-field-wireframe" onchange="this.form.submit()">
                            <option value="">Urutan</option>
                        </select>
                    </div>
                </div>

                <div x-show="showCustomDate" x-cloak>
                    <div class="grid grid-cols-2 gap-3 mb-3">
                        <div>
                            <label class="block text-xs font-medium bg-gray-200 text-transparent rounded w-24 mb-1.5">Dari Tanggal</label>
                            <input type="date" name="date_from" value="{{ $dateFrom ?? '' }}" class="input-field-wireframe">
                        </div>
                        <div>
                            <label class="block text-xs font-medium bg-gray-200 text-transparent rounded w-28 mb-1.5">Sampai Tanggal</label>
                            <input type="date" name="date_to" value="{{ $dateTo ?? '' }}" class="input-field-wireframe">
                        </div>
                    </div>
                    <button type="submit" class="px-5 py-2.5 rounded-xl border-2 border-dashed border-gray-400 bg-gray-200 text-transparent text-sm font-semibold">
                        Terapkan Filter
                    </button>
                </div>

                @if ($dateFrom || $dateTo || $currentPreset)
                <div class="mt-3 flex items-center justify-between">
                    <div class="flex items-center gap-1.5">
                        <div class="w-3.5 h-3.5 bg-gray-300 rounded-sm"></div>
                        <p class="text-xs bg-gray-200 text-transparent rounded w-48">Periode yang dipilih</p>
                    </div>
                    <a href="{{ route('regent.reports.compare') }}" class="text-xs font-semibold bg-gray-300 text-transparent rounded px-2 py-1">
                        Reset Filter
                    </a>
                </div>
                @endif
            </form>
        </div>

        {{-- ── Tabel Komparasi (Wireframe) ── --}}
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 mb-5 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b-2 border-dashed border-gray-200 bg-gray-50">
                            <th class="px-4 py-3.5"><div class="bg-gray-300 text-transparent rounded w-8 h-4"></div></th>
                            <th class="px-4 py-3.5"><div class="bg-gray-300 text-transparent rounded w-16 h-4"></div></th>
                            <th class="px-3 py-3.5"><div class="bg-gray-300 text-transparent rounded w-10 h-4 mx-auto"></div></th>
                            <th class="px-3 py-3.5"><div class="bg-gray-300 text-transparent rounded w-12 h-4 mx-auto"></div></th>
                            <th class="px-3 py-3.5"><div class="bg-gray-300 text-transparent rounded w-20 h-4 mx-auto"></div></th>
                            <th class="px-3 py-3.5"><div class="bg-gray-300 text-transparent rounded w-16 h-4 mx-auto"></div></th>
                            <th class="px-3 py-3.5"><div class="bg-gray-300 text-transparent rounded w-16 h-4 mx-auto"></div></th>
                            <th class="px-3 py-3.5"><div class="bg-gray-300 text-transparent rounded w-12 h-4 mx-auto"></div></th>
                            <th class="px-3 py-3.5"><div class="bg-gray-300 text-transparent rounded w-20 h-4"></div></th>
                            <th class="px-3 py-3.5"><div class="bg-gray-300 text-transparent rounded w-10 h-4 mx-auto"></div></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-2 divide-dashed divide-gray-100">
                        @foreach ($data as $idx => $d)
                        <tr class="bg-white">
                            <td class="px-4 py-4 text-center">
                                <div class="bg-gray-300 text-transparent rounded w-6 h-4 mx-auto"></div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-gray-200 shrink-0"></div>
                                    <div>
                                        <div class="bg-gray-300 text-transparent rounded w-32 h-4 mb-1"></div>
                                        <div class="bg-gray-200 text-transparent rounded w-16 h-3"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-4 text-center"><div class="bg-gray-200 text-transparent rounded w-6 h-4 mx-auto"></div></td>
                            <td class="px-3 py-4 text-center">
                                <div class="bg-gray-300 text-transparent rounded w-6 h-4 mx-auto mb-1"></div>
                                <div class="bg-gray-200 text-transparent rounded w-16 h-3 mx-auto"></div>
                            </td>
                            <td class="px-3 py-4">
                                <div class="bg-gray-300 text-transparent rounded w-8 h-4 mx-auto mb-1"></div>
                                <div class="w-full bg-gray-100 rounded-full h-1.5">
                                    <div class="h-1.5 rounded-full bg-gray-400" style="width:{{ $d->completionRate }}%"></div>
                                </div>
                            </td>
                            <td class="px-3 py-4 text-center"><div class="bg-gray-200 text-transparent rounded w-10 h-4 mx-auto"></div></td>
                            <td class="px-3 py-4 text-center"><div class="bg-gray-200 text-transparent rounded w-8 h-4 mx-auto"></div></td>
                            <td class="px-3 py-4 text-center">
                                <div class="bg-gray-300 text-transparent rounded w-6 h-4 mx-auto mb-1"></div>
                                <div class="bg-gray-200 text-transparent rounded w-10 h-3 mx-auto"></div>
                            </td>
                            <td class="px-3 py-4">
                                <div class="flex flex-wrap gap-1 mb-1">
                                    <div class="w-12 h-4 bg-gray-200 rounded-full"></div>
                                    <div class="w-10 h-4 bg-gray-200 rounded-full"></div>
                                </div>
                                <div class="bg-gray-100 text-transparent rounded w-16 h-3"></div>
                            </td>
                            <td class="px-3 py-4 text-center"><div class="bg-gray-300 text-transparent rounded w-8 h-4 mx-auto"></div></td>
                        </tr>
                        @endforeach

                        @if ($data->isEmpty())
                        <tr>
                            <td colspan="10" class="text-center py-12">
                                <div class="bg-gray-200 text-transparent rounded w-32 h-4 mx-auto"></div>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ── Distribusi + Insight (Wireframe) ── --}}
        @if ($data->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

            <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5">
                <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-48 mb-4">Distribusi Performa</h2>
                @php $totalDept = array_sum($distribusi); @endphp
                <div class="space-y-4">
                    @foreach ([
                        ['label' => 'Excellent (≥90%)',       'count' => $distribusi['excellent']],
                        ['label' => 'Good (85–89%)',          'count' => $distribusi['good']],
                        ['label' => 'Need Improvement (<85%)','count' => $distribusi['poor']],
                    ] as $dist)
                    @php $pct = $totalDept > 0 ? round(($dist['count'] / $totalDept) * 100) : 0; @endphp
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-sm bg-gray-200 text-transparent rounded w-32">{{ $dist['label'] }}</span>
                            <span class="text-sm font-bold bg-gray-300 text-transparent rounded w-12">{{ $dist['count'] }}</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-2">
                            <div class="h-2 rounded-full bg-gray-400" style="width:{{ $pct }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5">
                <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-48 mb-4">Insight Komparasi</h2>
                <div class="space-y-3">

                    @if ($topPerformer)
                    <div class="flex items-start gap-3 px-4 py-3.5 rounded-xl border-2 border-dashed border-gray-200 bg-gray-50">
                        <div class="w-4 h-4 bg-gray-300 rounded-full shrink-0 mt-0.5"></div>
                        <div class="w-full">
                            <p class="text-sm font-bold bg-gray-300 text-transparent rounded w-24 mb-1">Top Performer</p>
                            <div class="bg-gray-200 text-transparent rounded w-full h-3 mb-1"></div>
                            <div class="bg-gray-200 text-transparent rounded w-3/4 h-3"></div>
                        </div>
                    </div>
                    @endif

                    @if ($perluPerhatian > 0)
                    <div class="flex items-start gap-3 px-4 py-3.5 rounded-xl border-2 border-dashed border-gray-200 bg-gray-50">
                        <div class="w-4 h-4 bg-gray-300 rounded-full shrink-0 mt-0.5"></div>
                        <div class="w-full">
                            <p class="text-sm font-bold bg-gray-300 text-transparent rounded w-28 mb-1">Perlu Perhatian</p>
                            <div class="bg-gray-200 text-transparent rounded w-full h-3 mb-1"></div>
                            <div class="bg-gray-200 text-transparent rounded w-1/2 h-3"></div>
                        </div>
                    </div>
                    @endif

                    <div class="flex items-start gap-3 px-4 py-3.5 rounded-xl border-2 border-dashed border-gray-200 bg-gray-50">
                        <div class="w-4 h-4 bg-gray-300 rounded-full shrink-0 mt-0.5"></div>
                        <div class="w-full">
                            <p class="text-sm font-bold bg-gray-300 text-transparent rounded w-24 mb-1">Gap Performa</p>
                            <div class="bg-gray-200 text-transparent rounded w-full h-3 mb-1"></div>
                            <div class="bg-gray-200 text-transparent rounded w-2/3 h-3"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>

<style>
/* Style select/input form untuk tampilan wireframe */
.input-field-wireframe { 
    width: 100%; 
    padding: .5rem .75rem; 
    border-radius: .75rem; 
    border: 2px dashed #D1D5DB; 
    background: #F9FAFB; 
    color: transparent; 
    outline: none; 
}
[x-cloak] { display:none !important; }
</style>
@endsection