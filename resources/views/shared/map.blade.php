@extends('layouts.app')
@section('title', 'Peta Sebaran Laporan — SILABU')

@section('content')

@php
$statusConfig = [
    'pending'               => ['label' => 'Menunggu Penugasan'],
    'in_progress'           => ['label' => 'Diproses'],
    'waiting_for_materials' => ['label' => 'Menunggu Material'],
    'under_review'          => ['label' => 'Sedang Ditinjau'],
    'completed'             => ['label' => 'Selesai'],
    'rejected'              => ['label' => 'Ditolak'],
];
$isFieldOfficer = ($role === 'employee' && $position === 'field_officer');
@endphp

{{-- Leaflet & Cluster CSS --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css"/>
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css"/>

<style>
#map { height: 500px; z-index: 1; border-radius: 0.75rem; }
@media (max-width:640px) { #map { height: 360px; } }
.silabu-popup .leaflet-popup-content-wrapper {
    border-radius:14px; padding:10px; box-shadow:0 4px 24px rgba(0,0,0,.15);
    border: 2px dashed #D1D5DB;
}
.silabu-popup .leaflet-popup-tip { background:white; }
.fullscreen-map {
    position:fixed !important; top:68px !important; left:0 !important;
    right:0 !important; bottom:0 !important; z-index:999 !important;
    height:calc(100vh - 68px) !important; border-radius:0 !important;
}
.input-field-wireframe { 
    width: 100%; 
    padding: .5rem .75rem; 
    border-radius: .75rem; 
    border: 2px dashed #D1D5DB; 
    background: #F3F4F6; 
    color: transparent; 
    outline: none; 
}
[x-cloak] { display:none !important; }
</style>

<div class="bg-white min-h-[calc(100vh-68px)] py-16 border-t-2 border-dashed border-gray-200"
     x-data="{ view: 'map' }">

    <div class="max-w-5xl mx-auto px-4 sm:px-6 pt-6">

        {{-- ── Header (Wireframe) ── --}}
        <div class="flex items-start justify-between gap-3 mb-5">
            <div>
                <a href="{{ $dashboardRoute }}"
                   class="inline-flex items-center gap-1.5 text-sm mb-2">
                    <div class="w-3 h-3 bg-gray-300 rounded-sm"></div>
                    <span class="bg-gray-200 text-transparent rounded w-32">Kembali ke Dashboard</span>
                </a>
                <h1 class="text-2xl font-bold bg-gray-300 text-transparent rounded w-64 mb-1">Peta Sebaran Laporan</h1>
                <p class="text-sm bg-gray-200 text-transparent rounded w-80 mt-0.5 flex items-center gap-2">
                    Scope note
                    <span class="w-16 h-4 bg-gray-300 rounded-full"></span>
                </p>
            </div>

            {{-- Toggle Peta/List --}}
            <div class="flex items-center gap-1 bg-gray-100 border-2 border-dashed border-gray-300 rounded-xl p-1 shrink-0">
                <button type="button" @click="view = 'map'"
                        class="px-4 py-2 rounded-lg text-sm font-semibold transition-all"
                        :class="view === 'map' ? 'bg-gray-300 text-transparent shadow-sm' : 'text-transparent hover:bg-gray-200'">
                    Peta
                </button>
                <button type="button" @click="view = 'list'"
                        class="px-4 py-2 rounded-lg text-sm font-semibold transition-all"
                        :class="view === 'list' ? 'bg-gray-300 text-transparent shadow-sm' : 'text-transparent hover:bg-gray-200'">
                    List
                </button>
            </div>
        </div>

        {{-- ── Stat Cards (Wireframe) ── --}}
        <div class="grid grid-cols-4 gap-2.5 mb-5">
            @foreach (['Total Laporan', 'Menunggu', 'Diproses', 'Selesai'] as $lbl)
            <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-3 sm:p-4 text-center">
                <p class="text-xl sm:text-2xl font-bold bg-gray-300 text-transparent rounded w-10 mx-auto mb-1">00</p>
                <p class="text-xs bg-gray-200 text-transparent rounded w-16 mx-auto">{{ $lbl }}</p>
            </div>
            @endforeach
        </div>

        {{-- ── Filter (Wireframe) ── --}}
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-4 mb-4">
            <h2 class="text-sm font-bold bg-gray-300 text-transparent rounded w-32 mb-3 flex items-center gap-2">Filter Peta</h2>
            <form method="GET" action="{{ request()->url() }}" x-data="{ expanded: {{ request()->hasAny(['date_from','date_to']) ? 'true' : 'false' }} }">

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-medium bg-gray-200 text-transparent rounded w-12 mb-1.5">Status</label>
                        <select name="status" class="input-field-wireframe" onchange="this.form.submit()">
                            <option value="">Semua Status</option>
                        </select>
                    </div>

                    @if ($showDistrictFilter)
                    <div>
                        <label class="block text-xs font-medium bg-gray-200 text-transparent rounded w-20 mb-1.5">Kecamatan</label>
                        <select name="district" class="input-field-wireframe" onchange="this.form.submit()">
                            <option value="">Semua Kecamatan</option>
                        </select>
                    </div>
                    @endif

                    <div class="{{ $showDistrictFilter ? '' : 'col-span-2 sm:col-span-1' }}">
                        <label class="block text-xs font-medium bg-gray-200 text-transparent rounded w-16 mb-1.5">Kategori</label>
                        <select name="category" class="input-field-wireframe" onchange="this.form.submit()">
                            <option value="">Semua Kategori</option>
                        </select>
                    </div>
                </div>

                <div class="border-t-2 border-dashed border-gray-200 pt-3 mb-3">
                    <button type="button" @click="expanded = !expanded" class="flex items-center gap-2 text-xs font-semibold bg-gray-200 text-transparent rounded w-48 h-4 mb-3"></button>

                    <div x-show="expanded" x-cloak>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-medium bg-gray-200 text-transparent rounded w-24 mb-1.5">Periode Cepat</label>
                                <select class="input-field-wireframe"><option value="">Pilih periode...</option></select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium bg-gray-200 text-transparent rounded w-20 mb-1.5">Dari Tanggal</label>
                                <input type="date" class="input-field-wireframe">
                            </div>
                            <div>
                                <label class="block text-xs font-medium bg-gray-200 text-transparent rounded w-24 mb-1.5">Sampai Tanggal</label>
                                <input type="date" class="input-field-wireframe">
                            </div>
                        </div>

                        <div class="flex items-center gap-2 mt-3">
                            <button type="submit" class="px-4 py-2 rounded-xl border-2 border-dashed border-gray-400 bg-gray-200 text-transparent text-xs font-semibold">Terapkan Filter Tanggal</button>
                            @if (request()->hasAny(['date_from','date_to']))
                            <a href="#" class="px-4 py-2 rounded-xl border-2 border-dashed border-gray-300 bg-gray-100 text-transparent text-xs font-semibold">Hapus Filter Tanggal</a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <p class="text-xs bg-gray-200 text-transparent rounded w-64 h-3"></p>
                    </div>
                    @if (request()->hasAny(['status','district','category','date_from','date_to']))
                    <a href="{{ request()->url() }}" class="text-xs font-semibold bg-gray-300 text-transparent rounded px-2 py-1">Reset Semua Filter</a>
                    @endif
                </div>
            </form>
        </div>

        {{-- ══════ VIEW: PETA (Wireframe) ══════ --}}
        <div x-show="view === 'map'" class="space-y-4">
            <div class="bg-gray-100 rounded-2xl border-2 border-dashed border-gray-300 p-1">
                <div id="map" class="w-full"></div>
            </div>

            <div class="bg-white rounded-2xl border-2 border-dashed border-gray-300 p-4">
                <p class="text-xs font-bold bg-gray-300 text-transparent rounded w-32 mb-3">Legenda Status</p>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-y-2 gap-x-4">
                    @foreach ($statusConfig as $leg)
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-gray-300 shrink-0"></div>
                        <span class="text-xs bg-gray-200 text-transparent rounded w-24">{{ $leg['label'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ══════ VIEW: LIST (Wireframe) ══════ --}}
        <div x-show="view === 'list'" style="display:none;">
            <h2 class="text-base font-bold bg-gray-300 text-transparent rounded w-48 mb-3">Daftar Laporan pada Peta</h2>

            @if ($markers->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach ($markers as $m)
                <a href="{{ $m['url'] }}" class="flex flex-col gap-2 bg-white rounded-xl border-2 border-dashed border-gray-300 p-4">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0 w-full">
                            <p class="text-xs bg-gray-200 text-transparent rounded w-16 mb-1">{{ $m['code'] }}</p>
                            <p class="text-sm font-bold bg-gray-300 text-transparent rounded w-3/4">{{ $m['title'] }}</p>
                        </div>
                        <div class="w-3 h-3 rounded-full bg-gray-300 shrink-0 mt-1"></div>
                    </div>
                    <div class="flex flex-wrap gap-1.5 mt-1">
                        <span class="text-xs px-2 py-0.5 rounded-full bg-gray-200 text-transparent w-16">Badge</span>
                        <span class="text-xs px-2 py-0.5 rounded-full bg-gray-200 text-transparent w-16">Badge</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs mt-1">
                        <span class="bg-gray-200 text-transparent rounded w-20 h-3">Kecamatan</span>
                        <span class="bg-gray-200 text-transparent rounded w-24 h-3">Petugas</span>
                    </div>
                </a>
                @endforeach
            </div>
            @else
            <div class="text-center py-14 bg-white rounded-2xl border-2 border-dashed border-gray-300">
                <div class="w-12 h-12 bg-gray-200 rounded mx-auto mb-3"></div>
                <p class="text-sm font-semibold bg-gray-300 text-transparent rounded w-48 mx-auto mb-1">Tidak ada laporan ditemukan</p>
                <p class="text-xs bg-gray-200 text-transparent rounded w-64 mx-auto">Coba ubah filter atau hapus filter yang aktif</p>
            </div>
            @endif
        </div>

    </div>
</div>

@if ($isFieldOfficer)
<x-employee.bottom-nav active="assignments" :badge="0" />
@endif

{{-- ══════ LEAFLET + CLUSTER SCRIPTS ══════ --}}
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>

<script>
(function () {
    const markers = @json($markers);

    // Diubah menjadi Grayscale untuk tema Wireframe
    const WIREFRAME_COLOR = '#9CA3AF';
    const WIREFRAME_BG = '#F3F4F6';

    const map = L.map('map', { zoomControl: false }).setView([-8.6478, 115.2118], 11);
    L.control.zoom({ position: 'topright' }).addTo(map);

    // Menggunakan tile standar karena carto light/dark butuh API kadang, OSM standar cukup untuk struktur
    const osmTile = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap', maxZoom: 19,
        className: 'grayscale-tiles' // Jika didukung CSS filter, tapi via standard js bisa diabaikan
    });
    osmTile.addTo(map);

    const cluster = L.markerClusterGroup({
        iconCreateFunction(c) {
            const n = c.getChildCount();
            return L.divIcon({
                html: `<div style="background:${WIREFRAME_COLOR};color:white;border-radius:50%;
                    width:36px;height:36px;display:flex;align-items:center;justify-content:center;
                    font-weight:700;font-size:13px;border:3px solid white;
                    box-shadow:0 2px 8px rgba(0,0,0,.15)">${n}</div>`,
                className: '', iconSize: [36, 36], iconAnchor: [18, 18],
            });
        },
        maxClusterRadius: 60,
        spiderfyOnMaxZoom: true,
        showCoverageOnHover: false,
        zoomToBoundsOnClick: true,
    });

    if (markers.length === 0) {
        L.divIcon({ html: '<div style="font-size:13px;color:#9CA3AF;padding:8px">Tidak ada laporan</div>', className: '' });
    } else {
        markers.forEach(function (m) {
            const color = WIREFRAME_COLOR;
            const code  = m.code.replace(/^TKT-\d{4}-/, '');

            const icon = L.divIcon({
                html: `<div style="position:relative;width:36px;height:44px;">
                    <svg viewBox="0 0 36 44" width="36" height="44" fill="none">
                        <path d="M18 0C8.059 0 0 8.059 0 18c0 9.941 18 26 18 26S36 27.941 36 18C36 8.059 27.941 0 18 0z" fill="${color}"/>
                        <circle cx="18" cy="18" r="9" fill="rgba(255,255,255,0.25)"/>
                    </svg>
                    <span style="position:absolute;top:8px;left:0;width:36px;text-align:center;
                        color:white;font-weight:700;font-size:9px;font-family:monospace;
                        letter-spacing:-0.5px;line-height:1">${code}</span>
                </div>`,
                className: '',
                iconSize:   [36, 44],
                iconAnchor: [18, 44],
                popupAnchor:[0, -46],
            });

            const popup = `
                <div style="font-family:-apple-system,BlinkMacSystemFont,sans-serif;min-width:230px">
                    <div style="background:${WIREFRAME_BG};padding:10px 12px;margin:-10px -10px 10px;border-radius:10px 10px 0 0;border-bottom:2px dashed #D1D5DB;">
                        <p style="font-size:11px;color:transparent;background:#D1D5DB;border-radius:4px;width:50px;margin:0 0 4px">Code</p>
                        <p style="font-size:13px;color:transparent;background:#D1D5DB;border-radius:4px;width:150px;margin:0">Title Placeholder</p>
                    </div>
                    <div style="padding:0 2px">
                        <div style="display:flex;gap:5px;flex-wrap:wrap;margin-bottom:8px">
                            <span style="background:#E5E7EB;color:transparent;padding:2px 8px;border-radius:12px;font-size:11px;">Badge 1</span>
                            <span style="background:#E5E7EB;color:transparent;padding:2px 8px;border-radius:12px;font-size:11px;">Badge 2</span>
                        </div>
                        <p style="font-size:12px;color:transparent;background:#E5E7EB;border-radius:4px;width:180px;height:12px;margin:0 0 5px"></p>
                        <p style="font-size:12px;color:transparent;background:#E5E7EB;border-radius:4px;width:140px;height:12px;margin:0 0 8px"></p>
                        <div style="margin-bottom:10px">
                            <p style="font-size:11px;color:transparent;background:#E5E7EB;border-radius:4px;width:60px;height:10px;margin:0 0 4px"></p>
                            <span style="display:inline-block;background:#E5E7EB;color:transparent;padding:2px 8px;border-radius:12px;font-size:11px;">Petugas 1</span>
                        </div>
                        <a href="${m.url}" style="display:block;text-align:center;background:#9CA3AF;
                            color:transparent;padding:8px 12px;border-radius:10px;font-size:12px;">
                            Lihat Detail
                        </a>
                    </div>
                </div>`;

            const mk = L.marker([m.lat, m.lng], { icon });
            mk.bindPopup(popup, { maxWidth: 290, className: 'silabu-popup' });
            cluster.addLayer(mk);
        });

        map.addLayer(cluster);
        const bounds = L.latLngBounds(markers.map(m => [m.lat, m.lng]));
        map.fitBounds(bounds.pad(0.15));
    }
})();
</script>

<style>
/* CSS trik membuat map leaflet terlihat grayscale di modern browser */
.grayscale-tiles { filter: grayscale(100%) opacity(70%); }
</style>

@endsection