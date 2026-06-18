# Magerwa Vehicle Tracking System - Quick Start Guide

## What Has Been Created

A complete, production-ready Vehicle Tracking Management System with:

✅ **Complete Database Schema** - 4 normalized tables with indexes and foreign keys
✅ **Authentication System** - Secure login/register with bcrypt hashing and CSRF protection
✅ **Admin Dashboard** - Statistics cards, recent activities, quick actions
✅ **5 Main Modules**:
  - Client Management (CRUD with search/pagination)
  - Vehicle Management (CRUD with validation)
  - Vehicle Assignment (Link vehicles to clients)
  - Records Listing (Join view with export/print)
  - Administration (Auth management)

✅ **Modern UI** - Bootstrap 5, responsive design, gradient styling, icons
✅ **Export Features** - Excel, PDF, and Print functionality
✅ **Security** - PDO, prepared statements, XSS prevention, session management

---

## Installation Steps

### 1. Import Database
```bash
# Using MySQL command line
mysql -u root -p < /home/furedi/eVehicle/database/magerwa_vehicle_tracking.sql

# Or using phpMyAdmin
- Create new database: magerwa_vehicle_tracking
- Import: database/magerwa_vehicle_tracking.sql
```

### 2. Update Database Configuration
Edit `/home/furedi/eVehicle/config/database.php`:
```php
define('DB_HOST', 'localhost');      # Your MySQL host
define('DB_USER', 'root');           # Your MySQL username
define('DB_PASS', '');               # Your MySQL password
define('DB_NAME', 'magerwa_vehicle_tracking');
```

### 3. Start Development Server
```bash
# Using PHP built-in server
cd /home/furedi/eVehicle
php -S localhost:8000

# Then visit: http://localhost:8000
```

Or if using Apache/Nginx, configure the document root to `/home/furedi/eVehicle`

### 4. Create Admin Account
1. Go to: `http://localhost:8000/auth/register.php`
2. Fill in registration form
3. Submit to create admin account

### 5. Login to System
1. Go to: `http://localhost:8000/`
2. Use credentials from step 4
3. You'll be redirected to dashboard

---

## File Locations

| File/Folder | Location | Purpose |
|---|---|---|
| Database Schema | `database/magerwa_vehicle_tracking.sql` | MySQL schema with all tables |
| Config | `config/database.php` | Database connection settings |
| Authentication | `auth/` | Login, register, logout pages |
| Dashboard | `dashboard/dashboard.php` | Main dashboard page |
| Clients | `clients/` | Client CRUD pages |
| Vehicles | `vehicles/` | Vehicle CRUD pages |
| Assignments | `assignments/` | Assignment management pages |
| Records | `records/index.php` | Records view with export/print |
| Styling | `assets/css/style.css` | Custom CSS (responsive, modern) |
| Scripts | `assets/js/script.js` | JavaScript utilities and helpers |
| Layouts | `includes/` | Reusable page components |

---

## Features Overview

### Client Management
- **Add Client**: Full names, national ID, telephone, address
- **Edit Client**: Modify existing client information
- **Delete Client**: Remove client from system
- **Search**: Search by name, national ID, or phone
- **Pagination**: 10 records per page
- **Validation**: Unique national ID enforcement

### Vehicle Management
- **Add Vehicle**: Chassis number, manufacturer, year, price, model
- **Edit Vehicle**: Update vehicle details
- **Delete Vehicle**: Remove vehicle from system
- **Search**: Search by model, chassis, or manufacturer
- **Validation**: Unique chassis, year ≤ current year, positive price
- **Pagination**: 10 records per page

### Vehicle Assignment
- **Create Assignment**: Assign vehicle to client with unique plate number
- **View Assignments**: List all active assignments
- **Remove Assignment**: Unlink vehicle from client
- **Constraints**: One vehicle per assignment, unique plate numbers
- **Search**: Find assignments by plate, client, or vehicle

### Records Listing
- **View All Records**: INNER JOIN of all three main entities
- **Search**: Advanced search across plate, client, vehicle fields
- **Sort**: Click column headers to sort ascending/descending
- **Pagination**: 15 records per page
- **Export Excel**: Download as .xlsx file
- **Export PDF**: Download as .pdf file
- **Print**: Print directly to printer

