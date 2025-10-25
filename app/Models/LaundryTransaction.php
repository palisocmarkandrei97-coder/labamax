<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaundryTransaction extends Model
{
    public function transactionHistories()
    {
        return $this->hasMany(\App\Models\TransactionHistory::class, 'transaction_id');
    }
    protected $fillable = [
        'customer_id',
        'customer_name',
        'service_type_id',
        'batches',
        'amount',
        'user_id',
        'branch_id',
        'status',
        'washing_status',
        'transaction_type',
        'cancel_reason',
        'description',
        'pickup_date',
        'delivery_date',
        'actual_pickup_date', 
        'actual_delivery_date', 
        'started_by', 
        'finished_by', 
        'created_at', 
        'updated_at', 
    ];
    public function startedBy()
    {
        return $this->belongsTo(User::class, 'started_by');
    }

    public function finishedBy()
    {
        return $this->belongsTo(User::class, 'finished_by');
    }

    public function additionalServices()
    {
        return $this->hasMany(AdditionalServiceTransaction::class, 'laundry_transaction_id');
    }

    protected $casts = [
        'status' => 'string',
        'washing_status' => 'string',
        'transaction_type' => 'string',
        'pickup_date' => 'datetime',
        'delivery_date' => 'datetime',
        'actual_pickup_date' => 'datetime', // Added
        'actual_delivery_date' => 'datetime', // Added
        'amount' => 'decimal:2',
        'created_at' => 'datetime', // Added
        'updated_at' => 'datetime', // Added
    ];

    public function complaints()
    {
        return $this->hasMany(Complaint::class, 'transaction_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function additionalInventoryItems()
    {
        return $this->belongsToMany(InventoryItem::class, 'inventory_transaction', 'transaction_id', 'inventory_id')
                    ->withPivot('quantity', 'unit')
                    ->withTimestamps();
    }

    public function canTransitionTo($newStatus)
    {
        $transitions = [
            'Pending' => ['Picked Up', 'Delivered', 'Canceled'],
            'Picked Up' => ['Canceled'],
            'Delivered' => ['Canceled'],
            'Canceled' => [],
        ];

        return in_array($newStatus, $transitions[$this->status] ?? []);
    }

    public function canTransitionWashingStatusTo($newWashingStatus)
    {
        $washingTransitions = [
            'Not Started' => ['In Progress'],
            'In Progress' => ['Finished'],
            'Finished' => [],
        ];

        return in_array($newWashingStatus, $washingTransitions[$this->washing_status] ?? []);
    }
}