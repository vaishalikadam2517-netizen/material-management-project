<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes; // Enable soft delete functionality

    // Define which attributes can be mass assigned
    protected $fillable = ['name'];

    /**
     * Relationship: A category has many materials
     * This defines the one-to-many relationship between category and materials
     */
    public function materials()
    {
        return $this->hasMany(Material::class);
    }
}