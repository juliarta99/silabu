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

{{-- ════ MODAL LOGOUT KONFIRMASI ════ --}}
{{-- Diletakkan di luar nav supaya tidak terpotong z-index --}}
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
        class="fixed inset-0 bg-black/50 z-[9998] flex items-center justify-center p-4"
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
            class="bg-white rounded-2xl shadow-xl w-full max-w-sm overflow-hidden"
        >
            {{-- Icon --}}
            <div class="flex flex-col items-center px-6 pt-7 pb-5">
                <div class="w-14 h-14 rounded-full bg-red-50 border border-red-100
                            flex items-center justify-center mb-4">
                    <svg class="w-7 h-7 text-error" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"
                              stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-gray-900 mb-1">Keluar dari SILABU?</h3>
                <p class="text-sm text-gray-500 text-center leading-relaxed">
                    Anda akan keluar dari sesi ini. Pastikan semua pekerjaan sudah disimpan sebelum keluar.
                </p>
            </div>

            {{-- Info user --}}
            <div class="mx-5 mb-5 flex items-center gap-3 px-4 py-3 rounded-xl bg-gray-10 border border-gray-100">
                @if ($picture)
                    <img src="{{ $picture }}" class="w-8 h-8 rounded-full object-cover border border-gray-200 shrink-0" alt="">
                @else
                    <span class="w-8 h-8 rounded-full bg-primary-100 text-primary-600 text-xs font-bold
                                 flex items-center justify-center shrink-0">{{ $initials }}</span>
                @endif
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-gray-900 truncate">{{ $userName }}</p>
                    <p class="text-xs text-gray-400">{{ $roleLabel }}</p>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex gap-3 px-5 pb-6">
                <button
                    type="button"
                    @click="showLogout = false"
                    class="flex-1 py-3 rounded-xl border border-gray-200 text-gray-700
                           text-sm font-semibold hover:bg-gray-10 transition-colors"
                >
                    Batal
                </button>
                <form method="POST" action="{{ route('logout') }}" class="flex-1">
                    @csrf
                    <button type="submit"
                            class="w-full py-3 rounded-xl bg-error hover:bg-red-700
                                   text-white text-sm font-semibold transition-colors">
                        Ya, Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ════ NAVBAR ════ --}}
<nav
    x-data="{ mobileOpen: false }"
    class="fixed top-0 inset-x-0 z-[9999] bg-white border-b border-gray-100 shadow-sm font-plus-jakarta-sans"
