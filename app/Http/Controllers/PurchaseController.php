<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Product;
use App\Models\StockHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    // Display all purchases
    public function index()
    {
        $purchases = Purchase::with('items.product')
            ->latest()
            ->get();

        return view('purchases.index', compact('purchases'));
    }

    // Show purchase form
    public function create()
    {
        $products = Product::all();

        return view('purchases.create', compact('products'));
    }

    // Store new purchase
    public function store(Request $request)
    {
        $validated = $request->validate([
            'purchase_date' => 'required|date',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id|distinct',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.price' => 'required|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($validated) {

                $purchase = Purchase::create([
                    'purchase_date' => $validated['purchase_date'],
                    'grand_total' => 0,
                ]);

                $grandTotal = 0;

                $items = collect($validated['products'])
                    ->sortBy('product_id')
                    ->values();

                foreach ($items as $item) {

                    $product = Product::where('id', $item['product_id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    $previousStock = $product->current_stock;
                    $quantity = (int) $item['quantity'];
                    $newStock = $previousStock + $quantity;

                    $total = $quantity * $item['price'];

                    $purchase->items()->create([
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'price' => $item['price'],
                        'total' => $total,
                    ]);

                    $product->update([
                        'current_stock' => $newStock,
                    ]);

                    StockHistory::create([
                        'product_id' => $product->id,
                        'transaction_type' => 'IN',
                        'quantity' => $quantity,
                        'previous_stock' => $previousStock,
                        'new_stock' => $newStock,
                    ]);

                    $grandTotal += $total;
                }

                $purchase->update([
                    'grand_total' => $grandTotal,
                ]);
            });

            return redirect()->route('purchases.index')
                ->with('success', 'Purchase created successfully!');

        } catch (\Throwable $e) {

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    // Show purchase details
    public function show(Purchase $purchase)
    {
        $purchase->load('items.product');

        return view('purchases.show', compact('purchase'));
    }

    // Show edit form
    public function edit(Purchase $purchase)
    {
        $purchase->load('items.product');

        $products = Product::all();

        return view('purchases.edit', compact('purchase', 'products'));
    }

    // Update existing purchase
    public function update(Request $request, Purchase $purchase)
    {
        $validated = $request->validate([
            'purchase_date' => 'required|date',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id|distinct',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.price' => 'required|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($validated, $purchase) {

                $oldItems = $purchase->items;

                $productIds = $oldItems->pluck('product_id')
                    ->merge(collect($validated['products'])->pluck('product_id'))
                    ->unique()
                    ->sort()
                    ->values();

                $products = Product::whereIn('id', $productIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                // Reverse old purchase quantities
                foreach ($oldItems as $oldItem) {

                    $product = $products->get($oldItem->product_id);

                    if ($product->current_stock < $oldItem->quantity) {
                        throw new \Exception(
                            'Purchase cannot be edited because some stock has already been sold.'
                        );
                    }

                    $previousStock = $product->current_stock;
                    $newStock = $previousStock - $oldItem->quantity;

                    $product->update([
                        'current_stock' => $newStock,
                    ]);

                    StockHistory::create([
                        'product_id' => $product->id,
                        'transaction_type' => 'OUT',
                        'quantity' => $oldItem->quantity,
                        'previous_stock' => $previousStock,
                        'new_stock' => $newStock,
                    ]);
                }

                // Delete old purchase items
                $purchase->items()->delete();

                $grandTotal = 0;

                $newItems = collect($validated['products'])
                    ->sortBy('product_id')
                    ->values();

                // Add updated purchase quantities
                foreach ($newItems as $item) {

                    $product = $products->get($item['product_id']);

                    $previousStock = $product->current_stock;
                    $quantity = (int) $item['quantity'];
                    $newStock = $previousStock + $quantity;

                    $total = $quantity * $item['price'];

                    $purchase->items()->create([
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'price' => $item['price'],
                        'total' => $total,
                    ]);

                    $product->update([
                        'current_stock' => $newStock,
                    ]);

                    StockHistory::create([
                        'product_id' => $product->id,
                        'transaction_type' => 'IN',
                        'quantity' => $quantity,
                        'previous_stock' => $previousStock,
                        'new_stock' => $newStock,
                    ]);

                    $grandTotal += $total;
                }

                $purchase->update([
                    'purchase_date' => $validated['purchase_date'],
                    'grand_total' => $grandTotal,
                ]);
            });

            return redirect()->route('purchases.index')
                ->with('success', 'Purchase updated successfully!');

        } catch (\Throwable $e) {

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    // Delete purchase
    public function destroy(Purchase $purchase)
    {
        try {

            DB::transaction(function () use ($purchase) {

                $items = $purchase->items;

                $productIds = $items->pluck('product_id')
                    ->unique()
                    ->sort()
                    ->values();

                $products = Product::whereIn('id', $productIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                // Reverse purchase stock
                foreach ($items as $item) {

                    $product = $products->get($item->product_id);

                    if ($product->current_stock < $item->quantity) {
                        throw new \Exception(
                            'Cannot delete purchase because some stock has already been sold.'
                        );
                    }

                    $previousStock = $product->current_stock;
                    $newStock = $previousStock - $item->quantity;

                    $product->update([
                        'current_stock' => $newStock,
                    ]);

                    StockHistory::create([
                        'product_id' => $product->id,
                        'transaction_type' => 'OUT',
                        'quantity' => $item->quantity,
                        'previous_stock' => $previousStock,
                        'new_stock' => $newStock,
                    ]);
                }

                // Delete purchase items
                $purchase->items()->delete();

                // Delete purchase
                $purchase->delete();
            });

            return redirect()->route('purchases.index')
                ->with('success', 'Purchase deleted successfully!');

        } catch (\Throwable $e) {

            return redirect()->route('purchases.index')
                ->with('error', $e->getMessage());
        }
    }
}