You are a senior Full-Stack Software Engineer and System Architect.

Build a complete enterprise-level Vehicle Tracking Management System for Magerwa (Rwanda's Public Bonded Warehouse) using the specifications below.

## Technology Stack

Backend:

* Native PHP 
* MySQL Database
* PDO Prepared Statements
* Session-based Authentication

Frontend:

* HTML5
* CSS3
* Bootstrap 5
* JavaScript

Architecture:

* Modular MVC-inspired structure
* Responsive design
* Secure coding practices
* Enterprise-level user experience

---

## Project Objective

Develop a secure Vehicle Tracking Management System that enables administrators to:

1. Register and authenticate administrators.
2. Manage clients.
3. Manage vehicles.
4. Link vehicles to clients.
5. Generate unique plate numbers.
6. View all records with pagination.
7. Manage records through a modern dashboard.

Only authenticated administrators should access protected modules.

---

# Functional Requirements

## Module 1: Admin Authentication

### Admin Registration

Allow administrator signup with:

* Full Names
* Email
* Phone Number
* National ID
* Password
* Confirm Password

Requirements:

* Email must be unique.
* National ID must be unique.
* Password must be hashed using password_hash().
* Server-side validation required.
* Display Bootstrap validation messages.

### Admin Login

Allow login using:

* Email
* Password

Requirements:

* Use password_verify().
* Create PHP session after successful login.
* Redirect to dashboard.
* Display invalid login messages.

### Logout

* Destroy session.
* Redirect to login page.

### Route Protection

Every protected page must:

* Verify active session.
* Redirect unauthorized users to login page.

---

## Module 2: Dashboard

Create a professional admin dashboard displaying:

Cards:

* Total Clients
* Total Vehicles
* Total Assigned Vehicles
* Total Administrators

Recent Activities Section:

* Latest registered clients
* Latest registered vehicles

Dashboard UI should be responsive and modern.

---

## Module 3: Client Management

Create complete CRUD functionality.

Fields:

* Full Names
* National ID
* Telephone Number
* Address

Features:

* Add Client
* Edit Client
* Delete Client
* View Client Details
* Search Client
* Pagination

Validation:

* National ID unique.
* Required field validation.

---

## Module 4: Vehicle Management

Create complete CRUD functionality.

Fields:

* Chassis Number
* Manufacturer Company
* Manufacture Year
* Price
* Model Name

Features:

* Add Vehicle
* Edit Vehicle
* Delete Vehicle
* View Vehicle
* Search Vehicle
* Pagination

Validation:

* Chassis Number unique.
* Year cannot exceed current year.
* Price must be positive.

---

## Module 5: Vehicle Assignment

Create a module that links vehicles and clients.

Fields:

* Client
* Vehicle
* Plate Number

Requirements:

* Plate number must be unique.
* One vehicle cannot be assigned twice.
* Dropdowns should load existing clients and vehicles.
* Store assignment date automatically.

Features:

* Assign Vehicle
* View Assignment
* Remove Assignment
* Search Assignment

---

## Module 6: Records Listing

Create a complete listing page displaying:

* Plate Number
* Client Name
* Client Telephone
* Vehicle Model
* Manufacturer
* Chassis Number
* Assignment Date

Use INNER JOIN queries.

Features:

* Search
* Sorting
* Pagination
* Export to PDF
* Export to Excel
* Print Records

---

# Database Design

Create MySQL migration SQL scripts.

Table: admins

Columns:

* id
* names
* email
* phone
* national_id
* password
* created_at

Table: clients

Columns:

* id
* names
* national_id
* telephone
* address
* created_at

Table: vehicles

Columns:

* id
* chassis_number
* manufacturer_company
* manufacture_year
* price
* model_name
* created_at

Table: vehicle_assignments

Columns:

* id
* client_id
* vehicle_id
* plate_number
* assigned_at

Relationships:

* One client can own many vehicles.
* One vehicle can belong to one client assignment.
* Foreign keys required.

---

# Security Requirements

Implement:

* PDO prepared statements
* Password hashing
* Password verification
* Session authentication
* CSRF protection
* Input validation
* Output escaping using htmlspecialchars()
* SQL Injection prevention
* XSS prevention
* Session timeout after inactivity
* Secure logout

---

# UI/UX Requirements

Create a modern enterprise dashboard similar to professional management systems.

Include:

* Sidebar navigation
* Top navbar
* Dashboard cards
* Responsive tables
* Bootstrap modals
* Toast notifications
* Loading indicators
* Search bars
* Pagination controls
* Professional color scheme
* Mobile responsiveness

Sidebar Items:

* Dashboard
* Clients
* Vehicles
* Vehicle Assignment
* Records
* Administrators
* Profile
* Logout

---

# Project Structure

vehicle-tracking-system/

config/

* database.php

auth/

* login.php
* register.php
* logout.php
* auth_check.php

dashboard/

* dashboard.php

clients/

* index.php
* create.php
* edit.php
* delete.php
* view.php

vehicles/

* index.php
* create.php
* edit.php
* delete.php
* view.php

assignments/

* index.php
* create.php
* delete.php

exports/

* export_pdf.php
* export_excel.php

includes/

* header.php
* footer.php
* sidebar.php
* navbar.php

assets/

* css/
* js/
* images/

database/

* magerwa_vehicle_tracking.sql

index.php

---

# Coding Requirements

Generate:

1. Complete database schema.
2. All PHP pages.
3. Bootstrap frontend.
4. Reusable layout components.
5. CRUD operations.
6. Authentication system.
7. Pagination implementation.
8. Search functionality.
9. Validation logic.
10. Secure database connection.
11. Clean code with comments.
12. Production-ready folder structure.

The final solution should be fully functional, responsive, secure, and runnable.

