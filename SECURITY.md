# Security Policy

## Supported Versions

Security updates are supported for the current `main` branch unless a separate release policy is created.

## Reporting a Vulnerability

Please report suspected vulnerabilities privately to the repository owner or maintainer. Do not open a public issue for sensitive security reports.

Include:

- A clear description of the issue
- Steps to reproduce the behavior
- Impact and affected files or versions
- Any suggested remediation, if known

## Responsible Disclosure

Maintainers will review reports as promptly as possible, validate the issue, and coordinate a fix before public disclosure when appropriate.

## Security Practices

- Do not commit secrets, `.env` files, logs, or sensitive data
- Keep dependencies reviewed and updated
- Treat ticket data as sensitive business information
- Use HTTPS in production environments
- Implement proper authentication and authorization
- Validate and sanitize all user inputs
- Use prepared statements for all database queries
- Store file uploads outside the web root with generated filenames
- Implement proper session management with secure cookies
- Use strong password hashing (bcrypt, Argon2id, or PBKDF2)
- Keep the application on internal LAN only; do not expose to public internet
- Regularly audit admin access and permissions
- Keep PHP and database software updated
- Implement rate limiting on API endpoints
- Log security-relevant events for audit trails
- Implement CSRF protection for form submissions
- Use Content Security Policy headers where appropriate
