@extends('layouts.app')

@section('title', 'Peta Interaktif - WebGIS Kebencanaan Cilacap')

@section('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>
    #map { height: calc(100vh - 70px); width: 100%; }
    .legend { background: white; padding: 10px 15px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.3); }
    .legend h6 { font-weight: 700; margin-bottom: 8px; }
    .legend-item { display: flex; align-items: center; margin-bottom: 5px; font-size: 13px; }
    .legend-color { width: 18px; height: 18px; border-radius: 3px; margin-right: 8px; flex-shrink: 0; }
    .control-panel { position: absolute; top: 80px; right: 12px; z-index: 999; background: white;
        border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.25); padding: 12px; min-width: 180px; }
    .control-panel h6 { font-weight: 700; font-size: 13px; border-bottom: 1px solid #eee; padding-bottom: 6px; margin-bottom: 8px; }
    .form-check-label { font-size: 13px; }
    .btn-tambah { position: absolute; bottom: 30px; right: 12px; z-index: 999; }
    .popup-img { width: 100%; max-height: 160px; object-fit: cover; border-radius: 6px; margin-bottom: 8px; }
</style>
@endsection

@section('content')
<div id="map"></div>

{{-- Layer Control Panel --}}
<div class="control-panel">
    <h6><i class="bi bi-layers-fill text-danger"></i> Layer Peta</h6>
    <div class="form-check mb-1">
        <input class="form-check-input" type="checkbox" id="chkWilayah" checked>
        <label class="form-check-label text-success fw-bold" for="chkWilayah">
            <i class="bi bi-pentagon-fill"></i> Wilayah Risiko
        </label>
    </div>
    <div class="form-check mb-1">
        <input class="form-check-input" type="checkbox" id="chkJalur" checked>
        <label class="form-check-label text-primary fw-bold" for="chkJalur">
            <i class="bi bi-signpost-2-fill"></i> Jalur Evakuasi
        </label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" id="chkLokasi" checked>
        <label class="form-check-label text-danger fw-bold" for="chkLokasi">
            <i class="bi bi-geo-alt-fill"></i> Titik Bencana
        </label>
    </div>
</div>

{{-- Floating Action Buttons --}}
<div class="btn-tambah d-flex flex-column gap-2">
    <a href="{{ route('lokasi.create') }}" class="btn btn-danger btn-sm shadow" title="Tambah Titik Bencana">
        <i class="bi bi-geo-alt-fill"></i> + Titik
    </a>
    <a href="{{ route('jalur.create') }}" class="btn btn-primary btn-sm shadow" title="Tambah Jalur Evakuasi">
        <i class="bi bi-signpost-2"></i> + Jalur
    </a>
    <a href="{{ route('wilayah.create') }}" class="btn btn-success btn-sm shadow" title="Tambah Wilayah Risiko">
        <i class="bi bi-pentagon"></i> + Wilayah
    </a>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
// Data dari Laravel
const lokasiData  = @json($lokasi);
const jalurData   = @json($jalur);
const wilayahData = @json($wilayah);

// Inisialisasi peta - center di Cilacap
const map = L.map('map').setView([-7.7167, 109.0167], 10);

// Basemap
const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
}).addTo(map);

const satelitLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
    attribution: '© Esri'
});

L.control.layers({ 'OpenStreetMap': osmLayer, 'Satelit': satelitLayer }).addTo(map);

// Warna risiko
const risikoColor = { 'tinggi': '#dc3545', 'sedang': '#fd7e14', 'rendah': '#ffc107' };

// === LAYER: POLYGON (Wilayah Risiko) ===
const wilayahLayer = L.layerGroup();
wilayahData.forEach(w => {
    let coords;
    try { coords = typeof w.koordinat === 'string' ? JSON.parse(w.koordinat) : w.koordinat; } catch(e) { return; }
    const latlngs = coords.map(c => [c[1], c[0]]);
    const poly = L.polygon(latlngs, {
        color: risikoColor[w.tingkat_risiko] || '#6c757d',
        fillColor: risikoColor[w.tingkat_risiko] || '#6c757d',
        fillOpacity: 0.35, weight: 2
    });
    poly.bindPopup(`
        <b>🏘️ ${w.nama_wilayah}</b><br>
        <span class="badge" style="background:${risikoColor[w.tingkat_risiko]}">${w.tingkat_risiko?.toUpperCase()}</span><br>
        <small>${w.keterangan || ''}</small><br>
        <div class="mt-2">
            <a href="/wilayah/${w.id}/edit" class="btn btn-sm btn-warning">✏️ Edit</a>
            <button onclick="hapusData('wilayah',${w.id})" class="btn btn-sm btn-danger">🗑️ Hapus</button>
        </div>
    `);
    wilayahLayer.addLayer(poly);
});
wilayahLayer.addTo(map);

