# IMS IT Ticketing System

## Overview

IMS IT Ticketing System is a modern Laravel-based IT support ticketing application designed for LAN deployment. It provides employees with a simple interface to submit IT support requests and administrators with a comprehensive portal to manage, track, and resolve tickets.

## Technology Stack

- **Backend**: Laravel 10.x (PHP 8.1+)
- **Database**: MySQL/MariaDB
- **Frontend**: Blade templates with Tailwind CSS
- **Interactive Components**: Alpine.js
- **Asset Bundling**: Vite
- **Authentication**: Laravel session-based authentication
- **Testing**: PHPUnit

## Features

- Submit employee IT requests without requiring employee accounts
- Admin dashboard with ticket statistics and counters
- Ticket management: create, view, update, and delete tickets
- Ticket status and priority management
- Search and filter tickets by various criteria
- Ticket timeline and activity history
- File attachment support for screenshots
- Secure file storage outside web root
- Windows launcher scripts for easy desktop access
- Responsive web interface with professional IMS branding

## Requirements

- PHP 8.1 or higher
- MySQL or MariaDB 5.7+ or 8.0+
- Composer
- Node.js 16+ and npm (for asset compilation)
- Apache, Nginx, or IIS web server
- XAMPP, WAMP, or similar local development environment (for development)

## Installation

### 1. Clone the Repository

```bash
git clone https://github.com/arnjrmlim/ims-format.git
cd ims-it-ticketing
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Environment Configuration

Copy the example environment file and configure it:

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and configure the following:

```env
APP_NAME="IMS IT Ticketing"
APP_ENV=production
APP_KEY=your-generated-key
APP_DEBUG=false
APP_URL=http://localhost/ims-it-ticketing

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ims_tickets
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password
```

### 4. Database Setup

Create a MySQL/MariaDB database:

```sql
CREATE DATABASE ims_tickets CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Run the migrations to create the database tables:

```bash
php artisan migrate
```

The migrations will:
- Create admin_users table with default admin account (username: `admin`, password: `admin123`)
- Create tickets, ticket_logs, ticket_attachments, and related tables
- Set up proper indexes and foreign key constraints

**Important**: Change the default admin password immediately after first login.

### 5. Build Frontend Assets

Compile the frontend assets for production:

```bash
npm run build
```

For development with hot-reloading:

```bash
npm run dev
```

### 6. Set Permissions

Ensure the following directories are writable by the web server:

```bash
php artisan storage:link
chmod -R 775 storage bootstrap/cache
```

On Windows, ensure IIS/IUSR has write permissions to these directories.

### 7. Configure Web Server

#### Apache (XAMPP)

Place the project in your web server's document root (e.g., `htdocs`). The `public/` directory should be the document root.

Ensure `mod_rewrite` is enabled and `.htaccess` is present in `public/`.

#### IIS

Configure IIS to point to the `public/` directory as the web root. Ensure URL rewriting is enabled via the included `web.config`.

## Windows Launcher Setup

For easy desktop access on Windows machines, use the provided launcher scripts:

```powershell
# Create a desktop shortcut
.\launcher\Create-IMSShortcut.ps1

# Or launch directly
.\launcher\Launch-IMSTicket.ps1
```

**Note**: The launcher URL in `launcher/Launch-IMSTicket.ps1` has been updated to point to the Laravel route: `http://ims-portal/tickets/create`. Update the `$TicketBaseUrl` variable to match your actual deployment URL.

See [launcher/README-GPO-Setup.md](launcher/README-GPO-Setup.md) for GPO deployment instructions.

## Project Structure

```
ims-it-ticketing/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   └── LoginController.php
│   │   │   ├── DashboardController.php
│   │   │   └── TicketController.php
│   │   └── Middleware/
│   ├── Livewire/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Ticket.php
│   │   ├── TicketLog.php
│   │   └── TicketAttachment.php
│   ├── Policies/
│   └── Services/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── legacy/
├── public/
│   └── images/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── layouts/
│       ├── auth/
│       ├── dashboard/
│       ├── tickets/
│       └── livewire/
├── routes/
│   ├── web.php
│   └── api.php
├── storage/
│   └── app/private/
├── tests/
│   ├── Feature/
│   └── Unit/
├── launcher/
├── .env.example
├── .gitignore
├── artisan
├── composer.json
├── package.json
├── phpunit.xml
├── README.md
└── SECURITY.md
```

## API Routes

### Web Routes (Browser)

- `GET /login` - Login page
- `POST /login` - Handle login
- `POST /logout` - Handle logout
- `GET /` or `/dashboard` - Dashboard (requires auth)
- `GET /tickets` - Ticket list (requires auth)
- `GET /tickets/create` - Create ticket form (requires auth)
- `POST /tickets` - Store new ticket (requires auth)
- `GET /tickets/{ticket}` - View ticket details (requires auth)
- `GET /tickets/{ticket}/edit` - Edit ticket form (requires auth)
- `PUT /tickets/{ticket}` - Update ticket (requires auth)
- `DELETE /tickets/{ticket}` - Delete ticket (requires auth)
- `GET /tickets/{ticket}/timeline` - Get ticket timeline (requires auth)
- `POST /tickets/{ticket}/upload` - Upload attachment (requires auth)
- `GET /tickets/{ticket}/download/{attachment}` - Download attachment (requires auth)

### API Routes (JSON)

