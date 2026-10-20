# Contributing to IMS IT Ticketing System

## Branch Naming

Use clear, scoped branch names:

- `feature/short-description`
- `fix/short-description`
- `docs/short-description`
- `chore/short-description`

## Commit Messages

Use concise, imperative commit messages:

```text
Add ticket filtering by department
Fix dashboard statistics calculation
Update API documentation
```

For larger changes, include a short body explaining why the change was made.

## Pull Request Process

1. Start from the latest `main` branch.
2. Keep changes focused on one purpose.
3. Describe the behavior changed and how it was tested.
4. Include screenshots for visible UI changes.
5. Confirm generated files, logs, caches, and local outputs are not included.

## Coding Standards

- Prefer readable, explicit PHP and JavaScript.
- Keep platform-specific behavior documented.
- Avoid committing generated files or machine-specific paths.
- Handle errors clearly instead of silently suppressing them where practical.
- Follow PSR-12 coding standards for PHP code.
- Use semicolons and consistent indentation in JavaScript.

## Testing

Before opening a pull request:

- Test ticket creation, viewing, updating, and deletion
- Verify file upload functionality
- Test search and filter features
- Check dashboard statistics accuracy
- Test the admin authentication flow
- Verify the ticket timeline displays correctly
- Test export functionality (CSV, Excel, PDF)

- Ensure PHP syntax is valid: `php -l api/*.php`
- Check for JavaScript errors in browser console
- Verify API endpoints return proper JSON responses

## Security Considerations

- Never commit `.env` files or real credentials
- Sanitize all user inputs on the server side
- Use prepared statements for all database queries
- Validate file uploads (type, size, content)
- Implement proper session management
- Use HTTPS in production environments
- Keep dependencies updated
