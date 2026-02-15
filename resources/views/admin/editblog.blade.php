@extends('layout.dbadmin')
@section('content')

    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Edit blog</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="{{ route('admin.blogadmin') }}">blogs</a></li>
                <li class="breadcrumb-item active">Edit blog</li>
            </ol>
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-edit me-1"></i>
                    Edit blog
                </div>
                <div class="card-body">
                    @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                    @endif
                    <form method="POST" action="{{ route('admin.updateblog', $blog->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title" name="title" value="{{ $blog->title }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="slug" class="form-label">Slug</label>
                            <input type="text" class="form-control" id="slug" name="slug" required value="{{ $blog->slug }}">
                        </div>
                        <div class="mb-3">
                            <label for="body" class="form-label">body</label>
                            <textarea class="form-control" id="body" name="body" required>{{ $blog->body }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">Image</label>
                            <input type="file" class="form-control" id="image" name="image" onchange="previewImage()">
                        </div>
                        <div class="mb-3">
                            <label>Preview Image:</label>
                            <img id="imagePreview" src="{{ asset('storage/' . $blog->image) }}" alt="Preview" style="max-width: 200px; margin-top: 10px;">
                        </div>

                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('admin.blogadmin') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </main>

<script>
    function previewImage() {
        const file = document.getElementById('image').files[0]; // Ambil file dari input
        const preview = document.getElementById('imagePreview'); // Elemen <img> untuk preview

        if (file) {
            const reader = new FileReader(); // Membuat FileReader untuk membaca file

            // Ketika file selesai dibaca
            reader.onload = function(event) {
                preview.src = event.target.result; // Mengatur src <img> menjadi file yang dibaca
            }

            reader.readAsDataURL(file); // Membaca file sebagai Data URL (base64)
        }
    }

    // Tampilkan preview gambar lama secara default
    window.onload = function() {
        const preview = document.getElementById('imagePreview');
        preview.style.display = 'block';
    }
</script>
@endsection
