# IMS IT Ticketing System

## Current Implementation

The IMS IT Ticketing System consists of:

- **AdminPortal.html**: The administrator portal for managing IT support tickets. It includes the admin dashboard, ticket details, timeline, filters, search, reports, and CSV/Excel/PDF export functionality.
- **ticket-modal.js**: JavaScript components for the ticket modal interface, including ticket details view and activity timeline.
- **API Backend**: PHP-based REST API in the `api/` directory for authentication, ticket management, file uploads, and dashboard statistics.
- **Database**: MySQL/MariaDB database schema for storing tickets, admin users, and activity logs.

The system is designed for LAN deployment with a PHP backend and MySQL/MariaDB database. The admin portal connects to the API endpoints for ticket operations and data persistence.

## Architecture

### Frontend Components

- **AdminPortal.html**: Main admin interface with:
  - Dashboard counters and statistics
  - Search and filter controls
  - Ticket list table with sorting
  - Ticket details modal with tabs
  - Technician actions and assignment
  - Activity timeline
  - Report export actions

- **ticket-modal.js**: Modal components including:
  - TicketDetails: Display ticket information and edit form
  - TicketTimeline: Show activity history
  - TimelineItem: Individual timeline event renderer
  - TicketModal: Modal container with tab navigation

### Backend API

The API is organized into modules:

- `api/auth.php`: Admin authentication (login/logout)
- `api/config.php`: Central configuration and helper functions
- `api/database.php`: Database connection utilities
- `api/dashboard/stats.php`: Dashboard statistics
- `api/tickets/`: Ticket management endpoints
  - `create.php`: Create new ticket
  - `delete.php`: Delete ticket
  - `get.php`: Get single ticket
  - `list.php`: List tickets with pagination and filters
  - `timeline.php`: Get ticket activity timeline
  - `update.php`: Update ticket details
  - `upload.php`: Handle file uploads

## Admin Access

Admin users are stored in the `AdminUsers` database table. For initial setup, create an admin user directly in the database or through a setup script.

Default admin credentials (change these in production):

- Username: `admin`
- Password: Set a strong password during initial setup

The system uses server-side password hashing with bcrypt or Argon2id for secure password storage. Sessions are managed with HTTP-only cookies and proper session configuration.

## Workstation Detection

The system captures the computer name for each ticket. For Windows environments, consider implementing one of these LAN-safe options for automatic workstation detection:

- Windows Integrated Authentication with server-side identity resolution
- A lightweight local workstation agent
- A PowerShell launcher that opens the page with a signed workstation token
- Active Directory lookup that resolves the current Windows user and registered device

The stored field is `ComputerName`, matching values such as `IMS-PC-014`. If automatic detection is not implemented, users can manually enter their computer name when submitting tickets.

## Backend API Shape

The system implements the following API endpoints:

- `POST /api/auth/login`: Admin authentication and session creation
- `POST /api/auth/logout`: Session removal
- `POST /api/tickets/create`: Create employee ticket (no employee account required)
- `GET /api/tickets/list`: Admin-only list with search and filters
- `GET /api/tickets/get`: Admin-only ticket details
- `POST /api/tickets/update`: Admin-only status, assignment, and notes update
- `POST /api/tickets/delete`: Delete ticket
- `GET /api/tickets/timeline`: Get ticket activity timeline
- `POST /api/tickets/upload`: Handle file uploads
- `GET /api/dashboard/stats`: Dashboard statistics

## Database

The system uses MySQL or MariaDB as the database. See the following schema files:

- `database/ims-tickets-mysql.sql`: Primary MySQL/MariaDB schema
- `database/it-ticketing-schema.sql`: SQL Server schema reference (for adaptation)

Tables:

- `Tickets`: Stores ticket information (employee, computer, department, category, priority, status, description, assignment, etc.)
- `AdminUsers`: Stores administrator accounts with hashed passwords
- `TicketLogs`: Stores activity timeline for each ticket (status changes, notes, assignments, etc.)

Search indexes are included for ticket number, employee, computer, department, category, status, and date filtering to support efficient queries.

## Deployment Notes

The production system should run only on the office LAN behind IIS, Apache, or Nginx. The frontend (AdminPortal.html) and API are served by the same internal web server.

### File Uploads

- Store uploaded files outside the web root (e.g., `/var/uploads/ims-tickets/`)
- Use generated filenames (UUIDs or timestamps) to prevent conflicts
- Store only the file path in the database, not the file content
- Implement file type validation and size limits
- Set appropriate file permissions on the upload directory

### Security Considerations

- Enable HTTPS in production
- Use secure, HTTP-only session cookies
- Implement proper CORS configuration if frontend and API are on different ports
- Keep the application behind the corporate firewall
- Regularly update PHP and database software
- Audit admin access and permissions periodically
- Implement rate limiting on API endpoints
- Log security-relevant events for audit trails

### Access Control

- No employee login is required for ticket submission
- Only IT administrators should receive accounts
- Admin users are managed through the AdminUsers table
- Implement role-based access control if needed for different admin levels