- `GET /api/tickets` - List tickets (requires Sanctum token)
- `GET /api/tickets/{ticket}` - Get ticket details (requires Sanctum token)
- `POST /api/tickets` - Create ticket (requires Sanctum token)
- `PUT /api/tickets/{ticket}` - Update ticket (requires Sanctum token)
- `DELETE /api/tickets/{ticket}` - Delete ticket (requires Sanctum token)
- `GET /api/tickets/{ticket}/timeline` - Get timeline (requires Sanctum token)
- `POST /api/tickets/{ticket}/upload` - Upload attachment (requires Sanctum token)
- `GET /api/dashboard/stats` - Dashboard statistics (requires Sanctum token)

## Database Schema

### Tables

- **admin_users**: Admin users with bcrypt passwords
  - Fields: id, username, password_hash, password_salt, name, role, is_active, created_at, updated_at
  - Roles: Admin, Technician, Viewer
  - Default admin: admin/admin123 (change immediately)

- **departments**: Reference table for departments
  - Fields: id, name

- **tickets**: Main ticket table
  - Fields: id, ticket_number, employee_name, department, contact, computer_name, category, priority, description, screenshot_path, status, assigned_technician, admin_notes, launch_params, created_at, updated_at, resolved_at
  - Categories: Hardware, Software, Network, Printer, Email, Account, Other
  - Priorities: Low, Normal, High, Critical
  - Statuses: Pending, In Progress, Waiting for User, Resolved, Closed, Cancelled

- **ticket_number_seq**: Counter for ticket number generation
  - Fields: year, seq

- **ticket_logs**: Activity/timeline
  - Fields: id, ticket_id, action, old_status, new_status, admin, notes, created_at
  - Foreign key to tickets (CASCADE delete)

- **ticket_attachments**: File attachments
  - Fields: id, ticket_id, filename, original, mime_type, size_bytes, path, uploaded_by, uploaded_at
  - Foreign key to tickets (CASCADE delete)

- **admin_sessions**: Session tracking
  - Fields: session_id, user_id, ip, user_agent, created_at, expires_at
  - Foreign key to admin_users (CASCADE delete)

## Security Notes

- **Change Default Password**: The default admin password is `admin123`. Change it immediately after first login.
- **Environment Variables**: Never commit `.env` files to version control. Keep production secrets secure.
- **HTTPS**: Enable HTTPS in production and configure secure cookies.
- **File Uploads**: Files are stored in `storage/app/private/tickets/` outside the web root.
- **CSRF Protection**: All state-changing requests are protected by Laravel's CSRF middleware.
- **Input Validation**: All inputs are validated server-side using Laravel's validation rules.
- **SQL Injection**: Laravel's Eloquent ORM uses parameterized queries to prevent SQL injection.
- **XSS Protection**: Blade templates automatically escape output to prevent XSS attacks.
- **Authentication**: Passwords are hashed using bcrypt. Session management uses HTTP-only cookies.
- **Authorization**: Ticket operations are protected by authentication middleware.
- **LAN Only**: This application is designed for internal LAN deployment. Do not expose to the public internet.

## Testing

### Running Tests

The application includes PHPUnit tests for authentication and ticket management.

To run tests, first configure a test database in your `.env`:

```env
DB_CONNECTION=mysql
DB_DATABASE=ims_tickets_test
DB_USERNAME=your_test_db_user
DB_PASSWORD=your_test_db_password
```

Then run the migrations on the test database:

```bash
php artisan migrate --database=mysql_testing
```

Run the test suite:

```bash
php artisan test
```

### Test Coverage

- Authentication tests (login, logout, access control)
- Ticket management tests (CRUD operations, search, filters)
- Authorization tests (unauthenticated access prevention)

## Troubleshooting

### Database Connection Issues

- Verify database credentials in `.env`
- Ensure MySQL/MariaDB service is running
- Check that the database exists and user has proper permissions

### File Upload Failures

- Verify the upload directory exists and is writable: `storage/app/private/tickets/`
- Check PHP upload limits in `php.ini` (upload_max_filesize, post_max_size)
- Ensure the web server has write permissions to storage directories

### Asset Compilation Issues

- Ensure Node.js and npm are installed
- Run `npm install` to install dependencies
- Run `npm run build` for production or `npm run dev` for development

### Session Issues

- Check session configuration in `config/session.php`
- Verify browser cookies are enabled
- Ensure `SESSION_LIFETIME` is appropriate for your use case

### Permissions Issues (Windows)

- Give IIS_IUSR and IIS_IUSRS write permissions to `storage/` and `bootstrap/cache/`
- Or run the application pool under a user with appropriate permissions

## Production Deployment

### Pre-Deployment Checklist

1. Set `APP_ENV=production` and `APP_DEBUG=false` in `.env`
2. Generate a secure `APP_KEY` if not already done
3. Change the default admin password
4. Configure HTTPS and SSL certificates
5. Set up database backups
6. Configure log rotation
7. Set up monitoring and alerts
8. Review and harden security settings

### Optimization Commands

```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev
```

### Backup Strategy

- Regular database backups using `mysqldump` or MySQL backup tools
- Backup the `storage/app/private/` directory for file attachments
- Keep `.env` file backed up securely (separate from code repository)
- Document backup and restore procedures

## Migration from Legacy System

If migrating from the previous vanilla PHP implementation:

1. The Laravel migrations are designed to work with the existing database schema
2. Existing ticket data, user accounts, and attachments will be preserved
3. The legacy SQL files are retained in `database/legacy/` for reference
4. Update Windows launcher scripts to point to the new Laravel routes
5. No data migration should be required if using the same database

See `AUDIT_LARAVEL_MIGRATION.md` for detailed migration documentation.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md) for contribution guidelines.

## License

This project is licensed under the MIT License. See [LICENSE](LICENSE).

## Support

For issues, questions, or support requests, please contact the IT department or open an issue in the repository.
