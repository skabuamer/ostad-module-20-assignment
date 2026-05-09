<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="POST" action="/products/{{ $product->id }}">
        @csrf
        @method('PUT')

        <input name="product_id" value="{{ $product->product_id }}">
        <input name="name" value="{{ $product->name }}">
        <textarea name="description">{{ $product->description }}</textarea>
        <input name="price" value="{{ $product->price }}">
        <input name="stock" value="{{ $product->stock }}">
        <input name="image" value="{{ $product->image }}">

        <button type="submit">Update</button>
    </form>
</body>

</html>
