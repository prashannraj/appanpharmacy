# Appan Pharmacy Management System v1.0.0 â€” Complete Pharmacy Management System

**Developed by Appan Technology Pvt. Ltd. | techappan@gmail.com**

> Version 1.0.0 patches a broken access control issue in the supplier purchase-order handler (`public/supplier/orders.php`) that allowed an authenticated supplier to tamper with another supplier's PO prices and status. Version 3.1.0 added strip/packing-based stock and sales entry with auto unit calculation, fixed all v3.0.1 display bugs, replaced emoji with SVG icons throughout, and patched an authentication gap in the batch lookup endpoint (`get_batches.php`). Upgrading is strongly recommended.

---

## Quick Start (Termux / XAMPP / Any PHP Server)

1. Extract `Appan Pharmacy Management System/` to your web root directory.
2. Open your browser and navigate to `http://localhost/Appan Pharmacy Management System/`
3. The **Setup Wizard** will launch automatically on first run.
4. Complete the 4 setup steps: **Store Info** â†’ **Admin Account** â†’ **Storage** â†’ **Confirm**
5. Log in with your new admin credentials.

---

## Features

### Admin Portal

| Module | Features |
| --- | --- |
| **Dashboard** | Live stats, 7-day sales chart, low-stock alerts, top medicines, recent activity |
| **Medicines** | Full CRUD, search, dosage forms, HSN codes, GST%, rack location tracking |
| **Import CSV** | Bulk import medicines from CSV with preview & duplicate detection |
| **Batches & Stock** | Full batch management, expiry tracking, unit/strip pricing, status filters |
| **Stock Adjustment** | Add/Remove inventory with reason codes & audit trail |
| **Suppliers** | Manage suppliers, auto-create portal accounts, automated credential email |
| **Purchase Orders** | Create POs, notify suppliers via email, mark stock as received |
| **POS / Billing** | Interactive cart, customer selection, unit/strip batch picker, live MRP calculation |
| **Payment Methods** | Cash, UPI (reference ID), Cheque (bank & date), Card, Credit ledger |
| **Discounts** | Flat or percentage-based discount per sale |
| **Sales History** | Filter by date/customer, view full invoice, print customer receipts |
| **Returns** | Process return requests, restock inventory, refund audit trail |
| **Customers** | Customer profile CRUD, purchase history, lifetime value tracking |
| **Ledger** | Unified income, expense, and return records with custom date filters |
| **Analytics** | 12-month visual chart, top medicines, customer spending, payment breakdown |
| **Expiry Report** | Tiered reports (Expired, 30 days, 90 days, Good) with stock count |
| **User Management**| Add/edit/toggle staff accounts, role-based access control (Admin/Staff) |
| **Settings** | Store info, currency symbol, stock thresholds, SMTP setup, password change |
| **Software Update**| GitHub-verified update delivery â€” no unverified file uploads accepted |

### Supplier Portal

- Dashboard with active purchase order summaries
- View purchase orders and update delivery status (*Confirmed* â†’ *Shipped* â†’ *Received*)
- Direct message interface to contact store administration via email notifications
- Profile & account password management

### Customer / Patient Portal

- Account registration with email verification
- Purchase history viewer with printable receipts and invoices
- Submit item return requests directly to store administrators
- Account profile management

---

## Setup Requirements

- **PHP:** 8.0 or higher
- **Web Server:** Apache / Nginx / Termux `httpd`
- **Permissions:** Write permissions on the `data/` directory (`chmod 755 data/`)
- **Email:** `mail()` enabled or configured SMTP for automated emails (optional)

---

## Storage Options

- **JSON (Default):** Zero-configuration database; runs out of the box on Termux and lightweight servers.
- **MySQL:** Optional relational database support selectable during the Setup Wizard.

---

## Project Structure

```text
Appan Pharmacy Management System/
â”œâ”€â”€ index.php                â† Router (all pages routed via ?p=pagename)
â”œâ”€â”€ config/app.php           â† Application bootstrap & system constants
â”œâ”€â”€ helpers/
â”‚   â”œâ”€â”€ JsonDB.php           â† JSON storage engine
â”‚   â”œâ”€â”€ MySQLDB.php          â† MySQL storage engine
â”‚   â”œâ”€â”€ Mailer.php           â† SMTP mailer (AES-256-GCM encrypted credentials)
â”‚   â””â”€â”€ functions.php        â† Auth, CSRF, rate-limiting, and core utilities
â”œâ”€â”€ views/
â”‚   â”œâ”€â”€ layout_admin.php     â† Admin shell layout (enforces security headers)
â”‚   â””â”€â”€ layout_portal.php    â† Customer/Supplier portal shell layout
â”œâ”€â”€ assets/
â”‚   â”œâ”€â”€ css/app.css
â”‚   â””â”€â”€ js/app.js
â”œâ”€â”€ data/                    â† Auto-created directory for JSON storage
â”œâ”€â”€ nginx.conf.example       â† Recommended Nginx server configuration
â””â”€â”€ public/
    â”œâ”€â”€ admin/
    â”œâ”€â”€ supplier/
    â”œâ”€â”€ customer/
    â””â”€â”€ setup/
```

---

## Security

Appan Pharmacy Management System follows strict security guidelines. Version **3.0.0** resolved 19 security issues across critical, high, medium, and low severity tiers, **v3.1.0** resolved an unauthenticated inventory enumeration issue (`CWE-306` / `CWE-200`) on `get_batches.php` by enforcing `requireStaff()`, and **v1.0.0** resolves a broken access control / IDOR issue (`CWE-639`) that let a supplier tamper with another supplier's purchase order prices and status. Refer to [SECURITY.md](SECURITY.md) for vulnerability disclosure policies and [CHANGELOG.md](CHANGELOG.md) for complete patch details.

Key protections built into Appan Pharmacy Management System:

- Strict role-verified session checks (`requireAdmin()`, `requireStaff()`, `requireSupplier()`, `requireCustomer()`) on all protected pages and AJAX endpoints
- Anti-CSRF token verification on all POST forms and sensitive GET operations
- Parameterised database queries with automatic `e()` HTML escaping on output
- **AES-256-GCM** encryption for stored SMTP credentials at rest
- IP-based rate limiting and account lockouts across login and contact forms
- Session ID regeneration on authentication with a 2-hour idle timeout
- Secure updater fetching updates strictly from `github.com/psvim/Appan Pharmacy Management System` via GitHub API
- Hardened HTTP security headers (`CSP`, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`)
- Strict password complexity enforcement across all forms

---

## Support & Community

If you have questions, need assistance with installation, or want to suggest new features, please join our community:

- **Help & Questions:** Open a topic in [GitHub Discussions](https://github.com/psvim/Appan Pharmacy Management System/discussions)
- **Direct Email Contact:** [techappan@gmail.com](mailto:techappan@gmail.com)
- **Security Disclosures:** Please review our [Security Policy](SECURITY.md) to submit private reports.

---

*Appan Pharmacy Management System v1.0.0 â€” Built with care by Appan Technology Pvt. Ltd.*
