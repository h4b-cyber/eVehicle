# Magerwa Vehicle Tracking Management System

An enterprise-level Vehicle Tracking Management System built for Rwanda's Public Bonded Warehouse (Magerwa). This system enables administrators to manage clients, vehicles, and vehicle assignments with a modern, responsive dashboard.

## Features

### Authentication
- Admin registration and login with secure password hashing
- Session-based authentication with inactivity timeout
- CSRF protection on all forms
- Role-based access control

### Dashboard
- Statistics cards showing:
  - Total Clients
  - Total Vehicles
  - Total Assigned Vehicles
  - Total Administrators
- Recent activities section
- Quick action buttons

### Client Management
- Complete CRUD operations
- Search and filtering
- Pagination
- Unique national ID validation
- Client details page

### Vehicle Management
- Complete CRUD operations
- Unique chassis number validation
- Manufacture year and price validation
- Search and filtering
- Pagination
- Vehicle details page

### Vehicle Assignment
- Link vehicles to clients
- Generate unique plate numbers
- One vehicle per assignment
- Search and filtering
- Assignment history

### Records Listing
- Complete vehicle assignment records
- Advanced search
- Sorting by multiple columns
- Pagination
- Export to Excel
- Export to PDF
- Print functionality

## Technology Stack

- **Backend**: Native PHP with PDO
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, Bootstrap 5
- **JavaScript**: Vanilla JS with Chart.js for analytics
- **Security**: Password hashing, PDO prepared statements, XSS/CSRF prevention

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- A web server (Apache, Nginx, etc.)

### Step 1: Create Database
1. Open your MySQL client or phpMyAdmin
2. Import the database schema:
   ```bash
   mysql -u root -p < database/magerwa_vehicle_tracking.sql
   ```

### Step 2: Configure Database Connection
1. Edit `config/database.php`
2. Update database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', 'your_password');
   define('DB_NAME', 'magerwa_vehicle_tracking');
   ```

### Step 3: Set Permissions
```bash
chmod 755 /path/to/eVehicle
chmod 644 /path/to/eVehicle/*.php
```

### Step 4: Access the Application
Open your browser and navigate to:
```
http://localhost/eVehicle/
```

## Project Structure

```
vehicle-tracking-system/
├── config/
│   └── database.php              # Database configuration
├── auth/
│   ├── login.php                 # Admin login page
│   ├── register.php              # Admin registration page
│   ├── logout.php                # Logout handler
│   └── auth_check.php            # Authentication middleware
├── dashboard/
│   └── dashboard.php             # Main dashboard
├── clients/
│   ├── index.php                 # List all clients
│   ├── create.php                # Add new client
│   ├── edit.php                  # Edit client
│   ├── view.php                  # View client details
│   └── delete.php                # Delete client
├── vehicles/
│   ├── index.php                 # List all vehicles
│   ├── create.php                # Add new vehicle
│   ├── edit.php                  # Edit vehicle
│   ├── view.php                  # View vehicle details
│   └── delete.php                # Delete vehicle
├── assignments/
│   ├── index.php                 # List all assignments
│   ├── create.php                # Create new assignment
│   └── delete.php                # Delete assignment
├── records/
│   └── index.php                 # View all records with export
├── includes/
│   ├── header.php                # HTML header
│   ├── navbar.php                # Navigation bar
│   ├── sidebar.php               # Sidebar menu
│   └── footer.php                # HTML footer
├── assets/
│   ├── css/
│   │   └── style.css             # Custom styles
│   ├── js/
│   │   └── script.js             # Custom JavaScript
│   └── images/                   # Image assets
├── database/
│   └── magerwa_vehicle_tracking.sql  # Database schema
└── index.php                     # Main entry point
```

## Database Schema

### Admins Table
- `id`: Primary key
- `names`: Administrator full names
- `email`: Unique email address
- `phone`: Phone number
- `national_id`: Unique national ID
- `password`: Hashed password
- `created_at`: Registration timestamp

### Clients Table
- `id`: Primary key
- `names`: Client full names
- `national_id`: Unique national ID
- `telephone`: Contact number
- `address`: Physical address
- `created_at`: Registration timestamp

### Vehicles Table
- `id`: Primary key
- `chassis_number`: Unique chassis number
- `manufacturer_company`: Vehicle manufacturer
- `manufacture_year`: Year of manufacture
- `price`: Vehicle price
- `model_name`: Vehicle model
- `created_at`: Registration timestamp

### Vehicle Assignments Table
- `id`: Primary key
- `client_id`: Reference to clients table
- `vehicle_id`: Reference to vehicles table (unique per vehicle)
- `plate_number`: Unique registration plate number
- `assigned_at`: Assignment timestamp

## Security Features

- ✅ PDO Prepared Statements for SQL injection prevention
- ✅ Password hashing using bcrypt (password_hash)
- ✅ Password verification (password_verify)
- ✅ CSRF token protection on all forms
- ✅ XSS prevention using htmlspecialchars()
- ✅ Session-based authentication
- ✅ Session timeout after 30 minutes of inactivity
- ✅ Route protection on all admin pages
- ✅ Input validation on server-side
- ✅ Output escaping on all user data

## Default Admin Account

After importing the database, you can create a new admin account through the registration page at:
```
http://localhost/eVehicle/auth/register.php
```

## Key Functions

### escape($string)
Escapes output to prevent XSS attacks using `htmlspecialchars()`

### likeEscape($string)
Properly escapes LIKE query parameters to prevent wildcard injection

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## Responsive Design

The application is fully responsive and works on:
- Desktop devices
- Tablets
- Mobile devices

## Export Formats

### Excel Export
Exports all records to an Excel (.xlsx) file using XLSX.js library

### PDF Export
Exports all records to a PDF file using html2pdf.js library

### Print
Sends records to the printer in a formatted layout

## File Upload Limits

Currently, the system does not support file uploads. The application stores all data in the MySQL database.

## Troubleshooting

### Database Connection Error
- Verify MySQL server is running
- Check database credentials in `config/database.php`
- Ensure database user has proper permissions

### Session Not Working
- Verify session.save_path is writable
- Check PHP session settings in php.ini
- Clear browser cookies

### Styling Issues
- Clear browser cache (Ctrl+Shift+Delete)
- Check if `assets/css/style.css` is accessible
- Verify Bootstrap CDN is loading

## Performance Tips

1. Use indexes on frequently searched columns (already implemented)
2. Enable query caching in MySQL
3. Implement pagination for large datasets (already implemented)
4. Use HTTPS in production

## Future Enhancements

- [ ] Two-factor authentication
- [ ] Email notifications
- [ ] API integration
- [ ] Mobile app
- [ ] Dashboard analytics
- [ ] Batch imports
- [ ] Custom reports
- [ ] Audit logs

## License

This project is proprietary software owned by Magerwa.

## Support

For support and inquiries, contact the development team at support@magerwa.rw

## Version History

- **v1.0** (2024) - Initial release with core functionality

---

**Last Updated**: June 2024
