<?php declare(strict_types=1);

namespace App\Enums;

use App\Models\Role;
use BenSampo\Enum\Enum;

/**
 * @method static static admin()
 * @method static static patient()
 */
final class RolesEnum extends Enum
{
    const admin = 'admin';
    const patient = 'patient';

    protected static $labels = [
        self::admin => 'Admin',
        self::patient => 'patient',
    ];

    /**
     * Get the description for the given value.
     *
     * @param  mixed  $value
     * @return string
     */
    public static function getDescription($value): string
    {
        // Return the original value without any modifications
        return self::$labels[$value];
    }
}
