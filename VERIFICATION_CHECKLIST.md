# Verification Checklist - Habesha House Rental

Use this checklist to verify everything is working correctly.

## Pre-Flight Checks

### XAMPP Setup
- [ ] XAMPP is installed
- [ ] Apache service is running (green in XAMPP)
- [ ] MySQL service is running (green in XAMPP)
- [ ] Can access phpMyAdmin at http://localhost/phpmyadmin

### Project Files
- [ ] Project folder is at: C:\xampp\htdocs\habesha-house-rental\
- [ ] uploads/ folder exists
- [ ] database.sql file exists
- [ ] All PHP files are present

### Database Setup
- [ ] Database 'users' exists in phpMyAdmin
- [ ] Table 'users' exists with 7 rows
- [ ] Table 'houses' exists with 8 rows
- [ ] Table 'contacts' exists (may be empty)

## Core Functionality Tests

### Homepage (index.php)
- [ ] Page loads without errors
- [ ] Hero section displays with Ethiopian colors
- [ ] Statistics show (Total Properties, Available, Landlords)
- [ ] Search form displays
- [ ] 8 property cards display
- [ ] Each card shows: image, title, location, price, features
- [ ] "View Details" buttons work
- [ ] Amharic text displays in yellow

### User Registration (register.php)
- [ ] Page loads
- [ ] Can select Tenant or Landlord role
- [ ] Form validates required fields
- [ ] Password confirmation works
- [ ] Tenant registration creates active account
- [ ] Landlord registration creates pending account
- [ ] Success message displays

### Login System (login.php)
- [ ] Page loads
- [ ] Can login with: admin / password
- [ ] Can login with: abebe_t / password
- [ ] Can login with: hana_g / password
- [ ] Admin redirects to admin/dashboard.php
- [ ] Landlord redirects to landlord/dashboard.php
- [ ] Tenant redirects to tenant/dashboard.php
- [ ] Invalid credentials show error
- [ ] Pending account shows appropriate message

### Admin Dashboard (admin/dashboard.php)
- [ ] Requires admin login
- [ ] Shows 6 statistics cards
- [ ] Displays pending landlord approvals
- [ ] Shows recent users list
- [ ] Quick action buttons work
- [ ] Can approve pending landlords
- [ ] Can reject pending landlords

### Landlord Dashboard (landlord/dashboard.php)
- [ ] Requires landlord login
- [ ] Shows 4 statistics cards
- [ ] Displays recent inquiries
- [ ] Shows landlord's properties
- [ ] Quick action buttons work
- [ ] "Add New Property" button works
- [ ] "Manage Properties" button works

### Add Property (landlord/add-house.php)
- [ ] Requires landlord login
- [ ] Form displays all fields
- [ ] Can enter property details
- [ ] Can select property type
- [ ] Can upload image
- [ ] Form validates required fields
- [ ] Success message displays
- [ ] Property appears in dashboard

### Manage Properties (landlord/manage-houses.php)
- [ ] Requires landlord login
- [ ] Shows all landlord's properties
- [ ] Each property shows: image, title, location, price, status
- [ ] "View" button works
- [ ] "Delete" button asks for confirmation
- [ ] Delete removes property
- [ ] Empty state shows if no properties

### Tenant Dashboard (tenant/dashboard.php)
- [ ] Requires tenant login
- [ ] Shows quick action buttons
- [ ] Displays "My Property Inquiries"
- [ ] Shows sent messages (if any)
- [ ] "Search Properties" button works
- [ ] Tips section displays

### Property Details (house-details.php)
- [ ] Shows large property image
- [ ] Displays title, location, price
- [ ] Shows status badge
- [ ] Displays feature icons (beds, baths, sqft, type)
- [ ] Shows full description
- [ ] Landlord info sidebar displays
- [ ] "Contact Landlord" button works (if logged in as tenant)
- [ ] Login prompt shows (if not logged in)
- [ ] "Back to Search" button works

### Contact Landlord (contact-landlord.php)
- [ ] Requires tenant login
- [ ] Shows property details at top
- [ ] Contact form displays
- [ ] Can enter phone number
- [ ] Can enter message
- [ ] Form validates message field
- [ ] Success message displays
- [ ] Message appears in tenant dashboard
- [ ] Tips section displays

### Logout (logout.php)
- [ ] Destroys session
- [ ] Redirects to homepage
- [ ] Shows logout success message
- [ ] Navigation shows Login/Register buttons

## Search Functionality

### Location Search
- [ ] Enter "Bole" → Shows only Bole properties
- [ ] Enter "Addis" → Shows Addis Ababa properties
- [ ] Enter "xyz" → Shows "No properties found"

### Price Search
- [ ] Enter "20000" → Shows properties ≤ 20,000 ETB
- [ ] Enter "10000" → Shows properties ≤ 10,000 ETB
- [ ] Enter "50000" → Shows all properties

### Property Type Search
- [ ] Select "Apartment" → Shows only apartments
- [ ] Select "House" → Shows only houses
- [ ] Select "Studio" → Shows only studios
- [ ] Select "Villa" → Shows only villas

### Combined Search
- [ ] Location + Price works
- [ ] Location + Type works
- [ ] Price + Type works
- [ ] All three filters work together

## Styling and UI

