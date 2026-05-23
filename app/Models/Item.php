<?php

namespace App\Models;

use App\Models\Category;
use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sku',
        'description',
        'price',
        'quantity',
        'category_id',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'quantity' => 'integer',
        'is_active' => 'boolean',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function stockMovements()   // was missing — StockController relies on this
    {
        return $this->hasMany(StockMovement::class);
    }

    public function borrowRecords()
    {
        return $this->hasMany(BorrowRecord::class);
    }

    // ─── Accessors ────────────────────────────────────────────────────────────

    /**
     * Derive current stock from movement history.
     * More reliable than trusting a single quantity column.
     * Moved here from StockMovement (was on the wrong model)
     */
    public function getCurrentStockAttribute(): int
    {
        $in = $this->stockMovements()->where('type', 'in')->sum('quantity');
        $out = $this->stockMovements()->where('type', 'out')->sum('quantity');

        return (int) ($in - $out);
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public function inStock(): bool
    {
        return $this->current_stock > 0;
    }
}