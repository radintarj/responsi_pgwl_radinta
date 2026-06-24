@extends('layouts.app')
@section('title', 'Edit Titik Bencana')

@section('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>#map-picker { height: 380px; border-radius: 8px; border: 2px solid #dc3545; }</style>
@endsection

@section('content')
<div class="container py-4" style="max-width:800px">
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="{{ route('lokasi.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
        <h4 class="mb-0 fw-bold"><i class="bi bi-pencil-fill text-warning"></i> Edit Titik Bencana</h4>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('lokasi.update', $lokasi) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Lokasi *</label>
                        <input type="text" name="nama_lokasi" class="form-control" value="{{ old('nama_lokasi', $lokasi->nama_lokasi) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Jenis Bencana *</label>
                        <select name="jenis_bencana" class="form-select" required>
                            @foreach(['Banjir','Longsor','Tsunami','Erupsi Gunung','Gempa Bumi','Kekeringan','Kebakaran Hutan','Angin Puting Beliung'] as $j)
                                <option value="{{ $j }}" {{ old('jenis_bencana', $lokasi->jenis_bencana) == $j ? 'selected' : '' }}>{{ $j }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">📍 Perbarui Lokasi pada Peta</label>
                        <div id="map-picker"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Latitude *</label>
                        <input type="number" step="any" name="latitude" id="lat" class="form-control" value="{{ old('latitude', $lokasi->latitude) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Longitude *</label>
                        <input type="number" step="any" name="longitude" id="lng" class="form-control" value="{{ old('longitude', $lokasi->longitude) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Kejadian</label>
                        <input type="date" name="tanggal_kejadian" class="form-control"
                            value="{{ old('tanggal_kejadian', $lokasi->tanggal_kejadian?->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Upload Foto Baru</label>
                        @if($lokasi->foto)
                            <div class="mb-2">
                                <img src="{{ asset('storage/'.$lokasi->foto) }}" height="60" class="rounded">
                                <small class="text-muted d-block">Foto saat ini</small>
                            </div>
                        @endif
                        <input type="file" name="foto" class="form-control" accept="image/*">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $lokasi->keterangan) }}</textarea>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-warning px-4"><i class="bi bi-save"></i> Update Data</button>
                    <a href="{{ route('lokasi.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const lat0 = {{ $lokasi->latitude }}, lng0 = {{ $lokasi->longitude }};
const map = L.map('map-picker').setView([lat0, lng0], 13);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
let marker = L.marker([lat0, lng0]).addTo(map).bindPopup('Titik saat ini').openPopup();
const latInput = document.getElementById('lat');
const lngInput = document.getElementById('lng');
map.on('click', function(e) {
    latInput.value = e.latlng.lat.toFixed(7);
    lngInput.value = e.latlng.lng.toFixed(7);
    map.removeLayer(marker);
    marker = L.marker([e.latlng.lat, e.latlng.lng]).addTo(map);
});
</script>
@endsection
