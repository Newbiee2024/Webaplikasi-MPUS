@extends('layouts.admin')

@section('title', 'Master Sub Komponen')
@section('page-title', 'Master Anggaran - Sub Komponen')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Data Sub Komponen</h5>
                <a href="{{ route('admin.master-anggaran.sub-komponen.create') }}" class="btn btn-light">
                    <i class="fas fa-plus me-2"></i>Tambah Sub Komponen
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
                            <th>KODE SUB KOMPONEN</th>
                            <th>URAIAN SUB KOMPONEN</th>
                            <th width="150">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subKomponens as $index => $subKomponen)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $subKomponen->kode_sub_komponen }}</td>
                            <td>{{ $subKomponen->uraian_sub_komponen }}</td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admin.master-anggaran.sub-komponen.edit', $subKomponen->id) }}" 
                                       class="btn btn-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.master-anggaran.sub-komponen.destroy', $subKomponen->id) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" 
                                                onclick="return confirm('Hapus sub komponen ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">Tidak ada data sub komponen</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection