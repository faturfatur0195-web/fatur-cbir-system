@extends('layouts.app')

@section('title', 'Cari Gambar Mirip')

@section('content')
<h1 class="h3 mb-3">Cari Gambar Mirip</h1>

<div class="card">
    <div class="card-body">
        <form action="{{ route('images.search') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="query_image" class="form-label">Pilih Gambar Query</label>
                <input type="file" name="query_image" id="query_image" class="form-control" accept="image/jpeg,image/png" required>
                <div class="form-text">
                    Format JPG atau PNG, maksimal 2 MB. Gambar yang dicari tidak disimpan ke database.
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Cari Gambar</button>
            <a href="{{ route('images.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection