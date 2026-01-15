<?php declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static inactive()
 * @method static static active()
 */
final class StatusEnum extends Enum
{

    const inactive = 1;
    const active = 2;

    protected static $labels = [
        self::inactive => 'Inactive',
        self::active => 'Active',
    ];
}