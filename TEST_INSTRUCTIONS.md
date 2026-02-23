# Testing Instructions for Habesha House Rental System

## Pre-Testing Setup

### 1. Start XAMPP Services
1. Open XAMPP Control Panel
2. Click "Start" for Apache
3. Click "Start" for MySQL
4. Verify both show "Running" status

### 2. Setup Database
1. Open browser and go to: `http://localhost/phpmyadmin`
2. Click "New" to create database OR select existing "users" database
3. If database exists, click on it and select all tables, then click "Drop"
4. Click "Import" tab
5. Click "Choose File" and select `database.sql` from project folder
6. Click "Go" button at bottom
7. Verify you see success message
8. Click on "users" database in left sidebar
9. Verify these tables exist:
   - users (should have 7 rows)
   - houses (should have 8 rows)
   - contacts (should be empty)

### 3. Verify Project Location
- Project should be at: `C:\xampp\htdocs\habesha-house-rental\`
- Verify `uploads` folder exists (create if missing)

## Testing Scenarios

### Test 1: Homepage and Search
**URL**: `http://localhost/habesha-house-rental/`

**Expected Results**:
- ✓ Page loads without errors
- ✓ Hero section displays with Ethiopian colors (green, yellow, red)
- ✓ Statistics show: Total Properties, Available Now, Trusted Landlords
- ✓ Search form displays with 4 fields
- ✓ 8 property cards display in grid
- ✓ Each card shows image, title, location, price, features
- ✓ Amharic text displays correctly

**Test Search**:
1. Enter "Bole" in Location field → Click Search
   - Should show only Bole properties
2. Enter "20000" in Max Price → Click Search
   - Should show properties under 20,000 ETB
3. Select "apartment" in Property Type → Click Search
   - Should show only apartments

### Test 2: User Registration
**URL**: `http://localhost/habesha-house-rental/register.php`

**Test Tenant Registration**:
1. Select "Find a place to rent (Tenant)"
2. Fill in:
   - Full Name: Test Tenant
   - Username: test_tenant
   - Email: tenant@test.com
   - Phone: 0911111111
   - Password: password123
   - Confirm Password: password123
3. Click "Create Account"
4. **Expected**: Success message, can login immediately

**Test Landlord Registration**:
1. Select "List my property for rent (Landlord)"
2. Fill in:
   - Full Name: Test Landlord
   - Username: test_landlord
   - Email: landlord@test.com
   - Phone: 0922222222
   - Password: password123
   - Confirm Password: password123
3. Click "Create Account"
4. **Expected**: Success message saying "pending approval"

### Test 3: Login - Admin
**URL**: `http://localhost/habesha-house-rental/login.php`

**Credentials**: admin / password

**Expected Results**:
- ✓ Redirects to: `admin/dashboard.php`
- ✓ Shows "Admin Dashboard" heading
- ✓ Displays 6 statistics cards
- ✓ Shows pending landlord approvals (if any)
- ✓ Shows recent users list
- ✓ Quick action buttons work

**Test Admin Actions**:
1. If there's a pending landlord, click "Approve"
   - Should show success message
   - Landlord should disappear from pending list
2. Logout and try logging in as that landlord
   - Should now work

### Test 4: Login - Landlord
**URL**: `http://localhost/habesha-house-rental/login.php`

**Credentials**: abebe_t / password

**Expected Results**:
- ✓ Redirects to: `landlord/dashboard.php`
- ✓ Shows "Welcome, Abebe Tadesse!" heading
- ✓ Displays 4 statistics cards
- ✓ Shows recent inquiries (if any)
- ✓ Shows landlord's properties
- ✓ Quick action buttons work

**Test Add Property**:
1. Click "Add New Property" button
2. Fill in:
   - Title: Test Property
   - Location: Test Area, Addis Ababa
   - Monthly Rent: 15000
   - Property Type: Apartment
   - Bedrooms: 2
   - Bathrooms: 1
   - Area: 800
   - Description: This is a test property
3. Upload an image (optional)
4. Click "Add Property"
5. **Expected**: Success message, property appears in dashboard

**Test Manage Properties**:
1. Click "Manage Properties"
2. Should see all landlord's properties
3. Click "View" on any property
   - Should show property details page
4. Click "Edit" on any property
   - May show "page not found" (not implemented yet - OK)
5. Click "Delete" on test property
   - Should ask for confirmation
   - After confirm, property should be deleted

### Test 5: Login - Tenant
**URL**: `http://localhost/habesha-house-rental/login.php`

**Credentials**: hana_g / password

**Expected Results**:
- ✓ Redirects to: `tenant/dashboard.php`
- ✓ Shows "Welcome, Hana Girma!" heading
- ✓ Shows quick action buttons
- ✓ Shows "My Property Inquiries" section
- ✓ Shows tips for finding home

**Test Contact Landlord**:
1. Click "Search Properties" or "Browse Properties"
2. Click "View Details" on any property
3. Click "Contact Landlord" button
4. **Expected**: Redirects to contact form
5. Fill in:
   - Phone: 0911111111
   - Message: "Hello, I am interested in this property. When can I view it?"
