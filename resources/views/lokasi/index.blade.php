@extends('layouts.app')
@section('title', 'Data Titik Bencana - WebGIS Cilacap')

@section('content')
<div class="container-fluid py-4 px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1 fw-bold"><i class="bi bi-geo-alt-fill text-danger"></i> Data Titik Bencana <small class="text-muted">(Point)</small></h4>
            <small class="text-muted">Kabupaten Cilacap - Total: {{ $lokasi->count() }} titik</small>
        </div>
        <a href="{{ route('lokasi.create') }}" class="btn btn-danger">
            <i class="bi bi-plus-circle"></i> Tambah Titik Bencana
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Nama Lokasi</th>
                        <th>Jenis Bencana</th>
                        <th>Koordinat</th>
                        <th>Tanggal Kejadian</th>
                        <th>Foto</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lokasi as $i => $l)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><strong>{{ $l->nama_lokasi }}</strong></td>
                        <td><span class="badge bg-danger">{{ $l->jenis_bencana }}</span></td>
                        <td><small class="text-muted">{{ $l->latitude }}, {{ $l->longitude }}</small></td>
                        <td>{{ $l->tanggal_kejadian ? $l->tanggal_kejadian->format('d M Y') : '-' }}</td>
                        <td>
                            @if($l->foto)
                                <img src="{{ asset('storage/'.$l->foto) }}" height="40" class="rounded" style="object-fit:cover;width:60px">
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('lokasi.show', $l) }}" class="btn btn-sm btn-outline-info" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('lokasi.edit', $l) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('lokasi.destroy', $l) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Hapus data ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data titik bencana.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
