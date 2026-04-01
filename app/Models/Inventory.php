<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = ['product_id', 'quantity', 'location', 'last_restocked', 'min_stock'];

    protected $casts = [
        'last_restocked' => 'date',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