>
    <div class="max-w-7xl mx-auto px-5 sm:px-6 h-[68px] flex items-center justify-between gap-3">

        {{-- Logo --}}
        <a href="{{ route('home') }}" aria-label="SILABU" class="shrink-0">
            <svg class="h-6 w-auto" viewBox="0 0 160 42" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M110.789 5.058C114.762 5.04224 119.042 4.84278 122.958 5.36171C130.426 6.3511 132.911 15.3971 126.403 19.6547C130.617 21.7022 132.126 24.913 131.135 29.6664C130.703 31.7311 129.192 33.1447 127.416 34.181C123.599 35.9785 118.265 35.6057 114.058 35.6019L104.983 35.5883C104.851 25.6643 104.89 15.0058 105 5.07851L110.789 5.058ZM122.348 22.2611C118.539 21.8234 114.035 22.0416 110.172 22.057L110.157 31.3666C113.751 31.3576 122.401 31.9664 125.009 29.9945C127.577 27.0955 126.084 22.6907 122.348 22.2611ZM123.926 10.8324C121.254 8.51063 113.578 9.2859 110.181 9.31874C110.147 12.1925 110.138 15.0669 110.155 17.9408C113.808 17.9554 120.692 18.6082 123.601 16.683C125.166 15.104 125.543 12.2374 123.926 10.8324Z" fill="#6B3686"/>
                <path d="M87.4287 5.07031C88.9971 8.21248 90.6344 12.0777 92.085 15.3105C95.0923 22.0818 98.1441 28.8339 101.238 35.5664C99.4653 35.6322 97.4699 35.5896 95.6807 35.5898C94.5997 33.1434 93.546 30.685 92.5195 28.2148L86.9414 28.2041C83.61 28.1829 80.2767 28.1941 76.9453 28.2383C76.3253 30.1539 74.7542 33.6362 73.9375 35.5801C72.1539 35.5958 70.3694 35.5926 68.5859 35.5693C71.5444 28.5138 74.8996 21.2859 78.0283 14.2871L80.7881 8.12207C81.1798 7.24799 81.6139 6.21782 82.0674 5.37695C82.2367 5.06431 82.3107 5.11946 82.6611 5.05469L87.4287 5.07031ZM84.6787 10.3848C82.9144 14.7083 80.7892 19.9045 78.8408 24.1279L85.3428 24.1348L90.6523 24.1221C90.1002 22.7094 85.1118 10.7386 84.6787 10.3848Z" fill="#6B3686"/>
                <path d="M137.198 5.39526H140.795V27.2339C140.795 32.7578 156.146 32.4366 156.146 27.2339V5.39526H160V28.9039C160 37.1897 137.198 37.7036 137.198 28.9039V5.39526Z" fill="#6B3686"/>
                <path d="M10.9721 5.21055C15.0838 4.61689 19.6259 5.86608 23.1432 8.03102C22.5318 9.40569 22.083 10.755 21.4133 12.1661C17.667 9.78934 11.0337 7.85562 7.15094 11.2851C6.5991 11.7724 5.97966 12.9017 6.07893 13.6513C6.90043 19.8585 18.8054 17.7247 22.2988 22.3699C23.6536 23.8116 24.3673 25.5528 24.2926 27.6261C24.0254 35.0392 17.0172 36.6593 11.1277 36.514C6.58143 35.9678 3.63151 35.3385 0 32.34C0.682031 31.0071 1.33446 29.6593 1.95699 28.2976C5.72885 31.1317 9.26861 32.561 14.0707 32.022C16.5955 31.7386 19.4861 30.4463 19.0674 27.4587C18.5259 23.5937 12.1917 23.3369 9.2446 22.3286C7.28452 21.658 5.46715 21.2535 3.77908 19.9543C0.358762 17.5057 0.103239 12.2444 2.67555 9.07005C4.8265 6.41571 7.70396 5.62292 10.9721 5.21055Z" fill="#6B3686"/>
                <path d="M30.8213 29.1439C32.4025 27.364 32.5156 26.3646 32.9392 24.0956C33.0406 23.5529 33.4939 22.8133 33.5984 22.2397C33.912 20.8207 33.1014 19.4661 33.1244 18.0364C33.1459 16.693 33.9397 15.9047 34.152 14.654C34.2683 13.5942 33.4937 12.4845 33.5099 11.3541C33.469 10.2135 34.3273 9.34201 34.4862 8.26296C34.6231 7.33339 34.4772 6.23727 34.4417 5.28495C34.3928 3.97102 34.7235 2.82121 35.0561 1.569C35.1861 1.07972 35.3005 0.467759 35.5115 0.0254827L35.6018 0C36.0112 0.681711 35.7857 2.77768 35.8257 3.61139C35.9332 5.84655 37.4521 7.68786 36.7233 9.9937C36.6657 10.1756 36.4706 10.9953 36.4723 11.1668C36.4845 12.4307 37.36 13.1 37.4597 14.4734C37.5571 15.8156 36.7273 16.8991 36.6881 17.998C36.6505 19.0479 37.5224 20.1663 37.6389 21.496C37.7722 23.0192 36.713 24.7044 37.3234 25.8715C37.7786 26.7418 39.3539 27.1781 39.0235 28.4994C39.0177 28.5225 39.0117 28.5455 39.0055 28.5685C38.6069 28.5868 38.5379 28.0516 37.9491 28.286C37.6573 28.7926 38.1249 28.9561 37.8372 29.1324C37.1829 29.178 36.4948 29.1562 35.8371 29.1483C35.4236 27.7468 35.1394 26.4513 35.4208 24.9755C35.6426 23.8125 36.0139 22.6465 35.9394 21.451C35.8593 20.1656 35.1306 19.0524 35.2462 17.7348C35.337 16.7005 36.0206 15.8796 36.0501 14.8463C35.7081 11.5851 34.4319 12.7184 35.7381 9.08658C35.7016 8.9007 35.6391 8.7789 35.562 8.60629C35.3902 9.58243 34.8732 10.3509 34.806 11.2577C34.7236 12.3693 35.5378 13.4157 35.5403 14.5785C35.5431 15.8731 34.7302 16.6834 34.6037 17.9134C34.4954 18.9671 35.0341 20.0142 35.2053 21.0156C35.4146 22.2405 34.9109 23.595 34.6625 24.7732C34.3867 26.0814 34.5457 27.8788 34.9997 29.1432L30.8213 29.1439Z" fill="#6B3686"/>
                <path d="M30.0363 29.7614L39.0011 29.7495C39.1684 30.1436 39.4583 30.6575 39.6632 31.0467C38.539 30.9982 37.3759 30.9637 36.2577 30.8664C36.2922 31.1194 36.3061 31.2846 36.3998 31.5276C37.582 32.1082 38.1005 32.888 37.1106 33.9955C37.1088 34.1855 37.1148 34.3755 37.1284 34.5652C37.1794 35.2028 37.4548 36.6518 37.9664 37.1002C38.2055 37.3098 38.6879 37.2228 39.0098 37.1948C39.3408 37.4439 39.807 37.7625 40.063 38.0739C41.0138 39.2307 40.4277 40.5787 39.3455 41.407C38.8943 41.6891 38.3688 41.8347 37.8342 41.8257C37.013 41.8057 36.4415 41.4126 35.9226 40.8753C33.8104 38.8658 33.7527 37.2699 33.6606 34.5674C33.6261 33.5564 32.4818 32.7335 34.1152 31.5687C34.2712 31.4574 34.3693 31.3201 34.3758 31.1252L34.2087 31.0089C32.908 30.8259 29.1773 31.972 27.8755 32.4217C28.2936 31.6484 29.2937 30.2301 30.0363 29.7614Z" fill="#6B3686"/>
                <path d="M45.8702 5.07104L50.9864 5.07163L50.9887 31.1943L66.5844 31.1921L66.5928 35.5832L45.8428 35.5856L45.8702 5.07104Z" fill="#6B3686"/>
            </svg>
        </a>

        {{-- ════ DESKTOP NAV ════ --}}
        <div class="hidden lg:flex items-center gap-0.5">

            @if ($isGuest)
                <x-navbar-link :href="route('home')"          :active="request()->routeIs('home')">Beranda</x-navbar-link>
                <x-navbar-link :href="route('reports.index')" :active="request()->routeIs('reports.index')">Laporan Terbaru</x-navbar-link>
                <x-navbar-link :href="route('about')"         :active="request()->routeIs('about')">Tentang</x-navbar-link>
                <x-navbar-link :href="route('login')"         :active="false">Masuk</x-navbar-link>
                <x-navbar-primary-btn :href="route('reports.create')" class="ml-2">Laporkan Sekarang</x-navbar-primary-btn>
            @endif

            @if ($isCitizen)
                <x-navbar-link :href="route('home')"          :active="request()->routeIs('home')">Beranda</x-navbar-link>
                <x-navbar-link :href="route('reports.index')" :active="request()->routeIs('reports.index')">Laporan Terbaru</x-navbar-link>
                <x-navbar-link :href="route('about')"         :active="request()->routeIs('about')">Tentang</x-navbar-link>
                <x-navbar-primary-btn :href="route('reports.create')" class="ml-2">Laporkan Sekarang</x-navbar-primary-btn>
            @endif

            @if ($isFieldOfficer)
                <x-navbar-link :href="route('employee.field-officer.dashboard')"
                               :active="request()->routeIs('employee.field-officer.dashboard')">Dashboard</x-navbar-link>
                <x-navbar-primary-btn :href="route('employee.field-officer.assignments.index')" class="ml-1">Tugas Saya</x-navbar-primary-btn>
            @endif

            @if ($isAdmin)
                <x-navbar-primary-btn :href="route('admin.dashboard')">Dashboard</x-navbar-primary-btn>
            @endif

            @if ($isSupervisor)
                <x-navbar-link :href="route('employee.supervisor.dashboard')"  :active="request()->routeIs('employee.supervisor.dashboard')">Dashboard</x-navbar-link>
                <x-navbar-link :href="route('employee.supervisor.reports.index')"  :active="request()->routeIs('employee.supervisor.reports.index')">Daftar Laporan</x-navbar-link>
                <x-navbar-link :href="route('employee.supervisor.assignments.index')" :active="request()->routeIs('employee.supervisor.assignments.*')">Penugasan Petugas</x-navbar-link>
                <x-navbar-link :href="route('employee.shared.departments.index')" :active="request()->routeIs('employee.shared.departments.*')">Kelola Instansi</x-navbar-link>
                <x-navbar-link :href="route('employee.supervisor.reports.map')"    :active="request()->routeIs('employee.supervisor.reports.map')">Peta Sebaran</x-navbar-link>
                <x-navbar-primary-btn :href="route('employee.supervisor.reviews.index')" class="ml-1">Performa</x-navbar-primary-btn>
            @endif

            @if ($isHoD)
                <x-navbar-link :href="route('employee.head.dashboard')"        :active="request()->routeIs('employee.head.dashboard')">Dashboard</x-navbar-link>
                <x-navbar-link :href="route('employee.head.reports.index')"  :active="request()->routeIs('employee.head.reports.index')">Daftar Laporan</x-navbar-link>
                <x-navbar-link :href="route('employee.shared.departments.index')" :active="request()->routeIs('employee.shared.departments.*')">Kelola Instansi</x-navbar-link>
                <x-navbar-link :href="route('employee.head.reports.map')"    :active="request()->routeIs('employee.head.reports.map')">Peta Sebaran</x-navbar-link>
                <x-navbar-primary-btn :href="route('employee.head.reviews.index')" class="ml-1">Performa</x-navbar-primary-btn>
            @endif

            @if ($isRegent)
                <x-navbar-link :href="route('regent.dashboard')"            :active="request()->routeIs('regent.dashboard')">Dashboard</x-navbar-link>
                <x-navbar-link :href="route('regent.reports.index')"        :active="request()->routeIs('regent.reports.index')">Daftar Laporan</x-navbar-link>
                <x-navbar-link :href="route('regent.reports.compare')"  :active="request()->routeIs('regent.reports.compare')">Komparasi Instansi</x-navbar-link>
                <x-navbar-link :href="route('regent.reports.map')"          :active="request()->routeIs('regent.reports.map')">Peta Sebaran</x-navbar-link>
                <x-navbar-primary-btn :href="route('regent.reports.priority')" class="ml-1">Rekomendasi Prioritas</x-navbar-primary-btn>
            @endif

            @if ($isDistrictChief)
                <x-navbar-link :href="route('district-chief.dashboard')"       :active="request()->routeIs('district-chief.dashboard')">Dashboard</x-navbar-link>
                <x-navbar-link :href="route('district-chief.reports.index')"   :active="request()->routeIs('district-chief.reports.index')">Daftar Laporan</x-navbar-link>
                <x-navbar-link :href="route('district-chief.reports.compare')" :active="request()->routeIs('district-chief.reports.compare')" class="ml-1">Komparasi Instansi</x-navbar-link>
                <x-navbar-link :href="route('district-chief.reports.map')"     :active="request()->routeIs('district-chief.reports.map')">Peta Sebaran</x-navbar-link>
                <x-navbar-primary-btn :href="route('district-chief.reports.priority')" :active="request()->routeIs('district-chief.reports.priority')" class="ml-1">Rekomendasi Prioritas</x-navbar-primary-btn>

            @endif

            {{-- Avatar + Dropdown desktop --}}
            @if ($isLoggedIn)
            <div class="relative ml-3 shrink-0" x-data="{ open: false }">
                <button @@click="open = !open" @@click.outside="open = false"
                        class="flex items-center gap-1.5 p-0.5 rounded-full
                               focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 focus-visible:ring-offset-2"
                        :aria-expanded="open" aria-haspopup="true" aria-label="Menu akun">
                    @if ($picture)
                        <img src="{{ $picture }}" alt="{{ $userName }}"
                             class="w-9 h-9 rounded-full object-cover border-2 border-primary-500 shrink-0">
                    @else
                        <span class="w-9 h-9 rounded-full bg-primary-500 text-white text-xs font-bold
                                     flex items-center justify-center select-none shrink-0">{{ $initials }}</span>
                    @endif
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
                     class="absolute right-0 top-[calc(100%+10px)] w-56 bg-white border border-gray-100
                            rounded-xl shadow-lg py-1.5 z-[60] origin-top-right"
                     role="menu" style="display:none;">

                    <div class="px-3.5 py-2.5">
                        <div class="flex items-center gap-2.5">
                            @if ($picture)
                                <img src="{{ $picture }}" class="w-8 h-8 rounded-full object-cover border border-primary-100 shrink-0" alt="">
                            @else
                                <span class="w-8 h-8 rounded-full bg-primary-50 text-primary-500 text-[11px] font-bold
                                             flex items-center justify-center shrink-0">{{ $initials }}</span>
                            @endif
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-gray-900 truncate leading-tight">{{ $userName }}</p>
                                <p class="text-xs text-gray-400 leading-tight">{{ $roleLabel }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="border-t border-gray-100 mx-1.5 mb-1"></div>

                    @if ($isCitizen)
                        <x-navbar-dropdown-item :href="route('citizen.dashboard')">Dashboard Saya</x-navbar-dropdown-item>
                        <x-navbar-dropdown-item :href="route('citizen.reports.index')">Laporan Saya</x-navbar-dropdown-item>
                        <x-navbar-dropdown-item :href="route('citizen.reward-claims.index')">Klaim Reward</x-navbar-dropdown-item>
                    @elseif ($profileRoute)
                        <x-navbar-dropdown-item :href="$profileRoute">Profil Saya</x-navbar-dropdown-item>
                    @endif

                    <div class="border-t border-gray-100 mx-1.5 my-1"></div>

                    {{-- Logout button — trigger modal --}}
                    <button type="button"
                            @@click="open = false; $dispatch('show-logout-modal')"
                            class="w-full text-left px-3.5 py-2 text-sm font-medium text-error
                                   rounded-lg hover:bg-red-50 transition-colors">
                        Logout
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
                               focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500"
                        :aria-expanded="open" aria-label="Menu akun">
                    @if ($picture)
                        <img src="{{ $picture }}" alt="{{ $userName }}"
                             class="w-8 h-8 rounded-full object-cover border-2 border-primary-500 shrink-0">
                    @else
                        <span class="w-8 h-8 rounded-full bg-primary-500 text-white text-[11px] font-bold
                                     flex items-center justify-center select-none shrink-0">{{ $initials }}</span>
                    @endif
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
                     class="absolute right-0 top-[calc(100%+8px)] w-56 bg-white border border-gray-100
                            rounded-xl shadow-lg py-1.5 z-[60] origin-top-right"
                     role="menu" style="display:none;">

                    <div class="px-3.5 py-2.5">
                        <div class="flex items-center gap-2.5">
                            @if ($picture)
                                <img src="{{ $picture }}" class="w-8 h-8 rounded-full object-cover border border-primary-100 shrink-0" alt="">
                            @else
                                <span class="w-8 h-8 rounded-full bg-primary-50 text-primary-500 text-[11px] font-bold
                                             flex items-center justify-center shrink-0">{{ $initials }}</span>
                            @endif
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-gray-900 truncate leading-tight">{{ $userName }}</p>
                                <p class="text-xs text-gray-400 leading-tight">{{ $roleLabel }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="border-t border-gray-100 mx-1.5 mb-1"></div>

                    @if ($isCitizen)
                        <x-navbar-dropdown-item :href="route('citizen.dashboard')">Dashboard Saya</x-navbar-dropdown-item>
                        <x-navbar-dropdown-item :href="route('citizen.reports.index')">Laporan Saya</x-navbar-dropdown-item>
                        <x-navbar-dropdown-item :href="route('citizen.reward-claims.index')">Klaim Reward</x-navbar-dropdown-item>
                    @elseif ($profileRoute)
                        <x-navbar-dropdown-item :href="$profileRoute">Profil Saya</x-navbar-dropdown-item>
                    @endif

                    <div class="border-t border-gray-100 mx-1.5 my-1"></div>
                    <button type="button"
                            @@click="open = false; $dispatch('show-logout-modal')"
                            class="w-full text-left px-3.5 py-2 text-sm font-medium text-error
                                   rounded-lg hover:bg-red-50 transition-colors">
                        Logout
                    </button>
                </div>
            </div>
            @endif

            {{-- Hamburger --}}
            <button @@click="mobileOpen = !mobileOpen"
                    class="flex flex-col justify-center gap-[5px] w-9 h-9 p-2 rounded-lg hover:bg-primary-50 transition-colors"
                    :aria-expanded="mobileOpen" aria-label="Toggle navigasi">
                <span class="block w-full h-0.5 bg-primary-500 rounded transition-all duration-200"
                      :class="{ 'translate-y-[7px] rotate-45': mobileOpen }"></span>
                <span class="block w-full h-0.5 bg-primary-500 rounded transition-all duration-200"
                      :class="{ 'opacity-0': mobileOpen }"></span>
                <span class="block w-full h-0.5 bg-primary-500 rounded transition-all duration-200"
                      :class="{ '-translate-y-[7px] -rotate-45': mobileOpen }"></span>
            </button>
        </div>

    </div>

    {{-- Mobile Drawer --}}
    <div x-show="mobileOpen"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-end="opacity-0 -translate-y-1"
         class="lg:hidden fixed top-[68px] inset-x-0 z-40 bg-white border-b border-gray-100 shadow-md
                px-4 pb-5 pt-3 flex flex-col gap-0.5 max-h-[calc(100dvh-68px)] overflow-y-auto"
         @@click.outside="mobileOpen = false" style="display:none;">

        @if ($isGuest)
            <x-navbar-mobile-link :href="route('home')">Beranda</x-navbar-mobile-link>
            <x-navbar-mobile-link :href="route('reports.index')">Laporan Terbaru</x-navbar-mobile-link>
            <x-navbar-mobile-link :href="route('about')">Tentang</x-navbar-mobile-link>
            <x-navbar-mobile-link :href="route('login')">Masuk</x-navbar-mobile-link>
            <x-navbar-mobile-btn  :href="route('reports.create')">Laporkan Sekarang</x-navbar-mobile-btn>
        @endif
        @if ($isCitizen)
            <x-navbar-mobile-link :href="route('home')">Beranda</x-navbar-mobile-link>
            <x-navbar-mobile-link :href="route('reports.index')">Laporan Terbaru</x-navbar-mobile-link>
            <x-navbar-mobile-link :href="route('about')">Tentang</x-navbar-mobile-link>
            <x-navbar-mobile-btn  :href="route('reports.create')">Laporkan Sekarang</x-navbar-mobile-btn>
        @endif
        @if ($isFieldOfficer)
            <x-navbar-mobile-link :href="route('employee.field-officer.dashboard')">Dashboard</x-navbar-mobile-link>
            <x-navbar-mobile-btn  :href="route('employee.field-officer.assignments.index')">Tugas Saya</x-navbar-mobile-btn>
        @endif
        @if ($isAdmin)
            <x-navbar-mobile-btn :href="route('admin.dashboard')">Dashboard</x-navbar-mobile-btn>
        @endif
        @if ($isSupervisor)
            <x-navbar-mobile-link :href="route('employee.supervisor.dashboard')">Dashboard</x-navbar-mobile-link>
            <x-navbar-mobile-link :href="route('employee.supervisor.reports.index')">Daftar Laporan</x-navbar-mobile-link>
            <x-navbar-mobile-link :href="route('employee.supervisor.assignments.index')">Penugasan Petugas</x-navbar-mobile-link>
            <x-navbar-mobile-link :href="route('employee.shared.departments.index')">Kelola Instansi</x-navbar-mobile-link>
            <x-navbar-mobile-link :href="route('employee.supervisor.reports.map')">Peta Sebaran</x-navbar-mobile-link>
            <x-navbar-mobile-btn  :href="route('employee.supervisor.reviews.index')">Performa</x-navbar-mobile-btn>
        @endif
        @if ($isHoD)
            <x-navbar-mobile-link :href="route('employee.head.dashboard')">Dashboard</x-navbar-mobile-link>
            <x-navbar-mobile-link :href="route('employee.head.reports.index')">Daftar Laporan</x-navbar-mobile-link>
            <x-navbar-mobile-link :href="route('employee.shared.departments.index')">Kelola Instansi</x-navbar-mobile-link>
            <x-navbar-mobile-link :href="route('employee.head.reports.map')">Peta Sebaran</x-navbar-mobile-link>
            <x-navbar-mobile-btn  :href="route('employee.head.reviews.index')">Performa</x-navbar-mobile-btn>
        @endif
        @if ($isRegent)
            <x-navbar-mobile-link :href="route('regent.dashboard')">Dashboard</x-navbar-mobile-link>
            <x-navbar-mobile-link :href="route('regent.reports.index')">Daftar Laporan</x-navbar-mobile-link>
            <x-navbar-mobile-link :href="route('regent.reports.compare')">Komparasi Instansi</x-navbar-mobile-link>
            <x-navbar-mobile-link :href="route('regent.reports.map')">Peta Sebaran</x-navbar-mobile-link>
            <x-navbar-mobile-btn  :href="route('regent.reports.priority')">Rekomendasi Prioritas</x-navbar-mobile-btn>
        @endif

        @if ($isDistrictChief)
            <x-navbar-mobile-link :href="route('district-chief.dashboard')">Dashboard</x-navbar-mobile-link>
            <x-navbar-mobile-link :href="route('district-chief.reports.index')">Daftar Laporan</x-navbar-mobile-link>
            <x-navbar-mobile-link  :href="route('district-chief.reports.compare')">Komparasi Instansi</x-navbar-mobile-link>
            <x-navbar-mobile-link :href="route('district-chief.reports.map')">Peta Sebaran</x-navbar-mobile-link>
            <x-navbar-mobile-btn  :href="route('district-chief.reports.priority')">Rekomendasi Prioritas</x-navbar-mobile-btn>
        @endif

    </div>
</nav>