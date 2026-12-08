@extends('layouts.app')

@section('title', 'Daftar Gambar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 pb-5">
    <div class="w-100">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 mb-0 fw-bold">Daftar Gambar</h2>
            <div class="d-flex gap-2">
                <form action="{{ route('images.reindex') }}" method="POST" onsubmit="return confirm('Proses ekstraksi fitur untuk semua gambar yang belum memiliki fitur?')">
                    @csrf
                    <button type="submit" class="btn btn-secondary">Reindex Fitur</button>
                </form>
                <a href="{{ route('images.create') }}" class="btn btn-primary">+ Tambah Gambar</a>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th class="text-center" style="width: 60px;">No</th>
                            <th style="width: 110px;">Gambar</th>
                            <th style="width: 180px;">Nama</th>
                            <th>Deskripsi</th>
                            <th class="text-center" style="width: 130px;">Status Fitur</th>
                            <th class="text-center" style="width: 170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($images as $index => $image)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="text-center">
                                    <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $image->name }}" class="img-thumbnail" style="width: 80px; height: 55px; object-fit: cover;">
                                </td>
                                <td class="fw-medium">{{ $image->name }}</td>
                                <td>{{ $image->description }}</td>
                                <td class="text-center">
                                    @if (is_array($image->features) && count($image->features) > 0)
                                        <span class="badge bg-success">{{ count($image->features) }} fitur</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Belum ada</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1 flex-wrap">
                                        <a href="{{ route('images.show', $image) }}" class="btn btn-info btn-sm text-white">Detail</a>
                                        <a href="{{ route('images.edit', $image) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('images.destroy', $image) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus gambar ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada gambar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection