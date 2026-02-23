# Debug Steps for Manage Properties Page

## Issues Fixed ✅

### 1. **Removed All Amharic Text**
- ✅ Fixed `includes/header.php` - Removed Amharic from navigation
- ✅ Fixed `index.php` - Removed all Amharic text from hero section, search form, and property listings
- ✅ All UI is now English-only

### 2. **Fixed Non-Working Buttons**
- ✅ Created `landlord/edit-house.php` - Edit property functionality
- ✅ Created `landlord/messages.php` - View all messages functionality  
- ✅ Created `profile.php` - User profile management
- ✅ Created `forgot-password.php` - Password reset functionality
- ✅ Created `about.php`, `contact.php`, `terms.php` - Fixed footer links

### 3. **Fixed Authentication Issues**
- ✅ Replaced `requireRole()` function calls with direct authentication checks
- ✅ Fixed all files that were using the problematic `requireRole()` function:
  - `landlord/manage-houses.php`
  - `landlord/dashboard.php`
  - `landlord/add-house.php`
  - `tenant/dashboard.php`
  - `admin/dashboard.php`
  - `admin/approve-user.php`
  - `admin/system-settings.php`
  - `admin/test-users.php`
  - `admin/manage-users.php`
  - `contact-landlord.php`

## Debugging the Blank Page Issue

If you're still seeing a blank page when clicking "Manage Properties", try these steps:

### Step 1: Test with Simple Version
1. Go to: `http://localhost/habesha-house-rental/landlord/simple-manage.php`
2. This is a simplified version without complex styling
3. If this works, the issue is with CSS/styling
4. If this doesn't work, the issue is with PHP/database

### Step 2: Test Authentication
1. Go to: `http://localhost/habesha-house-rental/landlord/test-manage.php`
2. This will show you exactly what's happening with authentication
3. It will tell you if you're logged in, what role you have, and if the database query works

### Step 3: Check PHP Errors
1. Enable PHP error reporting by adding this to the top of `landlord/manage-houses.php`:
```php
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### Step 4: Check Browser Console
1. Open browser Developer Tools (F12)
2. Check the Console tab for JavaScript errors
3. Check the Network tab to see if CSS/JS files are loading

### Step 5: Check Database
1. Make sure you're logged in as a landlord user
2. Check if the `houses` table exists in your database
3. Check if there are any properties in the database for your user

## Common Issues and Solutions

### Issue: Blank White Page
**Possible Causes:**
- PHP fatal error (check error logs)
- Missing database connection
- User not logged in as landlord
- CSS not loading properly

**Solutions:**
1. Check PHP error logs
2. Test with `simple-manage.php`
3. Verify you're logged in as a landlord
4. Check browser console for errors

### Issue: "Access Denied" or Redirect Loop
**Possible Causes:**
- User role not set correctly
- Session issues
- Authentication problems

**Solutions:**
1. Check your user role in the database
2. Clear browser cookies/session
3. Re-login to the application

### Issue: CSS Not Loading
**Possible Causes:**
- CSS file path incorrect
- CSS variables not defined
- Browser caching old CSS

**Solutions:**
1. Hard refresh browser (Ctrl+F5)
2. Check CSS file path in header.php
3. Verify CSS variables are defined

## Files Created for Testing

1. **`landlord/test-manage.php`** - Debug authentication and database
2. **`landlord/simple-manage.php`** - Simple version without complex styling
3. **`DEBUG_STEPS.md`** - This file with debugging instructions

## Next Steps

1. Try accessing the test files first
2. If test files work, the main file should work too
3. If you still see issues, check the specific error messages
4. Make sure you're logged in as a landlord user (not tenant or admin)

## Database Requirements

Make sure your database has:
- `users` table with proper roles ('landlord', 'tenant', 'admin')
- `houses` table with landlord_id foreign key
- User logged in with role = 'landlord'

## Contact for Support

If you're still having issues:
1. Check what the test files show
2. Look at browser console errors
3. Check PHP error logs
4. Verify database structure and data