### Colors
- [ ] Navigation bar is green (#2c5530)
- [ ] Primary buttons are red/orange (#ff6b35)
- [ ] Amharic text is yellow (#ffa500)
- [ ] Success messages are green
- [ ] Error messages are red
- [ ] Ethiopian flag colors visible

### Layout
- [ ] Navigation bar spans full width
- [ ] Content is centered (max-width: 1100px)
- [ ] Cards have shadows
- [ ] Buttons have hover effects
- [ ] Forms are styled consistently
- [ ] Footer displays properly

### Typography
- [ ] Headings are clear and readable
- [ ] Body text is legible
- [ ] Amharic text displays correctly
- [ ] Font sizes are appropriate
- [ ] Line spacing is comfortable

### Images
- [ ] Default house image displays
- [ ] Uploaded images display correctly
- [ ] Images maintain aspect ratio
- [ ] No broken image icons

## JavaScript Functionality

### Form Validation
- [ ] Empty required fields show error
- [ ] Email format is validated
- [ ] Password match is checked
- [ ] Phone number is formatted
- [ ] Price accepts only numbers

### Interactive Elements
- [ ] Delete confirmation dialog appears
- [ ] Image preview shows on file select
- [ ] Alerts auto-hide after 5 seconds
- [ ] Dropdown menus work
- [ ] Mobile menu toggle works (if on mobile)

### User Experience
- [ ] Forms provide immediate feedback
- [ ] Buttons show hover states
- [ ] Links are clearly clickable
- [ ] Navigation is intuitive
- [ ] Error messages are helpful

## Security Checks

### Access Control
- [ ] Can't access admin dashboard as tenant
- [ ] Can't access landlord dashboard as tenant
- [ ] Can't access tenant dashboard as landlord
- [ ] Logout required pages redirect to login
- [ ] Invalid URLs redirect appropriately

### Data Validation
- [ ] SQL injection attempts fail
- [ ] XSS attempts are escaped
- [ ] File upload validates type
- [ ] Form data is sanitized
- [ ] Passwords are hashed

## Error Handling

### Invalid URLs
- [ ] /house-details.php?id=999 → Redirects
- [ ] /contact-landlord.php?house_id=999 → Redirects
- [ ] /nonexistent.php → Shows 404

### Database Errors
- [ ] Connection failure shows message
- [ ] Query errors don't expose SQL
- [ ] Missing data handled gracefully

### User Errors
- [ ] Wrong password shows error
- [ ] Duplicate username shows error
- [ ] Empty forms show validation
- [ ] Invalid email shows error

## Performance

### Page Load Times
- [ ] Homepage loads < 2 seconds
- [ ] Dashboard loads < 2 seconds
- [ ] Property details loads < 2 seconds
- [ ] Search results load < 2 seconds

### Database Queries
- [ ] No duplicate queries
- [ ] Queries use prepared statements
- [ ] Foreign keys work correctly
- [ ] Indexes are utilized

## Browser Compatibility

Test in multiple browsers:
- [ ] Chrome: All features work
- [ ] Firefox: All features work
- [ ] Edge: All features work
- [ ] Safari: All features work (if available)

## Mobile Responsiveness

Test on mobile or resize browser:
- [ ] Navigation adapts to mobile
- [ ] Cards stack vertically
- [ ] Forms are usable
- [ ] Text is readable
- [ ] Buttons are tappable

## Documentation

### Files Present
- [ ] README.md exists
- [ ] INSTALLATION.md exists
- [ ] FIXES_APPLIED.md exists
- [ ] TEST_INSTRUCTIONS.md exists
- [ ] QUICK_START.md exists
- [ ] PROJECT_STATUS.md exists
- [ ] This checklist exists

### Documentation Quality
- [ ] Instructions are clear
- [ ] Examples are provided
- [ ] Troubleshooting included
- [ ] Demo accounts listed
- [ ] File structure documented

## Final Verification

### Critical Path Test
1. [ ] Start XAMPP
2. [ ] Import database
3. [ ] Access homepage
4. [ ] Login as landlord
5. [ ] Add property
6. [ ] Logout
7. [ ] Login as tenant
8. [ ] Search properties
9. [ ] View property details
10. [ ] Contact landlord
11. [ ] Check tenant dashboard
12. [ ] Logout
13. [ ] Login as admin
14. [ ] View statistics
15. [ ] Logout

### Overall Assessment
- [ ] All core features work
- [ ] No critical errors
- [ ] Styling is consistent
- [ ] User experience is smooth
- [ ] Documentation is complete
- [ ] Ready for demonstration

## Sign-Off

**Tested By**: _______________  
**Date**: _______________  
**Overall Status**: PASS / FAIL  

**Issues Found**: _______________  
**Notes**: _______________  

---

## Quick Reference

**Demo Accounts** (all use password: `password`)
- Admin: admin
- Landlord: abebe_t
- Tenant: hana_g

**URLs**
- Homepage: http://localhost/habesha-house-rental
- Login: http://localhost/habesha-house-rental/login.php
- phpMyAdmin: http://localhost/phpmyadmin

**Database**
- Name: users
- Tables: users, houses, contacts

**Support Files**
- Quick Setup: QUICK_START.md
- Detailed Testing: TEST_INSTRUCTIONS.md
- Fixes Applied: FIXES_APPLIED.md
- Project Status: PROJECT_STATUS.md
