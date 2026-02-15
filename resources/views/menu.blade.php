@extends('layout.db')
@section('content')

    <!-- Page Header Start -->
        <div class="page-header mb-0">
            <div class="container">
                <div class="row">
                    <div class="col-12">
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

                        @if(session('error'))                                                                                    
                            <div id="notification" class="alert alert-danger alert-dismissible fade show mb-5" role="alert">
                                {{ session('error') }} 
                            </div> 
                            <script> // Tampilkan notifikasi 
                                document.getElementById('notification').style.display = 'block'; // Sembunyikan notifikasi setelah 5 detik (5000 milidetik) s
                                setTimeout(function() { 
                                    document.getElementById('notification').style.display = 'none'; }, 5000); 
                            </script>
                        @endif
                        <h2>Food Menu</h2>
                    </div>
                    <div class="col-12">
                        <a href="">Home</a>
                        <a href="">Menu</a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Page Header End -->        
        
        <!-- Food Start -->
        <div class="food mt-0">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <div class="food-item">
                            <i class="flaticon-burger"></i>
                            <h2>Burgers</h2>
                            <p>
                                Patty isi daging juicy di antara roti lembut, disajikan dengan selada segar, tomat ranum, dan saus spesial kami.
                            </p>
                            <a href="#burgers">View Menu</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="food-item">
                            <i class="flaticon-snack"></i>
                            <h2>Snacks</h2>
                            <p>
                               Kami memiliki beberapa menu Makanan Ringan yang berguna untuk mengganjal lapar.
                            </p>
                            <a href="#snacks">View Menu</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="food-item">
                            <i class="flaticon-cocktail"></i>
                            <h2>Beverages</h2>
                            <p>
                                Minuman segar di cuaca panas, dan minuman hangat di cuaca dingin. pilih sendiri!
                            </p>
                            <a href="#beverages">View Menu</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Food End -->
        

        <!-- Menu Start -->
        <div class="menu">
            <div class="container">
                <div class="section-header text-center">
                    <p>Food Menu</p>
                    <h2>Delicious Food Menu</h2>
                </div>
                <div class="menu-tab">
                    <ul class="nav nav-pills justify-content-center">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="pill" href="#burgers">Burgers</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="pill" href="#snacks">Snacks</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="pill" href="#beverages">Beverages</a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div id="burgers" class="container tab-pane active">
                            <div class="row">
                                <div class="col-lg-7 col-md-12">
                                    @foreach ($makanan as $item)
                                    <div class="menu-item">
                                        <div class="menu-img">
                                            <img src="{{ asset('storage/'.$item->image) }}" alt="Image">
                                        </div>
                                        <div class="menu-text">                                            
                                            <button type="button" class="btn btn-outline-warning btn-sm" onclick="checkLogin('{{ $item->id }}', '{{ $item->name }}', {{ $item->price }})">Add</button>
                                            <h3><span>{{ $item->name }}</span> <strong> Rp.{{ $item->price }}</strong></h3>
                                            <p>{{ $item->description }}</p>
                                        </div>
                                    </div>    
                                    @endforeach                                                                        
                                </div>
                                <div class="col-lg-5 d-none d-lg-block">
                                    <img src="img/menu-burger-img.jpg" alt="Image">
                                </div>
                            </div>
                             <div class="row">
                                <div class="col-12">
                                    <ul class="pagination justify-content-center">
                                        <li class="page-item {{ $makanan->previousPageUrl() ? '' : 'disabled' }}">
                                            <a class="page-link" href="{{ $makanan->previousPageUrl() }}">Previous</a>
                                        </li>
                                        @foreach(range(1, $makanan->lastPage()) as $i)
                                            <li class="page-item {{ $i == $makanan->currentPage() ? 'active' : '' }}">
                                                <a class="page-link" href="{{ $makanan->url($i) }}">{{ $i }}</a>
                                            </li>
                                        @endforeach
                                        <li class="page-item {{ $makanan->nextPageUrl() ? '' : 'disabled' }}">
                                            <a class="page-link" href="{{ $makanan->nextPageUrl() }}">Next</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div id="snacks" class="container tab-pane fade">
                            <div class="row">
                                <div class="col-lg-7 col-md-12">
                                    @foreach ($snack as $item)
                                    <div class="menu-item">
                                        <div class="menu-img">
                                            <img src="{{ asset('storage/'.$item->image) }}" alt="Image">
                                        </div>
                                        <div class="menu-text">
                                            <button type="button" class="btn btn-outline-warning btn-sm" onclick="addItem('{{ $item->id }}', '{{ $item->name }}', {{ $item->price }})">Add</button>    
                                            <h3><span>{{ $item->name }}</span> <strong>Rp.{{ $item->price }}</strong></h3>
                                            <p>{{ $item->description }}</p>
                                        </div>
                                    </div>    
                                    @endforeach                                                                    
                                </div>
                                <div class="col-lg-5 d-none d-lg-block">
                                    <img src="img/menu-snack-img.jpg" alt="Image">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <ul class="pagination justify-content-center">
                                        <li class="page-item {{ $snack->previousPageUrl() ? '' : 'disabled' }}">
                                            <a class="page-link" href="{{ $snack->previousPageUrl() }}">Previous</a>
                                        </li>
                                        @foreach(range(1, $snack->lastPage()) as $i)
                                            <li class="page-item {{ $i == $snack->currentPage() ? 'active' : '' }}">
                                                <a class="page-link" href="{{ $snack->url($i) }}">{{ $i }}</a>
                                            </li>
                                        @endforeach
                                        <li class="page-item {{ $snack->nextPageUrl() ? '' : 'disabled' }}">
                                            <a class="page-link" href="{{ $snack->nextPageUrl() }}">Next</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div id="beverages" class="container tab-pane fade">
                            <div class="row">
                                <div class="col-lg-7 col-md-12">
                                    @foreach ($minuman as $item)
                                    <div class="menu-item">
                                        <div class="menu-img">
                                            <img src="{{ asset('storage/'.$item->image) }}" alt="Image">
                                        </div>
                                        <div class="menu-text">
                                            <button type="button" class="btn btn-outline-warning btn-sm" onclick="addItem('{{ $item->id }}', '{{ $item->name }}', {{ $item->price }})">Add</button>    
                                            <h3><span>{{ $item->name }}</span> <strong>Rp.{{ $item->price }}</strong></h3>
                                            <p>{{ $item->description }}</p>
                                        </div>
                                    </div>    
                                    @endforeach                                    
                                </div>
                                <div class="col-lg-5 d-none d-lg-block">
                                    <img src="img/menu-beverage-img.jpg" alt="Image">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <ul class="pagination justify-content-center">
                                        <li class="page-item {{ $minuman->previousPageUrl() ? '' : 'disabled' }}">
                                            <a class="page-link" href="{{ $minuman->previousPageUrl() }}">Previous</a>
                                        </li>
                                        @foreach(range(1, $minuman->lastPage()) as $i)
                                            <li class="page-item {{ $i == $minuman->currentPage() ? 'active' : '' }}">
                                                <a class="page-link" href="{{ $minuman->url($i) }}">{{ $i }}</a>
                                            </li>
                                        @endforeach
                                        <li class="page-item {{ $minuman->nextPageUrl() ? '' : 'disabled' }}">
                                            <a class="page-link" href="{{ $minuman->nextPageUrl() }}">Next</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>


            
    <!-- Hanya tampil jika user sudah login sebagai guest -->
