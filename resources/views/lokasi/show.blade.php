@extends('layouts.app')
@section('title', 'Detail Titik Bencana')

@section('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>#map-detail { height: 300px; border-radius: 8px; }</style>
@endsection

@section('content')
<div class="container py-4" style="max-width:700px">
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="{{ route('lokasi.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
        <h4 class="mb-0 fw-bold"><i class="bi bi-geo-alt-fill text-danger"></i> Detail Titik Bencana</h4>
    </div>
    <div class="card shadow-sm border-0">
        @if($lokasi->foto)
            <img src="{{ asset('storage/'.$lokasi->foto) }}" class="card-img-top" style="max-height:280px;object-fit:cover">
        @endif
        <div class="card-body">
            <h5 class="fw-bold">{{ $lokasi->nama_lokasi }}</h5>
            <span class="badge bg-danger fs-6 mb-3">{{ $lokasi->jenis_bencana }}</span>
            <table class="table table-borderless small">
                <tr><th class="text-muted" width="160">Tanggal Kejadian</th><td>{{ $lokasi->tanggal_kejadian?->format('d M Y') ?? '-' }}</td></tr>
                <tr><th class="text-muted">Koordinat</th><td class="font-monospace">{{ $lokasi->latitude }}, {{ $lokasi->longitude }}</td></tr>
                <tr><th class="text-muted">Keterangan</th><td>{{ $lokasi->keterangan ?? '-' }}</td></tr>
            </table>
            <div id="map-detail" class="mb-3"></div>
            <div class="d-flex gap-2">
                <a href="{{ route('lokasi.edit', $lokasi) }}" class="btn btn-warning">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <form action="{{ route('lokasi.destroy', $lokasi) }}" method="POST" onsubmit="return confirm('Hapus?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const map = L.map('map-detail').setView([{{ $lokasi->latitude }}, {{ $lokasi->longitude }}], 14);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
L.marker([{{ $lokasi->latitude }}, {{ $lokasi->longitude }}])
    .addTo(map)
    .bindPopup('<b>{{ $lokasi->nama_lokasi }}</b>')
    .openPopup();
</script>
@endsection
