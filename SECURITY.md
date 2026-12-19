# Security Policy

## Reporting a Vulnerability

If you discover a security vulnerability within Appan Pharmacy Management System, please report it directly to the Appan Technology Security Team at **security@appantech.com.np**. Do not disclose security issues publicly until they have been addressed and patched.

## Supported Versions

| Version | Supported          |
| ------- | ------------------ |
| 1.0.x   | :white_check_mark: |

## Security Best Practices
- Keep PHP runtime updated to 8.5+.
- Ensure database credentials and SMTP keys are stored outside the web root or strictly in protected environment files.
- Never disable CSRF token verification.
- Enforce HTTPS across all production deployments.
