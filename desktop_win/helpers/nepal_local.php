<?php
/**
 * Appan Pharmacy Management System - Application Extensions
 * 
 * Includes Nepal-specific localization utilities.
 * This file is required in `config/app.php` to integrate local features.
 */

declare(strict_types=1);

require_once __DIR__ . '/../src/localization/NepaliDate.php';
require_once __DIR__ . '/../src/localization/Currency.php';
require_once __DIR__ . '/../src/localization/VatConfig.php';
require_once __DIR__ . '/../src/localization/PanVat.php';
require_once __DIR__ . '/../src/localization/Phone.php';

use AppanPharmacy\Localization\Currency;

/**
 * Override existing currency helper to support NPR if desired,
 * or simply use the localization classes directly where needed.
 */
function nprMoney(float $amount): string {
    return Currency::nepali($amount);
}
