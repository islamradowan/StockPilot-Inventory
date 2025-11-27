<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function adjust(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:IN,OUT',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated) {
            $product = Product::lockForUpdate()->find($validated['product_id']);

            if ($validated['type'] === 'OUT' && $product->quantity < $validated['quantity']) {
                return response()->json(['message' => 'Insufficient stock'], 400);
            }

            $quantityChange = $validated['type'] === 'IN' ? $validated['quantity'] : -$validated['quantity'];
            // Use increment/decrement to be safe, but we already locked the row so direct update is fine too.
            // However, increment/decrement is cleaner.
            if ($validated['type'] === 'IN') {
                $product->increment('quantity', $validated['quantity']);
            } else {
                $product->decrement('quantity', $validated['quantity']);
            }

            // Reload to get fresh quantity if needed, but increment returns int usually.
            // $product->refresh(); 

            $transaction = StockTransaction::create([
                'user_id' => auth()->id() ?? 1, // Fallback to 1 if no auth (should be handled by middleware)
                'product_id' => $validated['product_id'],
                'type' => $validated['type'],
                'quantity' => $validated['quantity'],
                'notes' => $validated['notes'] ?? null,
            ]);

            return response()->json([
                'message' => 'Stock adjusted successfully',
                'product' => $product->fresh(),
                'transaction' => $transaction
            ]);
        });
    }
}
