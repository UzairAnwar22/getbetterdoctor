<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    public function medications()
    {
        return $this->hasnMany(Medication::class, 'category_id', 'id');
    }

}
