<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UsageFrequency extends Model
{
    use HasFactory;

    protected $fillable = [
        'dose_id',
        'frequency_times',
        'frequency',
        'is_most_popular',
    ];

    public function dose()
    {
        return $this->belongsTo(doses::class, 'dose_id', 'id');
    }

    public function suppluOptions(){
        return $this->hasMany(SupplyOptions::class, 'usage_frequency_id', 'id');
    }
}
