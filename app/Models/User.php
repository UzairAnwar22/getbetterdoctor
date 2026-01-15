<?php

namespace App\Models;

use App\Casts\GenderCast;
use App\Casts\RoleCast;
use App\Casts\StatusCast;
use App\Enums\StatusEnum;
use Illuminate\Support\Str;
use App\Casts\UserAvatarCast;
use App\Traits\UserRoleCheck;
use Laravel\Passport\HasApiTokens;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, UserRoleCheck;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'email',
        'role_id',
        'first_name',
        'last_name',
        'phone',
        'avatar',
        'gender',
        'weight',
        'height',
        'dob',
        'address1',
        'address2',
        'city',
        'state',
        'zip',
        'country',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'status' => StatusCast::class,
        'avatar' => UserAvatarCast::class,
        'role_id' => RoleCast::class,
        'gender' => GenderCast::class
    ];

    public function getNameAttribute(){
        return implode(' ', array_filter(array(
            $this->attributes['first_name'] ?? null,
            $this->attributes['last_name'] ?? null,
        )));
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id', 'id');
    }

    protected static function boot()
    {
        parent::boot();

        static::created(function ($user) {
            if (!empty($user->password)) {
                $user->saveUserPasswordToManager($user->id, $user->password);
            }
        });

        static::creating(function ($user) {
            if (!empty($user->password)) {
                $user->password = Hash::make($user->password);
            }
        });

        static::updating(function ($user) {
            if (!empty($user->password) && $user->isDirty('password')) {
                $user->password = Hash::make($user->password);
            }
        });

        static::updated(function ($user) {
            if (!empty($user->password) && $user->isDirty('password')) {
                $user->saveUserPasswordToManager($user->id, $user->password);
            }
        });
    }

    private function saveUserPasswordToManager($user_id, $password)
    {
        // Remove all existing passwords associated with this user
        $this->userPasswordManager()->delete();

        // Create a new password manager entry for the user
        $this->userPasswordManager()->create([
            'user_id' => $user_id,
            'hashed_password' => Crypt::encryptString($password),
        ]);
    }

    public function userPasswordManager()
    {
        return $this->hasOne(UserPasswordManager::class);
    }

    public function patient(){
        return $this->hasOne(Patient::class, 'user_id', 'id');
    }
}
