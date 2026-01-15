<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doses extends Model
{
    use HasFactory;

    protected $fillable = [
        'medication_id',
        'dose_title',
        'price_per_dose',
        'is_most_popular',
        'is_default',
    ];

    public function medication()
    {
        return $this->belongsTo(Medication::class, 'medication_id', 'id');
    }

    public function usageFrequencies()
    {
        return $this->hasMany(UsageFrequency::class, 'dose_id', 'id');
    }
}
