# Habesha House Rental System

**Student Project - Software Engineering 3rd Year**

A simple web-based house rental system for Ethiopian properties built with PHP, MySQL, HTML, CSS, and JavaScript.

## Project Overview

This system allows tenants to search for rental properties and landlords to list their houses. It includes user authentication, property management, and basic messaging between tenants and landlords.

## Features

### For Tenants
- Browse available rental properties
- Search by location, price, and property type
- View detailed property information
- Contact landlords through messaging system
- User dashboard to track inquiries

### For Landlords
- Register and list rental properties
- Upload property images
- Manage property listings (add, edit, delete)
- View and respond to tenant inquiries
- Dashboard with property statistics

### For Administrators
- Approve/reject landlord registrations
- Manage users and properties
- System overview and statistics
- User management panel

## Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Server**: Apache (XAMPP)
- **Styling**: Custom CSS (no frameworks)

## Installation Instructions

### Prerequisites
- XAMPP (Apache + MySQL + PHP)
- Web browser
- Text editor

### Setup Steps

1. **Install XAMPP**
   - Download and install XAMPP from https://www.apachefriends.org/
   - Start Apache and MySQL services

2. **Setup Project**
   ```bash
   # Copy project to XAMPP htdocs folder
   Copy habesha-house-rental folder to C:\xampp\htdocs\
   ```

3. **Create Database**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Import the database.sql file
   - Or run the SQL commands manually

4. **Configure Database Connection**
   - Open includes/config.php
   - Update database credentials if needed (default: root/no password)

5. **Set Permissions**
   - Make sure uploads/ folder is writable
   - Create uploads/ folder if it doesn't exist

6. **Access the System**
   - Open browser and go to: http://localhost/habesha-house-rental
   - Use demo accounts to test functionality

## Demo Accounts

| Role | Username | Password | Description |
|------|----------|----------|-------------|
| Admin | admin | password | System administrator |
| Landlord | abebe_t | password | Sample landlord account |
| Tenant | hana_g | password | Sample tenant account |

## Project Structure

```
habesha-house-rental/
├── admin/                  # Admin panel files
│   ├── dashboard.php
│   └── approve-user.php
├── landlord/              # Landlord dashboard files
│   ├── dashboard.php
│   └── add-house.php
├── tenant/                # Tenant dashboard files
│   └── dashboard.php
├── includes/              # Common PHP files
│   ├── config.php         # Database connection
│   ├── header.php         # Common header
│   └── footer.php         # Common footer
├── assets/                # Static assets
│   ├── css/
│   │   └── style.css      # Main stylesheet
│   ├── js/
│   │   └── main.js        # JavaScript functions
│   └── images/            # Site images
├── uploads/               # User uploaded images
├── index.php              # Homepage
├── login.php              # User login
├── register.php           # User registration
├── house-details.php      # Property details page
├── contact-landlord.php   # Contact form
├── logout.php             # Logout functionality
├── database.sql           # Database schema and sample data
└── README.md              # This file
```

## Database Schema

### Tables
- **users**: User accounts (tenants, landlords, admin)
- **houses**: Property listings
- **contacts**: Messages between tenants and landlords

### Key Relationships
- Houses belong to landlords (users)
- Contacts link tenants, landlords, and houses

## Features Implemented

✅ User registration and authentication  
✅ Role-based access control (tenant/landlord/admin)  
✅ Property listing and search  
✅ Image upload for properties  
✅ Messaging system between users  
✅ Admin approval system for landlords  
✅ Responsive design  
✅ Basic form validation  
✅ Ethiopian phone number formatting  

## Known Limitations

- Basic security implementation (suitable for learning)
- No email notifications
- Simple file upload (no advanced validation)
- Basic search functionality
- No payment integration
- Limited admin features

## Future Improvements

- Email notification system
- Advanced search filters
- Property image gallery
- Online payment integration
- Mobile app version
- Advanced admin reporting
- Property rating system

## Testing

1. **User Registration**: Test with different roles
2. **Property Listing**: Add properties as landlord
3. **Search Function**: Test various search criteria
4. **Messaging**: Send messages between users
5. **Admin Functions**: Approve/reject users

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check XAMPP MySQL is running
   - Verify database credentials in config.php

2. **Image Upload Not Working**
   - Check uploads/ folder exists and is writable
   - Verify file permissions

3. **Page Not Found**
   - Ensure project is in htdocs folder
   - Check Apache is running

4. **Login Issues**
   - Verify database is imported correctly
   - Check demo account credentials

## Academic Notes

This project demonstrates:
- Basic web development concepts
- PHP and MySQL integration
- User authentication and sessions
- File upload handling
- Responsive web design
- Database design principles

**Developed by**: [Your Name]  
**Course**: Software Engineering  
**Year**: 3rd Year  
**Institution**: [Your University]  

## License

This is a student project for educational purposes only.