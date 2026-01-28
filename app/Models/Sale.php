<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = ['total_amount', 'sale_date'];

    protected $casts = [
        'sale_date' => 'datetime',
    ];

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'sale_items')
            ->withPivot('quantity', 'unit_price');
    }
}
