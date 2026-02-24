@extends('layouts.admin')

@section('title', 'Master Sub Output')
@section('page-title', 'Master Anggaran - Sub Output')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Data Sub Output</h5>
                <a href="{{ route('admin.master-anggaran.sub-output.create') }}" class="btn btn-light">
                    <i class="fas fa-plus me-2"></i>Tambah Sub Output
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
                            <th>KODE SUB OUTPUT</th>
                            <th>URAIAN SUB OUTPUT</th>
                            <th width="150">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subOutputs as $index => $subOutput)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $subOutput->kode_sub_output }}</td>
                            <td>{{ $subOutput->uraian_sub_output }}</td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admin.master-anggaran.sub-output.edit', $subOutput->id) }}" 
                                       class="btn btn-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.master-anggaran.sub-output.destroy', $subOutput->id) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" 
                                                onclick="return confirm('Hapus sub output ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">Tidak ada data sub output</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection