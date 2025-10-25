<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    // Note: 'phone' column is used in the database, mapped from 'phone_number' input in forms
    protected $fillable = [
        'phone',
        'name',
        'gmail',
        'address',
        'description',
        'preferences',
        'loyalty_points',
    ];

    protected $casts = [
        'preferences' => 'array',
        'loyalty_points' => 'integer',
    ];

    public function transactions()
    {
        return $this->hasMany(LaundryTransaction::class);
    }

    public function loyaltyPointHistories()
    {
        return $this->hasMany(LoyaltyPointHistory::class);
    }
}