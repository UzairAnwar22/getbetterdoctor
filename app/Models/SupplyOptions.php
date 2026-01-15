<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupplyOptions extends Model
{
    use HasFactory;

    protected $fillable = [
        'medication_dose_id',
        'no_of_months',
        'billing_cycle',
        'is_most_popular',
        'doctor_visit_waived',
        'doctor_visit_charges',
    ];

    public function usageFrequency()
    {
        return $this->belongsTo(UsageFrequency::class, 'usage_frequency_id', 'id');
    }
}
