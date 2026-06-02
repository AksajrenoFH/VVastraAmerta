<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'invoice_id',
        'admin_id',
        'customer_id',
        'total_price',
        'paid_amount',
        'status',
        'payment_method',
        'payment_status',
        'payment_proof',
        'paid_at',
        'cloth_photo'
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'transaction_services')
            ->withPivot('quantity', 'price', 'package_type')
            ->withTimestamps();
    }

    public function statusHistories()
    {
        return $this->hasMany(StatusHistory::class);
    }
}
