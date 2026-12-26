<?php
declare(strict_types=1);

/**
 * Appan Pharmacy Management System - Nepali Date Conversion
 * AD (Anno Domini) and BS (Bikram Sambat) date conversion.
 * 
 * @package AppanPharmacy
 */

namespace AppanPharmacy\Localization;

/**
 * Nepali date conversion class
 */
class NepaliDate
{
    /**
     * Convert AD date to BS (Bikram Sambat)
     * 
     * @param string $adDate AD date in Y-m-d format
     * @return string BS date in Y-m-d format
     */
    public static function adToBs(string $adDate): string
    {
        $timestamp = strtotime($adDate);
        if ($timestamp === false) {
            return $adDate;
        }
        
        $adYear = (int)date('Y', $timestamp);
        $adMonth = (int)date('n', $timestamp);
        $adDay = (int)date('j', $timestamp);
        
        // BS year calculation
        $bsYear = $adYear - 56;
        $bsMonth = $adMonth;
        $bsDay = $adDay;
        
        // BS starts in mid-April, so months before April are previous BS year
        if ($adMonth < 4) {
            $bsYear--;
            $bsMonth += 11;
        } else {
            $bsMonth -= 3; // April = BS Chaitra (1st month)
        }
        
        // Normalize month (keep within 1-12)
        while ($bsMonth > 12) {
            $bsMonth -= 12;
            $bsYear--;
        }
        while ($bsMonth < 1) {
            $bsMonth += 12;
            $bsYear++;
        }
        
        return sprintf('%04d-%02d-%02d', $bsYear, $bsMonth, $bsDay);
    }

    /**
     * Convert BS date to AD
     * 
     * @param string $bsDate BS date in Y-m-d format
     * @return string AD date in Y-m-d format
     */
    public static function bsToAd(string $bsDate): string
    {
        $bsYear = (int)substr($bsDate, 0, 4);
        $bsMonth = (int)substr($bsDate, 5, 2);
        $bsDay = (int)substr($bsDate, 8, 2);
        
        $adYear = $bsYear + 56;
        
        if ($bsMonth <= 3) {
            $adYear--;
        }
        
        $adMonth = $bsMonth + 3; // BS Chaitra = April
        if ($adMonth > 12) {
            $adMonth -= 12;
            $adYear++;
        }
        
        return sprintf('%04d-%02d-%02d', $adYear, $adMonth, $bsDay);
    }

    /**
     * Format date showing both AD and BS
     * 
     * @param string $date Date in Y-m-d format
     * @return array{'ad' => string, 'bs' => string}
     */
    public static function format(string $date): array
    {
        $adDate = date('Y-m-d', strtotime($date));
        $bsDate = self::adToBs($date);
        
        return ['ad' => $adDate, 'bs' => $bsDate];
    }
}
