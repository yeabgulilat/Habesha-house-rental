# Habesha House Rental System

A complete full-stack web application for house rentals in Ethiopia, built with PHP, MySQL, HTML, CSS, and JavaScript.

## Features

- **Three User Roles**: Admin, Landlord, and Tenant
- **Default Admin Account**: Username: `admin`, Password: `admin123`
- **House Listings**: Landlords can add, edit, and delete their house listings
- **Browse & Search**: Tenants can browse houses with filters (location, price range)
- **ETB Currency**: All prices displayed in Ethiopian Birr (ETB)
- **Image Uploads**: Support for house images
- **Role-Based Access Control**: Secure access based on user roles
- **Responsive Design**: Mobile-friendly interface with Habesha-inspired colors

## Technology Stack

- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Backend**: PHP (PDO)
- **Database**: MySQL
- **Server**: XAMPP / Apache

## Installation Instructions

### Prerequisites
- XAMPP (or any PHP/MySQL server)
- Web browser

### Setup Steps

1. **Copy Project to XAMPP**
   - Copy the entire `habesha` folder to `C:\xampp\htdocs\habesha` (Windows) or `/Applications/XAMPP/htdocs/habesha` (Mac)
   - Or create a virtual host pointing to this directory

2. **Create Database**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `habesha_rental`
   - Import the `database.sql` file OR
   - The system will auto-create the database and tables on first run

3. **Configure Database** (if needed)
   - Open `includes/db.php`
   - Update database credentials if different:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_NAME', 'habesha_rental');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     ```

4. **Set Permissions**
   - Ensure `assets/images/` directory is writable (for image uploads)
   - On Windows: Right-click folder → Properties → Security → Allow write access
   - On Linux/Mac: `chmod 777 assets/images/`

5. **Start XAMPP**
   - Start Apache and MySQL from XAMPP Control Panel

6. **Access the Application**
   - Open browser and go to: `http://localhost/habesha/index.php`
   - Login with admin credentials: `admin` / `admin123`

## Default Login Credentials

### Admin Account
- **Username**: `admin`
- **Password**: `admin123`
- **Access**: Full system control, manage all houses and users

### New Users
- Register as **Landlord** to list houses
- Register as **Tenant** to browse and contact landlords

## Project Structure

```
habesha/
├── assets/
│   ├── css/
│   │   └── style.css          # Main stylesheet
│   ├── js/
│   │   └── main.js            # JavaScript functionality
│   └── images/                # House images storage
├── includes/
│   ├── db.php                 # Database connection
│   ├── auth.php               # Authentication functions
│   ├── header.php             # Site header
│   └── footer.php             # Site footer
├── admin/
│   └── dashboard.php          # Admin dashboard
├── landlord/
│   ├── dashboard.php          # Landlord dashboard
│   ├── add-house.php          # Add new house
│   └── my-houses.php          # Manage own houses
├── tenant/
│   └── dashboard.php          # Tenant dashboard
├── index.php                  # Home page
├── houses.php                 # Browse all houses
├── house-details.php          # House details page
├── login.php                  # Login page
├── register.php               # Registration page
├── logout.php                 # Logout handler
├── database.sql               # Database setup SQL
└── README.md                  # This file
```

## Key Features Explained

### Admin Dashboard
- View system statistics (total houses, landlords, tenants)
- Manage all house listings
- Delete inappropriate content
- Full system control

### Landlord Features
- Register and login as landlord
- Add houses with details (title, location, price in ETB, rooms, description)
- Upload house images
- Edit and delete own listings
- View all own houses

### Tenant Features
- Register and login as tenant
- Browse all available houses
- Filter by location and price range
- View detailed house information
- Contact landlords via email or WhatsApp

## Security Features

- ✅ Password hashing (PHP `password_hash()`)
- ✅ Prepared SQL statements (PDO)
- ✅ Session-based authentication
- ✅ Role-based page protection
- ✅ Input validation and sanitization
- ✅ CSRF protection ready (can be enhanced)

## Currency Format

All prices are displayed in **Ethiopian Birr (ETB)** format:
- Example: `ETB 12,500.00 / month`

## Troubleshooting

### Database Connection Error
- Check if MySQL is running in XAMPP
- Verify database credentials in `includes/db.php`
- Ensure database `habesha_rental` exists

### Image Upload Not Working
- Check `assets/images/` folder permissions (must be writable)
- Verify PHP `upload_max_filesize` in php.ini
- Check PHP error logs for details

### Path/404 Errors
- Ensure project is in correct directory (`htdocs/habesha`)
- Check Apache `DocumentRoot` configuration
- Verify `.htaccess` if using URL rewriting

### Session Issues
- Check if PHP sessions are enabled
- Clear browser cookies
- Ensure `session_start()` is called before output

## Notes

- The system automatically creates the default admin account on first run
- Image uploads are stored in `assets/images/` directory
- All form data is validated both client-side (JavaScript) and server-side (PHP)
- The design uses Ethiopian flag colors (green, yellow, red) for Habesha theme

## License

This project is created for educational purposes.

## Support

For issues or questions, please check:
- PHP error logs
- Apache error logs
- Browser console for JavaScript errors

---

**Enjoy using the Habesha House Rental System! 🏠**

