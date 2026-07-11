@extends('layouts.app')
@section('title', 'Daftar Tugas — SILABU')

@section('content')

<div class="bg-white min-h-[calc(100vh-68px)] py-16 border-t-2 border-dashed border-gray-200">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 pt-6">

        {{-- ── Header (Wireframe) ── --}}
        <div class="mb-6">
            <a href="{{ route('employee.field-officer.dashboard') }}"
               class="inline-flex items-center gap-1.5 text-sm mb-3">
                <div class="w-4 h-4 bg-gray-300 rounded-sm"></div>
                <span class="bg-gray-200 text-transparent rounded w-32">Kembali ke Dashboard</span>
            </a>
            <h1 class="text-2xl font-bold bg-gray-300 text-transparent rounded w-48 mb-1">Daftar Tugas Saya</h1>
            <p class="text-sm bg-gray-200 text-transparent rounded w-64">Kelola semua tugas yang ditugaskan kepada Anda</p>
        </div>

        {{-- ── Filter Bar (Wireframe) ── --}}
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-4 mb-5">
            <p class="text-sm font-bold bg-gray-300 text-transparent rounded w-32 mb-3 flex items-center gap-2">Filter & Pencarian</p>
            <form method="GET" action="{{ route('employee.field-officer.assignments.index') }}">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-3">
                    <input type="text" placeholder="Cari tugas..." class="input-field-wireframe">
                    <select class="input-field-wireframe"><option>Status</option></select>
                    <select class="input-field-wireframe"><option>Prioritas</option></select>
                </div>
                <div class="flex items-center justify-between">
                    <p class="text-xs bg-gray-200 text-transparent rounded w-32">0 tugas ditemukan</p>
                </div>
            </form>
        </div>

        {{-- ── List Laporan (Wireframe) ── --}}
        @if ($assignments->count() > 0)
        <div class="flex flex-col gap-4">
            @foreach ($assignments as $assignment)
            <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 overflow-hidden flex gap-0">
                {{-- Foto (Wireframe) --}}
                <div class="w-24 sm:w-32 shrink-0 bg-gray-200 min-h-[110px] border-r-2 border-dashed border-gray-300 flex items-center justify-center">
                    <div class="w-6 h-6 bg-gray-300 rounded-sm"></div>
                </div>

                {{-- Konten (Wireframe) --}}
                <div class="flex-1 min-w-0 p-4">
                    <div class="flex items-start justify-between gap-2 mb-2">
                        <div class="min-w-0">
                            <div class="bg-gray-200 text-transparent rounded w-20 h-3 mb-2">ID Kode</div>
                            <div class="bg-gray-300 text-transparent rounded w-full h-4">Judul Laporan</div>
                        </div>
                        <div class="bg-gray-200 text-transparent rounded-full w-16 h-5"></div>
                    </div>

                    <div class="flex flex-wrap gap-1.5 mb-3">
                        <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-transparent">Status Badge</span>
                        <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-transparent">Priority</span>
                    </div>

                    <div class="flex flex-wrap gap-4 text-xs">
                        <div class="bg-gray-200 text-transparent rounded w-24">Pelapor/Tanggal</div>
                    </div>

                    <div class="flex items-center justify-between gap-2 mt-4 pt-3 border-t-2 border-dashed border-gray-200">
                        <div class="bg-gray-200 text-transparent rounded w-32">Petugas Info</div>
                        <div class="bg-gray-300 text-transparent rounded px-4 py-2">Lihat Detail</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if ($assignments->hasPages())
        <div class="mt-6 border-2 border-dashed border-gray-200 p-2 rounded-xl bg-gray-50 text-center">
            {{ $assignments->links() }}
        </div>
        @endif

        @else
        <div class="text-center py-16 bg-white rounded-2xl border-2 border-dashed border-gray-300">
            <div class="w-12 h-12 bg-gray-200 rounded mx-auto mb-3"></div>
            <p class="text-sm font-semibold bg-gray-300 text-transparent rounded w-48 mx-auto mb-1">Tidak ada tugas ditemukan</p>
        </div>
        @endif

    </div>
</div>

<style>
.input-field-wireframe { 
    width: 100%; padding: .75rem 1rem; border-radius: .75rem; 
    border: 2px dashed #D1D5DB; background: #F9FAFB; color: transparent; 
    outline: none; 
}
</style>

<x-employee.bottom-nav active="assignments" :badge="$statusCounts['active']" />

@endsection