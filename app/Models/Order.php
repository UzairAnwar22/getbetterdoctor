<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    public function orderDetails(){
        return $this->hasMany(OrderDetail::class, 'order_id', 'id');
    }

    public function transaction(){
        return $this->belongsTo(Transaction::class, 'transaction_id', 'id');
    }

    public function user(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function patient(){
        return $this->belongsTo(Patient::class, 'patient_id', 'id');
    }

    public function case(){
        return $this->belongsTo(Cases::class, 'voucher_id', 'voucher_id');
    }

    protected $casts = [
        'data' => 'array',
        'payment_response' => 'array',
    ];

    public function medications()
    {
        return $this->hasManyThrough(
            Medication::class,   // Target model (Medication)
            OrderDetail::class,  // Intermediate model (OrderDetail)
            'order_id',          // Foreign key on OrderDetail (order_id)
            'id',                // Foreign key on Medication (id)
            'id',                // Local key on Order (id)
            'medication_id'      // Local key on OrderDetail (medication_id)
        );
    }

    public function supply_option()
    {
        return $this->hasManyThrough(
            SupplyOptions::class,   // Target model (SupplyOptions)
            OrderDetail::class,  // Intermediate model (OrderDetail)
            'order_id',          // Foreign key on OrderDetail (order_id)
            'id',                // Foreign key on SupplyOptions (id)
            'id',                // Local key on Order (id)
            'supply_id'      // Local key on OrderDetail (supply_id/)
        );
    }
}
