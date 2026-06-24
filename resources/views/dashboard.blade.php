@extends('layouts.app')
@section('title', 'Dashboard - WebGIS Kebencanaan Cilacap')

@section('content')
<div class="container-fluid py-4 px-4">
    <h4 class="fw-bold mb-1">📊 Dashboard Statistik</h4>
    <small class="text-muted mb-4 d-block">WebGIS Pemetaan Risiko Bencana Alam — Kabupaten Cilacap</small>

    {{-- Stats Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-danger text-white">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="bi bi-geo-alt-fill fs-2 opacity-75"></i>
                    <div>
                        <div class="fs-2 fw-bold">{{ $stats['total_lokasi'] }}</div>
                        <div class="small">Titik Bencana (Point)</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="bi bi-signpost-2-fill fs-2 opacity-75"></i>
                    <div>
                        <div class="fs-2 fw-bold">{{ $stats['total_jalur'] }}</div>
                        <div class="small">Jalur Evakuasi (Line)</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-success text-white">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="bi bi-pentagon-fill fs-2 opacity-75"></i>
                    <div>
                        <div class="fs-2 fw-bold">{{ $stats['total_wilayah'] }}</div>
                        <div class="small">Wilayah Risiko (Polygon)</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background:linear-gradient(135deg,#b71c1c,#7f0000);">
                <div class="card-body text-white d-flex align-items-center gap-3">
                    <i class="bi bi-shield-exclamation fs-2 opacity-75"></i>
                    <div>
                        <div class="fs-2 fw-bold">{{ $stats['risiko_tinggi'] }}</div>
                        <div class="small">Zona Risiko Tinggi</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        {{-- Distribusi Risiko --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold border-0 pt-3">
                    🏷️ Distribusi Tingkat Risiko Wilayah
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-semibold text-danger">Risiko Tinggi</span>
                            <span class="badge bg-danger">{{ $stats['risiko_tinggi'] }}</span>
                        </div>
                        @if($stats['total_wilayah'] > 0)
                        <div class="progress" style="height:10px">
                            <div class="progress-bar bg-danger" style="width:{{ ($stats['risiko_tinggi']/$stats['total_wilayah'])*100 }}%"></div>
                        </div>
                        @endif
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-semibold text-warning">Risiko Sedang</span>
                            <span class="badge" style="background:#fd7e14">{{ $stats['risiko_sedang'] }}</span>
                        </div>
                        @if($stats['total_wilayah'] > 0)
                        <div class="progress" style="height:10px">
                            <div class="progress-bar" style="width:{{ ($stats['risiko_sedang']/$stats['total_wilayah'])*100 }}%;background:#fd7e14"></div>
                        </div>
                        @endif
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-semibold" style="color:#856404">Risiko Rendah</span>
                            <span class="badge bg-warning text-dark">{{ $stats['risiko_rendah'] }}</span>
                        </div>
                        @if($stats['total_wilayah'] > 0)
                        <div class="progress" style="height:10px">
                            <div class="progress-bar bg-warning" style="width:{{ ($stats['risiko_rendah']/$stats['total_wilayah'])*100 }}%"></div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Bencana per Jenis --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold border-0 pt-3">⚠️ Titik Bencana per Jenis</div>
                <div class="card-body">
                    @forelse($stats['bencana_per_jenis'] as $b)
                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                        <span>{{ $b->jenis_bencana }}</span>
                        <span class="badge bg-danger rounded-pill">{{ $b->total }}</span>
                    </div>
                    @empty
                    <p class="text-muted small">Belum ada data.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Lokasi Terbaru --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold border-0 pt-3">🕐 Titik Bencana Terbaru</div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($stats['lokasi_terbaru'] as $l)
                        <li class="list-group-item">
                            <div class="fw-semibold small">{{ $l->nama_lokasi }}</div>
                            <div class="d-flex justify-content-between">
                                <span class="badge bg-danger" style="font-size:10px">{{ $l->jenis_bencana }}</span>
                                <small class="text-muted">{{ $l->created_at->format('d M Y') }}</small>
                            </div>
                        </li>
                        @empty
                        <li class="list-group-item text-muted small">Belum ada data.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="{{ route('peta') }}" class="btn btn-danger btn-lg shadow">
            <i class="bi bi-map-fill"></i> Lihat Peta Interaktif
        </a>
    </div>
</div>
@endsection
