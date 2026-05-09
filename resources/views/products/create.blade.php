<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="POST" action="/products">
        @csrf

        <input name="product_id" placeholder="Product ID">
        <input name="name" placeholder="Name">
        <textarea name="description"></textarea>
        <input name="price" placeholder="Price">
        <input name="stock" placeholder="Stock">
        <input name="image" placeholder="Image">

        <button type="submit">Save</button>
    </form>
</body>

</html>