@auth
    @if (Auth::user()->role === 'customer')            
            <section class="intro">
                <div class="bg-image">
                    <div class="mask d-flex align-items-center">
                    <div class="container mt-3">
                        <div class="row justify-content-center">
                        <div class="col-12">
                            <div class="card">
                            <div class="card-body p-0">
                                <div class="table-responsive table-scroll" data-mdb-perfect-scrollbar="true" style="position: relative;">
                                    
                                <form id="orderForm" method="POST" action="/menu/confirm">
                                    @csrf
                                    <table id="orderTable" class="table table-striped mb-0">
                                        <thead style="background-color: #fbaf32;">
                                        <tr>
                                            <th scope="col">Menu Item</th>
                                            <th scope="col">Price</th>
                                            <th scope="col">Quantity</th>
                                            <th scope="col">Action</th>                                        
                                        </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($order as $item => $details)
                                                <tr>
                                                    <td>
                                                        <input type="hidden" name="items[{{ $details['menu_id'] }}][menu_id]" value="{{ $details['menu_id'] }}">
                                                        <input type="hidden" name="items[{{ $details['menu_id'] }}][name]" value="{{ $details['name'] }}">
                                                        {{ $details['name'] }}
                                                    </td>
                                                    <td>
                                                        <input type="hidden" name="items[{{ $details['menu_id'] }}][price]" value="{{ $details['price'] }}">
                                                        {{ $details['price'] }}
                                                    </td>
                                                    <td>
                                                        <input type="hidden" name="items[{{ $details['menu_id'] }}][quantity]" value="{{ $details['quantity'] }}">
                                                        {{ $details['quantity'] }}
                                                    </td>
                                                    <td><button type="button" onclick="removeItem('{{ $details['menu_id'] }}')">Remove</button></td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                    </table>
                                    <br>
                                        <div>
                                            <strong>Total Price: </strong><span id="totalPrice">{{ array_reduce($order, function($carry, $item) { return $carry + ($item['price'] * $item['quantity']); }, 0) }}</span>
                                        </div>
                                        <br>
                                </div>
                            </div>
                            </div>
                        </div>
                        </div>
                    </div>
                    </div>
                </div>
            </section>
            


    
        <!-- Checkout Section Start -->
            <section id="checkout">
                <div class="container mt-5">
                    <header class="section-header text-center">
                        <h3 style="color: #fbaf32">Checkout</h3>
                    </header>
                    <div class="form-group " style="display: flex; justify-content: center;">
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Full Name" id="name" name="name" required/>
                            </div>
                            <div class="form-group">
                                <input type="email" class="form-control" placeholder="Email" id="email" name="email" required/>
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Address" id="address" name="address" required/>
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="City" id="city" name="city" required/>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <input type="text" class="form-control" placeholder="State" id="state" name="state" required/>
                                </div>
                                <div class="form-group col-md-6">
                                    <input type="text" class="form-control" placeholder="phone" id="phone" name="phone" required/>
                                </div>
                            </div>
                            <button type="submit">Buy</button>
                            </form>
                        </div>                                                
                            
                        
                    </div>
                </div>
            </section>
        <!-- Checkout Section End -->
    @endif
