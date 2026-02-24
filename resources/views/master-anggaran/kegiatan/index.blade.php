@extends('layouts.admin')

@section('title', 'Master Kegiatan')
@section('page-title', 'Master Anggaran - Kegiatan')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Data Kegiatan</h5>
                <a href="{{ route('admin.master-anggaran.kegiatan.create') }}" class="btn btn-light">
                    <i class="fas fa-plus me-2"></i>Tambah Kegiatan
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
                            <th>KODE KEGIATAN</th>
                            <th>URAIAN KEGIATAN</th>
                            {{-- HAPUS KOLOM PROGRAM --}}
                            <th width="150">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kegiatans as $index => $kegiatan)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $kegiatan->kode_kegiatan }}</td>
                            <td>{{ $kegiatan->uraian_kegiatan }}</td>
                            {{-- HAPUS KOLOM PROGRAM --}}
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admin.master-anggaran.kegiatan.edit', $kegiatan->id) }}" 
                                       class="btn btn-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.master-anggaran.kegiatan.destroy', $kegiatan->id) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" 
                                                onclick="return confirm('Hapus kegiatan ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">Tidak ada data kegiatan</td>
                            {{-- Ubah colspan dari 5 menjadi 4 --}}
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection