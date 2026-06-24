@extends('layouts.app')
@section('title', 'Edit Wilayah Risiko')

@section('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>#map-picker { height: 420px; border-radius: 8px; border: 2px solid #198754; }</style>
@endsection

@section('content')
<div class="container py-4" style="max-width:860px">
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="{{ route('wilayah.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
        <h4 class="mb-0 fw-bold"><i class="bi bi-pencil-fill text-warning"></i> Edit Wilayah Risiko</h4>
    </div>
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('wilayah.update', $wilayah) }}" method="POST">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Wilayah *</label>
                        <input type="text" name="nama_wilayah" class="form-control" value="{{ old('nama_wilayah', $wilayah->nama_wilayah) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Tingkat Risiko *</label>
                        <select name="tingkat_risiko" id="tingkat_risiko" class="form-select" required>
                            @foreach(['tinggi','sedang','rendah'] as $r)
                                <option value="{{ $r }}" {{ old('tingkat_risiko', $wilayah->tingkat_risiko)==$r?'selected':'' }}>
                                    {{ ucfirst($r) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Jenis Bencana *</label>
                        <select name="jenis_bencana" class="form-select" required>
                            @foreach(['Banjir','Longsor','Tsunami','Erupsi Gunung','Gempa Bumi','Kekeringan','Kebakaran Hutan'] as $j)
                                <option value="{{ $j }}" {{ old('jenis_bencana', $wilayah->jenis_bencana)==$j?'selected':'' }}>{{ $j }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">🗺️ Edit Batas Wilayah</label>
                        <div id="map-picker"></div>
                        <div class="mt-2 d-flex gap-2">
                            <button type="button" id="btn-undo" class="btn btn-sm btn-outline-secondary">Hapus Terakhir</button>
                            <button type="button" id="btn-reset" class="btn btn-sm btn-outline-danger">Reset</button>
                            <span id="coord-count" class="text-muted small ms-2"></span>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Koordinat (JSON) *</label>
                        <textarea name="koordinat" id="koordinat" class="form-control font-monospace" rows="3" required>{{ old('koordinat', json_encode($wilayah->koordinat)) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan', $wilayah->keterangan) }}</textarea>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-warning px-4"><i class="bi bi-save"></i> Update</button>
                    <a href="{{ route('wilayah.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const risikoColors = { tinggi: '#dc3545', sedang: '#fd7e14', rendah: '#ffc107' };
const existCoords = @json($wilayah->koordinat);
const map = L.map('map-picker');
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

// Load existing polygon (remove last point if closed)
let rawPts = existCoords || [];
let points = rawPts.length > 3 &&
    rawPts[0][0] === rawPts[rawPts.length-1][0] &&
    rawPts[0][1] === rawPts[rawPts.length-1][1]
    ? rawPts.slice(0, -1) : [...rawPts];

let polygon = null, ptMarkers = [];
const koordinatInput = document.getElementById('koordinat');
const countEl = document.getElementById('coord-count');
const risikoSel = document.getElementById('tingkat_risiko');

function getColor() { return risikoColors[risikoSel.value] || '#198754'; }

function updatePolygon() {
    if (polygon) map.removeLayer(polygon);
    ptMarkers.forEach(m => map.removeLayer(m));
    ptMarkers = [];
    if (points.length >= 3) {
        polygon = L.polygon(points.map(p => [p[1], p[0]]), {
            color: getColor(), fillColor: getColor(), fillOpacity: 0.3, weight: 2
        }).addTo(map);
        koordinatInput.value = JSON.stringify([...points, points[0]]);
    } else {
        koordinatInput.value = JSON.stringify(points);
    }
    points.forEach((p, i) => {
        const m = L.circleMarker([p[1], p[0]], { radius: 6, color: getColor(), fillColor: '#fff', fillOpacity: 1, weight: 2 })
            .addTo(map).bindTooltip(`Titik ${i+1}`);
        ptMarkers.push(m);
    });
    countEl.textContent = `${points.length} titik`;
}

if (points.length) {
    const lats = points.map(p => p[1]), lngs = points.map(p => p[0]);
    map.fitBounds([[Math.min(...lats), Math.min(...lngs)], [Math.max(...lats), Math.max(...lngs)]], { padding: [30,30] });
} else {
    map.setView([-7.7167, 109.0167], 10);
}
updatePolygon();

map.on('click', function(e) {
    points.push([parseFloat(e.latlng.lng.toFixed(6)), parseFloat(e.latlng.lat.toFixed(6))]);
    updatePolygon();
});
risikoSel.addEventListener('change', updatePolygon);
document.getElementById('btn-undo').addEventListener('click', () => { points.pop(); updatePolygon(); });
document.getElementById('btn-reset').addEventListener('click', () => { points = []; updatePolygon(); });
</script>
@endsection
