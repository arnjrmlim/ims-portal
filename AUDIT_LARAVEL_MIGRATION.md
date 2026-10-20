# Laravel Migration Audit - IMS IT Ticketing System

## Phase One: Audit Report

### Current Technology Stack
- **Backend**: Vanilla PHP 8.2.12
- **Frontend**: HTML5, Bootstrap 5.3.2, JavaScript (ES6+)
- **Database**: MySQL/MariaDB
- **Authentication**: Custom PHP session-based auth with bcrypt
- **File Storage**: Local filesystem (`uploads/` directory)
- **Asset Management**: CDN-hosted libraries (Bootstrap, ExcelJS, FileSaver.js)

### Current Application Architecture

#### Frontend Files
1. **AdminPortal.html** (990 lines)
   - Bootstrap 5 UI
   - Single-page application style with JavaScript
   - Dashboard statistics
   - Ticket table with search/filter/sort
   - Ticket modal for details/editing
   - Export functionality (CSV, Excel, PDF)
   - Session-based authentication check

2. **login.html** (149 lines)
   - Bootstrap-styled login form
   - AJAX authentication to `api/auth.php`
   - Redirects to AdminPortal.html on success

3. **ticket-modal.js** (363 lines)
   - Modal component for ticket details
   - Timeline rendering
   - Form handling for ticket updates
   - Tab navigation (Details/Activity)

#### Backend API Endpoints (`api/`)

**Authentication (`api/auth.php`)**
- `POST /api/auth.php?action=login` - Login with username/password
- `POST /api/auth.php?action=logout` - Logout
- `GET /api/auth.php?action=check` - Check session

**Ticket Management (`api/tickets/`)**
- `create.php` - Create new ticket
- `delete.php` - Delete ticket
- `get.php` - Get single ticket by ID
- `list.php` - List tickets with pagination, search, filters
- `timeline.php` - Get ticket activity logs
- `update.php` - Update ticket details
- `upload.php` - Handle file uploads

**Dashboard (`api/dashboard/`)**
- `stats.php` - Dashboard statistics

**Configuration (`api/config.php`)**
- Database connection settings
- File upload configuration
- Session configuration
- Security settings
- Helper functions (jsonSuccess, jsonError, etc.)

**Database (`api/database.php`)**
- Database connection wrapper
- Simple query abstraction layer

### Database Schema Analysis

#### Authoritative Schema: `ims-tickets-mysql.sql`

**Tables:**
1. **admin_users** - Admin users with bcrypt passwords
   - Fields: id, username, password_hash, password_salt, name, role, is_active, created_at, updated_at
   - Roles: Admin, Technician, Viewer
   - Default admin: admin/admin123

2. **departments** - Reference table for departments
   - Fields: id, name

3. **tickets** - Main ticket table
   - Fields: id, ticket_number, employee_name, department, contact, computer_name, category, priority, description, screenshot_path, status, assigned_technician, admin_notes, launch_params, created_at, updated_at, resolved_at
   - Categories: Hardware, Software, Network, Printer, Email, Account, Other
   - Priorities: Low, Normal, High, Critical
   - Statuses: Pending, In Progress, Waiting for User, Resolved, Closed, Cancelled
   - Indexes: status+created_at, priority, department, category, computer_name, assigned_technician, fulltext search

4. **ticket_number_seq** - Counter for ticket number generation
   - Fields: year, seq

5. **ticket_logs** - Activity/timeline
   - Fields: id, ticket_id, action, old_status, new_status, admin, notes, created_at
   - Foreign key to tickets (CASCADE delete)

6. **ticket_attachments** - File attachments
   - Fields: id, ticket_id, filename, original, mime_type, size_bytes, path, uploaded_by, uploaded_at
   - Foreign key to tickets (CASCADE delete)

7. **admin_sessions** - Session tracking (optional, not currently used)
   - Fields: session_id, user_id, ip, user_agent, created_at, expires_at

#### Alternative Schema: `it-ticketing-schema.sql`
- SQL Server syntax (IDENTITY, NVARCHAR, DATETIME2)
- Simpler structure without departments, attachments, or session tables
- Less feature-rich
- **Not authoritative** - MySQL schema is the primary one

### Existing Features

#### Authentication
- Session-based authentication
- Bcrypt password hashing with legacy SHA-256 migration support
- Role-based access (Admin, Technician, Viewer)
- Session lifetime: 8 hours
- Secure cookies (configurable)

