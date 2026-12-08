@extends('layouts.app')

@section('title', 'Hasil Pencarian Gambar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Hasil Pencarian Gambar</h1>
    <a href="{{ route('images.search.form') }}" class="btn btn-secondary">Cari Gambar Lain</a>
</div>

{{-- Menampilkan gambar query yang dicari --}}
<div class="card mb-4">
    <div class="card-body d-flex align-items-center gap-4">
        <img src="{{ $queryPreview }}" alt="Gambar Query" class="img-thumbnail" style="width: 140px; height: 140px; object-fit: cover;">
        <div>
            <h2 class="h5 mb-1">Gambar Query</h2>
            <p class="text-muted mb-0">
                Menampilkan maksimal 10 gambar dengan tingkat kemiripan tertinggi berdasarkan <em>cosine similarity</em>.
            </p>
        </div>
    </div>
</div>

@if (empty($results))
    <div class="alert alert-warning">
        Belum ada gambar di database yang memiliki vektor fitur. Silakan unggah gambar baru atau jalankan proses reindex terlebih dahulu.
    </div>
@else
    <div class="row g-3">
        @foreach ($results as $index => $item)
            @php
                $img = $item['image'];
                $score = $item['score'];
                $label = $item['label'];

                $badgeClass = match ($label) {
                    'Hampir identik' => 'bg-success',
                    'Sangat mirip' => 'bg-primary',
                    'Cukup mirip' => 'bg-info text-dark',
                    default => 'bg-secondary',
                };
            @endphp
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <img src="{{ asset('storage/' . $img->image_path) }}" class="card-img-top" alt="{{ $img->name }}" style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <h3 class="h6 card-title mb-0">#{{ $index + 1 }} — {{ $img->name }}</h3>
                            <span class="badge {{ $badgeClass }}">{{ $label }}</span>
                        </div>
                        <p class="small text-muted mb-3">
                            Skor Kemiripan: <strong>{{ number_format($score, 4) }}</strong>
                        </p>
                        <div class="mt-auto">
                            <a href="{{ route('images.show', $img) }}" class="btn btn-sm btn-outline-primary">Lihat</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection