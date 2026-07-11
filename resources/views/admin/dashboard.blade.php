@extends('layouts.admin') 

@section('content')
<div class="flex min-h-screen bg-gray-100 font-plus-jakarta-sans">
    <main class="flex-1 p-6 md:p-8 lg:p-10 overflow-y-auto">
        
        <div class="mb-8">
            <div class="h-8 w-64 bg-gray-300 rounded mb-2.5"></div>
            <div class="h-3 w-80 bg-gray-200 rounded"></div>
        </div>

        {{-- ── Card Statistik Utama (WIREFRAME) ── --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            @for ($i = 0; $i < 4; $i++)
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 rounded-lg bg-gray-200 text-gray-400 flex items-center justify-center">
                        <span class="text-[9px] font-semibold">ICON</span>
                    </div>
                </div>
                <div class="h-7 w-16 bg-gray-300 rounded mb-2"></div>
                <div class="h-2.5 w-24 bg-gray-200 rounded"></div>
            </div>
            @endfor
        </div>

        {{-- ── Aksi Cepat (Navigasi) — WIREFRAME ── --}}
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 mb-8">
            <div class="h-5 w-24 bg-gray-300 rounded mb-4"></div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                @for ($i = 0; $i < 6; $i++)
                <div class="flex flex-col items-center justify-center p-4 bg-gray-100 text-gray-400 rounded-xl text-center gap-2">
                    <div class="w-6 h-6 rounded bg-gray-200 flex items-center justify-center">
                        <span class="text-[6px]">ICON</span>
                    </div>
                    <div class="h-2.5 w-16 bg-gray-200 rounded"></div>
                </div>
                @endfor
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            
            {{-- ── Distribusi Pengguna per Role (WIREFRAME) ── --}}
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <div class="h-5 w-56 bg-gray-300 rounded mb-6"></div>
                <div class="space-y-5">
                    @for ($i = 0; $i < 4; $i++)
                    <div>
                        <div class="flex justify-between mb-1.5">
                            <div class="h-3 w-24 bg-gray-300 rounded"></div>
                            <div class="h-3 w-16 bg-gray-200 rounded"></div>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-2">
                            <div class="bg-gray-300 h-2 rounded-full" style="width: {{ [70, 45, 30, 15][$i] }}%"></div>
                        </div>
                    </div>
                    @endfor
                </div>
            </div>

            {{-- ── Aktivitas Terbaru (WIREFRAME) ── --}}
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <div class="h-5 w-40 bg-gray-300 rounded mb-6"></div>
                <div class="relative pl-4 border-l-2 border-gray-200 space-y-6">

                    @for ($i = 0; $i < 4; $i++)
                    <div class="relative">
                        <div class="absolute -left-[21px] mt-1.5 w-2.5 h-2.5 rounded-full bg-gray-300 border-2 border-white"></div>
                        <div class="h-3.5 w-40 bg-gray-300 rounded mb-1.5"></div>
                        <div class="h-3 w-56 bg-gray-200 rounded mb-1.5"></div>
                        <div class="h-2.5 w-32 bg-gray-100 rounded"></div>
                    </div>
                    @endfor

                </div>
            </div>
        </div>
    </main>
</div>
@endsection