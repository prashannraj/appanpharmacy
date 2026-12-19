# Appan Pharmacy Management System (appanpharmacy)

**Appan Pharmacy Management System** is a secure, maintainable, scalable, Nepal-localized Pharmacy Management & Point of Sale (POS) application developed for Appan Technology Pvt. Ltd.

## Overview

Appan Pharmacy is built upon a secure architecture derived from the DRXStore architecture, heavily hardened, refactored, and localized specifically for the Nepalese regulatory and financial landscape (supporting NPR currency, BS/AD date conversion, PAN/VAT tax invoicing, and Asia/Kathmandu timezone).

---

## Key Features & Improvements Over Reference

1. **Nepal Localization**:
   - Currency: NPR (`रु.` / `NPR`)
   - Timezone: `Asia/Kathmandu`
   - Date Support: AD and BS (Bikram Sambat) date conversion
   - Tax Configuration: Configurable VAT/PAN tax rates, tax-inclusive/exclusive pricing, and official tax invoice formats.

2. **Security & Authentication Hardening**:
   - Cryptographically secure session management with `HttpOnly`, `SameSite=Lax`, and HTTPS-enforced cookies.
   - Robust CSRF token validation on all state-changing operations (POST/PUT/DELETE).
   - Elimination of plain-text password emailing in favor of secure single-use token invitation workflows.
   - Self-demotion and self-promotion prevention for administrators, with last-admin deletion protection.
   - Password hashing via `password_hash()` and verification via `password_verify()`.

3. **Database & Financial Integrity**:
   - ACID-compliant MySQL 8+ transactions with row-level locking (`SELECT ... FOR UPDATE`) for POS checkout and inventory deduction.
   - Decimal precision for financial calculations (no floating-point rounding errors).
   - Versioned database schema migrations with automated verification and rollback safety.

4. **Robust Modules**:
   - Medicine & Inventory batch management with expiry tracking and low-stock alerts.
   - Purchase order management with strict supplier validation and duplicate-receiving prevention.
   - POS & Billing with barcode/batch lookup and concurrent stock checking.
   - Sales returns & refund management with authorized approval workflows.

---

## Quick Start (XAMPP / Local Development)

1. Clone or extract `appanpharmacy` into your local XAMPP web root (`d:\xampp\htdocs\appanpharmacy`).
2. Configure your database connection in `config/database.php` (or via the secure Setup Wizard).
3. Import the schema migration script from `data/schema.sql`.
4. Navigate to `http://localhost/appanpharmacy/` in your browser.

---

## License & Attribution

This project is derived from the DRXStore architecture (licensed under GNU General Public License v3.0). All modifications, security enhancements, and Nepal localization features are proprietary to Appan Technology Pvt. Ltd.
