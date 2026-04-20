<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sale extends Model
{
    use HasFactory;

    // Permite inserción masiva
    protected $fillable = ['total'];

    /**
     * Relación:
     * Una venta tiene muchos detalles
     */
    public function details()
    {
        return $this->hasMany(SaleDetail::class);
    }
}