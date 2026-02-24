@extends('layouts.admin')

@section('title', 'Download')
@section('page-title', 'Download')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Data Download</h5>
                <a href="{{ route('admin.download.create') }}" class="btn btn-light">
                    <i class="fas fa-plus me-2"></i>Tambah Data
                </a>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th width="50">NO</th>
                            <th>TANGGAL</th>
                            <th>PEMESAN</th>
                            <th>URAIAN DETIL</th>
                            <th>STATUS DOWNLOAD</th>
                            <th width="150">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($downloads as $index => $download)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $download->tanggal->format('d-m-Y') }}</td>
                            <td>{{ $download->pemesan }}</td>
                            <td>{{ $download->uraian_detil }}</td>
                            <td>
                                <form action="{{ route('admin.download.toggle-status', $download->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $download->status_download ? 'btn-success' : 'btn-warning' }}">
                                        {{ $download->status_download ? 'SUDAH' : 'BELUM' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admin.download.edit', $download->id) }}" 
                                       class="btn btn-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.download.destroy', $download->id) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" 
                                                onclick="return confirm('Hapus data ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Tidak ada data download</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection