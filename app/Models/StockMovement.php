<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = [
        'item_id',
        'type',
        'quantity',
        'reference',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    //    REMOVED: current_stock accessor and movements() hasMany belonged on Item, not here.
    //    StockController was calling $item->current_stock — it now correctly resolves
    //    through Item::getCurrentStockAttribute().
}