<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Order</title>
    <style>
        table {
            width: 50%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <h1>Menu Order</h1>
    <div>
        @foreach ($makanan as $item)
        <button onclick="addItem('{{ $item->id }}', '{{ $item->name }}', {{ $item->price }})">Add {{ $item->name }}</button>    
        @endforeach                
    </div>
    <br>
    <form id="orderForm" method="POST" action="/test/confirm">
        @csrf
        <table id="orderTable">
            <thead>
                <tr>
                    <th>Menu Item</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Action</th>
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
        <button type="submit">Buy</button>
    </form>

    <script>
        function addItem(menu_id, item, price) {
            $.post('/test/add', { menu_id: menu_id, item: item, price: price, _token: '{{ csrf_token() }}' }, function(data) { 
                updateTable(data); 
            });
        }

        function removeItem(menu_id) {
            $.post('/test/remove', { menu_id: menu_id, _token: '{{ csrf_token() }}' }, function(data) {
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
</body>
</html>
