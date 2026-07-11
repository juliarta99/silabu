@extends('layouts.app')

@section('title', 'Laporan Saya — SILABU')

@section('content')

{{-- ── Header (WIREFRAME) ── --}}
<section class="bg-white border-b border-gray-200">
    <div class="max-w-5xl mx-auto px-5 sm:px-6 pt-24 pb-8
                flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('citizen.dashboard') }}"
               class="inline-flex items-center gap-1.5 text-sm text-gray-400
                      hover:text-gray-600 mb-4 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 16 16" aria-hidden="true">
                    <path d="M10 3L5 8l5 5" stroke="currentColor" stroke-width="1.5"
                          stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Kembali
            </a>
            <div class="h-7 sm:h-8 w-44 bg-gray-300 rounded mb-2"></div>
            <div class="h-3 w-56 bg-gray-200 rounded"></div>
        </div>
        <div class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-gray-300
                  text-white text-sm font-semibold shadow-sm shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 16 16" aria-hidden="true">
                <path d="M8 2v12M2 8h12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
            [ Buat Laporan Baru ]
        </div>
    </div>
</section>

{{-- ── Filter Bar (WIREFRAME, tetap fungsional) ── --}}
<section class="bg-gray-100">
    <div class="max-w-5xl mx-auto px-5 sm:px-6 pt-6">
        <form method="GET" action="{{ route('citizen.reports.index') }}"
            class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 sm:p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 items-end">

                <div>
                    <label for="status" class="block text-xs font-semibold text-gray-700 mb-2">Filter Status</label>
                    <select id="status" name="status" onchange="this.form.submit()"
                            class="w-full px-3 py-2.5 rounded-lg border border-gray-300 bg-gray-100 text-sm
                                text-gray-900 focus:bg-white focus:ring-2 focus:ring-gray-400
                                focus:border-gray-400 outline-none transition-all">
                        <option value="">Semua Status</option>
                        <option value="pending"               {{ request('status') === 'pending' ? 'selected' : '' }}>Baru</option>
                        <option value="in_progress"           {{ request('status') === 'in_progress' ? 'selected' : '' }}>Diproses</option>
                        <option value="under_review"          {{ request('status') === 'under_review' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                        <option value="waiting_for_materials" {{ request('status') === 'waiting_for_materials' ? 'selected' : '' }}>Menunggu Material</option>
                        <option value="completed"             {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="rejected"              {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>

                <div>
                    <label for="period" class="block text-xs font-semibold text-gray-700 mb-2">Periode</label>
                    <select id="period" name="period" onchange="this.form.submit()"
                            class="w-full px-3 py-2.5 rounded-lg border border-gray-300 bg-gray-100 text-sm
                                text-gray-900 focus:bg-white focus:ring-2 focus:ring-gray-400
                                focus:border-gray-400 outline-none transition-all">
                        <option value="">Semua Waktu</option>
                        <option value="7"  {{ request('period') === '7' ? 'selected' : '' }}>7 Hari Terakhir</option>
                        <option value="30" {{ request('period') === '30' ? 'selected' : '' }}>30 Hari Terakhir</option>
                        <option value="90" {{ request('period') === '90' ? 'selected' : '' }}>3 Bulan Terakhir</option>
                    </select>
                </div>

                <div>
                    <a href="{{ route('citizen.reports.index') }}"
                    class="flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-lg
                            border border-gray-300 bg-gray-50 text-gray-500 text-sm font-semibold
                            hover:bg-gray-100 transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 16 16" aria-hidden="true">
                            <path d="M13 8H3m0 0l4-4M3 8l4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        [ Reset Filter ]
                    </a>
                </div>
            </div>

            <div class="border-t border-gray-200 mt-5 pt-4">
                <div class="h-3 w-56 bg-gray-200 rounded"></div>
            </div>
        </form>
    </div>
</section>

{{-- ── List Laporan (WIREFRAME) ── --}}
<section class="bg-gray-100 pb-16">
    <div class="max-w-5xl mx-auto px-5 sm:px-6 pt-6">
        <div class="flex flex-col gap-5">
            @for ($i = 0; $i < 4; $i++)
            @php
                // Variasi state untuk menunjukkan kondisi banner/aksi yang berbeda pada wireframe
                $needsVerification = $i === 1;
                $needsRating       = $i === 2;
                $canDelete         = $i === 0;
                $needsAction       = $needsVerification || $needsRating;
                $wrapperBorder     = $needsAction ? 'border-2 border-gray-300' : 'border border-gray-200';
            @endphp

            <div class="bg-white rounded-2xl {{ $wrapperBorder }} overflow-hidden shadow-sm">

                {{-- Banner aksi (WIREFRAME) --}}
                @if ($needsVerification)
                <div class="flex items-center gap-2.5 px-5 py-3 bg-gray-100 border-b border-gray-200">
                    <span class="w-5 h-5 rounded-full bg-gray-400 text-white flex items-center justify-center shrink-0 text-xs font-bold">!</span>
                    <div class="h-3 w-72 bg-gray-200 rounded"></div>
                </div>
                @elseif ($needsRating)
                <div class="flex items-center gap-2.5 px-5 py-3 bg-gray-100 border-b border-gray-200">
                    <span class="w-5 h-5 rounded-full bg-gray-400 text-white flex items-center justify-center shrink-0 text-xs font-bold">!</span>
                    <div class="h-3 w-80 bg-gray-200 rounded"></div>
                </div>
                @endif

                {{-- Body --}}
                <div class="flex flex-col sm:flex-row gap-4 p-5">

                    {{-- Foto placeholder --}}
                    <div class="block w-full sm:w-40 h-40 sm:h-auto shrink-0 rounded-xl overflow-hidden bg-gray-200
                                flex items-center justify-center">
                        <span class="text-gray-400 text-xs">[ FOTO ]</span>
                    </div>

                    {{-- Info placeholder --}}
                    <div class="flex-1 min-w-0">

                        {{-- Tiket + Badge --}}
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            <div class="h-2.5 w-16 bg-gray-200 rounded"></div>
                            <div class="h-5 w-20 bg-gray-300 rounded-full"></div>
                            <div class="h-5 w-24 bg-gray-100 border border-gray-200 rounded-full"></div>
                        </div>

                        {{-- Judul --}}
                        <div class="h-4.5 w-2/3 bg-gray-300 rounded mb-2.5"></div>

                        {{-- Tags --}}
                        <div class="flex flex-wrap gap-1.5 mb-2.5">
                            <div class="h-5 w-16 bg-gray-100 border border-gray-200 rounded-full"></div>
                            <div class="h-5 w-20 bg-gray-100 border border-gray-200 rounded-full"></div>
                        </div>

                        {{-- Meta --}}
                        <div class="flex flex-col gap-1.5">
                            <div class="h-2.5 w-48 bg-gray-200 rounded"></div>
                            <div class="h-2.5 w-40 bg-gray-200 rounded"></div>
                            <div class="h-2.5 w-56 bg-gray-200 rounded"></div>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex flex-col gap-2.5 w-full sm:w-50 shrink-0">

                        <a href="#"
                           class="flex items-center justify-center px-4 py-2.5 rounded-lg bg-gray-300
                                  hover:bg-gray-400 text-white text-sm font-semibold transition-colors">
                            [ Lihat Detail ]
                        </a>

                        @if ($canDelete)
                        <div x-data="{ openDelete: false }">
                            <button type="button" x-on:click="openDelete = true"
                                    class="flex items-center justify-center gap-1.5 px-4 py-2.5 w-full rounded-lg
                                        border border-gray-300 bg-gray-50 text-gray-500 text-sm font-semibold
                                        hover:bg-gray-100 transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 16 16">
                                    <path d="M2 4h12M5.333 4V2.667h5.334V4M6.667 7.333v4M9.333 7.333v4M3.333 4l.667 9.333h8L12.667 4"
                                        stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                [ Hapus Laporan ]
                            </button>

                            <template x-teleport="body">
                                <div x-show="openDelete" style="display:none;"
                                    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-sm"
                                    x-transition:enter="transition ease-out duration-300"
                                    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                    x-transition:leave="transition ease-in duration-200"
                                    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

                                    <div x-show="openDelete" x-on:click.away="openDelete = false"
                                        class="bg-white rounded-2xl shadow-xl w-full max-w-sm p-6"
                                        x-transition:enter="transition ease-out duration-300"
                                        x-transition:enter-start="opacity-0 scale-95"
                                        x-transition:enter-end="opacity-100 scale-100">

                                        <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center mx-auto mb-4">
                                            <svg class="w-6 h-6 text-gray-400" fill="none" viewBox="0 0 24 24">
                                                <path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"
                                                    stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div class="h-4 w-40 bg-gray-300 rounded mx-auto mb-3"></div>
                                        <div class="flex flex-col items-center gap-1.5 mb-6">
                                            <div class="h-3 w-full bg-gray-200 rounded"></div>
                                            <div class="h-3 w-2/3 bg-gray-200 rounded"></div>
                                        </div>

                                        <div class="flex flex-col-reverse sm:flex-row gap-3">
                                            <button type="button" x-on:click="openDelete = false"
                                                    class="px-4 py-2.5 text-sm font-semibold text-gray-500 bg-gray-100
                                                        hover:bg-gray-200 rounded-lg transition-colors w-full">
                                                [ Batal ]
                                            </button>
                                            <form method="POST"
                                                action="{{ route('citizen.reports.destroy', 'CONTOH-KODE') }}"
                                                class="w-full">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                        class="px-4 py-2.5 text-sm font-semibold text-white bg-gray-400
                                                            hover:opacity-90 rounded-lg transition-opacity w-full">
                                                    [ Ya, Hapus ]
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                        @endif

                        @if ($needsVerification)
                            <div x-data="{ openConfirm: false, openReject: false }" class="flex flex-col gap-2.5 w-full">

                                <button type="button"
                                        x-on:click="openConfirm = true"
                                        class="flex items-center justify-center gap-1.5 px-4 py-2.5 w-full rounded-lg bg-gray-400 hover:opacity-90 text-white text-sm font-semibold transition-opacity">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 16 16" aria-hidden="true">
                                        <path d="M3 8l3.5 3.5L13 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    [ Konfirmasi Selesai ]
                                </button>

                                <button type="button"
                                        x-on:click="openReject = true"
                                        class="flex items-center justify-center px-4 py-2.5 w-full rounded-lg border border-gray-300 bg-gray-50 text-gray-500 text-sm font-semibold hover:bg-gray-100 transition-colors">
                                    [ Laporkan Belum Selesai ]
                                </button>

                                {{-- Modal Konfirmasi Selesai --}}
                                <template x-teleport="body">
                                    <div x-show="openConfirm"
                                        style="display: none;"
                                        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-sm"
                                        x-transition:enter="transition ease-out duration-300"
                                        x-transition:enter-start="opacity-0"
                                        x-transition:enter-end="opacity-100"
                                        x-transition:leave="transition ease-in duration-200"
                                        x-transition:leave-start="opacity-100"
                                        x-transition:leave-end="opacity-0">

                                        <div x-show="openConfirm"
                                            x-on:click.away="openConfirm = false"
                                            class="bg-white rounded-2xl shadow-xl w-full max-w-sm p-6"
                                            x-transition:enter="transition ease-out duration-300"
                                            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                                            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                                            x-transition:leave="transition ease-in duration-200"
                                            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                                            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">

                                            <div class="h-4 w-44 bg-gray-300 rounded mb-3"></div>
                                            <div class="flex flex-col gap-1.5 mb-6">
                                                <div class="h-3 w-full bg-gray-200 rounded"></div>
                                                <div class="h-3 w-3/4 bg-gray-200 rounded"></div>
                                            </div>

                                            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3">
                                                <button type="button" x-on:click="openConfirm = false"
                                                        class="px-4 py-2.5 text-sm font-semibold text-gray-500 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors w-full sm:w-auto">
                                                    [ Batal ]
                                                </button>
                                                <form method="POST" action="{{ route('citizen.reports.confirm', 'CONTOH-KODE') }}" class="w-full sm:w-auto">
                                                    @csrf
                                                    <button type="submit"
                                                            class="px-4 py-2.5 text-sm font-semibold text-white bg-gray-400 hover:opacity-90 rounded-lg transition-opacity w-full">
                                                        [ Ya, Sudah Selesai ]
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </template>

                                {{-- Modal Laporkan Belum Selesai --}}
                                <template x-teleport="body">
                                    <div x-show="openReject"
                                        style="display: none;"
                                        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-sm"
                                        x-transition:enter="transition ease-out duration-300"
                                        x-transition:enter-start="opacity-0"
                                        x-transition:enter-end="opacity-100"
                                        x-transition:leave="transition ease-in duration-200"
                                        x-transition:leave-start="opacity-100"
                                        x-transition:leave-end="opacity-0">

                                        <div x-show="openReject"
                                            x-on:click.away="openReject = false"
                                            class="bg-white rounded-2xl shadow-xl w-full max-w-sm p-6"
                                            x-transition:enter="transition ease-out duration-300"
                                            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                                            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                                            x-transition:leave="transition ease-in duration-200"
                                            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                                            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">

                                            <div class="h-4 w-48 bg-gray-300 rounded mb-3"></div>
                                            <div class="flex flex-col gap-1.5 mb-6">
                                                <div class="h-3 w-full bg-gray-200 rounded"></div>
                                                <div class="h-3 w-3/4 bg-gray-200 rounded"></div>
                                            </div>

                                            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3">
                                                <button type="button" x-on:click="openReject = false"
                                                        class="px-4 py-2.5 text-sm font-semibold text-gray-500 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors w-full sm:w-auto">
                                                    [ Batal ]
                                                </button>
                                                <form method="POST" action="{{ route('citizen.reports.reject-completion', 'CONTOH-KODE') }}" class="w-full sm:w-auto">
                                                    @csrf
                                                    <button type="submit"
                                                            class="px-4 py-2.5 text-sm font-semibold text-white bg-gray-400 hover:opacity-90 rounded-lg transition-opacity w-full">
                                                        [ Ya, Belum Selesai ]
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        @endif

                        @if ($needsRating)
                        <a href="#"
                           class="flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg
                                  bg-gray-300 hover:bg-gray-400 text-gray-900 text-sm font-semibold
                                  transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                                <path d="M8 1l1.9 4.5L15 6l-3.6 3.2L12.4 14 8 11.5 3.6 14l1-4.8L1 6l5.1-.5L8 1z"/>
                            </svg>
                            [ Beri Rating ]
                        </a>
                        @endif

                    </div>
                </div>
            </div>
            @endfor
        </div>

        {{-- Pagination placeholder --}}
        <div class="mt-8 flex justify-center gap-2">
            <div class="h-8 w-8 bg-gray-200 rounded"></div>
            <div class="h-8 w-8 bg-gray-300 rounded"></div>
            <div class="h-8 w-8 bg-gray-200 rounded"></div>
            <div class="h-8 w-8 bg-gray-200 rounded"></div>
        </div>

    </div>
</section>

@endsection