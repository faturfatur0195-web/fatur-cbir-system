<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Gambar - CBIR CRUD</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 640px; margin: 30px auto; padding: 0 16px; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-weight: bold; margin-bottom: 6px; }
        input[type="text"], textarea, input[type="file"] { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn { display: inline-block; padding: 8px 14px; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; font-size: 14px; }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-secondary { background: #6b7280; color: #fff; }
        .error-box { background: #fee2e2; color: #991b1b; padding: 10px 14px; border-radius: 4px; margin-bottom: 16px; }
        img.preview { width: 120px; height: 90px; object-fit: cover; border-radius: 4px; margin-top: 6px; }
    </style>
</head>
<body>
    <h2>Edit Gambar</h2>

    @if($errors->any())
        <div class="error-box">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('images.update', $image) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Nama Gambar</label>
            <input type="text" id="name" name="name" value="{{ old('name', $image->name) }}" required>
        </div>

        <div class="form-group">
            <label for="description">Deskripsi (Opsional)</label>
            <textarea id="description" name="description" rows="3">{{ old('description', $image->description) }}</textarea>
        </div>

        <div class="form-group">
            <label>Gambar Saat Ini</label>
            <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $image->name }}" class="preview">
        </div>

        <div class="form-group">
            <label for="image">Ganti File Gambar (Opsional)</label>
            <input type="file" id="image" name="image" accept="image/*">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('images.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</body>
</html>