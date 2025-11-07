<?php

namespace App\Services;

class TransactionFee
{
    const ACCOUNT_CREATION_FEE = [
        'individual' => 25,
        'business' => 50,
    ];

    const INBOUND_FEE_PERCENT = 1; 
    const INBOUND_FEE_MIN = 3;     

    const OUTBOUND_FEE_PERCENT = 1; 
    const OUTBOUND_FEE_MIN = 5;     

    const INTERNAL_TRANSFER_PERCENT = 0.5; // internal transfer fee
    const INTERNAL_TRANSFER_MIN = 1;

    public static function accountCreationFee(string $userType): float
    {
        return self::ACCOUNT_CREATION_FEE[$userType] ?? 0;
    }

    public static function inboundFee(float $amount): float
    {
        $fee = ($amount * self::INBOUND_FEE_PERCENT) / 100;
        return max($fee, self::INBOUND_FEE_MIN);
    }

    public static function outboundFee(float $amount): float
    {
        $fee = ($amount * self::OUTBOUND_FEE_PERCENT) / 100;
        return max($fee, self::OUTBOUND_FEE_MIN);
    }

    public static function internalTransferFee(float $amount): float
    {
        $fee = ($amount * self::INTERNAL_TRANSFER_PERCENT) / 100;
        return max($fee, self::INTERNAL_TRANSFER_MIN);
    }
}
