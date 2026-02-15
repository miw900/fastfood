@extends('layout.dbadmin')

@section('content')
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Menu Management</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
                <li class="breadcrumb-item active">Menus</li>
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
                    <i class="fas fa-table me-1"></i> <strong>Menu List</strong>
                </div>
                <div class="card-body">
                    <a href="{{ route('admin.createmenu') }}" class="btn btn-success mb-3">
                        <i class="fas fa-plus"></i> Add Menu
                    </a>
                    <div class="table-responsive">
                        <table id="datatablesSimple" class="table table-striped table-bordered">
                            <thead class="bg-secondary text-white">
                                <tr>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Price</th>
                                    <th>Category</th>
                                    <th>Image</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($menus as $menu)
                                    <tr>
                                        <td>{{ $menu->name }}</td>
                                        <td>{{ Str::limit($menu->description, 80) }}</td> <!-- Hanya tampilkan 80 karakter -->
                                        <td>Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                                        <td>{{ $menu->category }}</td>
                                        <td>
                                            <img src="{{ asset('storage/'.$menu->image) }}" alt="{{ $menu->name }}" class="img-thumbnail" style="width: 100px;">
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.editmenu', $menu->id) }}" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <form action="{{ route('admin.deletemenu', $menu->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus menu ini?');">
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