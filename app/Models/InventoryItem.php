<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'inventory_items';

    protected $fillable = ['name', 'quantity', 'price', 'unit', 'branch_id', 'image_url', 'low_notified_at'];

    public function services()
    {
        return $this->belongsToMany(ServiceType::class, 'inventory_service_type', 'inventory_id', 'service_type_id')
                    ->withPivot('quantity', 'unit')
                    ->withTimestamps();
    }

    public function transactions()
    {
        return $this->belongsToMany(LaundryTransaction::class, 'inventory_transaction', 'inventory_id', 'transaction_id')
                    ->withPivot('quantity', 'unit')
                    ->withTimestamps();
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function histories()
    {
        return $this->hasMany(InventoryHistory::class);
    }

    public function getImageUrlAttribute()
    {
        return $this->attributes['image_url'] ? asset('storage/' . $this->attributes['image_url']) : null;
    }
}