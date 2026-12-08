<div class="mt-3">
    <h4>Informasi Fitur CBIR</h4>
    @if (is_array($image->features) && count($image->features) > 0)
        <p><strong>Jumlah Fitur:</strong> {{ count($image->features) }} dimensi</p>
        <p><strong>Cuplikan (10 nilai pertama):</strong></p>
        <pre>{{ json_encode(array_slice($image->features, 0, 10), JSON_PRETTY_PRINT) }}</pre>
    @else
        <p class="text-muted">Belum ada fitur tersimpan untuk gambar ini. Klik <strong>Reindex Fitur</strong> di halaman daftar atau edit dan upload ulang gambar.</p>
    @endif
</div>