<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Sales Management</h2>

        <a href="{{ route('sales.create') }}" class="btn btn-primary">
            Add Sale
        </a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Invoice Number</th>
                <th>Sale Date</th>
                <th>Total Items</th>
                <th>Grand Total</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($sales as $sale)
                <tr>
                    <td>{{ $sale->id }}</td>
                    <td>{{ $sale->invoice_number }}</td>
                    <td>{{ $sale->sale_date }}</td>
                    <td>{{ $sale->items_count }}</td>
                    <td>₹{{ number_format($sale->grand_total, 2) }}</td>
                    <td>
                        <a href="{{ route('sales.show', $sale->id) }}"
                           class="btn btn-info btn-sm">View</a>

                        <a href="{{ route('sales.edit', $sale->id) }}"
                           class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('sales.destroy', $sale->id) }}"
                              method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure you want to delete this sale?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">
                        No Sales Found
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('stock.index') }}" class="btn btn-secondary">
        Back to Stock
    </a>

    <a href="{{ route('products.index') }}" class="btn btn-success">
        Products
    </a>

</div>

</body>
</html>
