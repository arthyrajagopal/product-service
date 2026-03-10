<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
</head>
<body>

<h1>Product List</h1>

<a href="/admin/products/create">Create Product</a>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>SKU</th>
            <th>Availability</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($products as $product)
        <tr>

            <td>{{ $product->id }}</td>

            <td>{{ $product->name }}</td>

            <td>${{ $product->price }}</td>

            <td>{{ $product->sku }}</td>
            

            <td>
                {{ $product->availability ? 'Available' : 'Out of Stock' }}
            </td>

            <td>

                <a href="/admin/products/{{ $product->id }}/edit">Edit</a>

                <form action="/admin/products/{{ $product->id }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')

                    <button type="submit">Delete</button>
                </form>

            </td>

        </tr>
        @endforeach
    </tbody>

</table>

</body>
</html>