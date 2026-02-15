@extends('layout.dbadmin')

@section('content')

    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">users</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">users</li>
            </ol>
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-table me-1"></i> <strong>User List</strong>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatablesSimple" class="table table-bordered table-striped">
                            <thead class="bg-secondary text-white">
                                <tr>
                                    <th>Name</th>
                                    <th>Password</th>                                    
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                    <tr>
                                        <td>{{ $user->username }}</td>
                                        <td>{{ $user->password }}</td>
                                                                             
                                        <td class="text-center">
                                        
                                            <form action="{{ route('admin.deleteuser', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus order ini?');">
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