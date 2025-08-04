<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>Product Listing</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-4">
        <h1>Product Listing</h1>

<a href="{{route('product.create')}}" class="btn btn-primary my-3">Add</a>


        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>SKU</th>
                    <th>Price</th>
                    <th>Image</th>
                    <th>Description</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $index => $product)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->sku }}</td>
                    <td>₹{{ $product->price }}</td>
                    <td>
                        @if ($product->image)
                            <img src="{{ asset('images/' . $product->image) }}" width="70" height="70" alt="Image">
                        @else
                            No image
                        @endif
                    </td>
                    <td>{{ $product->description }}</td>
                    <td>
                       <a  href="{{route('product.edit', $product->id)}}" class="btn btn-dark">Edit</a>
                       <form action="{{ route('product.destroy', $product->id) }}" method="POST" style="display:inline-block;">
      @csrf
      @method('DELETE')
      <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this product?')">
          Delete
      </button>
  </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @auth
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary">Logout</button>
    </form>
@endauth
    </div>
</body>
</html>
