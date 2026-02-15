@extends('layout.dbadmin')

@section('content')

    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Blog Management</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
                <li class="breadcrumb-item active">Blog</li>
            </ol>
            
            @if (session('success'))  
                <div id="notification" class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    {{ session('success') }}  
                </div>  
                <script>
                    setTimeout(() => document.getElementById('notification').style.display = 'none', 5000);
                </script>
            @endif

            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-table me-1"></i> <strong>Blog List</strong>
                </div>
                <div class="card-body">
                    <a href="{{ route('admin.createblog') }}" class="btn btn-success mb-3">
                        <i class="fas fa-plus"></i> Add Blog
                    </a>
                    <div class="table-responsive">
                        <table id="datatablesSimple" class="table table-striped table-bordered">
                            <thead class="bg-secondary text-white">
                                <tr>
                                    <th>Title</th>
                                    <th>Slug</th>
                                    <th>Body</th>
                                    <th>Image</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($blogs as $blog)
                                    <tr>
                                        <td>{{ $blog->title }}</td>
                                        <td>{{ $blog->slug }}</td>
                                        <td>{{ Str::limit($blog->body, 100) }}</td> <!-- Menampilkan hanya 100 karakter -->
                                        <td>
                                            <img src="{{ asset('storage/'.$blog->image) }}" alt="{{ $blog->title }}" class="img-thumbnail" style="width: 100px;">
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.editblog', $blog->id) }}" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <form action="{{ route('admin.deleteblog', $blog->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus blog ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div> <!-- table-responsive -->
                </div>
            </div>
        </div>
    </main>
    
@endsection