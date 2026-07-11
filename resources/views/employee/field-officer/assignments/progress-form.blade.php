@extends('layouts.app')
@section('title', 'Update Progress — ' . $report->code)

@section('content')

<div class="bg-white min-h-[calc(100vh-68px)] py-16 border-t-2 border-dashed border-gray-200">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 pt-6">

        {{-- ── Header (Wireframe) ── --}}
        <div class="mb-6">
            <a href="#" class="inline-flex items-center gap-1.5 text-sm mb-3">
                <div class="w-4 h-4 bg-gray-300 rounded-sm"></div>
                <span class="bg-gray-200 text-transparent rounded w-40">Kembali ke Detail Tugas</span>
            </a>
            <h1 class="text-2xl font-bold bg-gray-300 text-transparent rounded w-48 mb-1">Update Progress</h1>
            <p class="text-sm bg-gray-200 text-transparent rounded w-64">Tambahkan update untuk tugas ini</p>
        </div>

        {{-- ── Info Tugas (Wireframe) ── --}}
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5 mb-5">
            <h2 class="text-sm font-bold bg-gray-300 text-transparent rounded w-32 mb-4">Informasi Tugas</h2>
            <div class="grid grid-cols-2 gap-4">
                @foreach (['Nomor Tiket', 'Status Saat Ini', 'Judul Laporan'] as $lbl)
                <div class="{{ $loop->last ? 'col-span-2' : '' }}">
                    <p class="text-xs bg-gray-200 text-transparent rounded w-20 mb-1">{{ $lbl }}</p>
                    <p class="text-sm bg-gray-300 text-transparent rounded w-32">Placeholder</p>
                </div>
                @endforeach
            </div>
        </div>

        {{-- ── Form Update (Wireframe) ── --}}
        <form action="#" method="POST" class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-5 mb-5">
            <h2 class="text-sm font-bold bg-gray-300 text-transparent rounded w-40 mb-5">Form Update Progress</h2>

            <div class="space-y-5">
                {{-- Update Status --}}
                <div>
                    <label class="block text-sm font-semibold bg-gray-200 text-transparent rounded w-24 mb-1.5">Update Status</label>
                    <div class="w-full h-12 bg-gray-100 rounded-xl border-2 border-dashed border-gray-200"></div>
                </div>

                {{-- Judul Progress --}}
                <div>
                    <label class="block text-sm font-semibold bg-gray-200 text-transparent rounded w-28 mb-1.5">Judul Progress</label>
                    <div class="w-full h-12 bg-gray-100 rounded-xl border-2 border-dashed border-gray-200"></div>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-sm font-semibold bg-gray-200 text-transparent rounded w-32 mb-1.5">Deskripsi Progress</label>
                    <div class="w-full h-32 bg-gray-100 rounded-xl border-2 border-dashed border-gray-200"></div>
                </div>

                {{-- Foto Dokumentasi --}}
                <div>
                    <label class="block text-sm font-semibold bg-gray-200 text-transparent rounded w-32 mb-1.5">Foto Dokumentasi</label>
                    <div class="flex flex-col items-center justify-center gap-2 py-8 rounded-xl border-2 border-dashed border-gray-200 bg-gray-50">
                        <div class="w-8 h-8 bg-gray-300 rounded-sm"></div>
                        <div class="w-40 h-4 bg-gray-300 rounded"></div>
                    </div>
                </div>

                {{-- Estimasi --}}
                <div>
                    <label class="block text-sm font-semibold bg-gray-200 text-transparent rounded w-40 mb-1.5">Estimasi Penyelesaian</label>
                    <div class="w-full h-12 bg-gray-100 rounded-xl border-2 border-dashed border-gray-200"></div>
                </div>

                {{-- Catatan Internal --}}
                <div>
                    <label class="block text-sm font-semibold bg-gray-200 text-transparent rounded w-32 mb-1.5">Catatan Internal</label>
                    <div class="w-full h-24 bg-gray-100 rounded-xl border-2 border-dashed border-gray-200"></div>
                </div>
            </div>

            <div class="flex gap-3 mt-8">
                <div class="flex-1 h-12 bg-gray-200 rounded-xl"></div>
                <div class="flex-1 h-12 bg-gray-300 rounded-xl"></div>
            </div>
        </form>

        {{-- ── Info Penting (Wireframe) ── --}}
        <div class="flex items-start gap-3 px-4 py-4 rounded-2xl border-2 border-dashed border-gray-300 bg-gray-50 mb-5">
            <div class="w-4 h-4 bg-gray-300 rounded-full shrink-0 mt-0.5"></div>
            <div class="w-full space-y-1">
                <div class="bg-gray-300 text-transparent rounded w-32 h-4"></div>
                <div class="bg-gray-200 text-transparent rounded w-full h-3"></div>
            </div>
        </div>

    </div>
</div>

<x-employee.bottom-nav active="assignments" :badge="0" />

<style>
.input-field-wireframe { 
    width: 100%; padding: .75rem 1rem; border-radius: .75rem; 
    border: 2px dashed #D1D5DB; background: #F9FAFB; color: transparent; 
}
</style>

@endsection