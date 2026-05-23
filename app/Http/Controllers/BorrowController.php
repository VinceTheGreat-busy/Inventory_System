<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BorrowRecord;
use App\Models\Item;
use Carbon\Carbon;

class BorrowController extends Controller
{
    /**
     * Borrow an item.
     * Validates stock availability and prevents duplicate active borrows.
     */
    public function borrow(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'item_id' => 'required|exists:items,id',
        ]);

        $item = Item::findOrFail($request->item_id);

        // Prevent borrowing inactive items
        if (!$item->is_active) {
            return response()->json([
                'message' => 'This item is not available for borrowing.'
            ], 400);
        }

        // Prevent borrowing out-of-stock items
        if ($item->current_stock < 1) {
            return response()->json([
                'message' => 'Item is out of stock.',
                'current_stock' => $item->current_stock
            ], 400);
        }

        // Prevent duplicate active borrow for the same user + item
        $existing = BorrowRecord::where('user_id', $request->user_id)
            ->where('item_id', $request->item_id)   // ✅ was $request->book_id (bug)
            ->whereNull('returned_at')
            ->first();

        if ($existing) {
            return response()->json([
                'message' => 'You already have this item borrowed and not yet returned.'
            ], 400);
        }

        $borrow = BorrowRecord::create([
            'user_id' => $request->user_id,
            'item_id' => $request->item_id,   // ✅ was $request->book_id (bug)
            'borrowed_at' => Carbon::now(),         // ✅ was missing entirely
            'status' => 'borrowed',
        ]);

        return response()->json([
            'message' => 'Item borrowed successfully.',
            'data' => $borrow->load(['user', 'item'])
        ], 201);
    }

    /**
     * Return a borrowed item.
     */
    public function return(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'item_id' => 'required|exists:items,id',
        ]);

        // Find the active (unreturned) borrow record
        $borrow = BorrowRecord::where('user_id', $request->user_id)
            ->where('item_id', $request->item_id)   // ✅ was $request->book_id (bug)
            ->whereNull('returned_at')
            ->first();

        if (!$borrow) {
            return response()->json([
                'message' => 'No active borrow record found for this user and item.'
            ], 404);
        }

        $borrow->update([
            'returned_at' => Carbon::now(),
            'status' => 'returned',
        ]);

        return response()->json([
            'message' => 'Item returned successfully.',
            'data' => $borrow->load(['user', 'item'])
        ]);
    }

    /**
     * List all borrow records (admin/manager use).
     */
    public function index()
    {
        $records = BorrowRecord::with(['user', 'item'])
            ->latest()
            ->get();

        return response()->json($records);
    }

    /**
     * List borrow history for a specific user.
     */
    public function userHistory($userId)
    {
        $records = BorrowRecord::with('item')
            ->where('user_id', $userId)
            ->latest()
            ->get();

        return response()->json($records);
    }
}