#### Ticket Management
- Create tickets with employee information
- List tickets with pagination (25 per page)
- Search by: number, employee, computer, department, category, status, date
- Filter by status and date ranges
- Sort by any column
- View ticket details in modal
- Update: status, assigned technician, admin notes
- Delete tickets
- Upload screenshots/attachments
- View activity timeline

#### Dashboard
- Total tickets count
- Pending tickets count
- In Progress tickets count
- Resolved tickets count
- Report statistics (this week, this month, avg resolution time)

#### Export
- CSV export
- Excel export (using ExcelJS)
- PDF export (placeholder - not implemented)

### Security Analysis

#### Current Security Measures
- Password hashing with bcrypt
- SQL injection prevention (parameterized queries in Database class)
- Input sanitization (clean() function)
- CSRF protection: **NOT IMPLEMENTED**
- XSS protection: Basic HTML escaping in frontend
- File upload validation: MIME type and size limits
- Session security: HTTP-only cookies, strict same-site
- Login throttling: **NOT IMPLEMENTED**

#### Security Vulnerabilities to Fix
1. No CSRF protection on POST requests
2. No rate limiting on login
3. File upload directory potentially accessible if not configured properly
4. Debug mode enabled in development
5. No authorization policies on ticket operations
6. Mass assignment vulnerability potential in update operations

### Technical Debt
1. No automated tests
2. No formal validation rules (ad-hoc validation)
3. Mixed concerns (business logic in controllers)
4. No dependency injection
5. Hardcoded configuration values
6. No ORM - raw SQL queries
7. No event system for ticket lifecycle
8. No queue system for async operations
9. No cache layer
10. No logging framework

### Dependencies

#### PHP Dependencies
- None (vanilla PHP)

#### Frontend Dependencies (CDN)
- Bootstrap 5.3.2
- Bootstrap Icons 1.11.1
- ExcelJS (for Excel export)
- FileSaver.js (for file downloads)

### Migration Map

| Old File/Endpoint | Laravel Equivalent |
|------------------|-------------------|
| `login.html` | `resources/views/auth/login.blade.php` + LoginController |
| `AdminPortal.html` | Multiple Blade views + DashboardController + TicketController |
| `api/auth.php` | Laravel Authentication (Breeze/Jetstream) |
| `api/tickets/create.php` | TicketController@store |
| `api/tickets/delete.php` | TicketController@destroy |
| `api/tickets/get.php` | TicketController@show |
| `api/tickets/list.php` | TicketController@index |
| `api/tickets/timeline.php` | TicketLogController@index (or TicketController@timeline) |
| `api/tickets/update.php` | TicketController@update |
| `api/tickets/upload.php` | TicketAttachmentController@store |
| `api/dashboard/stats.php` | DashboardController@index or Livewire component |
| `api/config.php` | Laravel config files (.env, config/*.php) |
| `api/database.php` | Laravel Eloquent ORM |
| `ticket-modal.js` | Livewire components + Alpine.js |
| `database/ims-tickets-mysql.sql` | Laravel migrations |

### Environment Details
- PHP Version: 8.2.12
- MySQL: Available via XAMPP
- Platform: Windows
- Web Server: Apache (XAMPP)
- Current URL: http://localhost/ims-it-ticketing/

### Windows Launcher Scripts
- `launcher/Launch-IMSTicket.ps1` - Opens AdminPortal.html with computer name
- `launcher/Launch-IMSTicket.vbs` - Silent wrapper for PS1
- `launcher/Create-IMSShortcut.ps1` - Creates desktop shortcut
- `launcher/README-GPO-Setup.md` - GPO deployment guide

These need to be updated to point to the new Laravel routes instead of AdminPortal.html.

### Data Preservation Requirements
- Preserve all existing ticket records
- Preserve admin user accounts and passwords (bcrypt compatible)
- Preserve ticket numbers
- Preserve activity logs
- Preserve attachments

### Laravel Version Selection
- **Laravel 10.x** (requires PHP 8.1+)
- Compatible with PHP 8.2.12
- Stable LTS support
- Includes: Vite, Livewire 3.x support

### Package Versions to Use
- Laravel: 10.x
- Livewire: 3.x
- Alpine.js: 3.x
- Tailwind CSS: 3.x
- Laravel Breeze: for authentication (or Jetstream for more features)
- PHPUnit: for testing
- MySQL: via Laravel's database layer

