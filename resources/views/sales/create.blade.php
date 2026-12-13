<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Sales Invoice</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Create Sales Invoice</h2>

        <a href="{{ route('sales.index') }}" class="btn btn-secondary">
            Back to Sales
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('sales.store') }}" method="POST">
        @csrf

        <div class="card mb-4">
            <div class="card-body">
                <label class="form-label">Sale Date</label>

                <input type="date"
                       name="sale_date"
                       class="form-control"
                       value="{{ old('sale_date', date('Y-m-d')) }}"
                       required>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <strong>Sale Products</strong>
            </div>

            <div class="card-body">

                <div id="product-items">

                    <div class="row mb-3 product-row">

                        <div class="col-md-5">
                            <label class="form-label">Product</label>

                            <select name="items[0][product_id]"
                                    class="form-select product-select"
                                    required>
                                <option value="">Select Product</option>

                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}"
                                            data-price="{{ $product->selling_price }}">
                                        {{ $product->product_name }}
                                        ({{ $product->sku }})
                                        - Stock: {{ $product->current_stock }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Quantity</label>

                            <input type="number"
                                   name="items[0][quantity]"
                                   class="form-control quantity"
                                   min="1"
                                   value="1"
                                   required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Selling Price</label>

                            <input type="number"
                                   class="form-control price"
                                   value="0"
                                   readonly>
                        </div>

                        <div class="col-md-1 d-flex align-items-end">
                            <button type="button"
                                    class="btn btn-danger remove-row">
                                X
                            </button>
                        </div>

                    </div>

                </div>

                <button type="button"
                        id="add-product"
                        class="btn btn-primary mt-2">
                    + Add Another Product
                </button>

                <hr>

                <div class="text-end">
                    <h4>
                        Grand Total: ₹
                        <span id="grand-total">0.00</span>
                    </h4>
                </div>

            </div>
        </div>

        <div class="mt-4 text-end">
            <button type="submit" class="btn btn-success">
                Save Sale
            </button>

            <a href="{{ route('sales.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>
        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    let rowIndex = 1;

    const container = document.getElementById('product-items');

    function calculateTotal() {
        let grandTotal = 0;

        container.querySelectorAll('.product-row').forEach(row => {
            const price = parseFloat(row.querySelector('.price').value) || 0;
            const quantity = parseInt(row.querySelector('.quantity').value) || 0;

            grandTotal += price * quantity;
        });

        document.getElementById('grand-total').textContent =
            grandTotal.toFixed(2);
    }

    function updatePrice(row) {
        const select = row.querySelector('.product-select');
        const price = select.selectedOptions[0]?.dataset.price || 0;

        row.querySelector('.price').value = price;

        calculateTotal();
    }

    document.getElementById('add-product').addEventListener('click', function () {

        const row = document.createElement('div');

        row.className = 'row mb-3 product-row';

        row.innerHTML = `
            <div class="col-md-5">
                <label class="form-label">Product</label>

                <select name="items[${rowIndex}][product_id]"
                        class="form-select product-select"
                        required>
                    <option value="">Select Product</option>

                    @foreach ($products as $product)
                        <option value="{{ $product->id }}"
                                data-price="{{ $product->selling_price }}">
                            {{ $product->product_name }}
                            ({{ $product->sku }})
                            - Stock: {{ $product->current_stock }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Quantity</label>

                <input type="number"
                       name="items[${rowIndex}][quantity]"
                       class="form-control quantity"
                       min="1"
                       value="1"
                       required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Selling Price</label>

                <input type="number"
                       class="form-control price"
                       value="0"
                       readonly>
            </div>

            <div class="col-md-1 d-flex align-items-end">
                <button type="button"
                        class="btn btn-danger remove-row">
                    X
                </button>
            </div>
        `;

        container.appendChild(row);

        rowIndex++;
    });

    container.addEventListener('change', function (event) {
        if (event.target.classList.contains('product-select')) {
            updatePrice(event.target.closest('.product-row'));
        }
    });

    container.addEventListener('input', function (event) {
        if (event.target.classList.contains('quantity')) {
            calculateTotal();
        }
    });

    container.addEventListener('click', function (event) {
        if (event.target.classList.contains('remove-row')) {

            const rows = container.querySelectorAll('.product-row');

            if (rows.length > 1) {
                event.target.closest('.product-row').remove();
                calculateTotal();
            }
        }
    });

});
</script>

</body>
</html>
