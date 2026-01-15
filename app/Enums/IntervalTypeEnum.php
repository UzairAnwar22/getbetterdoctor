<?php declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static daily()
 * @method static static weekly()
 * @method static static biWeekly()
 * @method static static monthly()
 * @method static static quarterly()
 * @method static static annually()
 */
final class IntervalTypeEnum extends Enum
{
    const DAILY = 'daily';
    const WEEKLY = 'weekly';
    const BI_WEEKLY = 'bi-weekly';
    const MONTHLY = 'monthly';
    const QUARTERLY = 'quarterly';
    const ANNUALLY = 'annually';

    protected static $labels = [
        self::DAILY => 'Daily',
        self::WEEKLY => 'Weekly',
        self::BI_WEEKLY => 'Bi-Weekly',
        self::MONTHLY => 'Monthly',
        self::QUARTERLY => 'Quarterly',
        self::ANNUALLY => 'Annually',
    ];

    /**
     * Get the description for the given value.
     *
     * @param  mixed  $value
     * @return string
     */
    public static function getDescription($value): string
    {
        return self::$labels[$value];
    }
}
