<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailySubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'staff_id',
        'branch_id',
        'content',
        'data', // Added
        'submitted_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'data' => 'array', // Cast JSON to array
    ];

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}