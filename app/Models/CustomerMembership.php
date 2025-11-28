<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerMembership extends Model
{
    use HasFactory;

    protected $table = 'customer_memberships';

    protected $fillable = [
        'customer_id',
        'membership_id',
        'start_date',
        'end_date',
        'status',
        'sale_id',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function membership()
    {
        return $this->belongsTo(Membership::class);
    }

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }
}
