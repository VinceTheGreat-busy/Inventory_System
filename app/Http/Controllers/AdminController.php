<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\User;
use App\Models\BorrowRecord;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Dashboard overview: all users and items.
     */
    public function index()
    {
        return response()->json([
            'users' => User::all(),
            'items' => Item::with('category')->get(),
            'active_borrows' => BorrowRecord::with(['user', 'item'])
                ->whereNull('returned_at')
                ->get(),
        ]);
    }

    /**
     * Show a single user (admin view).
     * Was missing — route /admin/{id} pointed here but method didn't exist.
     */
    public function show($id)
    {
        $user = User::with('borrowRecords.item')->findOrFail($id);

        return response()->json($user);
    }

    /**
     * Update a user's role.
     */
    public function assignRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|in:user,admin,manager,teacher'
        ]);

        $user = User::findOrFail($id);

        $oldRole = $user->role;
        $user->update(['role' => $request->role]);

        return response()->json([
            'message' => 'Role updated successfully.',
            'old_role' => $oldRole,
            'new_role' => $user->role,
            'user' => $user,
        ]);
    }
}