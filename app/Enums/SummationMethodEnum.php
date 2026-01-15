<?php declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;


/**
 * @method static static bracketed()
 * @method static static totality()
 */
final class SummationMethodEnum extends Enum
{
    const bracketed = 'bracketed';
    const totality = 'totality';

    protected static $labels = [
        self::bracketed => 'Bracketed (Sum of Each Tier)',
        self::totality => 'Totality (Calculate End of Tier)',
    ];

    public static function getDescription($value): string
    {
        return self::$labels[$value];
    }
}
