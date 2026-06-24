@extends('layouts.app')
@section('title', 'Tambah Wilayah Risiko')

@section('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>#map-picker { height: 420px; border-radius: 8px; border: 2px solid #dee2e6; }</style>
@endsection

@section('content')
<div class="container py-4" style="max-width:860px">
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="{{ route('wilayah.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
        <h4 class="mb-0 fw-bold"><i class="bi bi-pentagon-fill text-success"></i> Tambah Wilayah Risiko</h4>
    </div>
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('wilayah.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Wilayah *</label>
                        <input type="text" name="nama_wilayah" class="form-control" value="{{ old('nama_wilayah') }}"
                            placeholder="Zona Risiko Tsunami Cilacap Selatan" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Tingkat Risiko *</label>
                        <select name="tingkat_risiko" id="tingkat_risiko" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <option value="tinggi" {{ old('tingkat_risiko')=='tinggi'?'selected':'' }}>🔴 Tinggi</option>
                            <option value="sedang" {{ old('tingkat_risiko')=='sedang'?'selected':'' }}>🟠 Sedang</option>
                            <option value="rendah" {{ old('tingkat_risiko')=='rendah'?'selected':'' }}>🟡 Rendah</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Jenis Bencana *</label>
                        <select name="jenis_bencana" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            @foreach(['Banjir','Longsor','Tsunami','Erupsi Gunung','Gempa Bumi','Kekeringan','Kebakaran Hutan'] as $j)
                                <option value="{{ $j }}" {{ old('jenis_bencana')==$j?'selected':'' }}>{{ $j }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">🗺️ Gambar Batas Wilayah (Polygon)</label>
                        <div class="alert alert-info py-2 small mb-2">
                            <i class="bi bi-info-circle"></i>
                            Klik pada peta untuk menambah titik sudut wilayah. Polygon akan menutup otomatis saat minimal 3 titik.
                        </div>
                        <div id="map-picker"></div>
                        <div class="mt-2 d-flex gap-2 align-items-center">
                            <button type="button" id="btn-undo" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-arrow-counterclockwise"></i> Hapus Terakhir
                            </button>
                            <button type="button" id="btn-reset" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-x-circle"></i> Reset
                            </button>
                            <span id="coord-count" class="text-muted small ms-2">0 titik</span>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Koordinat (JSON) *</label>
                        <textarea name="koordinat" id="koordinat" class="form-control font-monospace" rows="3"
                            placeholder='[[109.0,  -7.75],[109.04, -7.75],[109.04, -7.71],[109.0, -7.71],[109.0, -7.75]]' required>{{ old('koordinat') }}</textarea>
                        <small class="text-muted">Format polygon tertutup: [[lng,lat],...,[lng_awal,lat_awal]]</small>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2"
                            placeholder="Dasar penetapan zona risiko, sumber data, dll...">{{ old('keterangan') }}</textarea>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-success px-4"><i class="bi bi-save"></i> Simpan Wilayah</button>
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
const map = L.map('map-picker').setView([-7.7167, 109.0167], 10);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

let points = [], polygon = null, ptMarkers = [];
const koordinatInput = document.getElementById('koordinat');
const countEl = document.getElementById('coord-count');
const risikoSel = document.getElementById('tingkat_risiko');

function getColor() { return risikoColors[risikoSel.value] || '#6c757d'; }

function updatePolygon() {
    if (polygon) map.removeLayer(polygon);
    ptMarkers.forEach(m => map.removeLayer(m));
    ptMarkers = [];

    if (points.length >= 3) {
        const closed = [...points, points[0]];
        polygon = L.polygon(points.map(p => [p[1], p[0]]), {
            color: getColor(), fillColor: getColor(), fillOpacity: 0.3, weight: 2
        }).addTo(map);
        koordinatInput.value = JSON.stringify(closed);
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

map.on('click', function(e) {
    points.push([parseFloat(e.latlng.lng.toFixed(6)), parseFloat(e.latlng.lat.toFixed(6))]);
    updatePolygon();
});

risikoSel.addEventListener('change', updatePolygon);
document.getElementById('btn-undo').addEventListener('click', () => { points.pop(); updatePolygon(); });
document.getElementById('btn-reset').addEventListener('click', () => { points = []; updatePolygon(); });
</script>
@endsection
