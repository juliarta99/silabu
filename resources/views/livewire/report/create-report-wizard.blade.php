{{--
    resources/views/livewire/report/create-report-wizard.blade.php (WIREFRAME)

    ARSITEKTUR ALPINE:
    - Tidak ada nested x-data
    - Map        → window.reportMap()   pada div#map-wrapper (wire:ignore)
    - Searchable → window.srSelect()    pada masing-masing div dropdown
    - Keduanya SEJAJAR, bukan bersarang
--}}
<div>
 
{{-- ── Leaflet CSS ── --}}
@if ($step === 2)
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
      integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
@endif
 
<script>
/* ─────────────────────────────────────────────────────────────
   srSelect  — searchable select yang komunikasi ke Livewire
   Dipanggil: x-data="srSelect({ items, wireKey, initial })"
   TIDAK boleh berada di dalam x-data lain (nested = crash)
───────────────────────────────────────────────────────────── */
window.srSelect = window.srSelect || function ({ items, wireKey, initial }) {
    return {
        isOpen:        false,
        search:        '',
        selected:      null,
        selectedLabel: '',
        allItems:      items,
 
        get filtered() {
            if (!this.search) return this.allItems;
            const q = this.search.toLowerCase();
            return this.allItems.filter(i => i.name.toLowerCase().includes(q));
        },
 
        init() {
            if (initial) {
                const found = this.allItems.find(i => String(i.id) === String(initial));
                if (found) { this.selected = found.id; this.selectedLabel = found.name; }
            }
        },
 
        toggle() {
            this.isOpen = !this.isOpen;
            if (this.isOpen) {
                this.$nextTick(() => {
                    const inp = this.$el.querySelector('input.sr-search');
                    if (inp) inp.focus();
                });
            }
        },
 
        pick(item) {
            this.selected      = item.id;
            this.selectedLabel = item.name;
            this.search        = '';
            this.isOpen        = false;
            this.$wire.set(wireKey, item.id);
        },
 
        clear() {
            this.selected      = null;
            this.selectedLabel = '';
            this.$wire.set(wireKey, '');
        }
    };
};
 
/* ─────────────────────────────────────────────────────────────
   reportMap  — Leaflet map Alpine component
   Dipanggil: x-data="reportMap()"  pada div#map-wrapper
   wire:ignore wajib ada pada wrapper-nya
───────────────────────────────────────────────────────────── */
window.reportMap = window.reportMap || function () {
    return {
        locationText: '',
        locating:     false,
        geoError:     null,
        _map:         null,
        _marker:      null,
        DEFAULT_LAT:  -8.5833,
        DEFAULT_LNG:  115.1667,

        init() {
            this.locationText = this.$wire.location || '';
            this.$nextTick(() => this.initMap());
            if (this.$wire) {
                this.$watch('$wire.step', () => {
                    this.$nextTick(() => this.initMap());
                });
            }
        },

        initMap() {
            const el = document.getElementById('report-map');
            if (!el) return;

            if (el._leaflet_id) {
                if (!this._map && el.__x_map) {
                    this._map = el.__x_map;
                    this._marker = el.__x_marker;
                }
                if (this._map) this._map.invalidateSize();
                return;
            }

            const doInit = () => {
                if (el._leaflet_id) return;

                const lat = this.$wire.latitude  ? parseFloat(this.$wire.latitude)  : this.DEFAULT_LAT;
                const lng = this.$wire.longitude ? parseFloat(this.$wire.longitude) : this.DEFAULT_LNG;

                this._map = L.map(el).setView([lat, lng], 13);
                el.__x_map = this._map; 

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap', maxZoom: 19,
                }).addTo(this._map);

                if (this.$wire.latitude && this.$wire.longitude) {
                    this._place(lat, lng);
                }

                this._map.on('click', e => {
                    this._place(e.latlng.lat, e.latlng.lng);
                    this._sync(e.latlng.lat, e.latlng.lng);
                    this._geocode(e.latlng.lat, e.latlng.lng);
                });
            };

            if (typeof L === 'undefined') {
                if (!document.getElementById('leaflet-script-tag')) {
                    const s = document.createElement('script');
                    s.id = 'leaflet-script-tag';
                    s.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
                    s.integrity = 'sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=';
                    s.crossOrigin = '';
                    s.onload = doInit;
                    document.head.appendChild(s);
                } else {
                    document.getElementById('leaflet-script-tag').addEventListener('load', doInit);
                }
            } else {
                doInit();
            }
        },

        _place(lat, lng) {
            if (this._marker) { 
                this._marker.setLatLng([lat, lng]); 
                return; 
            }
            this._marker = L.marker([lat, lng], { draggable: true }).addTo(this._map);
            const el = document.getElementById('report-map');
            if (el) el.__x_marker = this._marker;

            this._marker.on('dragend', e => {
                const p = e.target.getLatLng();
                this._sync(p.lat, p.lng);
                this._geocode(p.lat, p.lng);
            });
        },

        _sync(lat, lng) {
            this.$wire.set('latitude',  parseFloat(lat).toFixed(7));
            this.$wire.set('longitude', parseFloat(lng).toFixed(7));
        },

        async _geocode(lat, lng) {
            try {
                const r = await fetch(
                    `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18`,
                    { headers: { 'Accept-Language': 'id,en' } }
                );
                const d = await r.json();
                if (d?.display_name) {
                    this.locationText = d.display_name; 
                    this.$wire.set('location', d.display_name);
                    window.dispatchEvent(new CustomEvent('location-updated', { detail: d.display_name }));
                }
            } catch(_) {}
        },

        useCurrentLocation() {
            this.geoError = null;
            if (!navigator.geolocation) { this.geoError = 'Browser tidak mendukung geolokasi.'; return; }
            this.locating = true;
            navigator.geolocation.getCurrentPosition(
                pos => {
                    const { latitude: lat, longitude: lng } = pos.coords;
                    if (this._map) this._map.setView([lat, lng], 17);
                    this._place(lat, lng);
                    this._sync(lat, lng);
                    this._geocode(lat, lng);
                    this.locating = false;
                },
                err => {
                    this.locating = false;
                    this.geoError = {
                        1: 'Izin lokasi ditolak. Klik peta untuk memilih manual.',
                        2: 'Lokasi tidak tersedia. Klik peta untuk memilih manual.',
                        3: 'Timeout. Silakan coba lagi.',
                    }[err.code] ?? 'Gagal mendapat lokasi.';
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
            );
        },
    };
};
</script>


