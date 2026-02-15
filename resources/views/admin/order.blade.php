@extends('layout.dbadmin')
@section('content')

    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Order Details</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="{{ route('admin.admin') }}">Orders</a></li>
                <li class="breadcrumb-item active">Order Details</li>
            </ol>
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-receipt me-1"></i>
                    Order #{{ $order->id }}
                </div>
                <div class="card-body">
                    <h5>Customer Details</h5>
                    <p><strong>Name:</strong> {{ $order->name }}</p>
                    <p><strong>Email:</strong> {{ $order->email }}</p>
                    <p><strong>Address:</strong> {{ $order->address }}</p>
                    <p><strong>Total Price:</strong> {{ $order->total_price }}</p>

                    <h5>Order Items</h5>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Menu ID</th>
                                <th>Name</th>
                                <th>Quantity</th>
                                <th>Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orderItems as $item)
                                <tr>
                                    <td>{{ $item->menu_id }}</td>
                                    <td>{{ $item->menu->name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ $item->price }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <a href="{{ route('admin.admin') }}" class="btn btn-secondary mt-3">Back</a>
                </div>
            </div>
        </div>
    </main>    
@endsection
