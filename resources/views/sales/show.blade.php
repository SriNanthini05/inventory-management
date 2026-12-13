<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sale Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Sales Invoice Details</h2>
        <a href="{{ route('sales.index') }}" class="btn btn-secondary">
            Back to Sales
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Invoice Number:</strong> {{ $sale->invoice_number }}</p>
            <p><strong>Sale Date:</strong> {{ $sale->sale_date }}</p>
            <p><strong>Grand Total:</strong> ₹{{ number_format($sale->grand_total, 2) }}</p>
        </div>
    </div>

    <h4>Products</h4>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>SKU</th>
                <th>Quantity</th>
                <th>Selling Price</th>
                <th>Total</th>
            </tr>
        </thead>

        <tbody>
            @foreach($sale->items as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->product->product_name }}</td>
                    <td>{{ $item->product->sku }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>₹{{ number_format($item->selling_price, 2) }}</td>
                    <td>₹{{ number_format($item->total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h4 class="text-end">
        Grand Total: ₹{{ number_format($sale->grand_total, 2) }}
    </h4>

</div>

</body>
</html>