{{-- ══════════════════════════════════════
     ROOT DIV — x-data harus setelah
     <script> function terdefinisi
════════════════════════════════════════ --}}
<div
    x-data="reportMap()"
    x-init="init()"
    class="bg-gray-100 min-h-[calc(100vh-68px)] pb-12 pt-32 px-4 sm:px-6"
>
    <div class="max-w-2xl mx-auto">

        {{-- ── Heading (WIREFRAME) — tetap beda untuk guest vs auth ── --}}
        <div class="text-center mb-7">
            @guest
                <div class="h-7 sm:h-8 w-64 bg-gray-300 rounded mx-auto mb-2"></div>
                <div class="h-3 w-72 bg-gray-200 rounded mx-auto"></div>
            @endguest
            @auth
                <div class="h-7 sm:h-8 w-56 bg-gray-300 rounded mx-auto mb-2"></div>
                <div class="h-3 w-80 bg-gray-200 rounded mx-auto"></div>
            @endauth
        </div>

        {{-- ── Stepper (GUEST ONLY) — WIREFRAME ── --}}
        @guest
        <div class="flex items-center gap-3 justify-center mb-7">
            <div class="flex items-center gap-2.5">
                @if ($step > 1)
                    <span class="w-8 h-8 rounded-full bg-gray-400 text-white flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 16 16">
                            <path d="M3 8l3.5 3.5L13 5" stroke="currentColor" stroke-width="2"
                                  stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                @else
                    <span class="w-8 h-8 rounded-full bg-gray-300 text-white text-sm font-bold
                                 flex items-center justify-center shrink-0">1</span>
                @endif
                <div class="h-3 w-20 bg-gray-200 rounded"></div>
            </div>

            <div class="w-14 sm:w-20 h-px {{ $step > 1 ? 'bg-gray-400' : 'bg-gray-200' }}"></div>

            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-full text-sm font-bold flex items-center justify-center shrink-0
                             {{ $step === 2 ? 'bg-gray-300 text-white' : 'bg-gray-100 text-gray-400' }}">
                    2
                </span>
                <div class="h-3 w-24 bg-gray-200 rounded"></div>
            </div>
        </div>

        {{-- Banner catatan tamu (WIREFRAME) --}}
        <div class="flex items-start gap-3 px-4 py-3.5 rounded-xl bg-gray-100 border border-gray-300 mb-6">
            <svg class="w-5 h-5 text-gray-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                      stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <div class="flex flex-col gap-1.5 flex-1">
                <div class="h-3 w-full bg-gray-200 rounded"></div>
                <div class="h-3 w-2/3 bg-gray-200 rounded"></div>
            </div>
        </div>
        @endguest

        {{-- Banner akun terverifikasi (AUTH) — WIREFRAME --}}
        @auth
        <div class="flex items-start gap-3 px-5 py-4 rounded-xl bg-gray-100 border border-gray-300 mb-6">
            <svg class="w-5 h-5 text-gray-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                      stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <div class="flex flex-col gap-1.5 flex-1">
                <div class="h-3 w-40 bg-gray-300 rounded"></div>
                <div class="h-3 w-full bg-gray-200 rounded"></div>
                <div class="h-3 w-2/3 bg-gray-200 rounded"></div>
            </div>
        </div>
        @endauth

        {{-- ════════════════════════════════════════════════════════
             STEP 1 — DATA PELAPOR (GUEST ONLY) — WIREFRAME
         ════════════════════════════════════════════════════════ --}}
        @if ($step === 1)
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
            <div class="h-5 w-32 bg-gray-300 rounded mb-5"></div>

            <div class="space-y-5">

                <div>
                    <label for="guestName" class="block text-sm font-medium text-gray-900 mb-2">
                        Nama Pelapor <span class="text-gray-400">*</span>
                    </label>
                    <input
                        type="text" id="guestName"
                        wire:model="guestName"
                        placeholder="Masukkan nama Anda"
                        autofocus
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-100
                               text-gray-900 placeholder-gray-400 focus:bg-white
                               focus:ring-2 focus:ring-gray-400 focus:border-gray-400
                               outline-none transition-all"
                    >
                    @error('guestName')
                        <p class="mt-1.5 text-xs text-gray-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="guestPhone" class="block text-sm font-medium text-gray-900 mb-2">
                        Nomor Kontak (WhatsApp) <span class="text-gray-400">*</span>
                    </label>
                    <input
                        type="tel" id="guestPhone"
                        wire:model="guestPhone"
                        placeholder="08123456789"
                        inputmode="numeric"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-100
                               text-gray-900 placeholder-gray-400 focus:bg-white
                               focus:ring-2 focus:ring-gray-400 focus:border-gray-400
                               outline-none transition-all"
                    >
                    <p class="mt-1.5 text-xs text-gray-400">
                        Nomor WhatsApp untuk menerima detail laporan dan update status
                    </p>
                    @error('guestPhone')
                        <p class="mt-1.5 text-xs text-gray-400">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="button"
                    wire:click="nextStep"
                    wire:loading.attr="disabled"
                    wire:target="nextStep"
                    class="w-full flex items-center justify-center gap-2 bg-gray-300 hover:bg-gray-400
                           disabled:opacity-60 text-white py-3 rounded-lg font-semibold text-sm
                           transition-all active:scale-[.98] shadow-sm"
                >
                    <span wire:loading.remove wire:target="nextStep">[ Lanjutkan ]</span>
                    <span wire:loading wire:target="nextStep" class="flex items-center gap-2">
                        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                        </svg>
                        Memproses...
                    </span>
                </button>

            </div>
        </div>
        @endif

        {{-- ════════════════════════════════════════════════════════
             STEP 2 — DETAIL LAPORAN (AUTH langsung, GUEST step 2) — WIREFRAME
         ════════════════════════════════════════════════════════ --}}
        @if ($step === 2)
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
            @guest
                <div class="h-5 w-36 bg-gray-300 rounded mb-5"></div>
            @endguest

            <div class="space-y-6">

                {{-- ── KATEGORI (searchable, x-data SENDIRI bukan nested) ── --}}
            <div
                x-data="srSelect({
                    items: @js($categories->map(fn($c) => ['id' => $c->id, 'name' => $c->name])->values()),
                    wireKey: 'categoryId',
                    initial: '{{ $categoryId }}'
                })"
                @click.outside="isOpen = false"
                class="relative"
            >
                <label class="block text-sm font-medium text-gray-900 mb-2">
                    Kategori Masalah <span class="text-gray-400">*</span>
                </label>

                <button type="button" @click="toggle()"
                        class="w-full px-4 py-3 rounded-lg border text-left flex items-center justify-between gap-2
                               transition-all outline-none text-sm"
                        :class="isOpen
                            ? 'border-gray-400 ring-2 ring-gray-400 bg-white'
                            : 'border-gray-300 bg-gray-100 hover:border-gray-400'">
                    <span class="truncate"
                          :class="selectedLabel ? 'text-gray-900' : 'text-gray-400'"
                          x-text="selectedLabel || 'Pilih kategori masalah'"></span>
                    <div class="flex items-center gap-1 shrink-0">
                        <span x-show="selected" @click.stop="clear()"
                              class="text-gray-300 hover:text-gray-500 transition-colors cursor-pointer">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 16 16">
                                <path d="M4 4l8 8M12 4l-8 8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <svg class="w-4 h-4 text-gray-400 transition-transform duration-200"
                             :class="isOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 16 16">
                            <path d="M4 6l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                </button>

                <div x-show="isOpen"
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 -translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-1"
                     class="absolute z-30 w-full mt-1 bg-white border border-gray-300 rounded-xl shadow-lg overflow-hidden"
                     style="display:none;">
                    <div class="p-2 border-b border-gray-200">
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"
                                 fill="none" viewBox="0 0 16 16">
                                <circle cx="6.5" cy="6.5" r="4.5" stroke="currentColor" stroke-width="1.3"/>
                                <path d="M10 10l3 3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>
                            </svg>
                            <input type="text" x-model="search"
                                   class="sr-search w-full pl-9 pr-3 py-2 text-sm rounded-lg border border-gray-300
                                          focus:border-gray-400 focus:ring-1 focus:ring-gray-400
                                          outline-none bg-gray-100 focus:bg-white transition-all"
                                   placeholder="Cari kategori..."
                                   @keydown.escape="isOpen = false">
                        </div>
                    </div>
                    <ul class="max-h-52 overflow-y-auto py-1">
                        <template x-for="item in filtered" :key="item.id">
                            <li @click="pick(item)"
                                class="flex items-center gap-2.5 px-4 py-2.5 text-sm cursor-pointer transition-colors"
                                :class="selected === item.id ? 'bg-gray-100 text-gray-700 font-semibold' : 'text-gray-700 hover:bg-gray-50'">
                                <svg class="w-4 h-4 shrink-0"
                                     :class="selected === item.id ? 'text-gray-400 opacity-100' : 'opacity-0'"
                                     fill="none" viewBox="0 0 16 16">
                                    <path d="M3 8l3.5 3.5L13 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <span x-text="item.name"></span>
                            </li>
                        </template>
                        <li x-show="filtered.length === 0" class="px-4 py-6 text-sm text-gray-400 text-center">
                            Tidak ada hasil untuk "<span x-text="search" class="font-medium"></span>"
                        </li>
                    </ul>
                </div>

                @error('categoryId') <p class="mt-1.5 text-xs text-gray-400">{{ $message }}</p> @enderror
            </div>

                {{-- Judul --}}
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-900 mb-2">
                        Judul Laporan <span class="text-gray-400">*</span>
                    </label>
                    <input
                        type="text" id="title" wire:model="title"
                        placeholder="Contoh: Jalan berlubang di Jalan Sunset Road"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-100
                               text-gray-900 placeholder-gray-400 focus:bg-white
                               focus:ring-2 focus:ring-gray-400 focus:border-gray-400
                               outline-none transition-all"
                    >
                    @error('title')
                        <p class="mt-1.5 text-xs text-gray-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-900 mb-2">
                        Deskripsi Kejadian <span class="text-gray-400">*</span>
                    </label>
                    <textarea
                        id="description" wire:model="description" rows="4"
                        placeholder="Jelaskan masalah secara detail (minimal 20 karakter)"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-100
                               text-gray-900 placeholder-gray-400 resize-none focus:bg-white
                               focus:ring-2 focus:ring-gray-400 focus:border-gray-400
                               outline-none transition-all"
                    ></textarea>
                    @error('description')
                        <p class="mt-1.5 text-xs text-gray-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- ── Lokasi + Leaflet (WIREFRAME) ── --}}
                <div>
                    <label class="block text-sm font-medium text-gray-900 mb-2">
                        Lokasi Kejadian <span class="text-gray-400">*</span>
                    </label>

                    <div class="flex flex-col sm:flex-row gap-2.5 mb-2">
                        <input
                            type="text"
                            x-model="locationText"
                            @input="$wire.set('location', $event.target.value)"
                            placeholder="Alamat atau koordinat lokasi"
                            class="flex-1 px-4 py-3 rounded-lg border border-gray-300 bg-gray-100
                                   text-gray-900 placeholder-gray-400 focus:bg-white
                                   focus:ring-2 focus:ring-gray-400 focus:border-gray-400
                                   outline-none transition-all"
                        >
                        <button
                            type="button"
                            @click="useCurrentLocation()"
                            :disabled="locating"
                            class="flex items-center justify-center gap-2 px-4 py-3 rounded-lg
                                   bg-gray-200 hover:bg-gray-300 disabled:opacity-60
                                   text-gray-700 text-sm font-semibold whitespace-nowrap
                                   transition-colors shrink-0"
                        >
                            <template x-if="!locating">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75
                                             7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5
                                             S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5S13.38 11.5 12 11.5z"/>
                                </svg>
                            </template>
                            <template x-if="locating">
                                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                            stroke="currentColor" stroke-width="4"/>
                                    <path class="opacity-75" fill="currentColor"
                                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                                </svg>
                            </template>
                            <span x-text="locating ? 'Mencari...' : 'Lokasi Saat Ini'"></span>
                        </button>
                    </div>

                    <p x-show="geoError" x-text="geoError"
                       class="text-xs text-gray-400 mb-2" style="display:none;"></p>

                    @auth
                    <p class="text-xs text-gray-400 mb-3">
                        Sistem akan otomatis mengecek duplikasi laporan dalam radius 50 meter
                    </p>
                    @endauth

                    {{-- Map wrapper — placeholder visual di atas peta asli tetap dipertahankan sebagai fungsi --}}
                    <div wire:ignore class="relative rounded-xl overflow-hidden border border-gray-300 mb-2 bg-gray-200"
                         style="height: 280px; z-index: 0;">
                        <div id="report-map" class="w-full h-full"></div>
                    </div>
                    <p class="text-xs text-gray-400">
                        Klik pada peta untuk menandai lokasi, atau seret pin untuk fine-tune.
                    </p>

                    @error('location')
                        <p class="mt-1.5 text-xs text-gray-400">{{ $message }}</p>
                    @enderror
                    @error('latitude')
                        <p class="mt-1.5 text-xs text-gray-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kecamatan --}}
                <div>
                    <label for="districtId" class="block text-sm font-medium text-gray-900 mb-2">
                        Kecamatan <span class="text-gray-400">*</span>
                    </label>
                    <select
                        id="districtId" wire:model="districtId"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-100
                               text-gray-900 focus:bg-white focus:ring-2 focus:ring-gray-400
                               focus:border-gray-400 outline-none transition-all"
                    >
                        <option value="" disabled selected>Pilih kecamatan</option>
                        @foreach ($districts as $d)
                        <option value="{{ $d->id }}">{{ $d->name }}</option>
                        @endforeach
                    </select>
                    @error('districtId')
                        <p class="mt-1.5 text-xs text-gray-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Foto/Video Bukti (WIREFRAME) --}}
                <div>
                    <label class="block text-sm font-medium text-gray-900 mb-2">
                        Foto/Video Bukti
                        @auth <span class="text-gray-400">*</span>
                               <span class="text-gray-400 font-normal">(Maks. 5 file)</span>
                        @endauth
                        @guest <span class="text-gray-400 font-normal">(Opsional, maks. 5 file)</span>
                        @endguest
                    </label>

                    @auth
                    <div class="px-4 py-3 rounded-lg bg-gray-100 border border-gray-300 mb-3">
                        <div class="h-3 w-24 bg-gray-300 rounded mb-1.5"></div>
                        <div class="h-3 w-full bg-gray-200 rounded"></div>
                    </div>
                    @endauth

                    <label
                        for="evidenceFiles"
                        x-data="{ dragging: false }"
                       @dragover.prevent="dragging = true"
                       @dragleave.prevent="dragging = false"
                       @drop.prevent="dragging = false"
                       :class="dragging 
                            ? 'border-gray-400 bg-gray-100'
                            : 'border-gray-300 bg-white hover:border-gray-400'"
                        class="flex flex-col items-center justify-center gap-2 py-10 px-6 rounded-xl
                               border-2 border-dashed cursor-pointer transition-colors"
                    >
                        <svg class="w-7 h-7 text-gray-400" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 16V4m0 0L8 8m4-4l4 4M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2"
                                  stroke="currentColor" stroke-width="1.75" stroke-linecap="round"
                                  stroke-linejoin="round"/>
                        </svg>
                        <p class="text-sm text-gray-500 text-center">Klik untuk upload atau drag and drop</p>
                        <p class="text-xs text-gray-400">PNG, JPG, MP4 (max. 5MB per file)</p>
                        <span class="mt-1 px-4 py-2 rounded-lg bg-gray-100 text-gray-500 text-sm font-medium">
                            [ Pilih File ]
                        </span>
                        <input
                            type="file" id="evidenceFiles"
                            wire:model="evidenceFiles"
                            accept="image/png,image/jpeg,image/jpg,video/mp4"
                            multiple class="hidden"
                        >
                    </label>

                    {{-- Preview --}}
                    @if (count($evidenceFiles) > 0)
                    <div class="grid grid-cols-3 sm:grid-cols-5 gap-3 mt-4">
                        @foreach ($evidenceFiles as $index => $f)
                        <div class="relative aspect-square rounded-xl overflow-hidden bg-gray-200 border border-gray-300 group">
                            
                            @if(str_starts_with($f->getMimeType(), 'video/'))
                                <video src="{{ $f->temporaryUrl() }}" class="w-full h-full object-cover" autoplay muted loop></video>
                            @else
                                <img src="{{ $f->temporaryUrl() }}" class="w-full h-full object-cover" alt="Preview">
                            @endif

                            <button 
                                type="button" 
                                wire:click="removeEvidence({{ $index }})"
                                class="absolute top-1.5 right-1.5 bg-gray-500/90 hover:bg-gray-600 text-white rounded-full p-1.5 opacity-0 group-hover:opacity-100 transition-all shadow-sm backdrop-blur-sm z-10 scale-90 group-hover:scale-100"
                                title="Hapus file ini"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                            
                        </div>
                        @endforeach
                    </div>
                    @endif

                    <div wire:loading wire:target="evidenceFiles" class="mt-2">
                        <p class="text-xs text-gray-500 flex items-center gap-1.5">
                            <svg class="w-3 h-3 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                            </svg>
                            Mengupload file...
                        </p>
                    </div>

                    @error('evidenceFiles')
                        <p class="mt-1.5 text-xs text-gray-400">{{ $message }}</p>
                    @enderror
                    @error('evidenceFiles.*')
                        <p class="mt-1.5 text-xs text-gray-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- ── Actions (WIREFRAME) — beda tombol kembali untuk guest vs auth ── --}}
                <div class="flex gap-3 pt-3 border-t border-gray-200">
                    @guest
                    <button
                        type="button"
                        wire:click="prevStep"
                        class="px-5 py-3 rounded-lg border border-gray-300 bg-gray-50 text-gray-500 text-sm
                               font-semibold hover:bg-gray-100 transition-colors"
                    >
                        [ Kembali ]
                    </button>
                    @endguest

                    @auth
                    <a href="{{ route('home') }}"
                       class="px-5 py-3 rounded-lg border border-gray-300 bg-gray-50 text-gray-500 text-sm
                              font-semibold hover:bg-gray-100 transition-colors text-center">
                        [ Batal ]
                    </a>
                    @endauth

                    <button
                        type="button"
                        wire:click="submit"
                        wire:loading.attr="disabled"
                        wire:target="submit"
                        class="flex-1 flex items-center justify-center gap-2 bg-gray-300 hover:bg-gray-400
                               disabled:opacity-60 text-white py-3 rounded-lg font-semibold text-sm
                               transition-all active:scale-[.98] shadow-sm"
                    >
                        <span wire:loading.remove wire:target="submit">[ Kirim Laporan ]</span>
                        <span wire:loading wire:target="submit" class="flex items-center gap-2">
                            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor"
                                      d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                            </svg>
                            Mengirim...
                        </span>
                    </button>
                </div>

            </div>
        </div>

        {{-- Info proses selanjutnya (WIREFRAME) --}}
        <div class="mt-6 px-5 py-4 rounded-xl bg-gray-100 border border-gray-300">
            <div class="h-3 w-40 bg-gray-300 rounded mb-1.5"></div>
            <div class="h-3 w-full bg-gray-200 rounded mb-1"></div>
            <div class="h-3 w-2/3 bg-gray-200 rounded"></div>
        </div>
        @endif

    </div>
</div>

</div>{{-- End outer Livewire root div --}}