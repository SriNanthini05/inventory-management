<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\SaleItem;

class Sale extends Model
{
    protected $fillable = [
        'invoice_number',
        'sale_date',
        'grand_total',
    ];

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }
}
