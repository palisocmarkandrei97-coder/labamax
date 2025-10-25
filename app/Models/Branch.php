<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Branch extends Model
{
    protected $fillable = ['name', 'location', 'discount_enabled', 'promo_enabled', 'discount_percent'];
    
    public function promos()
    {
        return $this->hasMany(Promo::class);
    }

    /**
     * Get the inventory items for this branch.
     *
     * @return HasMany
     */
    public function items()
    {
        return $this->hasMany(InventoryItem::class);
    }
}