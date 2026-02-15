@extends('layout.db')

@section('content')    
    <!-- Page Header Start -->
    <div class="page-header mb-4 py-5 text-center bg-light text-dark">
        <div class="container">
            <h2>Your Orders</h2>
            @if (session('success')) 
                            <div id="notification" class="alert alert-success alert-dismissible fade show mb-5" role="alert">
                                {{ session('success') }} 
                            </div> 
                            <script> // Tampilkan notifikasi 
                                document.getElementById('notification').style.display = 'block'; // Sembunyikan notifikasi setelah 5 detik (5000 milidetik) s
                                setTimeout(function() { 
                                    document.getElementById('notification').style.display = 'none'; }, 5000); 
                            </script>
                        @endif
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Order</li>
                </ol>
            </nav>
            
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Orders Start -->
    <div class="booking py-5">
        <div class="container">
            <div class="row justify-content-center">

                <div class="col-lg-6">
                    
                    <div class="card p-4 shadow border-0 bg-white">
                        <h2 class="text-center mb-4">Detail Pesanan</h2>
                        <p><strong>Nama:</strong> {{ $order->name }}</p>

                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Menu</th>
                                        <th>Jumlah</th>
                                        <th>Harga</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->items as $item)
                                        <tr>
                                            <td>{{ $item->menu->name }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach  
                                </tbody>
                            </table>
                        </div>

                        <p class="text-end fw-bold mt-3">Total: Rp{{ number_format($order->total_price, 0, ',', '.') }}</p>

                        <div class="text-center mt-4">
                            
                            @if (!isset($pembayaran) || $pembayaran->status == 0)
                                <form action="{{ route('bayar', $order->id) }}" method="POST">
                                    @csrf
                                    <button class="btn custom-btn w-100">Bayar Sekarang</button>
                                </form>
                                <form action="{{ route('pembayaran.batal', $order->id) }}" method="POST" class="mt-3">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn custom-btn w-100 bg-danger text-white" onclick="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                        Batalkan Pesanan
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('menu') }}" method="GET" >
                                    @csrf
                                    <button class="btn custom-btn w-100">Kembali</button>
                                </form>
                                <form action="{{ route('nota', $order->id) }}" method="GET" class="mt-3">
                                    <button class="btn custom-btn w-100 bg-primary text-white">
                                        Cetak Nota
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Orders End -->
@endsection