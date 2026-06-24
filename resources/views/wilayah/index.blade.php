@extends('layouts.app')
@section('title', 'Data Wilayah Risiko')

@section('content')
<div class="container-fluid py-4 px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1 fw-bold"><i class="bi bi-pentagon-fill text-success"></i> Data Wilayah Risiko <small class="text-muted">(Polygon)</small></h4>
            <small class="text-muted">Total: {{ $wilayah->count() }} wilayah</small>
        </div>
        <a href="{{ route('wilayah.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Tambah Wilayah
        </a>
    </div>
    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr><th>#</th><th>Nama Wilayah</th><th>Tingkat Risiko</th><th>Jenis Bencana</th><th>Titik Koordinat</th><th>Keterangan</th><th class="text-center">Aksi</th></tr>
                </thead>
                <tbody>
                    @php $badge = ['tinggi'=>'danger','sedang'=>'warning text-dark','rendah'=>'warning']; @endphp
                    @forelse($wilayah as $i => $w)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><strong>{{ $w->nama_wilayah }}</strong></td>
                        <td><span class="badge bg-{{ $badge[$w->tingkat_risiko] ?? 'secondary' }} text-uppercase">{{ $w->tingkat_risiko }}</span></td>
                        <td>{{ $w->jenis_bencana }}</td>
                        <td><small>{{ is_array($w->koordinat) ? count($w->koordinat) : '-' }} titik</small></td>
                        <td><small class="text-muted">{{ Str::limit($w->keterangan, 55) }}</small></td>
                        <td class="text-center">
                            <a href="{{ route('wilayah.edit', $w) }}" class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('wilayah.destroy', $w) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Hapus wilayah ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data wilayah risiko.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
