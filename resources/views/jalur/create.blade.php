@extends('layouts.app')
@section('title', 'Tambah Jalur Evakuasi')

@section('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>
    #map-picker { height: 420px; border-radius: 8px; border: 2px solid #dee2e6; }
    .coord-item { background: #f8f9fa; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-family: monospace; }
</style>
@endsection

@section('content')
<div class="container py-4" style="max-width:860px">
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="{{ route('jalur.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
        <h4 class="mb-0 fw-bold"><i class="bi bi-signpost-2-fill text-primary"></i> Tambah Jalur Evakuasi</h4>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('jalur.store') }}" method="POST" id="form-jalur">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Jalur *</label>
                        <input type="text" name="nama_jalur" class="form-control" value="{{ old('nama_jalur') }}"
                            placeholder="Jalur Evakuasi Pantai Utara" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Jenis Jalur *</label>
                        <select name="jenis_jalur" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <option value="Jalur Evakuasi Primer">Jalur Evakuasi Primer</option>
                            <option value="Jalur Evakuasi Sekunder">Jalur Evakuasi Sekunder</option>
                            <option value="Jalur Darurat">Jalur Darurat</option>
                            <option value="Jalur Penghubung">Jalur Penghubung</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">🗺️ Gambar Jalur pada Peta</label>
                        <div class="alert alert-info py-2 small mb-2">
                            <i class="bi bi-info-circle"></i>
                            <strong>Cara input:</strong> Klik pada peta untuk menambah titik jalur secara berurutan.
                            Klik <strong>Selesai</strong> jika sudah cukup (minimal 2 titik).
                        </div>
                        <div id="map-picker"></div>
                        <div class="mt-2 d-flex gap-2 align-items-center">
                            <button type="button" id="btn-undo" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-arrow-counterclockwise"></i> Hapus Titik Terakhir
                            </button>
                            <button type="button" id="btn-reset" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-x-circle"></i> Reset
                            </button>
                            <span id="coord-count" class="text-muted small ms-2">0 titik dipilih</span>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Koordinat (JSON) *</label>
                        <textarea name="koordinat" id="koordinat" class="form-control font-monospace"
                            rows="3" placeholder='[[109.01, -7.73],[109.02, -7.72]]' required>{{ old('koordinat') }}</textarea>
                        <small class="text-muted">Format: [[lng,lat],[lng,lat],...]</small>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2"
                            placeholder="Deskripsi jalur, kapasitas, kondisi jalan...">{{ old('keterangan') }}</textarea>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save"></i> Simpan Jalur</button>
                    <a href="{{ route('jalur.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const map = L.map('map-picker').setView([-7.7167, 109.0167], 10);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

let points = [];
let polyline = null;
let markers = [];
const koordinatInput = document.getElementById('koordinat');
const countEl = document.getElementById('coord-count');

function updatePolyline() {
    if (polyline) map.removeLayer(polyline);
    if (points.length >= 2) {
        polyline = L.polyline(points.map(p => [p[1], p[0]]), { color: '#0d6efd', weight: 4, dashArray: '8,4' }).addTo(map);
    }
    koordinatInput.value = JSON.stringify(points);
    countEl.textContent = `${points.length} titik dipilih`;
}

map.on('click', function(e) {
    const { lat, lng } = e.latlng;
    points.push([parseFloat(lng.toFixed(6)), parseFloat(lat.toFixed(6))]);
    const m = L.circleMarker([lat, lng], { radius: 6, color: '#0d6efd', fillColor: '#fff', fillOpacity: 1, weight: 2 })
        .addTo(map).bindTooltip(`Titik ${points.length}`);
    markers.push(m);
    updatePolyline();
});

document.getElementById('btn-undo').addEventListener('click', function() {
    if (!points.length) return;
    points.pop();
    const m = markers.pop();
    if (m) map.removeLayer(m);
    updatePolyline();
});

document.getElementById('btn-reset').addEventListener('click', function() {
    points = [];
    markers.forEach(m => map.removeLayer(m));
    markers = [];
    if (polyline) map.removeLayer(polyline);
    polyline = null;
    koordinatInput.value = '';
    countEl.textContent = '0 titik dipilih';
});
</script>
@endsection
