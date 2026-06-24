@extends('layouts.app')
@section('title', 'Tambah Titik Bencana')

@section('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>
    #map-picker { height: 380px; border-radius: 8px; border: 2px solid #dee2e6; }
    #map-picker.has-point { border-color: #dc3545; }
</style>
@endsection

@section('content')
<div class="container py-4" style="max-width:800px">
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="{{ route('lokasi.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h4 class="mb-0 fw-bold"><i class="bi bi-geo-alt-fill text-danger"></i> Tambah Titik Bencana</h4>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('lokasi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Lokasi <span class="text-danger">*</span></label>
                        <input type="text" name="nama_lokasi" class="form-control @error('nama_lokasi') is-invalid @enderror"
                            value="{{ old('nama_lokasi') }}" placeholder="Contoh: Desa Kesugihan" required>
                        @error('nama_lokasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Jenis Bencana <span class="text-danger">*</span></label>
                        <select name="jenis_bencana" class="form-select @error('jenis_bencana') is-invalid @enderror" required>
                            <option value="">-- Pilih Jenis Bencana --</option>
                            @foreach(['Banjir','Longsor','Tsunami','Erupsi Gunung','Gempa Bumi','Kekeringan','Kebakaran Hutan','Angin Puting Beliung'] as $j)
                                <option value="{{ $j }}" {{ old('jenis_bencana') == $j ? 'selected' : '' }}>{{ $j }}</option>
                            @endforeach
                        </select>
                        @error('jenis_bencana')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Map Picker --}}
                    <div class="col-12">
                        <label class="form-label fw-semibold">📍 Pilih Lokasi pada Peta <span class="text-danger">*</span></label>
                        <p class="text-muted small mb-2"><i class="bi bi-info-circle"></i> Klik pada peta untuk menentukan koordinat titik bencana.</p>
                        <div id="map-picker"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Latitude <span class="text-danger">*</span></label>
                        <input type="number" step="any" name="latitude" id="lat" class="form-control @error('latitude') is-invalid @enderror"
                            value="{{ old('latitude') }}" placeholder="-7.7167" required>
                        @error('latitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Longitude <span class="text-danger">*</span></label>
                        <input type="number" step="any" name="longitude" id="lng" class="form-control @error('longitude') is-invalid @enderror"
                            value="{{ old('longitude') }}" placeholder="109.0167" required>
                        @error('longitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Kejadian</label>
                        <input type="date" name="tanggal_kejadian" class="form-control" value="{{ old('tanggal_kejadian') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Upload Foto</label>
                        <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror" accept="image/*">
                        @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3"
                            placeholder="Deskripsi kejadian, dampak, atau informasi tambahan...">{{ old('keterangan') }}</textarea>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="bi bi-save"></i> Simpan Data
                    </button>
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
const map = L.map('map-picker').setView([-7.7167, 109.0167], 10);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

let marker = null;
const latInput = document.getElementById('lat');
const lngInput = document.getElementById('lng');

// Jika sudah ada nilai (dari old())
const initLat = parseFloat(latInput.value);
const initLng = parseFloat(lngInput.value);
if (initLat && initLng) {
    marker = L.marker([initLat, initLng]).addTo(map);
    map.setView([initLat, initLng], 13);
}

map.on('click', function(e) {
    const { lat, lng } = e.latlng;
    latInput.value = lat.toFixed(7);
    lngInput.value = lng.toFixed(7);
    if (marker) map.removeLayer(marker);
    marker = L.marker([lat, lng]).addTo(map).bindPopup('Titik Bencana').openPopup();
    document.getElementById('map-picker').classList.add('has-point');
});
</script>
@endsection
