# Student Freelancing Hub

## Project Overview

Student Freelancing Hub is a local-business-style website designed to help students develop freelancing skills and connect with professional opportunities. It is built with Core PHP and MySQL without MVC or a PHP framework.

## Business Problem

Students entering freelancing often need practical skill training, mentorship, workspace, client matching, and administrative support. Without these resources, talented students can struggle to turn their skills into real experience and opportunities.

## Proposed Solution

The website provides public information about the hub, its services, and contact options. A secure admin panel allows administrators to manage services and review contact messages.

## Main Features

- Responsive Home, About, Services, and Contact pages
- Contact form with MySQL storage
- Secure admin login with PHP sessions and password verification
- Admin dashboard with service and message totals
- Services Add/Edit/Delete CRUD
- Service image upload, replacement, and deletion
- Contact message management
- MySQL database integration

## Technologies Used

- HTML5
- CSS
- Bootstrap 5
- Bootstrap Icons
- JavaScript
- jQuery
- Core PHP
- MySQL
- XAMPP
- VS Code
- GitHub Copilot

## Database

Database name: `student_freelancing_hub`

Current tables:

- `admins` - administrator login accounts
- `services` - services, icons, descriptions, images, and dates
- `contact_messages` - messages submitted through the contact form

These tables are currently independent and do not use foreign-key relationships.

## Folder Structure

```text
dtan-project/
├── index.php                 # Public home page
├── about.php                 # Public About page
├── services.php              # Public dynamic services page
├── contact.php               # Public contact form
├── db.php                    # MySQLi database connection
├── database.sql              # Database and table setup
├── includes/
│   ├── header.php            # Shared HTML head and asset links
│   ├── navbar.php            # Shared public navigation
│   └── footer.php            # Shared public footer
├── assets/
│   ├── css/style.css         # Website and admin styling
│   ├── js/script.js          # JavaScript and jQuery interactions
│   └── images/               # Hero and uploaded service images
└── admin/
	├── login.php             # Admin login
	├── logout.php            # Admin logout
	├── dashboard.php         # Admin dashboard
	├── services.php          # Service management list
	├── add_service.php       # Add service
	├── edit_service.php      # Edit service
	├── delete_service.php    # Delete service
	├── messages.php          # Contact message management
	└── image_helper.php      # Secure service image handling
```

## Setup Instructions

1. Start Apache and MySQL in XAMPP.
2. Import `database.sql` into phpMyAdmin.
3. Check the database settings in `db.php`.
4. Open the website at [http://localhost/dtan-project/](http://localhost/dtan-project/).
5. Open the admin login at [http://localhost/dtan-project/admin/login.php](http://localhost/dtan-project/admin/login.php).

## AI Tool Usage

GitHub Copilot was used for code assistance, debugging, UI suggestions, content assistance, and implementation support. Generated suggestions were reviewed and tested within the Core PHP project.

## Project Deliverables

- Localhost demo
- Screenshots
- GitHub source code
- MySQL database SQL file
- 3-5 minute demonstration video
- 3-page project report

## Important Security Note

Use a strong administrator password and change any development credentials before production use. Do not publish administrator passwords in this README or in source-control repositories. Remove temporary development tools such as `password.php` before deployment.
