<?php

namespace App\Models;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserPasswordManager extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'hashed_password'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function decrypt()
    {
        return Crypt::decryptString($this->hashed_password);
    }
}
