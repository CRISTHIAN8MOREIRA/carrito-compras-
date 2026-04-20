<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    // Permite usar Product::create()
    protected $fillable = [
        'name',
        'price',
        'stock'
    ];

    /**
     * Relación:
     * Un producto puede estar en muchos detalles de venta
     */
    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class);
    }
}