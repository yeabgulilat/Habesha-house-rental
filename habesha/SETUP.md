# Quick Setup Guide

## Step-by-Step Installation

### 1. Install XAMPP
- Download and install XAMPP from https://www.apachefriends.org/
- Start Apache and MySQL from XAMPP Control Panel

### 2. Place Project Files
Copy the entire `habesha` folder to:
- **Windows**: `C:\xampp\htdocs\habesha`
- **Mac**: `/Applications/XAMPP/htdocs/habesha`
- **Linux**: `/opt/lampp/htdocs/habesha`

### 3. Database Setup

**Option A: Auto-Setup (Recommended)**
- Just access the website at `http://localhost/habesha/index.php`
- The system will automatically create the database and tables
- Default admin account will be created automatically

**Option B: Manual Setup**
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Create database: `habesha_rental`
3. Import `database.sql` file
4. Default admin will be created automatically

### 4. Set Folder Permissions

**Windows:**
- Right-click `assets/images` folder
- Properties → Security → Edit
- Allow "Write" permission for Users

**Mac/Linux:**
```bash
chmod 777 assets/images
```

### 5. Access the Application

Open your browser and go to:
```
http://localhost/habesha/index.php
```

### 6. Login as Admin

- **Username**: `admin`
- **Password**: `admin123`

## Default Accounts

### Admin Account
- Username: `admin`
- Password: `admin123`
- Full system access

### Register New Users
- Go to Register page
- Choose role: Landlord or Tenant
- Create account and login

## Testing Checklist

- [ ] Home page loads correctly
- [ ] Can register as landlord
- [ ] Can register as tenant
- [ ] Admin login works (admin/admin123)
- [ ] Can add house as landlord
- [ ] Can upload house images
- [ ] Can browse houses
- [ ] Can filter houses by location/price
- [ ] Can view house details
- [ ] Admin can delete any house
- [ ] Landlord can edit/delete own houses

## Common Issues

### "Database connection failed"
- Ensure MySQL is running in XAMPP
- Check database credentials in `includes/db.php`

### "404 Not Found"
- Verify project is in `htdocs/habesha`
- Check URL: `http://localhost/habesha/index.php`

### Images not uploading
- Check `assets/images` folder permissions
- Verify PHP upload settings in `php.ini`

### Session errors
- Clear browser cookies
- Check PHP session settings

## Project Structure

```
habesha/
├── assets/          # CSS, JS, Images
├── includes/        # PHP includes (db, auth, header, footer)
├── admin/           # Admin dashboard
├── landlord/        # Landlord pages
├── tenant/          # Tenant dashboard
├── index.php        # Home page
├── login.php        # Login page
├── register.php     # Registration
├── houses.php       # Browse houses
└── house-details.php # House details
```

## Need Help?

Check the main `README.md` for detailed documentation.

