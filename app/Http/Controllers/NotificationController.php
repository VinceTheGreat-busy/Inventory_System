<?php

namespace App\Http\Controllers;

use App\Models\BorrowRecord;

class NotificationController extends Controller
{
    public function index()
    {
        // Pending borrow requests
        $pendingRequests = BorrowRecord::where(
            'status',
            'pending'
        )->count();

        // Overdue borrowed items
        $overdueItems = BorrowRecord::where(
            'due_date',
            '<',
            now()
        )
            ->where('status', 'borrowed')
            ->count();

        return response()->json([
            'requests' => $pendingRequests,
            'overdue' => $overdueItems,
        ]);
    }
}
