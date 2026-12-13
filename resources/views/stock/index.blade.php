<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">Stock Management</h2>

    @php
        $totalProducts = $products->count();
        $lowStockProducts = $products->filter(function ($product) {
            return $product->current_stock <= $product->minimum_stock;
        })->count();
        $availableProducts = $totalProducts - $lowStockProducts;
    @endphp

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5>Total Products</h5>
                    <h3>{{ $totalProducts }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h5>Low Stock Products</h5>
                    <h3>{{ $lowStockProducts }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Available Products</h5>
                    <h3>{{ $availableProducts }}</h3>
                </div>
            </div>
        </div>
    </div>

    @if($lowStockProducts > 0)
        <div class="alert alert-warning">
            Warning! {{ $lowStockProducts }} product(s) have low stock. Please check and purchase stock.
        </div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>SKU</th>
                <th>Current Stock</th>
                <th>Minimum Stock</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->product_name }}</td>
                    <td>{{ $product->sku }}</td>
                    <td>{{ $product->current_stock }}</td>
                    <td>{{ $product->minimum_stock }}</td>
                    <td>
                        @if($product->current_stock <= $product->minimum_stock)
                            <span class="badge bg-danger">Low Stock</span>
                        @else
                            <span class="badge bg-success">Available</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No Products Found</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('purchases.index') }}" class="btn btn-secondary">Back to Purchase</a>

    <a href="{{ route('stock.history') }}" class="btn btn-primary">Stock History</a>

    <a href="{{ route('sales.index') }}" class="btn btn-success">Sales Management</a>

</div>

</body>
</html>
