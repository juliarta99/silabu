@extends('layouts.app')
@section('title', 'Daftar Laporan — Kabupaten Badung')

@section('content')

@php
// Config dipertahankan agar tidak error pada blade, tapi warnanya akan diabaikan pada class wireframe
$statusConfig = [
    'pending'               => ['label' => 'Belum Ditugaskan'],
    'in_progress'           => ['label' => 'Diproses'],
    'waiting_for_materials' => ['label' => 'Menunggu Material'],
    'under_review'          => ['label' => 'Ditinjau'],
    'completed'             => ['label' => 'Selesai'],
    'rejected'              => ['label' => 'Ditolak'],
];
$priorityConfig = [
    'critical' => ['label' => 'Mendesak'],
    'high'     => ['label' => 'Tinggi'],
    'medium'   => ['label' => 'Sedang'],
    'low'      => ['label' => 'Rendah'],
];
@endphp

<div class="bg-white min-h-[calc(100vh-68px)] py-16 border-t-2 border-dashed border-gray-200">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 pt-6">

        {{-- ── Header (Wireframe) ── --}}
        <div class="flex items-start justify-between gap-4 mb-6">
            <div>
                <a href="{{ route('regent.dashboard') }}"
                   class="inline-flex items-center gap-1.5 text-sm mb-2">
                    <div class="w-3 h-3 bg-gray-300 rounded-sm"></div>
                    <span class="bg-gray-200 text-transparent rounded w-32">Kembali ke Dashboard</span>
                </a>
                <h1 class="text-2xl font-bold bg-gray-300 text-transparent rounded w-48 mb-1">Daftar Laporan</h1>
                <p class="text-sm bg-gray-200 text-transparent rounded w-64">Monitoring seluruh laporan Kabupaten Badung</p>
            </div>
        </div>

        {{-- ── Stat Cards (Wireframe) ── --}}
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-2 mb-5">
            @foreach ([
                ['label' => 'Total Laporan',    'val' => $stats['total']],
                ['label' => 'Belum Ditugaskan', 'val' => $stats['unassigned']],
                ['label' => 'Diproses',         'val' => $stats['inProgress']],
                ['label' => 'Selesai',          'val' => $stats['completed']],
                ['label' => 'Terlambat',        'val' => $stats['overdue']],
            ] as $stat)
            <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-3 sm:p-4 last:col-span-2 sm:last:col-span-1">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-[10px] sm:text-xs bg-gray-200 text-transparent rounded w-20">{{ $stat['label'] }}</p>
                    <div class="w-7 h-7 rounded-lg bg-gray-200 flex items-center justify-center shrink-0">
                        <div class="w-3 h-3 bg-gray-300 rounded-sm"></div>
                    </div>
                </div>
                <p class="text-xl sm:text-2xl font-bold bg-gray-300 text-transparent rounded w-12 mt-1">{{ number_format($stat['val']) }}</p>
            </div>
            @endforeach
        </div>

        {{-- ── Filter (Wireframe) ── --}}
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-4 mb-5">
            <p class="text-sm font-bold bg-gray-300 text-transparent rounded w-32 mb-3 flex items-center gap-2">
                Filter & Pencarian
            </p>
            <form method="GET" action="{{ route('regent.reports.index') }}">
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5 mb-3">

                    {{-- Search --}}
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari laporan..."
                           class="col-span-2 sm:col-span-1 input-field-wireframe">

                    {{-- Status --}}
                    <select name="status" class="input-field-wireframe" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                    </select>

                    {{-- Prioritas --}}
                    <select name="priority" class="input-field-wireframe" onchange="this.form.submit()">
                        <option value="">Semua Prioritas</option>
                    </select>

                    {{-- Kecamatan --}}
                    <select name="district" class="input-field-wireframe" onchange="this.form.submit()">
                        <option value="">Semua Kecamatan</option>
                    </select>

                    {{-- Kategori --}}
                    <select name="category" class="input-field-wireframe" onchange="this.form.submit()">
                        <option value="">Semua Kategori</option>
                    </select>

                </div>

                <div class="flex items-center justify-between">
                    <p class="text-xs bg-gray-200 text-transparent rounded w-32">
                        Hasil: {{ number_format($reports->total()) }} laporan
                    </p>
                    @if (request()->hasAny(['search','status','priority','district','category']))
                    <a href="{{ route('regent.reports.index') }}"
                       class="text-xs font-semibold bg-gray-300 text-transparent rounded px-2 py-1">
                        Reset Filter
                    </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- ── List Laporan (Wireframe) ── --}}
        @if ($reports->count() > 0)
        <div class="flex flex-col gap-3 mb-5">
            @foreach ($reports as $report)
            @php
            $st           = $statusConfig[$report->status]     ?? $statusConfig['pending'];
            $pr           = $priorityConfig[$report->priority] ?? $priorityConfig['medium'];
            $childCount   = $report->childReports->count();
            $officerCount = $report->assignments->count();
            @endphp

            <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 overflow-hidden p-0">
                <div class="flex">

                    {{-- Foto (Wireframe Box) --}}
                    <div class="w-20 sm:w-24 shrink-0 bg-gray-200 min-h-[110px] flex items-center justify-center border-r-2 border-dashed border-gray-300">
                        <div class="w-6 h-6 bg-gray-300 rounded-sm"></div>
                    </div>

                    {{-- Konten --}}
                    <div class="flex-1 min-w-0 p-4">

                        <div class="mb-1.5">
                            <div class="text-sm font-bold bg-gray-300 text-transparent rounded w-3/4 mb-1">
                                {{ $report->title }}
                            </div>
                            <p class="text-xs bg-gray-200 text-transparent rounded w-24">{{ $report->code }}</p>
                        </div>

                        {{-- Badges --}}
                        <div class="flex flex-wrap gap-1.5 mb-2.5">
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-gray-200 text-transparent">
                                {{ $st['label'] }}
                            </span>
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-gray-200 text-transparent">
                                {{ $pr['label'] }}
                            </span>
                            @if ($report->category)
                            <span class="text-xs px-2 py-0.5 rounded-full bg-gray-200 text-transparent">
                                {{ $report->category->name }}
                            </span>
                            @endif
                            @if ($report->district)
                            <span class="text-xs px-2 py-0.5 rounded-full bg-gray-200 text-transparent">
                                {{ $report->district->name }}
                            </span>
                            @endif
                            @if ($report->sla_deadline)
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-gray-200 text-transparent">
                                SLA Badge Placeholder
                            </span>
                            @endif
                            @if ($childCount > 0)
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-gray-200 text-transparent">
                                {{ $childCount }} Serupa
                            </span>
                            @endif
                        </div>

                        {{-- Meta (Pelapor & Tanggal) --}}
                        <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs mb-2">
                            <span class="bg-gray-200 text-transparent rounded w-20">Pelapor</span>
                            <span class="bg-gray-200 text-transparent rounded w-24">Tanggal</span>
                            @if ($report->sla_deadline)
                            <span class="bg-gray-200 text-transparent rounded w-32">Deadline Placeholder</span>
                            @endif
                        </div>

                        {{-- Petugas + link detail --}}
                        <div class="flex items-center justify-between gap-2 mt-3 pt-2 border-t-2 border-dashed border-gray-200">
                            <div class="flex flex-wrap items-center gap-1.5">
                                @if ($officerCount > 0)
                                    @foreach ($report->assignments->take(3) as $assign)
                                    <span class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-full
                                                 border-2 border-dashed border-gray-300 bg-gray-50 text-transparent">
                                        <div class="w-2.5 h-2.5 bg-gray-300 rounded-full"></div>
                                        {{ $assign->employee?->user?->name ?? '—' }}
                                    </span>
                                    @endforeach
                                    @if ($officerCount > 3)
                                    <span class="text-xs bg-gray-200 text-transparent rounded w-16">Lainnya</span>
                                    @endif
                                @else
                                <span class="text-xs bg-gray-200 text-transparent rounded w-32">Belum ada petugas</span>
                                @endif
                            </div>

                            <a href="{{ route('reports.show', $report->code) }}"
                               class="shrink-0 text-xs font-semibold bg-gray-300 text-transparent rounded px-3 py-1.5">
                                Lihat Detail
                            </a>
                        </div>

                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if ($reports->hasPages())
        <div class="mb-6 border-2 border-dashed border-gray-300 p-2 rounded-xl bg-gray-50 text-center">
            {{-- Keep original pagination component inside wireframe container --}}
            {{ $reports->links() }}
        </div>
        @endif

        @else
        <div class="text-center py-16 bg-white rounded-2xl border-2 border-dashed border-gray-300 shadow-sm">
            <div class="w-12 h-12 bg-gray-200 rounded mx-auto mb-3"></div>
            <p class="text-sm font-semibold bg-gray-300 text-transparent rounded w-48 mx-auto mb-1">Tidak ada laporan ditemukan</p>
            <p class="text-xs bg-gray-200 text-transparent rounded w-32 mx-auto">Coba ubah filter pencarian</p>
        </div>
        @endif

    </div>
</div>

<style>
/* Style form input/select untuk wireframe */
.input-field-wireframe { 
    width: 100%; 
    padding: .5rem .75rem; 
    border-radius: .75rem; 
    border: 2px dashed #D1D5DB; 
    background: #F3F4F6; 
    color: transparent; 
    outline: none; 
}
.input-field-wireframe::placeholder {
    color: transparent;
}
</style>
@endsection