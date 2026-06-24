@extends('layouts.app')
@section('title', 'Data Jalur Evakuasi')

@section('content')
<div class="container-fluid py-4 px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1 fw-bold"><i class="bi bi-signpost-2-fill text-primary"></i> Data Jalur Evakuasi <small class="text-muted">(Line)</small></h4>
            <small class="text-muted">Total: {{ $jalur->count() }} jalur</small>
        </div>
        <a href="{{ route('jalur.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Jalur
        </a>
    </div>
    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr><th>#</th><th>Nama Jalur</th><th>Jenis Jalur</th><th>Jumlah Titik</th><th>Keterangan</th><th class="text-center">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($jalur as $i => $j)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><strong>{{ $j->nama_jalur }}</strong></td>
                        <td><span class="badge bg-primary">{{ $j->jenis_jalur }}</span></td>
                        <td><small>{{ is_array($j->koordinat) ? count($j->koordinat) : '-' }} titik</small></td>
                        <td><small class="text-muted">{{ Str::limit($j->keterangan, 60) }}</small></td>
                        <td class="text-center">
                            <a href="{{ route('jalur.edit', $j) }}" class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('jalur.destroy', $j) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Hapus data ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada jalur evakuasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
