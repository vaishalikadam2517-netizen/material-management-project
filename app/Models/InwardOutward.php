<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InwardOutward extends Model
{
    // Define which attributes can be mass assigned
    protected $fillable = [
        'material_id',
        'transaction_date',
        'quantity'
    ];

    // Cast transaction_date to date object
    protected $casts = [
        'transaction_date' => 'date'
    ];

    /**
     * Relationship: An inward-outward record belongs to a material
     * This defines the inverse of the one-to-many relationship
     */
    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    /**
     * Boot method to handle model events
     * This updates the material's current balance when a transaction is created
     */
    protected static function booted()
    {
        static::created(function ($transaction) {
            // When a transaction is created, update the material's current balance
            $material = $transaction->material;
            $material->current_balance += $transaction->quantity;
            $material->save();
        });

        static::updated(function ($transaction) {
            // When a transaction is updated, recalculate the material's current balance
            $material = $transaction->material;
            $material->current_balance = $material->opening_balance + $material->inwardOutwards()->sum('quantity');
            $material->save();
        });

        static::deleted(function ($transaction) {
            // When a transaction is deleted, recalculate the material's current balance
            $material = $transaction->material;
            $material->current_balance = $material->opening_balance + $material->inwardOutwards()->sum('quantity');
            $material->save();
        });
    }
}