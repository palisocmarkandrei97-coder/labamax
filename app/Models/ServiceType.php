<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServiceType extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'price', 'branch_id'];

    public function inventoryItems()
    {
        return $this->belongsToMany(InventoryItem::class, 'inventory_service_type', 'service_type_id', 'inventory_id')
                    ->withPivot('quantity', 'unit')
                    ->withTimestamps();
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}