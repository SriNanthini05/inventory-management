<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\StockHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::withCount('items')->latest()->get();

        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $products = Product::orderBy('product_name')->get();

        return view('sales.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sale_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id|distinct',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated) {

            $sale = Sale::create([
                'invoice_number' => 'INV-' . now()->format('YmdHis') . '-' . random_int(100, 999),
                'sale_date' => $validated['sale_date'],
                'grand_total' => 0,
            ]);

            $grandTotal = 0;

            $items = collect($validated['items'])
                ->sortBy('product_id')
                ->values();

            foreach ($items as $item) {

                $product = Product::where('id', $item['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $quantity = (int) $item['quantity'];

                if ($product->current_stock < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => $product->product_name . ' - Insufficient stock available.',
                    ]);
                }

                $previousStock = $product->current_stock;
                $newStock = $previousStock - $quantity;
                $price = $product->selling_price;
                $total = $quantity * $price;

                $sale->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'selling_price' => $price,
                    'total' => $total,
                ]);

                $product->update([
                    'current_stock' => $newStock,
                ]);

                StockHistory::create([
                    'product_id' => $product->id,
                    'transaction_type' => 'OUT',
                    'quantity' => $quantity,
                    'previous_stock' => $previousStock,
                    'new_stock' => $newStock,
                ]);

                $grandTotal += $total;
            }

            $sale->update([
                'grand_total' => $grandTotal,
            ]);
        });

        return redirect()->route('sales.index')
            ->with('success', 'Sale created successfully!');
    }

    public function show(Sale $sale)
    {
        $sale->load('items.product');

        return view('sales.show', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        $products = Product::orderBy('product_name')->get();

        $sale->load('items.product');

        return view('sales.edit', compact('sale', 'products'));
    }

    public function update(Request $request, Sale $sale)
    {
        $validated = $request->validate([
            'sale_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id|distinct',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated, $sale) {

            $sale = Sale::whereKey($sale->id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldItems = $sale->items()->get();

            $productIds = $oldItems->pluck('product_id')
                ->merge(collect($validated['items'])->pluck('product_id'))
                ->unique()
                ->sort()
                ->values();

            $products = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Reverse old sale quantities
            foreach ($oldItems as $oldItem) {

                $product = $products->get($oldItem->product_id);

                $previousStock = $product->current_stock;
                $newStock = $previousStock + $oldItem->quantity;

                $product->update([
                    'current_stock' => $newStock,
                ]);

                StockHistory::create([
                    'product_id' => $product->id,
                    'transaction_type' => 'IN',
                    'quantity' => $oldItem->quantity,
                    'previous_stock' => $previousStock,
                    'new_stock' => $newStock,
                ]);
            }

            $sale->items()->delete();

            $grandTotal = 0;

            $newItems = collect($validated['items'])
                ->sortBy('product_id')
                ->values();

            // Apply updated sale quantities
            foreach ($newItems as $item) {

                $product = $products->get($item['product_id']);

                $quantity = (int) $item['quantity'];

                if ($product->current_stock < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => $product->product_name . ' - Insufficient stock available.',
                    ]);
                }

                $previousStock = $product->current_stock;
                $newStock = $previousStock - $quantity;
                $price = $product->selling_price;
                $total = $quantity * $price;

                $sale->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'selling_price' => $price,
                    'total' => $total,
                ]);

                $product->update([
                    'current_stock' => $newStock,
                ]);

                StockHistory::create([
                    'product_id' => $product->id,
                    'transaction_type' => 'OUT',
                    'quantity' => $quantity,
                    'previous_stock' => $previousStock,
                    'new_stock' => $newStock,
                ]);

                $grandTotal += $total;
            }

            $sale->update([
                'sale_date' => $validated['sale_date'],
                'grand_total' => $grandTotal,
            ]);
        });

        return redirect()->route('sales.index')
            ->with('success', 'Sale updated successfully!');
    }

    public function destroy(Sale $sale)
    {
        DB::transaction(function () use ($sale) {

            $sale = Sale::whereKey($sale->id)
                ->lockForUpdate()
                ->firstOrFail();

            $items = $sale->items()->get();

            $productIds = $items->pluck('product_id')
                ->unique()
                ->sort()
                ->values();

            $products = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Restore stock when deleting sale
            foreach ($items as $item) {

                $product = $products->get($item->product_id);

                $previousStock = $product->current_stock;
                $newStock = $previousStock + $item->quantity;

                $product->update([
                    'current_stock' => $newStock,
                ]);

                StockHistory::create([
                    'product_id' => $product->id,
                    'transaction_type' => 'IN',
                    'quantity' => $item->quantity,
                    'previous_stock' => $previousStock,
                    'new_stock' => $newStock,
                ]);
            }

            $sale->items()->delete();
            $sale->delete();
        });

        return redirect()->route('sales.index')
            ->with('success', 'Sale deleted successfully!');
    }
}