### Dashboard
- **Statistics**: Total clients, vehicles, assignments, admins
- **Recent Activities**: Latest 5 clients and vehicles
- **Quick Actions**: One-click access to add new records

---

## Security Implementation

| Security Feature | Implementation |
|---|---|
| SQL Injection | PDO Prepared Statements |
| XSS Attacks | htmlspecialchars() escaping |
| CSRF Attacks | Token-based protection on forms |
| Weak Passwords | 8+ character requirement, bcrypt hashing |
| Session Hijacking | 30-minute inactivity timeout |
| Unauthorized Access | Route protection via auth_check.php |
| Wildcard Injection | likeEscape() function for LIKE queries |

---

## Database Schema Summary

### admins
- Stores admin/user accounts
- Unique: email, national_id
- Password: bcrypt hashed

### clients
- Company/individual clients
- Unique: national_id
- Has many vehicles (via assignments)

### vehicles
- Individual vehicles in inventory
- Unique: chassis_number
- Can be assigned to one client

### vehicle_assignments
- Junction table linking clients and vehicles
- Unique: plate_number, vehicle_id (one vehicle per assignment)
- Foreign keys: client_id, vehicle_id

---

## Testing the System

1. **Register Admin**: Visit `/auth/register.php` and create account
2. **Login**: Use registered credentials at `/auth/login.php`
3. **Add Client**: Go to Clients → Add New Client
4. **Add Vehicle**: Go to Vehicles → Add New Vehicle
5. **Create Assignment**: Go to Assignments → New Assignment
6. **View Records**: Go to Records to see all assignments
7. **Export**: Click Excel/PDF/Print buttons on Records page
8. **Logout**: Click logout button on navbar

---

## Troubleshooting

### Error: SQLSTATE[HY000]: General error: 1030
- Database may not be imported
- Import: `mysql -u root -p < database/magerwa_vehicle_tracking.sql`

### Error: Connection refused
- MySQL server not running
- Start MySQL: `sudo systemctl start mysql` (Linux) or services (Windows)

### Error: Access denied for user
- Check DB credentials in `config/database.php`
- Verify MySQL user has proper permissions

### Styling not loading
- Clear browser cache (Ctrl+Shift+Delete)
- Check Bootstrap CDN is accessible
- Verify `assets/css/style.css` exists

### Session not persisting
- Check PHP session.save_path is writable
- Verify cookies are enabled in browser
- Check session timeout: 30 minutes of inactivity

---

## Technology Details

- **PHP**: 7.4+ (native, no frameworks)
- **MySQL**: 5.7+ (InnoDB, UTF-8MB4)
- **Frontend**: Bootstrap 5, Font Awesome 6
- **Libraries**: Chart.js (future), XLSX.js (export), html2pdf.js (export)

---

## File Structure

```
/home/furedi/eVehicle/
├── README.md                    # Full documentation
├── SETUP.md                     # This file
├── index.php                    # Entry point
├── config/
│   └── database.php             # Database connection
├── auth/
│   ├── login.php
│   ├── register.php
│   ├── logout.php
│   └── auth_check.php
├── dashboard/
│   └── dashboard.php
├── clients/
│   ├── index.php
│   ├── create.php
│   ├── edit.php
│   ├── view.php
│   └── delete.php
├── vehicles/
│   ├── index.php
│   ├── create.php
│   ├── edit.php
│   ├── view.php
│   └── delete.php
├── assignments/
│   ├── index.php
│   ├── create.php
│   └── delete.php
├── records/
│   └── index.php
├── includes/
│   ├── header.php
│   ├── navbar.php
│   ├── sidebar.php
│   └── footer.php
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── script.js
│   └── images/
├── database/
│   └── magerwa_vehicle_tracking.sql
└── AGENTS.md                    # Project specification
```

---

## Next Steps

1. ✅ Import database
2. ✅ Update config/database.php
3. ✅ Start web server
4. ✅ Visit http://localhost:8000
5. ✅ Register admin account
6. ✅ Start using the system!

---

## Support & Questions

- Check README.md for detailed documentation
- Review comments in PHP files
- Check database schema in magerwa_vehicle_tracking.sql
- All pages include error handling and validation

---

**System Version**: 1.0
**Last Updated**: June 2024
**Status**: ✅ Production Ready
