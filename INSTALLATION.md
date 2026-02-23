# Installation Guide - Habesha House Rental

## Step-by-Step Setup Instructions

### 1. Download and Install XAMPP

1. Go to https://www.apachefriends.org/
2. Download XAMPP for Windows
3. Install XAMPP (choose default settings)
4. Start XAMPP Control Panel

### 2. Start Required Services

1. In XAMPP Control Panel, click "Start" for:
   - Apache (web server)
   - MySQL (database)
2. Make sure both show "Running" status

### 3. Setup Project Files

1. Copy the entire `habesha-house-rental` folder
2. Paste it into: `C:\xampp\htdocs\`
3. Final path should be: `C:\xampp\htdocs\habesha-house-rental\`

### 4. Create Database

**Option A: Using phpMyAdmin (Recommended)**
1. Open browser and go to: http://localhost/phpmyadmin
2. Click "Import" tab
3. Choose file: `habesha-house-rental/database.sql`
4. Click "Go" to import

**Option B: Manual Creation**
1. In phpMyAdmin, click "New" to create database
2. Name it: `habesha_house_rental`
3. Copy and paste SQL from `database.sql` file
4. Execute the SQL commands

### 5. Create Uploads Folder

1. Go to `C:\xampp\htdocs\habesha-house-rental\`
2. Create a folder named `uploads` (if not exists)
3. This folder will store uploaded house images

### 6. Test the Installation

1. Open browser
2. Go to: http://localhost/habesha-house-rental
3. You should see the homepage

### 7. Test Login

Use these demo accounts:

**Admin Account:**
- Username: `admin`
- Password: `password`

**Landlord Account:**
- Username: `abebe_t`
- Password: `password`

**Tenant Account:**
- Username: `hana_g`
- Password: `password`

## Troubleshooting

### Problem: "Database connection failed"
**Solution:**
- Make sure MySQL is running in XAMPP
- Check database name is `habesha_house_rental`
- Verify database was imported correctly

### Problem: "Page not found" or 404 error
**Solution:**
- Make sure Apache is running
- Check project is in correct folder: `C:\xampp\htdocs\habesha-house-rental\`
- Try: http://localhost/habesha-house-rental/index.php

### Problem: Images not uploading
**Solution:**
- Create `uploads` folder in project directory
- Make sure folder has write permissions

### Problem: Can't login with demo accounts
**Solution:**
- Make sure database was imported correctly
- Check if users table has data
- Try creating new account through registration

## Project URLs

After successful installation:

- **Homepage**: http://localhost/habesha-house-rental
- **Login**: http://localhost/habesha-house-rental/login.php
- **Register**: http://localhost/habesha-house-rental/register.php
- **Admin Panel**: http://localhost/habesha-house-rental/admin/dashboard.php

## File Permissions

Make sure these folders are writable:
- `uploads/` - for house images
- `includes/` - for configuration files

## Next Steps

1. Login with demo accounts to explore features
2. Register new users to test registration
3. Add new properties as landlord
4. Test search and messaging features
5. Use admin panel to manage users

## Support

If you encounter issues:
1. Check XAMPP services are running
2. Verify database connection
3. Check file paths and permissions
4. Review error messages in browser

This is a student project for learning purposes. For production use, additional security measures would be needed.