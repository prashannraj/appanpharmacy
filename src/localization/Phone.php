<?php
declare(strict_types=1);

/**
 * Appan Pharmacy Management System - Nepal Phone Validation
 * Nepal-compatible phone number validation.
 * 
 * @package AppanPharmacy
 */

namespace AppanPharmacy\Localization;

/**
 * Nepal phone number validation class
 */
class Phone
{
    /**
     * Validate Nepal phone number
     * 
     * Supported formats:
     * - +97798XXXXXXXX or +97797XXXXXXXX (international)
     * - +977-98XXXXXXXX or +977-97XXXXXXXX (with dash)
     * - 98XXXXXXXX or 97XXXXXXXX (local)
     * - +977-1-XXXXXXXX (landline with area code)
     * 
     * @param string $phone Phone number to validate
     * @return bool
     */
    public static function validateNepal(string $phone): bool
    {
        $patterns = [
            '/^\+977[-\s]?9[0-9]{8}$/',       // +97798XXXXXXXX or +97797XXXXXXXX
            '/^\+977[-\s]?1[-\s]?[0-9]{8}$/', // +977-1-XXXXXXXX (landline)
            '/^9[0-9]{8}$/',                     // 98XXXXXXXX or 97XXXXXXXX (local)
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $phone)) {
                return true;
            }
        }
        
        return false;
    }
}
