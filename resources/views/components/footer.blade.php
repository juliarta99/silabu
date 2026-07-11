{{--
    SILABU Footer Component (WIREFRAME)
    Usage  : <x-footer />

    Footer PUBLIC  → guest, citizen         (4 kolom: logo, Menu, Layanan, Kontak)
    Footer INTERNAL → employee, admin, super_admin,
                      district_chief, regent  (2 kolom: logo, Alamat)
--}}

@php
    $role = auth()->check() ? auth()->user()->role : 'guest';
    $isPublic = in_array($role, ['guest', 'citizen']);
@endphp

<footer class="bg-white border-gray-200 font-plus-jakarta-sans">

    @if ($isPublic)
    {{-- ═══════════════════════════════════════════
         FOOTER PUBLIC — Guest / Tamu / Warga (WIREFRAME)
         4 kolom: Logo | Menu | Layanan | Kontak
    ════════════════════════════════════════════ --}}
    <div class="max-w-7xl mx-auto px-6 py-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">

            {{-- Kolom 1 — Logo + tagline --}}
            <div class="flex flex-col gap-4">
                <a href="{{ route('home') }}" aria-label="SILABU">
                    <div class="h-7 w-24 bg-gray-300 rounded flex items-center justify-center">
                        <span class="text-[9px] text-gray-500 font-semibold">LOGO</span>
                    </div>
                </a>
                <div class="flex flex-col gap-1.5 max-w-55">
                    <div class="h-3 w-full bg-gray-200 rounded"></div>
                    <div class="h-3 w-2/3 bg-gray-200 rounded"></div>
                </div>
            </div>

            {{-- Kolom 2 — Menu --}}
            <div class="flex flex-col gap-3">
                <div class="h-3.5 w-14 bg-gray-300 rounded"></div>
                <nav class="flex flex-col gap-2.5" aria-label="Menu footer">
                    <div class="h-3 w-16 bg-gray-200 rounded"></div>
                    <div class="h-3 w-14 bg-gray-200 rounded"></div>
                    <div class="h-3 w-24 bg-gray-200 rounded"></div>
                </nav>
            </div>

            {{-- Kolom 3 — Layanan --}}
            <div class="flex flex-col gap-3">
                <div class="h-3.5 w-16 bg-gray-300 rounded"></div>
                <nav class="flex flex-col gap-2.5" aria-label="Layanan footer">
                    <div class="h-3 w-20 bg-gray-200 rounded"></div>
                    <div class="h-3 w-24 bg-gray-200 rounded"></div>
                    <div class="h-3 w-12 bg-gray-200 rounded"></div>
                </nav>
            </div>

            {{-- Kolom 4 — Kontak --}}
            <div class="flex flex-col gap-3">
                <div class="h-3.5 w-14 bg-gray-300 rounded"></div>
                <div class="flex flex-col gap-2.5">
                    <div class="h-3 w-40 bg-gray-200 rounded"></div>
                    <div class="h-3 w-44 bg-gray-200 rounded"></div>
                    <div class="h-3 w-36 bg-gray-200 rounded"></div>
                </div>
            </div>

        </div>
    </div>

    @else
    {{-- ═══════════════════════════════════════════
         FOOTER INTERNAL — Employee / Admin / dll (WIREFRAME)
         2 kolom: Logo + tagline | Alamat
    ════════════════════════════════════════════ --}}
    <div class="max-w-7xl mx-auto px-6 py-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-10">

            {{-- Kolom 1 — Logo + tagline --}}
            <div class="flex flex-col gap-4">
                <a href="{{ route('home') }}" aria-label="SILABU">
                    <div class="h-7 w-24 bg-gray-300 rounded flex items-center justify-center">
                        <span class="text-[9px] text-gray-500 font-semibold">LOGO</span>
                    </div>
                </a>
                <div class="flex flex-col gap-1.5">
                    <div class="h-3 w-full max-w-xs bg-gray-200 rounded"></div>
                    <div class="h-3 w-2/3 max-w-xs bg-gray-200 rounded"></div>
                </div>
            </div>

            {{-- Kolom 2 — Alamat --}}
            <div class="flex flex-col gap-3">
                <div class="h-3.5 w-16 bg-gray-300 rounded"></div>
                <div class="flex flex-col gap-1.5">
                    <div class="h-3 w-full max-w-sm bg-gray-200 rounded"></div>
                    <div class="h-3 w-2/3 max-w-sm bg-gray-200 rounded"></div>
                </div>
            </div>

        </div>
    </div>
    @endif

    {{-- ── Garis pemisah + copyright (sama untuk keduanya) ── --}}
    <div class="border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-center">
            <div class="h-3 w-64 bg-gray-200 rounded"></div>
        </div>
    </div>

</footer>