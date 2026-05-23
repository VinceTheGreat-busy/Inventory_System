<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function stockIn(Request $request, $itemId)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'reference' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $item = Item::findOrFail($itemId);

        $movement = StockMovement::create([
            'item_id' => $item->id,
            'type' => 'in',
            'quantity' => $validated['quantity'],
            'reference' => $validated['reference'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        return response()->json([
            'message' => 'Stock added successfully',
            'movement' => $movement,
            'current_stock' => $item->current_stock
        ]);
    }

    public function stockOut(Request $request, $itemId)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'reference' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $item = Item::findOrFail($itemId);

        // 🚨 prevent negative stock
        if ($item->current_stock < $validated['quantity']) {
            return response()->json([
                'message' => 'Insufficient stock',
                'current_stock' => $item->current_stock
            ], 400);
        }

        $movement = StockMovement::create([
            'item_id' => $item->id,
            'type' => 'out',
            'quantity' => $validated['quantity'],
            'reference' => $validated['reference'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        return response()->json([
            'message' => 'Stock removed successfully',
            'movement' => $movement,
            'current_stock' => $item->current_stock
        ]);
    }
}
