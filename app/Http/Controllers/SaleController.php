<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;

class SaleController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        // 🔒 Validación básica
        $request->validate([
            'total' => 'required|numeric|min:0',
            'cart' => 'required|array|min:1'
        ]);

        DB::beginTransaction();

        try {
            // ✅ Crear venta
            $sale = Sale::create([
                'total' => $request->total
            ]);

            foreach ($request->cart as $item) {

                // 🔍 Buscar producto
                $product = Product::findOrFail($item['id']);

                // ⚠️ Validar stock
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Stock insuficiente para {$product->name}");
                }

                // ✅ Crear detalle
                SaleDetail::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price']
                ]);

                // ✅ Restar stock
                $product->stock -= $item['quantity'];
                $product->save();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Venta guardada correctamente'
            ], 201);

        } catch (\Exception $e) {

            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => 'Error al guardar la venta',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}