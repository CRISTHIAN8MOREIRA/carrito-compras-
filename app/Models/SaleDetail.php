<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SaleDetail extends Model
{
    use HasFactory;

    // Permite inserción masiva
    protected $fillable = [
        'sale_id',
        'product_id',
        'quantity',
        'price'
    ];

    /**
     * Relación:
     * Cada detalle pertenece a una venta
     */
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    /**
     * Relación:
     * Cada detalle pertenece a un producto
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}