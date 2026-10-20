# Release Guide

This document describes the release process for the IMS IT Ticketing System.

## Versioning

Use semantic versioning (e.g., v1.0.0, v1.1.0, v2.0.0):

- **MAJOR**: Incompatible API changes
- **MINOR**: Backwards-compatible functionality additions
- **PATCH**: Backwards-compatible bug fixes

## Pre-Release Checklist

Before creating a release:

1. Update version number in documentation if needed
2. Test all core functionality:
   - Ticket CRUD operations
   - Admin authentication
   - File uploads
   - Dashboard statistics
   - Search and filters
   - Export functionality
3. Verify database migrations work correctly
4. Update CHANGELOG.md with new features and fixes
5. Review security settings in `api/config.php`
6. Ensure `APP_ENV` is set to `production` in production builds

## Creating a Release

1. Tag the release commit:

```powershell
git tag -a v1.0.0 -m "IMS IT Ticketing System v1.0.0"
git push origin v1.0.0
```

2. Create a GitHub Release at `https://github.com/arnjrmlim/ims-format/releases/new`
3. Use the tag you just created
4. Write release notes describing:
   - New features
   - Bug fixes
   - Breaking changes
   - Upgrade instructions
5. Publish the release

## Deployment

### Database Updates

If the release includes database schema changes:

1. Create migration scripts for version changes
2. Test migrations on a staging database first
3. Document the migration process in release notes
4. Provide rollback instructions if needed

### Configuration Updates

If the release includes configuration changes:

1. Update `.env.example` with new variables
2. Document required configuration changes
3. Provide upgrade instructions for existing deployments

### File Updates

When updating files in production:

1. Backup the current installation
2. Update application files
3. Run any required database migrations
4. Update configuration files
5. Clear application caches
6. Test critical functionality
7. Monitor for errors after deployment

## Post-Release

1. Monitor for issues and bugs
2. Address critical issues promptly with patch releases
3. Update documentation based on user feedback
4. Plan next release based on roadmap and user requests
