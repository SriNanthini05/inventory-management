<!DOCTYPE html>
<html>
<head>
    <title>Stock History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">Stock History</h2>

    <form method="GET" action="{{ route('stock.history') }}" class="row g-3 mb-4">

        <div class="col-md-3">
            <label class="form-label">Product</label>
            <select name="product_id" class="form-select">
                <option value="">All Products</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                        {{ $product->product_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">Transaction Type</label>
            <select name="transaction_type" class="form-select">
                <option value="">All</option>
                <option value="IN" {{ request('transaction_type') == 'IN' ? 'selected' : '' }}>IN</option>
                <option value="OUT" {{ request('transaction_type') == 'OUT' ? 'selected' : '' }}>OUT</option>
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">From Date</label>
            <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
        </div>

        <div class="col-md-2">
            <label class="form-label">To Date</label>
            <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
        </div>

        <div class="col-md-3 d-flex align-items-end gap-2">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('stock.history') }}" class="btn btn-secondary">Reset</a>
        </div>

    </form>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>Type</th>
                <th>Quantity</th>
                <th>Previous Stock</th>
                <th>New Stock</th>
                <th>Date</th>
            </tr>
        </thead>

        <tbody>
            @forelse($histories as $history)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $history->product->product_name ?? 'Deleted Product' }}</td>
                    <td>
                        @if($history->transaction_type == 'IN')
                            <span class="badge bg-success">IN</span>
                        @else
                            <span class="badge bg-danger">OUT</span>
                        @endif
                    </td>
                    <td>{{ $history->quantity }}</td>
                    <td>{{ $history->previous_stock }}</td>
                    <td>{{ $history->new_stock }}</td>
                    <td>{{ $history->created_at->format('d-m-Y h:i A') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No Stock History Found</td>
                </tr>
            @endforelse
        </tbody>

    </table>

    <a href="{{ url('/stock') }}" class="btn btn-secondary">Back to Stock</a>

</div>

</body>
</html>