@endauth

<!-- Tampil jika user belum login -->
@guest
<div style="display: flex; justify-content: center; align-items: center; ">
    <p>Anda harus login untuk mengakses checkout. <a href="/login">Login di sini</a></p>
  </div>
  
@endguest
        </div>
        <!-- Menu End -->

        
        
        <script>
                $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

                
                function checkLogin(menu_id, item, price) {
                    let isLoggedIn = {{ Auth::check() ? 'true' : 'false' }}; // Laravel: Mengecek apakah pengguna sudah login

                    if (!isLoggedIn) {
                        alert("Anda harus login terlebih dahulu!");
                        window.location.href = "{{ route('login') }}"; // Redirect ke halaman login
                    } else {
                        addItem(menu_id, item, price);
                    }
                }


            // Fungsi untuk menambahkan item ke keranjang
            function addItem(menu_id, item, price) {
                // console.log('Adding item:', { menu_id, item, price });

                $.post('{{ route("menu.add") }}', { menu_id: menu_id, item: item, price: price, _token: $('meta[name="csrf-token"]').attr('content') }, function(data) { 
                    console.log(data);
                    updateTable(data); 
                });
            }

            function removeItem(menu_id) {
                $.post('{{ route("menu.remove") }}', { menu_id: menu_id, _token: $('meta[name="csrf-token"]').attr('content') }, function(data) {
                    console.log(data);
                    updateTable(data);
                });
            }

            function updateTable(order) {
                const tableBody = $('#orderTable tbody');
                tableBody.empty();
                let totalPrice = 0;

                $.each(order, function(item, details) {
                    tableBody.append(`
                        <tr>
                            <td>
                                <input type="hidden" name="items[${details.menu_id}][menu_id]" value="${details.menu_id}">
                                <input type="hidden" name="items[${details.menu_id}][name]" value="${details.name}">
                                ${details.name}
                            </td>
                            <td>
                                <input type="hidden" name="items[${details.menu_id}][price]" value="${details.price}">
                                ${details.price}
                            </td>
                            <td>
                                <input type="hidden" name="items[${details.menu_id}][quantity]" value="${details.quantity}">
                                ${details.quantity}
                            </td>
                            <td><button type="button" onclick="removeItem('${details.menu_id}')">Remove</button></td>
                        </tr>
                    `);
                    totalPrice += details.price * details.quantity;
                });

                $('#totalPrice').text(totalPrice);
            }



        </script>
@endsection
        