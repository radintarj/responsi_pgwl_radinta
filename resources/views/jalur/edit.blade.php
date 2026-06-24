@extends('layouts.app')
@section('title', 'Edit Jalur Evakuasi')

@section('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>#map-picker { height: 420px; border-radius: 8px; border: 2px solid #0d6efd; }</style>
@endsection

@section('content')
<div class="container py-4" style="max-width:860px">
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="{{ route('jalur.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
        <h4 class="mb-0 fw-bold"><i class="bi bi-pencil-fill text-warning"></i> Edit Jalur Evakuasi</h4>
    </div>
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('jalur.update', $jalur) }}" method="POST">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Jalur *</label>
                        <input type="text" name="nama_jalur" class="form-control" value="{{ old('nama_jalur', $jalur->nama_jalur) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Jenis Jalur *</label>
                        <select name="jenis_jalur" class="form-select" required>
                            @foreach(['Jalur Evakuasi Primer','Jalur Evakuasi Sekunder','Jalur Darurat','Jalur Penghubung'] as $j)
                                <option value="{{ $j }}" {{ old('jenis_jalur', $jalur->jenis_jalur) == $j ? 'selected' : '' }}>{{ $j }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">🗺️ Edit Jalur pada Peta</label>
                        <div class="alert alert-warning py-2 small mb-2">
                            Klik peta untuk menambah titik baru. Gunakan tombol reset untuk menggambar ulang.
                        </div>
                        <div id="map-picker"></div>
                        <div class="mt-2 d-flex gap-2">
                            <button type="button" id="btn-undo" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-arrow-counterclockwise"></i> Hapus Terakhir
                            </button>
                            <button type="button" id="btn-reset" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-x-circle"></i> Reset Gambar
                            </button>
                            <span id="coord-count" class="text-muted small ms-2"></span>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Koordinat (JSON) *</label>
                        <textarea name="koordinat" id="koordinat" class="form-control font-monospace" rows="3" required>{{ old('koordinat', json_encode($jalur->koordinat)) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan', $jalur->keterangan) }}</textarea>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-warning px-4"><i class="bi bi-save"></i> Update</button>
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
const existingCoords = @json($jalur->koordinat);
const map = L.map('map-picker');
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

let points = existingCoords ? [...existingCoords] : [];
let polyline = null, markers = [];
const koordinatInput = document.getElementById('koordinat');
const countEl = document.getElementById('coord-count');

function updatePolyline() {
    if (polyline) map.removeLayer(polyline);
    markers.forEach(m => map.removeLayer(m));
    markers = [];
    if (points.length >= 2) {
        polyline = L.polyline(points.map(p => [p[1], p[0]]), { color: '#0d6efd', weight: 4, dashArray: '8,4' }).addTo(map);
    }
    points.forEach((p, i) => {
        const m = L.circleMarker([p[1], p[0]], { radius: 5, color: '#0d6efd', fillColor: '#fff', fillOpacity: 1, weight: 2 })
            .addTo(map).bindTooltip(`Titik ${i+1}`);
        markers.push(m);
    });
    koordinatInput.value = JSON.stringify(points);
    countEl.textContent = `${points.length} titik`;
}

if (points.length) {
    const lats = points.map(p => p[1]);
    const lngs = points.map(p => p[0]);
    map.fitBounds([[Math.min(...lats), Math.min(...lngs)], [Math.max(...lats), Math.max(...lngs)]], { padding: [30,30] });
} else {
    map.setView([-7.7167, 109.0167], 10);
}
updatePolyline();

map.on('click', function(e) {
    points.push([parseFloat(e.latlng.lng.toFixed(6)), parseFloat(e.latlng.lat.toFixed(6))]);
    updatePolyline();
});

document.getElementById('btn-undo').addEventListener('click', () => { points.pop(); updatePolyline(); });
document.getElementById('btn-reset').addEventListener('click', () => { points = []; updatePolyline(); });
</script>
@endsection
