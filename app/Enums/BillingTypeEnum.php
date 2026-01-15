<?php declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static oneTimeBilling()
 * @method static static recurringBilling()
 * @method static static dollarPerTransactionBilling()
 * @method static static percentageOfTransactionBilling()
 */
final class BillingTypeEnum extends Enum
{
    const ONE_TIME_BILLING = 'one-time-billing';
    const RECURRING_BILLING = 'recurring-billing';
    const DOLLAR_PER_TRANSACTION_BILLING = 'dollar-per-transaction-billing';
    const PERCENTAGE_OF_TRANSACTION_BILLING = 'percentage-of-transaction-billing';

    protected static $labels = [
        self::ONE_TIME_BILLING => 'One Time Billing',
        self::RECURRING_BILLING => 'Recurring Billing',
        self::DOLLAR_PER_TRANSACTION_BILLING => 'Dollar Per Transaction Billing',
        self::PERCENTAGE_OF_TRANSACTION_BILLING => 'Percentage of Transaction Billing',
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
