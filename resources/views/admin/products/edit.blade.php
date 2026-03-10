<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
</head>
<body>

<h1>Edit Product</h1>

<a href="/admin/products">Back</a>

<form method="POST" action="/admin/products/{{ $product->id }}">

    @csrf
    @method('PUT')

    <p>
        Name
        <input type="text" name="name" value="{{ $product->name }}" required>
    </p>

    <p>
        Description
        <textarea name="description">{{ $product->description }}</textarea>
    </p>

    <p>
        Price
        <input type="number" step="0.01" name="price" value="{{ $product->price }}" required>
    </p>

    <p>
        SKU
        <input type="text" name="sku" value="{{ $product->sku }}" required>
    </p>

    <p>
        Image URL
        <input type="text" name="image" value="{{ $product->image }}">
        
    </p>

    <p>
        Availability
        <select name="availability">

            <option value="1" {{ $product->availability ? 'selected' : '' }}>
                Available
            </option>

            <option value="0" {{ !$product->availability ? 'selected' : '' }}>
                Out of Stock
            </option>

        </select>
    </p>

    <button type="submit">Update Product</button>

</form>

</body>
</html>