// === LAYER: POLYLINE (Jalur Evakuasi) ===
const jalurLayer = L.layerGroup();
jalurData.forEach(j => {
    let coords;
    try { coords = typeof j.koordinat === 'string' ? JSON.parse(j.koordinat) : j.koordinat; } catch(e) { return; }
    const latlngs = coords.map(c => [c[1], c[0]]);
    const line = L.polyline(latlngs, { color: '#0d6efd', weight: 4, dashArray: '8,4' });
    line.bindPopup(`
        <b>🚗 ${j.nama_jalur}</b><br>
        <i class="text-muted">${j.jenis_jalur || 'Jalur Evakuasi'}</i><br>
        <small>${j.keterangan || ''}</small><br>
        <div class="mt-2">
            <a href="/jalur/${j.id}/edit" class="btn btn-sm btn-warning">✏️ Edit</a>
            <button onclick="hapusData('jalur',${j.id})" class="btn btn-sm btn-danger">🗑️ Hapus</button>
        </div>
    `);
    jalurLayer.addLayer(line);
});
jalurLayer.addTo(map);

// === LAYER: POINT (Titik Bencana) ===
const lokasiLayer = L.layerGroup();
const iconBencana = L.divIcon({
    html: '<div style="background:#dc3545;width:18px;height:18px;border-radius:50%;border:3px solid white;box-shadow:0 1px 4px rgba(0,0,0,0.5)"></div>',
    iconSize: [18,18], className: ''
});
lokasiData.forEach(l => {
    if (!l.latitude || !l.longitude) return;
    const marker = L.marker([l.latitude, l.longitude], { icon: iconBencana });
    const imgHtml = l.foto ? `<img src="/storage/${l.foto}" class="popup-img">` : '';
    marker.bindPopup(`
        ${imgHtml}
        <b>⚠️ ${l.nama_lokasi}</b><br>
        <span class="badge bg-danger">${l.jenis_bencana}</span><br>
        <small>📅 ${l.tanggal_kejadian || '-'}</small><br>
        <small>${l.keterangan || ''}</small><br>
        <div class="mt-2">
            <a href="/lokasi/${l.id}/edit" class="btn btn-sm btn-warning">✏️ Edit</a>
            <button onclick="hapusData('lokasi',${l.id})" class="btn btn-sm btn-danger">🗑️ Hapus</button>
        </div>
    `);
    lokasiLayer.addLayer(marker);
});
lokasiLayer.addTo(map);

// Toggle layer checkboxes
document.getElementById('chkWilayah').addEventListener('change', e =>
    e.target.checked ? wilayahLayer.addTo(map) : map.removeLayer(wilayahLayer));
document.getElementById('chkJalur').addEventListener('change', e =>
    e.target.checked ? jalurLayer.addTo(map) : map.removeLayer(jalurLayer));
document.getElementById('chkLokasi').addEventListener('change', e =>
    e.target.checked ? lokasiLayer.addTo(map) : map.removeLayer(lokasiLayer));

// Hapus data
function hapusData(type, id) {
    if (!confirm('Yakin ingin menghapus data ini?')) return;
    fetch(`/${type}/${id}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
    }).then(() => location.reload());
}

// Legend
const legend = L.control({ position: 'bottomleft' });
legend.onAdd = () => {
    const div = L.DomUtil.create('div', 'legend');
    div.innerHTML = `<h6>🗺️ Legenda</h6>
        <div class="legend-item"><div class="legend-color" style="background:#dc3545"></div> Risiko Tinggi</div>
        <div class="legend-item"><div class="legend-color" style="background:#fd7e14"></div> Risiko Sedang</div>
        <div class="legend-item"><div class="legend-color" style="background:#ffc107"></div> Risiko Rendah</div>
        <div class="legend-item"><div class="legend-color" style="background:#0d6efd;height:4px;border-radius:2px"></div> Jalur Evakuasi</div>
        <div class="legend-item"><div class="legend-color rounded-circle" style="background:#dc3545;border:2px solid white"></div> Titik Bencana</div>`;
    return div;
};
legend.addTo(map);
</script>
@endsection
