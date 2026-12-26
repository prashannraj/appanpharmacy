<?php
declare(strict_types=1);

/**
 * Appan Pharmacy Management System - NPR Currency
 * Nepalese Rupee currency formatting and calculations.
 * 
 * @package AppanPharmacy
 */

namespace AppanPharmacy\Localization;

/**
 * NPR Currency class
 */
class Currency
{
    /** @var string NPR symbol */
    protected static string $symbol = 'रु.';

    /**
     * Format amount in NPR (Nepali format)
     * 
     * @param float|decimal $amount Amount to format
     * @return string Formatted currency string (e.g., "रु. 1,234.50")
     */
    public static function nepali(float $amount): string
    {
        $formatted = number_format($amount, 2, '.', '');
        return self::$symbol . ' ' . $formatted;
    }

    /**
     * Format amount in NPR (English format)
     * 
     * @param float|decimal $amount Amount to format
     * @return string Formatted currency string (e.g., "NPR 1,234.50")
     */
    public static function english(float $amount): string
    {
        $formatted = number_format($amount, 2, '.', '');
        return 'NPR ' . $formatted;
    }

    /**
     * Get currency symbol
     * 
     * @return string
     */
    public static function symbol(): string
    {
        return self::$symbol;
    }

    /**
     * Set currency symbol
     * 
     * @param string $symbol
     * @return void
     */
    public static function setSymbol(string $symbol): void
    {
        self::$symbol = $symbol;
    }

    /**
     * Calculate VAT-included price
     * 
     * @param float $amount Base amount
     * @param float $vatRate VAT rate (default 13% for Nepal)
     * @return float Amount including VAT
     */
    public static function withVat(float $amount, float $vatRate = 0.13): float
    {
        return round($amount * (1 + $vatRate), 2);
    }

    /**
     * Calculate base price from VAT-included price
     * 
     * @param float $amount Amount including VAT
     * @param float $vatRate VAT rate (default 13%)
     * @return float Base amount
     */
    public static function baseFromVat(float $amount, float $vatRate = 0.13): float
    {
        return round($amount / (1 + $vatRate), 2);
    }

    /**
     * Calculate VAT amount
     * 
     * @param float $amount Base amount
     * @param float $vatRate VAT rate (default 13%)
     * @return float VAT amount
     */
    public static function vatAmount(float $amount, float $vatRate = 0.13): float
    {
        return round($amount * $vatRate, 2);
    }
}
