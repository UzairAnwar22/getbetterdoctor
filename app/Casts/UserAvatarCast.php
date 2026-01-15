<?php

namespace App\Casts;

use Illuminate\Support\Facades\URL;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class UserAvatarCast implements CastsAttributes
{
    /**
     * Cast the given value.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        $defaultAvatarPath = 'images/default-avatar.jpg'; // Specify the default avatar path

        if ($value && file_exists(public_path('storage/' . $value))) {
            return URL::asset('storage/' . $value);
        }

        return URL::asset($defaultAvatarPath);
    }

    /**
     * Prepare the given value for storage.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        return $value;
    }
}
