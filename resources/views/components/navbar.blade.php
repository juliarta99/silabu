@php
    $user     = auth()->user();
    $role     = $user?->role ?? 'guest';
    $position = ($role === 'employee') ? ($user->employee?->position ?? '') : '';
    $initials = $user ? strtoupper(substr($user->name, 0, 2)) : '';
    $picture  = ($user && $user->picture) ? asset('storage/' . $user->picture) : null;
    $userName = $user?->name ?? '';

    $isGuest        = $role === 'guest';
    $isCitizen      = $role === 'citizen';
    $isFieldOfficer = $role === 'employee' && $position === 'field_officer';
    $isSupervisor   = $role === 'employee' && $position === 'supervisor';
    $isHoD          = $role === 'employee' && $position === 'head_of_department';
    $isRegent        = $role === 'regent';
    $isDistrictChief = $role === 'district_chief';
    $isAdmin = $role === 'admin' || $role === 'super_admin';
    $isLoggedIn      = ! $isGuest;

    $profileRoute = match(true) {
        $isFieldOfficer  => route('employee.profile'),
        $isSupervisor    => route('employee.profile'),
        $isHoD           => route('employee.profile'),
        $isRegent        => route('regent.profile'),
        $isDistrictChief => route('district-chief.profile'),
        default          => null,
    };

    $districtName = $isDistrictChief
        ? ($user->districtChief?->district?->name ?? '')
        : '';

    $roleLabel = match(true) {
        $isCitizen       => 'Warga',
        $isFieldOfficer  => 'Petugas Lapangan',
        $isSupervisor    => 'Supervisor',
        $isHoD           => 'Kepala Dinas',
        $isRegent        => 'Bupati/Pejabat',
        $isDistrictChief => 'Camat' . ($districtName ? ' ' . $districtName : ''),
        default          => '',
    };
@endphp

{{-- ════ MODAL LOGOUT KONFIRMASI (WIREFRAME) ════ --}}
<div
    x-data="{ showLogout: false }"
    x-on:show-logout-modal.window="showLogout = true"
    @keydown.escape.window="showLogout = false"
>
    {{-- Overlay --}}
    <div
        x-show="showLogout"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-gray-500/40 z-[9998] flex items-center justify-center p-4"
        @click.self="showLogout = false"
        style="display:none;"
    >
        {{-- Modal --}}
        <div
            x-show="showLogout"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="bg-white rounded-2xl shadow-xl w-full max-w-sm overflow-hidden border border-gray-200"
        >
            {{-- Icon placeholder --}}
            <div class="flex flex-col items-center px-6 pt-7 pb-5">
                <div class="w-14 h-14 rounded-full bg-gray-200 border border-gray-300
                            flex items-center justify-center mb-4">
                    <svg class="w-7 h-7 text-gray-400" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"
                              stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                {{-- placeholder judul --}}
                <div class="h-4 w-40 bg-gray-300 rounded mb-2"></div>
                {{-- placeholder deskripsi (2 baris) --}}
                <div class="flex flex-col items-center gap-1.5 w-full">
                    <div class="h-3 w-56 bg-gray-200 rounded"></div>
                    <div class="h-3 w-44 bg-gray-200 rounded"></div>
                </div>
            </div>

            {{-- Info user (placeholder) --}}
            <div class="mx-5 mb-5 flex items-center gap-3 px-4 py-3 rounded-xl bg-gray-100 border border-gray-200">
                <span class="w-8 h-8 rounded-full bg-gray-300 shrink-0"></span>
                <div class="min-w-0 flex flex-col gap-1.5 flex-1">
                    <div class="h-3 w-24 bg-gray-300 rounded"></div>
                    <div class="h-2.5 w-16 bg-gray-200 rounded"></div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex gap-3 px-5 pb-6">
                <button
                    type="button"
                    @click="showLogout = false"
                    class="flex-1 py-3 rounded-xl border border-gray-300 bg-gray-50 text-gray-400
                           text-sm font-semibold hover:bg-gray-100 transition-colors"
                >
                    [ Batal ]
                </button>
                <form method="POST" action="{{ route('logout') }}" class="flex-1">
                    @csrf
                    <button type="submit"
                            class="w-full py-3 rounded-xl bg-gray-400 hover:bg-gray-500
                                   text-white text-sm font-semibold transition-colors">
                        [ Ya, Keluar ]
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ════ NAVBAR (WIREFRAME) ════ --}}
<nav
    x-data="{ mobileOpen: false }"
    class="fixed top-0 inset-x-0 z-[9999] bg-white border-b border-gray-200 shadow-sm font-plus-jakarta-sans"
