<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cases extends Model
{
    use HasFactory;

    protected $table = 'cases';

    protected $casts = [
        'pharmacy_hub_order' => 'array'
    ];

    public function patient(){
        return $this->belongsTo(Patient::class, 'patient_id', 'patient_id');
    }

    public function voucher(){
        return $this->belongsTo(Voucher::class, 'voucher_id', 'voucher_id');
    }
}
