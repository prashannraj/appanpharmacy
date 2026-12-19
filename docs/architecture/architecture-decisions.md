# Architecture Decision Record (ADR): Technology Stack & Standalone PHP Architecture

## Status
Approved

## Context
Appan Pharmacy Management System requires a robust, secure, and maintainable software architecture that runs seamlessly on standard XAMPP (Windows) and production Linux (Apache/Nginx + PHP-FPM + MySQL) environments without heavy framework overhead or complex build tools.

## Decision
1. **Language & Runtime**: PHP 8.5 compatible code with strict typing (`declare(strict_types=1);`).
2. **Database Layer**: MySQL 8+ / MariaDB via PDO with prepared statements.
3. **Frontend**: HTML5, CSS3, JavaScript with responsive UI (SVG icons, no bloated frontend frameworks).
4. **Architecture Style**: Standalone modular PHP application structure with clear separation of concerns (`config`, `helpers`, `public`, `views`, `data`).
5. **Exclusions**: No Laravel, React, Next.js, Node.js, or Composer dependencies to ensure lightweight footprint and rapid deployment in local pharmacy environments in Nepal.

## Consequences
- High performance and simple deployment across standard pharmacy hardware.
- Full control over security hardening, database transactions, and session handling.
