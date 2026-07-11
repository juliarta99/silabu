@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

{{-- ═══════════════════════════════════
     HERO (WIREFRAME)
════════════════════════════════════ --}}
<section class="relative min-h-125 lg:min-h-145 flex items-center bg-gray-300">

    {{-- placeholder gambar background --}}
    <div class="absolute inset-0 bg-gray-300 flex items-center justify-center">
        <span class="text-gray-400 text-sm font-medium">[ IMAGE PLACEHOLDER ]</span>
    </div>
    <div class="absolute inset-0 bg-gray-400/40"></div>

    <div class="relative z-10 w-full max-w-7xl mx-auto px-5 sm:px-6 py-14">
        <div class="max-w-2xl">
            {{-- placeholder judul --}}
            <div class="h-10 sm:h-12 md:h-16 w-3/4 bg-gray-200 rounded mb-3"></div>
            {{-- placeholder subjudul --}}
            <div class="h-5 sm:h-6 w-full bg-gray-200/80 rounded mb-3"></div>
            {{-- placeholder deskripsi (2 baris) --}}
            <div class="flex flex-col gap-2 mb-8 max-w-lg">
                <div class="h-3 w-full bg-gray-200/60 rounded"></div>
                <div class="h-3 w-2/3 bg-gray-200/60 rounded"></div>
            </div>
            <div class="flex flex-wrap gap-3">
                <div class="h-10 w-40 bg-gray-100 border border-gray-300 rounded-lg flex items-center justify-center text-xs text-gray-400">
                    [ Button Primary ]
                </div>
                <div class="h-10 w-36 bg-gray-100 border border-gray-300 rounded-lg flex items-center justify-center text-xs text-gray-400">
                    [ Button Secondary ]
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════
     STATS BAR (WIREFRAME)
════════════════════════════════════ --}}
<section class="bg-gray-50 border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 py-8 sm:py-10">
        <div class="grid grid-cols-3 divide-x divide-gray-200">
            @for ($i = 0; $i < 3; $i++)
            <div class="flex flex-col items-center gap-2 px-3">
                <div class="h-6 w-16 bg-gray-300 rounded"></div>
                <div class="h-3 w-24 bg-gray-200 rounded"></div>
            </div>
            @endfor
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════
     LAPORAN TERBARU (WIREFRAME)
════════════════════════════════════ --}}
<section class="bg-gray-100 py-14 sm:py-16">
    <div class="max-w-7xl mx-auto px-5 sm:px-6">

        <div class="text-center mb-10 flex flex-col items-center gap-2">
            <div class="h-7 sm:h-8 w-56 bg-gray-300 rounded"></div>
            <div class="h-3 w-72 bg-gray-200 rounded"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @for ($i = 0; $i < 6; $i++)
            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm">
                {{-- placeholder foto --}}
                <div class="h-40 bg-gray-300 flex items-center justify-center">
                    <span class="text-gray-400 text-xs">[ FOTO ]</span>
                </div>
                <div class="p-4 flex flex-col gap-2">
                    <div class="flex items-center justify-between">
                        <div class="h-4 w-24 bg-gray-300 rounded"></div>
                        <div class="h-4 w-16 bg-gray-200 rounded-full"></div>
                    </div>
                    <div class="h-3 w-full bg-gray-200 rounded"></div>
                    <div class="h-3 w-2/3 bg-gray-200 rounded"></div>
                    <div class="flex gap-2 mt-1">
                        <div class="h-5 w-14 bg-gray-100 border border-gray-200 rounded-full"></div>
                        <div class="h-5 w-14 bg-gray-100 border border-gray-200 rounded-full"></div>
                    </div>
                </div>
            </div>
            @endfor
        </div>

        <div class="text-center mt-10">
            <div class="inline-flex h-10 w-48 bg-gray-100 border border-gray-300 rounded-lg items-center justify-center text-xs text-gray-400">
                [ Lihat Semua Laporan ]
            </div>
        </div>

    </div>
</section>

{{-- ═══════════════════════════════════
     TENTANG SILABU (WIREFRAME)
════════════════════════════════════ --}}
<section class="bg-white py-14 sm:py-16">
    <div class="max-w-7xl mx-auto px-5 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">

            <div>
                <div class="h-7 sm:h-8 w-56 bg-gray-300 rounded mb-4"></div>
                <div class="flex flex-col gap-2 mb-4">
                    <div class="h-3 w-full bg-gray-200 rounded"></div>
                    <div class="h-3 w-full bg-gray-200 rounded"></div>
                    <div class="h-3 w-3/4 bg-gray-200 rounded"></div>
                </div>
                <div class="flex flex-col gap-2 mb-8">
                    <div class="h-3 w-full bg-gray-200 rounded"></div>
                    <div class="h-3 w-2/3 bg-gray-200 rounded"></div>
                </div>
                <div class="inline-flex h-10 w-44 bg-gray-100 border border-gray-300 rounded-lg items-center justify-center text-xs text-gray-400">
                    [ Pelajari Lebih Lanjut ]
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @for ($i = 0; $i < 4; $i++)
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 flex flex-col gap-3">
                    {{-- placeholder ikon --}}
                    <div class="w-9 h-9 bg-gray-300 rounded-lg flex items-center justify-center">
                        <span class="text-gray-400 text-[10px]">ICON</span>
                    </div>
                    <div class="h-4 w-3/4 bg-gray-300 rounded"></div>
                    <div class="h-3 w-full bg-gray-200 rounded"></div>
                </div>
                @endfor
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════
     FAQ (WIREFRAME)
════════════════════════════════════ --}}
<section class="bg-gray-100 py-14 sm:py-16">
    <div class="max-w-2xl mx-auto px-5 sm:px-6">

        <div class="text-center mb-10 flex flex-col items-center gap-2">
            <div class="h-7 sm:h-8 w-56 bg-gray-300 rounded"></div>
            <div class="h-3 w-72 bg-gray-200 rounded"></div>
        </div>

        <div class="flex flex-col gap-3">
            @for ($i = 0; $i < 4; $i++)
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
                <div class="w-full flex items-center justify-between gap-4 px-5 py-4">
                    <div class="h-4 w-2/3 bg-gray-300 rounded"></div>
                    <div class="w-4 h-4 bg-gray-300 rounded-full shrink-0"></div>
                </div>
            </div>
            @endfor
        </div>

    </div>
</section>

{{-- ═══════════════════════════════════
     HUBUNGI KAMI (WIREFRAME)
════════════════════════════════════ --}}
<section class="bg-white py-14 sm:py-16">
    <div class="max-w-7xl mx-auto px-5 sm:px-6">

        <div class="text-center mb-10 flex flex-col items-center gap-2">
            <div class="h-7 sm:h-8 w-56 bg-gray-300 rounded"></div>
            <div class="h-3 w-72 bg-gray-200 rounded"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 max-w-2xl mx-auto">
            @for ($i = 0; $i < 3; $i++)
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-5 flex flex-col items-center gap-2">
                <div class="w-9 h-9 bg-gray-300 rounded-full flex items-center justify-center">
                    <span class="text-gray-400 text-[9px]">ICON</span>
                </div>
                <div class="h-3 w-16 bg-gray-200 rounded"></div>
                <div class="h-3 w-24 bg-gray-300 rounded"></div>
            </div>
            @endfor
        </div>
    </div>
</section>

@endsection