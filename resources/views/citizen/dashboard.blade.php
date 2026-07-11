@extends('layouts.app')

@section('title', 'Dashboard Saya — SILABU')

@section('content')

@php
$name     = $user->name;
$initials = strtoupper(implode('', array_map(fn($w) => $w[0], array_slice(explode(' ', $name), 0, 2))));
$email    = $citizen?->email ?? '—';
$picture  = $user->picture ? asset('storage/' . $user->picture) : null;

$statusLabel = [
    'pending'               => 'Baru',
    'in_progress'           => 'Diproses',
    'under_review'          => 'Menunggu Verifikasi',
    'waiting_for_materials' => 'Menunggu Material',
    'completed'             => 'Selesai',
    'rejected'              => 'Ditolak',
];

$statusBadge = [
    'pending'               => 'bg-gray-200 text-gray-600',
    'in_progress'           => 'bg-gray-300 text-white',
    'under_review'          => 'bg-gray-300 text-white',
    'waiting_for_materials' => 'bg-gray-300 text-white',
    'completed'             => 'bg-gray-400 text-white',
    'rejected'              => 'bg-gray-400 text-white',
];

$pct         = $nextRewardThreshold > 0
    ? min(100, round($poinReward / $nextRewardThreshold * 100))
    : 100;
$sisaPoin    = max(0, $nextRewardThreshold - $poinReward);
@endphp

