@extends('layouts.admin')

@section('title', 'Master Program')
@section('page-title', 'Master Anggaran - Program')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Data Program</h5>
                <a href="{{ route('admin.master-anggaran.program.create') }}" class="btn btn-light">
                    <i class="fas fa-plus me-2"></i>Tambah Program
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
        <th>KODE PROGRAM</th>
        <th>URAIAN PROGRAM</th>
        {{-- HAPUS BARIS INI --}}
        {{-- <th>STATUS DOWNLOAD</th> --}}
        <th width="150">AKSI</th>
    </tr>
</thead>
<tbody>
    @forelse($programs as $index => $program)
    <tr>
        <td class="text-center">{{ $index + 1 }}</td>
        <td>{{ $program->kode_program }}</td>
        <td>{{ $program->uraian_program }}</td>
        {{-- HAPUS BARIS INI --}}
        {{-- 
        <td>
            <form action="{{ route('admin.master-anggaran.program.toggle-download', $program->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm {{ $program->is_downloaded ? 'btn-success' : 'btn-warning' }}">
                    {{ $program->is_downloaded ? 'SUDAH' : 'BELUM' }}
                </button>
            </form>
        </td>
        --}}
        <td>
            <div class="btn-group btn-group-sm" role="group">
                <a href="{{ route('admin.master-anggaran.program.edit', $program->id) }}" 
                   class="btn btn-primary">
                    <i class="fas fa-edit"></i>
                </a>
                <form action="{{ route('admin.master-anggaran.program.destroy', $program->id) }}" 
                      method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" 
                            onclick="return confirm('Hapus program ini?')">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="4" class="text-center text-muted">Tidak ada data program</td> {{-- Ubah colspan jadi 4 --}}
    </tr>
    @endforelse
</tbody>
            </div>
        </div>
    </div>
</div>
@endsection