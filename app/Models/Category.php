<?php

namespace App\Models;   // Removed duplicate namespace declaration

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    public function items()
    {
        return $this->hasMany(Item::class);
    }
}