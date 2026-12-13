<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Purchase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">Edit Purchase</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('purchases.update', $purchase->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Purchase Date</label>
            <input type="date"
                   name="purchase_date"
                   class="form-control"
                   value="{{ old('purchase_date', $purchase->purchase_date) }}"
                   required>
        </div>

        <h5 class="mb-3">Product Details</h5>

        <div id="product-container">

            @foreach($purchase->items as $index => $item)
                <div class="row mb-3 product-row">

                    <div class="col-md-4">
                        <label class="form-label">Product</label>

                        <select name="products[{{ $index }}][product_id]"
                                class="form-select"
                                required>

                            <option value="">Select Product</option>

                            @foreach($products as $product)
                                <option value="{{ $product->id }}"
                                    {{ $item->product_id == $product->id ? 'selected' : '' }}>
                                    {{ $product->product_name }} ({{ $product->sku }})
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Quantity</label>

                        <input type="number"
                               name="products[{{ $index }}][quantity]"
                               class="form-control"
                               value="{{ $item->quantity }}"
                               min="1"
                               required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Purchase Price</label>

                        <input type="number"
                               name="products[{{ $index }}][price]"
                               class="form-control"
                               value="{{ $item->price }}"
                               min="0"
                               step="0.01"
                               required>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button"
                                class="btn btn-danger remove-row">
                            Remove
                        </button>
                    </div>

                </div>
            @endforeach

        </div>

        <button type="button" id="add-product" class="btn btn-success mb-3">
            + Add Another Product
        </button>

        <div class="mt-3">

            <button type="submit" class="btn btn-primary">
                Update Purchase
            </button>

            <a href="{{ route('purchases.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>

        </div>

    </form>

</div>

<script>
    let rowIndex = {{ $purchase->items->count() }};

    document.getElementById('add-product').addEventListener('click', function () {

        const container = document.getElementById('product-container');

        const row = document.createElement('div');

        row.classList.add('row', 'mb-3', 'product-row');

        row.innerHTML = `
            <div class="col-md-4">
                <label class="form-label">Product</label>

                <select name="products[${rowIndex}][product_id]"
                        class="form-select" required>
                    <option value="">Select Product</option>

                    @foreach($products as $product)
                        <option value="{{ $product->id }}">
                            {{ $product->product_name }} ({{ $product->sku }})
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Quantity</label>

                <input type="number"
                       name="products[${rowIndex}][quantity]"
                       class="form-control"
                       min="1"
                       required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Purchase Price</label>

                <input type="number"
                       name="products[${rowIndex}][price]"
                       class="form-control"
                       min="0"
                       step="0.01"
                       required>
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button type="button"
                        class="btn btn-danger remove-row">
                    Remove
                </button>
            </div>
        `;

        container.appendChild(row);

        rowIndex++;
    });

    document.getElementById('product-container').addEventListener('click', function (event) {

        if (event.target.classList.contains('remove-row')) {

            const rows = document.querySelectorAll('.product-row');

            if (rows.length > 1) {
                event.target.closest('.product-row').remove();
            }
        }
    });
</script>

</body>
</html>