<div class="bg-gray-100 min-h-[calc(100vh-68px)] py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-8">

        {{-- ════ HEADING (WIREFRAME) ════ --}}
        <div class="mb-7">
            <div class="h-7 sm:h-8 w-52 bg-gray-300 rounded mb-2"></div>
            <div class="h-3 w-64 bg-gray-200 rounded"></div>
        </div>

        {{-- ════════════════════════════════════════
             ROW 1: Stat cards + Profile card (WIREFRAME)
        ════════════════════════════════════════ --}}
        <div class="flex flex-col md:flex-row gap-4 mb-6">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 w-full h-full">

                @for ($i = 0; $i < 4; $i++)
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 flex flex-col gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gray-200 flex items-center justify-center">
                        <span class="text-gray-400 text-[9px]">ICON</span>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <div class="h-6 w-12 bg-gray-300 rounded"></div>
                        <div class="h-2.5 w-20 bg-gray-200 rounded"></div>
                    </div>
                </div>
                @endfor

            </div>
            {{-- Profile card (WIREFRAME) --}}
            <div class="w-full md:w-max
                        bg-white rounded-2xl border border-gray-200 shadow-sm p-5
                        flex flex-row lg:flex-col items-center lg:items-start gap-4">
                <div class="flex items-center gap-3 flex-1 min-w-0">
                    <span class="w-12 h-12 rounded-full bg-gray-300 shrink-0"></span>
                    <div class="min-w-0 flex flex-col gap-1.5">
                        <div class="h-3 w-24 bg-gray-300 rounded"></div>
                        <div class="h-2.5 w-32 bg-gray-200 rounded"></div>
                    </div>
                </div>
                <div class="shrink-0 lg:w-full px-4 py-2 rounded-xl border border-gray-300 bg-gray-50
                            text-gray-400 text-xs font-semibold
                            text-center whitespace-nowrap">
                    [ Edit Profile ]
                </div>
            </div>
        </div>


        {{-- ════════════════════════════════════════
             ROW 2: Aksi Cepat + Laporan Terbaru | Notifikasi + Poin (WIREFRAME)
        ════════════════════════════════════════ --}}
        <div class="grid grid-cols-1 lg:grid-cols-[1fr_300px] gap-6">

            {{-- ════ LEFT ════ --}}
            <div class="flex flex-col gap-5">

                {{-- Aksi Cepat (WIREFRAME) --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                    <div class="h-4.5 w-24 bg-gray-300 rounded mb-4"></div>
                    <div class="grid grid-cols-3 gap-3">

                        @for ($i = 0; $i < 3; $i++)
                        <div class="flex flex-col items-center gap-2.5 p-4 rounded-xl border border-gray-200">
                            <div class="w-10 h-10 rounded-xl bg-gray-200 flex items-center justify-center">
                                <span class="text-gray-400 text-[8px]">ICON</span>
                            </div>
                            <div class="flex flex-col items-center gap-1.5 w-full">
                                <div class="h-3 w-20 bg-gray-300 rounded"></div>
                                <div class="h-2.5 w-24 bg-gray-200 rounded"></div>
                            </div>
                        </div>
                        @endfor

                    </div>
                </div>

                {{-- Laporan Terbaru (WIREFRAME) --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center justify-between mb-5">
                        <div class="h-4.5 w-32 bg-gray-300 rounded"></div>
                        <div class="h-3 w-20 bg-gray-200 rounded"></div>
                    </div>

                    <div class="flex flex-col divide-y divide-gray-100">
                        @for ($i = 0; $i < 3; $i++)
                        <div class="py-4 first:pt-0 last:pb-0">
                            <div class="flex gap-3">
                                {{-- Foto placeholder --}}
                                <div class="w-16 h-16 rounded-xl overflow-hidden bg-gray-200 shrink-0 flex items-center justify-center">
                                    <span class="text-gray-400 text-[8px]">FOTO</span>
                                </div>

                                {{-- Info placeholder --}}
                                <div class="flex-1 min-w-0 flex flex-col gap-1.5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <div class="h-2.5 w-14 bg-gray-200 rounded"></div>
                                        <div class="h-4 w-16 bg-gray-200 rounded-full"></div>
                                        <div class="h-2.5 w-16 bg-gray-200 rounded ml-auto"></div>
                                    </div>
                                    <div class="h-3.5 w-2/3 bg-gray-300 rounded"></div>
                                    <div class="flex gap-1.5">
                                        <div class="h-4 w-14 bg-gray-100 border border-gray-200 rounded-full"></div>
                                        <div class="h-4 w-14 bg-gray-100 border border-gray-200 rounded-full"></div>
                                    </div>
                                    <div class="h-2.5 w-3/4 bg-gray-200 rounded"></div>
                                </div>
                            </div>
                        </div>
                        @endfor
                    </div>
                </div>

            </div>{{-- end left --}}

            {{-- ════ RIGHT ════ --}}
            <div class="flex flex-col gap-5">

                {{-- Notifikasi (WIREFRAME) --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V4a2 2 0 10-4 0v1.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"
                                    stroke="currentColor" stroke-width="1.75"
                                    stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <div class="h-3.5 w-20 bg-gray-300 rounded"></div>
                        </div>
                        <span class="w-2 h-2 rounded-full bg-gray-300"></span>
                    </div>

                    <div class="flex flex-col gap-2">
                        @for ($i = 0; $i < 3; $i++)
                        <div class="px-3.5 py-3 rounded-xl bg-gray-100 border border-gray-200 flex flex-col gap-1.5">
                            <div class="h-2.5 w-16 bg-gray-300 rounded"></div>
                            <div class="h-2.5 w-full bg-gray-200 rounded"></div>
                            <div class="h-2 w-12 bg-gray-200 rounded"></div>
                        </div>
                        @endfor
                    </div>

                    <div class="mt-3 h-3 w-40 bg-gray-200 rounded mx-auto"></div>
                </div>


                {{-- Poin Reward (WIREFRAME) --}}
                <div class="bg-gray-300 rounded-2xl p-5 text-white">
                    <div class="flex items-center gap-2.5 mb-4">
                        <div class="w-9 h-9 rounded-xl bg-white/20 flex items-center justify-center shrink-0">
                            <span class="text-white text-[8px]">ICON</span>
                        </div>
                        <div class="flex flex-col gap-1">
                            <div class="h-3 w-20 bg-white/50 rounded"></div>
                            <div class="h-2.5 w-28 bg-white/30 rounded"></div>
                        </div>
                    </div>

                    {{-- Poin + target --}}
                    <div class="h-9 w-32 bg-white/40 rounded mb-2"></div>

                    {{-- Progress bar --}}
                    <div class="w-full bg-white/20 rounded-full h-2 mb-3">
                        <div class="bg-white h-2 rounded-full" style="width: 45%"></div>
                    </div>

                    <div class="h-2.5 w-full bg-white/30 rounded mb-4"></div>

                    <div class="block w-full py-2.5 rounded-xl bg-white/80 text-gray-400 text-sm font-bold text-center">
                        [ Klaim Reward ]
                    </div>
                </div>

            </div>{{-- end right --}}

        </div>
    </div>
</div>

@endsection