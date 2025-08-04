<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Product</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- jQuery Validation Plugin -->
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

    <style>
      .error {
        color: red;
        font-size: 0.875em;
      }
    </style>
  </head>
  <body>
    <div class="container my-3">
        <h1>Create Product</h1>

        <form id="productForm" action="{{ route('product.store') }}" enctype="multipart/form-data" method="POST">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" name="name" class="form-control" id="name">
            </div>

            <div class="mb-3">
                <label for="sku" class="form-label">SKU</label>
                <input type="text" name="sku" class="form-control" id="sku">
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Price</label>
                <input type="number" name="price" class="form-control" id="price">
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" name="description" id="description"></textarea>
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Image</label>
                <input type="file" name="image" class="form-control" id="image">
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
            <a href="{{ route('product.index') }}" class="btn btn-success">Back</a>
        </form>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    <!-- jQuery Validation Rules -->
    <script>
        $(document).ready(function () {
            $('#productForm').validate({
                rules: {
                    name: {
                        required: true,
                        minlength: 2
                    },
                    sku: {
                        required: true
                    },
                    price: {
                        required: true,
                        number: true
                    },
                    description: {
                        required: true
                    },
                    image: {
                        required: true,
                        extension: "jpg|jpeg|png|gif"
                    }
                },
                messages: {
                    name: {
                        required: "Please enter product name",
                        minlength: "Name must be at least 2 characters"
                    },
                    sku: {
                        required: "Please enter product SKU"
                    },
                    price: {
                        required: "Please enter price",
                        number: "Only numbers allowed"
                    },
                    description: {
                        required: "Please enter description"
                    },
                    image: {
                        required: "Please upload an image",
                        extension: "Only jpg, jpeg, png, gif allowed"
                    }
                },
                errorElement: 'div',
                errorPlacement: function (error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.mb-3').append(error);
                },
                highlight: function (element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function (element) {
                    $(element).removeClass('is-invalid');
                }
            });
        });
    </script>

  </body>
</html>
