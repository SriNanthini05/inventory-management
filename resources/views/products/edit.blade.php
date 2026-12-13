<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">Edit Product</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="product_name"
                   class="form-control"
                   value="{{ old('product_name', $product->product_name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">SKU</label>
            <input type="text" name="sku"
                   class="form-control"
                   value="{{ old('sku', $product->sku) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <input type="text" name="category"
                   class="form-control"
                   value="{{ old('category', $product->category) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Purchase Price</label>
            <input type="number" name="purchase_price"
                   class="form-control"
                   min="0" step="0.01"
                   value="{{ old('purchase_price', $product->purchase_price) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Selling Price</label>
            <input type="number" name="selling_price"
                   class="form-control"
                   min="0" step="0.01"
                   value="{{ old('selling_price', $product->selling_price) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Current Stock</label>
            <input type="number" name="current_stock"
                   class="form-control"
                   value="{{ old('current_stock', $product->current_stock) }}"
                   readonly>
            <small class="text-muted">
                Stock is managed through Purchase and Sales transactions.
            </small>
        </div>

        <div class="mb-3">
            <label class="form-label">Minimum Stock</label>
            <input type="number" name="minimum_stock"
                   class="form-control"
                   min="0"
                   value="{{ old('minimum_stock', $product->minimum_stock) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">
            Update Product
        </button>

        <a href="{{ route('products.index') }}"
           class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

</body>
</html>
