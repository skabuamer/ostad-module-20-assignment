<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="GET" action="/products">
        <input type="text" name="search" placeholder="Search">
        <button type="submit">Search</button>

        <a href="/products?sort=name">Sort by Name</a>
        <a href="/products?sort=price">Sort by Price</a>
    </form>

    <a href="/products/create">Create Product</a>

    @foreach ($products as $product)
        <p>
            {{ $product->name }} - {{ $product->price }}
            <a href="/products/{{ $product->id }}">View</a>
            <a href="/products/{{ $product->id }}/edit">Edit</a>

        <form method="POST" action="/products/{{ $product->id }}">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
        </p>
    @endforeach

    {{ $products->links() }}
</body>

</html>
