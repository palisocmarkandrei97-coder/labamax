<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $fillable = [
        'transaction_id',
        'customer_id',
        'complaint_text',
        'status',
        'response',
        'responded_by',
        'responded_at',
    ];

    protected $casts = [
        'status' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'responded_at' => 'datetime',
    ];

    public function transaction()
    {
        return $this->belongsTo(LaundryTransaction::class, 'transaction_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function responder()
    {
        return $this->belongsTo(User::class, 'responded_by');
    }
}