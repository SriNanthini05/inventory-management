<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Purchase Management</h2>

        <a href="{{ route('purchases.create') }}" class="btn btn-primary">
            Add Purchase
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <table class="table table-bordered table-striped">

        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Purchase Date</th>
                <th>Total Items</th>
                <th>Grand Total</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

            @forelse($purchases as $purchase)

                <tr>
                    <td>{{ $purchase->id }}</td>
                    <td>{{ $purchase->purchase_date }}</td>
                    <td>{{ $purchase->items->count() }}</td>

                    <td>
                        ₹{{ number_format($purchase->grand_total, 2) }}
                    </td>

                    <td>

                        <a href="{{ route('purchases.show', $purchase->id) }}"
                           class="btn btn-info btn-sm">
                            View
                        </a>

                        <a href="{{ route('purchases.edit', $purchase->id) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('purchases.destroy', $purchase->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Are you sure you want to delete this purchase?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger btn-sm">
                                Delete
                            </button>

                        </form>

                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="5" class="text-center">
                        No purchases found.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <a href="{{ route('products.index') }}" class="btn btn-secondary">
        Back to Products
    </a>

    <a href="{{ url('/stock') }}" class="btn btn-success">
        Stock Management
    </a>

</div>

</body>
</html>
