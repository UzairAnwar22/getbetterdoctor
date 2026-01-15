<?php

namespace App\Traits;

use App\Enums\RolesEnum;

trait UserRoleCheck
{
    public function isAdmin(): bool
    {
        return $this->role->key === RolesEnum::admin;
    }

    public function isPatient(): bool
    {
        return $this->role->key === RolesEnum::patient;
    }

    public function isRoles(...$roles): bool
    {
        return in_array($this->role->key, $roles, true);
    }
}
