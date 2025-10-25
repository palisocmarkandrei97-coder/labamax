<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdditionalServiceTransaction extends Model
{
    protected $table = 'additional_service_transaction';
    protected $fillable = [
        'laundry_transaction_id',
        'service_type_id',
        'price',
        'note',
    ];

    public function transaction()
    {
        return $this->belongsTo(LaundryTransaction::class, 'laundry_transaction_id');
    }

    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class, 'service_type_id');
    }
}
