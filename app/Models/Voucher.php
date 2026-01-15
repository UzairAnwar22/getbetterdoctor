<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'voucher_id',
        'patient_id',
    ];

    public function case(){
        return $this->hasOne(Cases::class, 'voucher_id', 'voucher_id');
    }

    public function patient(){
        return $this->belongsTo(Patient::class, 'patient_id', 'patient_id');
    }


}
