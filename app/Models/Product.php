<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\StockHistory;
use App\Models\SaleItem;

class Product extends Model
{
    protected $fillable = [
        'product_name',
        'sku',
        'category',
        'purchase_price',
        'selling_price',
        'current_stock',
        'minimum_stock',
    ];

    // One Product has Many Stock Histories
    public function stockHistories()
    {
        return $this->hasMany(StockHistory::class);
    }

    // One Product has Many Sale Items
    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }
}