>
    <div class="max-w-7xl mx-auto px-5 sm:px-6 h-[68px] flex items-center justify-between gap-3">

        {{-- Logo placeholder --}}
        <a href="{{ route('home') }}" aria-label="SILABU" class="shrink-0">
            <div class="h-6 w-24 bg-gray-300 rounded flex items-center justify-center">
                <span class="text-[9px] text-gray-500 font-semibold">LOGO</span>
            </div>
        </a>

        {{-- ════ DESKTOP NAV ════ --}}
        <div class="hidden lg:flex items-center gap-2">

            @if ($isGuest)
                <div class="h-3 w-16 bg-gray-200 rounded"></div>
                <div class="h-3 w-24 bg-gray-200 rounded"></div>
                <div class="h-3 w-16 bg-gray-200 rounded"></div>
                <div class="h-3 w-14 bg-gray-200 rounded"></div>
                <div class="ml-2 h-9 w-40 bg-gray-300 rounded-lg"></div>
            @endif

            @if ($isCitizen)
                <div class="h-3 w-16 bg-gray-200 rounded"></div>
                <div class="h-3 w-24 bg-gray-200 rounded"></div>
                <div class="h-3 w-16 bg-gray-200 rounded"></div>
                <div class="ml-2 h-9 w-40 bg-gray-300 rounded-lg"></div>
            @endif

            @if ($isFieldOfficer)
                <div class="h-3 w-20 bg-gray-200 rounded"></div>
                <div class="ml-1 h-9 w-28 bg-gray-300 rounded-lg"></div>
            @endif

            @if ($isAdmin)
                <div class="h-9 w-28 bg-gray-300 rounded-lg"></div>
            @endif

            @if ($isSupervisor)
                <div class="h-3 w-20 bg-gray-200 rounded"></div>
                <div class="h-3 w-24 bg-gray-200 rounded"></div>
                <div class="h-3 w-28 bg-gray-200 rounded"></div>
                <div class="h-3 w-24 bg-gray-200 rounded"></div>
                <div class="h-3 w-20 bg-gray-200 rounded"></div>
                <div class="ml-1 h-9 w-24 bg-gray-300 rounded-lg"></div>
            @endif

            @if ($isHoD)
                <div class="h-3 w-20 bg-gray-200 rounded"></div>
                <div class="h-3 w-24 bg-gray-200 rounded"></div>
                <div class="h-3 w-24 bg-gray-200 rounded"></div>
                <div class="h-3 w-20 bg-gray-200 rounded"></div>
                <div class="ml-1 h-9 w-24 bg-gray-300 rounded-lg"></div>
            @endif

            @if ($isRegent)
                <div class="h-3 w-20 bg-gray-200 rounded"></div>
                <div class="h-3 w-24 bg-gray-200 rounded"></div>
                <div class="h-3 w-28 bg-gray-200 rounded"></div>
                <div class="h-3 w-20 bg-gray-200 rounded"></div>
                <div class="ml-1 h-9 w-36 bg-gray-300 rounded-lg"></div>
            @endif

            @if ($isDistrictChief)
                <div class="h-3 w-20 bg-gray-200 rounded"></div>
                <div class="h-3 w-24 bg-gray-200 rounded"></div>
                <div class="h-3 w-28 bg-gray-200 rounded ml-1"></div>
                <div class="h-3 w-20 bg-gray-200 rounded"></div>
                <div class="ml-1 h-9 w-36 bg-gray-300 rounded-lg"></div>
            @endif

            {{-- Avatar + Dropdown desktop --}}
            @if ($isLoggedIn)
            <div class="relative ml-3 shrink-0" x-data="{ open: false }">
                <button @@click="open = !open" @@click.outside="open = false"
                        class="flex items-center gap-1.5 p-0.5 rounded-full
                               focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-300 focus-visible:ring-offset-2"
                        :aria-expanded="open" aria-haspopup="true" aria-label="Menu akun">
                    <span class="w-9 h-9 rounded-full bg-gray-300 border-2 border-gray-300 shrink-0"></span>
                    <svg class="w-3 h-3 text-gray-400 transition-transform duration-200 shrink-0"
                         :class="{ 'rotate-180': open }" viewBox="0 0 12 12" fill="none">
                        <path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>

                <div x-show="open"
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                     class="absolute right-0 top-[calc(100%+10px)] w-56 bg-white border border-gray-200
                            rounded-xl shadow-lg py-1.5 z-[60] origin-top-right"
                     role="menu" style="display:none;">

                    <div class="px-3.5 py-2.5">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-full bg-gray-300 shrink-0"></span>
                            <div class="min-w-0 flex flex-col gap-1.5 flex-1">
                                <div class="h-3 w-20 bg-gray-300 rounded"></div>
                                <div class="h-2.5 w-14 bg-gray-200 rounded"></div>
                            </div>
                        </div>
                    </div>
                    <div class="border-t border-gray-100 mx-1.5 mb-1"></div>

                    @if ($isCitizen)
                        <div class="mx-1.5 my-1 h-3 w-28 bg-gray-200 rounded"></div>
                        <div class="mx-1.5 my-1 h-3 w-24 bg-gray-200 rounded"></div>
                        <div class="mx-1.5 my-1 h-3 w-24 bg-gray-200 rounded"></div>
                    @elseif ($profileRoute)
                        <div class="mx-1.5 my-1 h-3 w-24 bg-gray-200 rounded"></div>
                    @endif

                    <div class="border-t border-gray-100 mx-1.5 my-1"></div>

                    {{-- Logout button — trigger modal --}}
                    <button type="button"
                            @@click="open = false; $dispatch('show-logout-modal')"
                            class="w-full text-left px-3.5 py-2 text-sm font-medium text-gray-400
                                   rounded-lg hover:bg-gray-100 transition-colors">
                        [ Logout ]
                    </button>
                </div>
            </div>
            @endif

        </div>{{-- end desktop --}}

        {{-- ════ MOBILE: avatar + hamburger ════ --}}
        <div class="lg:hidden flex items-center gap-2 shrink-0">

            @if ($isLoggedIn)
            <div class="relative" x-data="{ open: false }">
                <button @@click="open = !open" @@click.outside="open = false"
                        class="flex items-center gap-1 p-0.5 rounded-full
                               focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-300"
                        :aria-expanded="open" aria-label="Menu akun">
                    <span class="w-8 h-8 rounded-full bg-gray-300 border-2 border-gray-300 shrink-0"></span>
                    <svg class="w-3 h-3 text-gray-400 transition-transform duration-150 shrink-0"
                         :class="{ 'rotate-180': open }" viewBox="0 0 12 12" fill="none">
                        <path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>

                <div x-show="open"
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="absolute right-0 top-[calc(100%+8px)] w-56 bg-white border border-gray-200
                            rounded-xl shadow-lg py-1.5 z-[60] origin-top-right"
                     role="menu" style="display:none;">

                    <div class="px-3.5 py-2.5">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-full bg-gray-300 shrink-0"></span>
                            <div class="min-w-0 flex flex-col gap-1.5 flex-1">
                                <div class="h-3 w-20 bg-gray-300 rounded"></div>
                                <div class="h-2.5 w-14 bg-gray-200 rounded"></div>
                            </div>
                        </div>
                    </div>
                    <div class="border-t border-gray-100 mx-1.5 mb-1"></div>

                    @if ($isCitizen)
                        <div class="mx-1.5 my-1 h-3 w-28 bg-gray-200 rounded"></div>
                        <div class="mx-1.5 my-1 h-3 w-24 bg-gray-200 rounded"></div>
                        <div class="mx-1.5 my-1 h-3 w-24 bg-gray-200 rounded"></div>
                    @elseif ($profileRoute)
                        <div class="mx-1.5 my-1 h-3 w-24 bg-gray-200 rounded"></div>
                    @endif

                    <div class="border-t border-gray-100 mx-1.5 my-1"></div>
                    <button type="button"
                            @@click="open = false; $dispatch('show-logout-modal')"
                            class="w-full text-left px-3.5 py-2 text-sm font-medium text-gray-400
                                   rounded-lg hover:bg-gray-100 transition-colors">
                        [ Logout ]
                    </button>
                </div>
            </div>
            @endif

            {{-- Hamburger --}}
            <button @@click="mobileOpen = !mobileOpen"
                    class="flex flex-col justify-center gap-[5px] w-9 h-9 p-2 rounded-lg hover:bg-gray-100 transition-colors"
                    :aria-expanded="mobileOpen" aria-label="Toggle navigasi">
                <span class="block w-full h-0.5 bg-gray-400 rounded transition-all duration-200"
                      :class="{ 'translate-y-[7px] rotate-45': mobileOpen }"></span>
                <span class="block w-full h-0.5 bg-gray-400 rounded transition-all duration-200"
                      :class="{ 'opacity-0': mobileOpen }"></span>
                <span class="block w-full h-0.5 bg-gray-400 rounded transition-all duration-200"
                      :class="{ '-translate-y-[7px] -rotate-45': mobileOpen }"></span>
            </button>
        </div>

    </div>

    {{-- Mobile Drawer (WIREFRAME) --}}
    <div x-show="mobileOpen"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-end="opacity-0 -translate-y-1"
         class="lg:hidden fixed top-[68px] inset-x-0 z-40 bg-white border-b border-gray-200 shadow-md
                px-4 pb-5 pt-3 flex flex-col gap-2 max-h-[calc(100dvh-68px)] overflow-y-auto"
         @@click.outside="mobileOpen = false" style="display:none;">

        @if ($isGuest)
            <div class="h-3 w-20 bg-gray-200 rounded my-1.5"></div>
            <div class="h-3 w-28 bg-gray-200 rounded my-1.5"></div>
            <div class="h-3 w-20 bg-gray-200 rounded my-1.5"></div>
            <div class="h-3 w-16 bg-gray-200 rounded my-1.5"></div>
            <div class="h-9 w-full bg-gray-300 rounded-lg mt-1"></div>
        @endif
        @if ($isCitizen)
            <div class="h-3 w-20 bg-gray-200 rounded my-1.5"></div>
            <div class="h-3 w-28 bg-gray-200 rounded my-1.5"></div>
            <div class="h-3 w-20 bg-gray-200 rounded my-1.5"></div>
            <div class="h-9 w-full bg-gray-300 rounded-lg mt-1"></div>
        @endif
        @if ($isFieldOfficer)
            <div class="h-3 w-24 bg-gray-200 rounded my-1.5"></div>
            <div class="h-9 w-full bg-gray-300 rounded-lg mt-1"></div>
        @endif
        @if ($isAdmin)
            <div class="h-9 w-full bg-gray-300 rounded-lg mt-1"></div>
        @endif
        @if ($isSupervisor)
            <div class="h-3 w-24 bg-gray-200 rounded my-1.5"></div>
            <div class="h-3 w-28 bg-gray-200 rounded my-1.5"></div>
            <div class="h-3 w-32 bg-gray-200 rounded my-1.5"></div>
            <div class="h-3 w-28 bg-gray-200 rounded my-1.5"></div>
            <div class="h-3 w-24 bg-gray-200 rounded my-1.5"></div>
            <div class="h-9 w-full bg-gray-300 rounded-lg mt-1"></div>
        @endif
        @if ($isHoD)
            <div class="h-3 w-24 bg-gray-200 rounded my-1.5"></div>
            <div class="h-3 w-28 bg-gray-200 rounded my-1.5"></div>
            <div class="h-3 w-28 bg-gray-200 rounded my-1.5"></div>
            <div class="h-3 w-24 bg-gray-200 rounded my-1.5"></div>
            <div class="h-9 w-full bg-gray-300 rounded-lg mt-1"></div>
        @endif
        @if ($isRegent)
            <div class="h-3 w-24 bg-gray-200 rounded my-1.5"></div>
            <div class="h-3 w-28 bg-gray-200 rounded my-1.5"></div>
            <div class="h-3 w-32 bg-gray-200 rounded my-1.5"></div>
            <div class="h-3 w-24 bg-gray-200 rounded my-1.5"></div>
            <div class="h-9 w-full bg-gray-300 rounded-lg mt-1"></div>
        @endif

        @if ($isDistrictChief)
            <div class="h-3 w-24 bg-gray-200 rounded my-1.5"></div>
            <div class="h-3 w-28 bg-gray-200 rounded my-1.5"></div>
            <div class="h-3 w-32 bg-gray-200 rounded my-1.5"></div>
            <div class="h-3 w-24 bg-gray-200 rounded my-1.5"></div>
            <div class="h-9 w-full bg-gray-300 rounded-lg mt-1"></div>
        @endif

    </div>
</nav>