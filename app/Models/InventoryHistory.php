<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InventoryHistory extends Model
{
    use HasFactory;

    protected $table = 'inventory_histories';

    protected $fillable = [
        'inventory_item_id',
        'user_id',
        'action',
        'quantity_change',
        'new_quantity',
        'unit',
        'notes',
    ];

    public function inventoryItem()
    {
        return $this->belongsTo(InventoryItem::class)->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}