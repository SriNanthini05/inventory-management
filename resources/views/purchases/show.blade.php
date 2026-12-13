<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">Purchase Details</h2>

    <div class="card mb-4">
        <div class="card-body">
            <h5>Purchase ID: {{ $purchase->id }}</h5>
            <p class="mb-0">
                Purchase Date: {{ $purchase->purchase_date }}
            </p>
        </div>
    </div>

    <h5>Purchased Products</h5>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Product Name</th>
                <th>SKU</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Total</th>
            </tr>
        </thead>

        <tbody>
            @foreach($purchase->items as $item)
                <tr>
                    <td>{{ $item->product->product_name }}</td>
                    <td>{{ $item->product->sku }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>₹{{ number_format($item->price, 2) }}</td>
                    <td>₹{{ number_format($item->total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>

        <tfoot>
            <tr>
                <th colspan="4" class="text-end">Grand Total</th>
                <th>₹{{ number_format($purchase->grand_total, 2) }}</th>
            </tr>
        </tfoot>
    </table>

    <a href="{{ route('purchases.index') }}" class="btn btn-secondary">
        Back to Purchases
    </a>

</div>

</body>
</html>
