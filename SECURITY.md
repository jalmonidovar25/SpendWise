# SpendWise Security Documentation

## 1. Overview

SpendWise implements security measures to protect user
accounts, financial information, and database credentials.

## 2. Database Security

- Database credentials are stored in a separate config.php file.
- The configuration file is excluded from Git using .gitignore.
- A config.example.php file provides a safe configuration template.
- A dedicated database user is used instead of the root account.
- Database permissions are limited to SELECT, INSERT, UPDATE,
  and DELETE.

## 3. Authentication and Password Security

- Passwords are securely hashed using password_hash().
- Login credentials are verified using password_verify().
- Protected pages require an authenticated user session.
- Session IDs are regenerated after successful login and
  password changes.
- Passwords must contain at least eight characters.
- Current password verification is required before changing
  an email address or password.

## 4. SQL Injection Protection

Prepared statements and parameter binding are used in
reviewed database operations to reduce SQL injection risks.

## 5. Cross-Site Scripting (XSS) Protection

User-provided information is escaped using htmlspecialchars()
when displayed on reviewed application pages.

## 6. Cross-Site Request Forgery (CSRF) Protection

A centralized csrf.php file generates and verifies security
tokens using random_bytes() and hash_equals().

CSRF protection is implemented in:

- transactions.php
- budget.php
- settings.php

Requests containing invalid or missing security tokens
are rejected with HTTP 403 Forbidden.

## 7. User Data Privacy

Database queries use the authenticated user's ID to restrict
access to their own financial records and account information.

Users cannot access, modify, or delete another user's
transactions or budgets through the reviewed operations.

## 8. Input Validation

- Required field validation
- Email format validation
- Duplicate email checking
- Transaction category and type validation
- Transaction date validation
- Budget month validation
- Financial amount limits
- Description length validation

## 9. Security Testing Results

| Test | Result |
|---|---|
| Login and logout | Passed |
| Transaction creation, editing, and deletion | Passed |
| Budget creation, editing, and deletion | Passed |
| Profile information update | Passed |
| Password change | Passed |
| Email change without password | Rejected as expected |
| Email change with incorrect password | Rejected as expected |
| Email change with correct password | Passed |
| Transactions invalid CSRF token | HTTP 403 - Passed |
| Budget invalid CSRF token | HTTP 403 - Passed |
| Settings invalid CSRF token | HTTP 403 - Passed |
| PHP syntax validation of updated security files | Passed |
| Database credential exclusion from Git | Passed |

## 10. Future Security Improvements

- Login rate limiting
- Multi-factor authentication
- Email verification
- HTTPS for production deployment
- Security event logging
- Additional CSRF coverage
- Comprehensive vulnerability testing

## 11. Conclusion

SpendWise has successfully completed its planned security
improvements and functional testing for this development stage.

The implemented measures strengthen account protection,
database security, and financial data privacy.

These tests were conducted in a local development environment
and do not constitute a comprehensive production security audit.

Last updated: November 30, 2026