6. Click "Send Message"
7. **Expected**: Success message
8. Go back to tenant dashboard
9. **Expected**: Message appears in "My Property Inquiries"

### Test 6: Property Details Page
**URL**: Click any property from homepage

**Expected Results**:
- ✓ Large property image displays
- ✓ Title, location, price display correctly
- ✓ Status badge shows (Available/Rented)
- ✓ Feature icons show (beds, baths, sqft, type)
- ✓ Full description displays
- ✓ Landlord information sidebar shows
- ✓ Contact button works (if logged in as tenant)
- ✓ Login prompt shows (if not logged in)

### Test 7: Logout
**From any logged-in page**:

1. Click username dropdown in navigation
2. Click "Logout"
3. **Expected**: 
   - Redirects to homepage
   - Shows "You have been logged out successfully" message
   - Navigation shows "Login" and "Register" buttons

### Test 8: CSS and Styling
**Check on all pages**:

**Expected**:
- ✓ Ethiopian colors display (green #2c5530, yellow #ffa500, red #ff6b35)
- ✓ Amharic text displays in yellow color
- ✓ Navigation bar is green with white text
- ✓ Buttons have proper colors (primary=red, secondary=gray, success=green)
- ✓ Cards have shadows and hover effects
- ✓ Forms are centered and styled
- ✓ Footer displays with 4 columns
- ✓ No broken images or missing styles

### Test 9: JavaScript Functionality
**Test on various pages**:

1. **Form Validation**:
   - Try submitting empty forms → Should show validation
   - Try mismatched passwords → Should show error

2. **Image Upload**:
   - Select image in add property form
   - Should show preview below file input

3. **Alerts Auto-hide**:
   - Success/error messages should fade after 5 seconds

4. **Delete Confirmation**:
   - Click delete button → Should ask "Are you sure?"

5. **Phone Formatting**:
   - Enter phone number → Should format to Ethiopian format

### Test 10: Error Handling

**Test Invalid URLs**:
- `http://localhost/habesha-house-rental/house-details.php?id=999`
  - Should redirect to homepage
- `http://localhost/habesha-house-rental/contact-landlord.php?house_id=999`
  - Should redirect to homepage

**Test Unauthorized Access**:
- Logout, then try: `http://localhost/habesha-house-rental/landlord/dashboard.php`
  - Should redirect to login page
- Login as tenant, then try: `http://localhost/habesha-house-rental/admin/dashboard.php`
  - Should redirect to homepage

## Common Issues and Solutions

### Issue: "Database connection failed"
**Solution**:
- Check MySQL is running in XAMPP
- Verify database name is "users" in config.php
- Re-import database.sql

### Issue: "Table 'users.houses' doesn't exist"
**Solution**:
- Database not imported correctly
- Drop all tables and re-import database.sql

### Issue: Images not uploading
**Solution**:
- Create `uploads` folder in project root
- Check folder permissions (should be writable)

### Issue: Page shows blank or white screen
**Solution**:
- Check Apache error log in XAMPP
- Enable PHP error display in php.ini
- Check for PHP syntax errors

### Issue: CSS not loading (page looks plain)
**Solution**:
- Check SITE_URL in includes/config.php
- Should be: `http://localhost/habesha-house-rental`
- Clear browser cache

### Issue: Can't login with demo accounts
**Solution**:
- Verify database was imported correctly
- Check users table has 7 rows
- Password for all demo accounts is: `password`

## Success Criteria

All tests pass if:
- ✓ All pages load without errors
- ✓ All user types can login and access their dashboards
- ✓ Properties display correctly with images and styling
- ✓ Search functionality works
- ✓ Landlords can add and manage properties
- ✓ Tenants can contact landlords
- ✓ Admin can approve landlords
- ✓ Ethiopian theme colors display correctly
- ✓ Forms validate and submit properly
- ✓ No database errors appear

## Test Report Template

```
Date: _______________
Tester: _______________

Test Results:
[ ] Test 1: Homepage and Search - PASS / FAIL
[ ] Test 2: User Registration - PASS / FAIL
[ ] Test 3: Login - Admin - PASS / FAIL
[ ] Test 4: Login - Landlord - PASS / FAIL
[ ] Test 5: Login - Tenant - PASS / FAIL
[ ] Test 6: Property Details - PASS / FAIL
[ ] Test 7: Logout - PASS / FAIL
[ ] Test 8: CSS and Styling - PASS / FAIL
[ ] Test 9: JavaScript - PASS / FAIL
[ ] Test 10: Error Handling - PASS / FAIL

Issues Found:
1. _______________
2. _______________
3. _______________

Overall Status: PASS / FAIL
```

## Next Steps After Testing

If all tests pass:
1. Document any additional features you want to add
2. Consider implementing missing pages (edit-house.php, profile.php)
3. Add more sample data for demonstration
4. Prepare presentation/demo for your project

If tests fail:
1. Note which specific test failed
2. Check error messages in browser console
3. Check Apache/PHP error logs
4. Review FIXES_APPLIED.md for troubleshooting
5. Verify all files are in correct locations
