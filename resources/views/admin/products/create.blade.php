<!DOCTYPE html>
<html>
<head>
    <title>Create Product</title>
</head>
<body>

<h1>Create Product</h1>

<a href="/admin/products">Back</a>

<form method="POST" action="/admin/products">

    @csrf

    <p>
        Name
        <input type="text" name="name" required>
    </p>

    <p>
        Description
        <textarea name="description"></textarea>
    </p>

    <p>
        Price
        <input type="number" step="0.01" name="price" required>
    </p>

    <p>
        SKU
        <input type="text" name="sku" required>
    </p>

    <p>
        Image URL
        <input type="text" name="image">
    </p>

    <p>
        Availability
        <select name="availability">
            <option value="1">Available</option>
            <option value="0">Out of Stock</option>
        </select>
    </p>

    <button type="submit">Create Product</button>

</form>

</body>
</html>