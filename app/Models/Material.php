<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Material extends Model
{
    use SoftDeletes; // Enable soft delete functionality

    // Define which attributes can be mass assigned
    protected $fillable = [
        'category_id',
        'name',
        'opening_balance',
        'current_balance'
    ];

    /**
     * Relationship: A material belongs to a category
     * This defines the inverse of the one-to-many relationship
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relationship: A material has many inward-outward transactions
     * This defines the one-to-many relationship for transactions
     */
    public function inwardOutwards()
    {
        return $this->hasMany(InwardOutward::class);
    }

    /**
     * Boot method to handle model events
     * This automatically sets the current balance equal to opening balance when a new material is created
     */
    protected static function booted()
    {
        static::creating(function ($material) {
            // When creating a new material, set current balance equal to opening balance
            $material->current_balance = $material->opening_balance;
        });
    }
}