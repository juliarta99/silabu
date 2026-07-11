<div x-data="{ sidebarOpen: false, showLogoutModal: false }">
    {{-- ════════════════════════════════════════════════════════════
         MOBILE HEADER (WIREFRAME, Hanya Tampil di Layar Kecil)
    ════════════════════════════════════════════════════════════ --}}
    <div class="md:hidden flex items-center justify-between bg-gray-300 text-white p-4 sticky top-0 z-30 shadow-sm">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 bg-gray-200 rounded-lg flex items-center justify-center text-gray-400">
                <span class="text-[8px] font-bold">LOGO</span>
            </div>
            <div class="h-3.5 w-28 bg-white/50 rounded"></div>
        </div>
        <button @click="sidebarOpen = true" class="p-2 bg-white/10 rounded-lg hover:bg-white/20 transition-colors">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>

    {{-- ════════════════════════════════════════════════════════════
         OVERLAY MOBILE
    ════════════════════════════════════════════════════════════ --}}
    <div x-show="sidebarOpen" 
         x-transition.opacity
         class="fixed inset-0 bg-gray-900/60 z-40 md:hidden backdrop-blur-sm" 
         @click="sidebarOpen = false" 
         style="display: none;"></div>

    {{-- ════════════════════════════════════════════════════════════
         SIDEBAR UTAMA (WIREFRAME)
    ════════════════════════════════════════════════════════════ --}}
    <aside class="fixed inset-y-0 left-0 z-50 w-[280px] bg-gray-300 text-white flex flex-col transition-transform duration-300 ease-in-out transform md:translate-x-0 shadow-2xl md:shadow-none"
           :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}">
        
        {{-- ── Brand Header (WIREFRAME) ── --}}
        <div class="px-6 py-7 border-b border-white/20 flex items-center gap-3.5">
            <div class="w-10 h-10 bg-gray-200 rounded-xl flex items-center justify-center text-gray-400 shadow-inner shrink-0">
                <span class="text-[9px] font-bold">LOGO</span>
            </div>
            <div class="flex flex-col gap-1.5">
                <div class="h-3.5 w-28 bg-white/50 rounded"></div>
                <div class="h-2.5 w-16 bg-white/30 rounded"></div>
            </div>
        </div>

        {{-- ── Menu Items (WIREFRAME, active state logic tetap dipertahankan) ── --}}
        <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-2">

            @php
            $menuItems = [
                ['route' => 'admin.dashboard',      'label' => 'Dashboard',              'width' => 'w-20'],
                ['route' => 'admin.users.*',        'label' => 'Manajemen Pengguna',     'width' => 'w-36'],
                ['route' => 'admin.districts.*',    'label' => 'Manajemen Kecamatan',    'width' => 'w-36'],
                ['route' => 'admin.categories.*',   'label' => 'Manajemen Kategori',     'width' => 'w-32'],
                ['route' => 'admin.departments.*',  'label' => 'Manajemen OPD',          'width' => 'w-28'],
                ['route' => 'admin.mappings.*',     'label' => 'Pemetaan Kategori OPD',  'width' => 'w-40'],
                ['route' => 'admin.rewards.*',      'label' => 'Manajemen Reward',       'width' => 'w-32'],
                ['route' => 'admin.notifications.*','label' => 'Notifikasi',             'width' => 'w-20'],
            ];
            @endphp

            @foreach ($menuItems as $item)
            @php $isActive = request()->routeIs($item['route']); @endphp
            <a href="#"
               class="flex items-center gap-3 px-4 py-3.5 rounded-xl transition-all
                      {{ $isActive ? 'bg-gray-100 shadow-sm' : 'hover:bg-white/10' }}">
                <div class="w-5 h-5 rounded {{ $isActive ? 'bg-gray-300' : 'bg-white/30' }} flex items-center justify-center shrink-0">
                    <span class="text-[6px]">ICO</span>
                </div>
                <div class="h-3 {{ $item['width'] }} rounded {{ $isActive ? 'bg-gray-400' : 'bg-white/40' }}"></div>
            </a>
            @endforeach

        </nav>

        {{-- ── Profil Footer (WIREFRAME) ── --}}
        <div class="border-t border-white/20 p-5">
            <div class="flex items-center gap-3 mb-4">
                <span class="w-10 h-10 bg-gray-200 rounded-full shrink-0 shadow-sm"></span>
                <div class="min-w-0 flex flex-col gap-1.5 flex-1">
                    <div class="h-3 w-24 bg-white/50 rounded"></div>
                    <div class="h-2.5 w-32 bg-white/30 rounded"></div>
                </div>
            </div>
            
            {{-- Tombol Trigger Modal Logout Alpine.js --}}
            <button type="button" @click="showLogoutModal = true" class="w-full bg-white text-gray-400 hover:bg-gray-100 font-bold py-2.5 px-4 rounded-xl flex items-center justify-center gap-2 transition-colors shadow-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                [ Keluar ]
            </button>
        </div>
    </aside>

    {{-- ════════════════════════════════════════════════════════════
         MODAL KONFIRMASI LOGOUT (WIREFRAME, ALPINE.JS tetap fungsional)
    ════════════════════════════════════════════════════════════ --}}
    <div x-show="showLogoutModal" style="display: none;" class="fixed inset-0 z-[60] flex items-center justify-center px-4">
        {{-- Background Overlay dengan transisi --}}
        <div x-show="showLogoutModal" 
             x-transition.opacity 
             @click="showLogoutModal = false" 
             class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>
        
        {{-- Modal Box dengan transisi --}}
        <div x-show="showLogoutModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-90"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-90"
             class="bg-white rounded-2xl shadow-xl w-full max-w-sm z-10 overflow-hidden transform relative">
            
            <div class="p-6 text-center">
                <div class="w-16 h-16 bg-gray-100 text-gray-400 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </div>
                <div class="h-5 w-40 bg-gray-300 rounded mx-auto mb-2.5"></div>
                <div class="h-3 w-56 bg-gray-200 rounded mx-auto mb-6"></div>
                
                <div class="flex gap-3">
                    {{-- Tombol Batal menutup modal --}}
                    <button type="button" @click="showLogoutModal = false" class="flex-1 bg-gray-100 text-gray-500 hover:bg-gray-200 font-bold py-2.5 rounded-xl transition-colors">
                        [ Batal ]
                    </button>
                    
                    {{-- Form Logout Sesungguhnya --}}
                    <form method="POST" action="{{ route('logout') }}" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full bg-gray-300 text-white hover:bg-gray-400 font-bold py-2.5 rounded-xl transition-colors shadow-sm">
                            [ Ya, Keluar ]
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>