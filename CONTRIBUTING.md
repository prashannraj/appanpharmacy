# Contributing to Appan Pharmacy

Thank you for your interest in contributing to **Appan Pharmacy Management System**!

## Contribution Guidelines

1. **Branching Strategy**:
   - `main`: Production-ready releases.
   - `develop`: Integration branch for ongoing development.
   - `feature/*` or `fix/*`: Feature and bugfix branches.
2. **Coding Standards**:
   - Follow PSR-12 coding style for PHP code.
   - Use strict typing (`declare(strict_types=1);`) where applicable.
   - All database queries must use PDO prepared statements.
   - All user input must be validated and sanitized.
   - All state-changing actions require CSRF token validation.
3. **Commit Messages**:
   - Write clear, concise commit messages prefixed with the module or issue reference (e.g., `fix(auth): prevent self-demotion of admin role`).
4. **Testing**:
   - Verify all database migrations, POS concurrency checks, and localization outputs before opening pull requests.
