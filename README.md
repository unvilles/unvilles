# Dance Festival Website

A complete PHP and SQL-based website for managing dance festivals, built with security and responsive design in mind.

## Features

- **User Registration & Authentication**: Secure registration and login system with password hashing
- **User Dashboard**: Personal dashboard for managing profiles, ensembles, and applications
- **Admin Panel**: Complete admin interface for managing users, festivals, and applications
- **Ensemble Management**: Create and manage dance groups/ensembles
- **Festival Applications**: Apply for festivals and track application status
- **Search Functionality**: Search for users and ensembles
- **Responsive Design**: Mobile-friendly interface that works on all devices

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)

## Installation

### 1. Database Setup

1. Create a MySQL database named `dance_festival`
2. Import the database schema:

```bash
mysql -u root -p dance_festival < database.sql
```

Or run the SQL commands in `database.sql` through phpMyAdmin or similar tool.

### 2. Configuration

Edit `includes/config.php` to match your database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'dance_festival');
define('DB_USER', 'root');
define('DB_PASS', 'your_password');
```

### 3. File Permissions

Ensure the web server has read access to all files.

### 4. Access the Site

Open your browser and navigate to your server URL.

## Default Admin Account

After importing the database, you can log in as admin:

- **Username**: `admin`
- **Email**: `admin@dancefestival.com`
- **Password**: `admin123`

**⚠️ Important**: Change the default admin password immediately after first login!

## Directory Structure

```
/workspace
├── admin/                  # Admin panel pages
│   ├── index.php          # Admin dashboard
│   ├── users.php          # User management
│   ├── festivals.php      # Festival management
│   ├── applications.php   # Application management
│   └── search.php         # Admin search
├── css/
│   └── style.css          # Main stylesheet
├── js/
│   └── main.js            # JavaScript functions
├── includes/
│   ├── config.php         # Database & app configuration
│   ├── functions.php      # Core functions
│   ├── header.php         # Site header template
│   ├── footer.php         # Site footer template
│   └── sidebar.php        # Dashboard sidebar
├── applications.php       # User applications page
├── dashboard.php          # User dashboard
├── database.sql           # Database schema
├── ensembles.php          # Ensemble management
├── festival-view.php      # Festival details page
├── festivals.php          # Festivals listing
├── index.php              # Homepage
├── login.php              # Login page
├── logout.php             # Logout handler
├── profile.php            # User profile page
├── register.php           # Registration page
└── search.php             # Search page
```

## Security Features

- **Password Hashing**: Uses PHP's `password_hash()` with bcrypt
- **CSRF Protection**: Token-based CSRF protection on all forms
- **SQL Injection Prevention**: Prepared statements with PDO
- **XSS Protection**: Output sanitization with `htmlspecialchars()`
- **Session Security**: HTTP-only cookies and strict session mode
- **Role-based Access**: Separate user and admin roles

## Database Tables

- `users` - User accounts and authentication
- `profiles` - User profile information
- `ensembles` - Dance groups/teams
- `festivals` - Festival events
- `applications` - Festival registrations
- `participants` - Individual participants in applications

## Usage Guide

### For Users

1. Register an account
2. Complete your profile
3. Create an ensemble (dance group)
4. Browse available festivals
5. Submit applications for festivals
6. Track application status in dashboard

### For Administrators

1. Log in with admin credentials
2. Access admin panel from dashboard
3. Manage festivals (create, edit, delete)
4. Review and approve/reject applications
5. View and manage users
6. Search across users and ensembles

## Customization

### Changing Colors

Edit CSS variables in `css/style.css`:

```css
:root {
    --primary-color: #9c27b0;
    --secondary-color: #ff4081;
    /* ... other colors */
}
```

### Adding New Features

All core functions are in `includes/functions.php`. Add new functions there and call them from your pages.

## Support

For issues or questions, please check the code comments or contact the development team.

## License

This project is open-source and available for educational and commercial use.
