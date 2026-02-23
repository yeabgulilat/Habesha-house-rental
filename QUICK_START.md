# Quick Start Guide - Habesha House Rental

## 5-Minute Setup

### Step 1: Start XAMPP (1 minute)
1. Open XAMPP Control Panel
2. Click "Start" next to Apache
3. Click "Start" next to MySQL
4. Wait for both to show green "Running" status

### Step 2: Import Database (2 minutes)
1. Open browser: `http://localhost/phpmyadmin`
2. Click "Import" tab
3. Click "Choose File" → Select `database.sql`
4. Click "Go" button
5. Wait for "Import has been successfully finished"

### Step 3: Access Application (1 minute)
1. Open browser: `http://localhost/habesha-house-rental`
2. You should see the homepage with properties

### Step 4: Test Login (1 minute)
Try any of these accounts:

**Admin**: admin / password
**Landlord**: abebe_t / password  
**Tenant**: hana_g / password

## That's It!

Your application is now running. See TEST_INSTRUCTIONS.md for detailed testing.

## Quick Troubleshooting

**Problem**: Can't access the site
- **Check**: Is Apache running in XAMPP?
- **Check**: Is the URL correct? `http://localhost/habesha-house-rental`

**Problem**: Database errors
- **Check**: Is MySQL running in XAMPP?
- **Check**: Did you import database.sql?
- **Check**: Does "users" database exist in phpMyAdmin?

**Problem**: Can't login
- **Check**: Did database import successfully?
- **Check**: Are you using correct password: `password`

**Problem**: No styling/looks plain
- **Check**: Is SITE_URL correct in includes/config.php?
- **Check**: Do CSS files exist in assets/css/?

## Demo Accounts

All demo accounts use password: `password`

| Username | Password | Role | Description |
|----------|----------|------|-------------|
| admin | password | Admin | Full system access |
| abebe_t | password | Landlord | Has 6 properties listed |
| selam_h | password | Landlord | Has 2 properties listed |
| kebede_m | password | Landlord | Has 0 properties |
| hana_g | password | Tenant | Can search and contact |
| meron_a | password | Tenant | Can search and contact |
| daniel_w | password | Tenant | Can search and contact |

## Quick Feature Test

### As Landlord (abebe_t / password):
1. Login → See dashboard with statistics
2. Click "Add New Property" → Fill form → Submit
3. Click "Manage Properties" → See all your properties
4. Click "View" on any property → See details

### As Tenant (hana_g / password):
1. Login → See dashboard
2. Click "Search Properties" → Browse listings
3. Click "View Details" on any property
4. Click "Contact Landlord" → Send message
5. Go to dashboard → See your sent messages

### As Admin (admin / password):
1. Login → See admin dashboard
2. View system statistics
3. See pending landlord approvals (if any)
4. Approve/reject landlords

## File Structure

```
habesha-house-rental/
├── admin/              # Admin panel
├── landlord/           # Landlord features
├── tenant/             # Tenant features
├── includes/           # Config and common files
├── assets/             # CSS, JS, images
├── uploads/            # User uploaded images
├── database.sql        # Database schema
├── index.php           # Homepage
├── login.php           # Login page
├── register.php        # Registration
└── house-details.php   # Property details
```

## What's Working

✓ User registration and login
✓ Role-based dashboards (admin, landlord, tenant)
✓ Property listing and search
✓ Image upload for properties
✓ Contact/messaging between tenants and landlords
✓ Admin approval for landlords
✓ Ethiopian theme with Amharic text
✓ Responsive design
✓ Form validation

## What's Not Implemented (By Design)

These are intentionally not implemented for this student project:

- Email notifications
- Edit property functionality
- Profile page
- Advanced search filters
- Payment integration
- Property image gallery
- Rating/review system
- About/Contact/Terms pages

## Need Help?

1. Check TEST_INSTRUCTIONS.md for detailed testing
2. Check FIXES_APPLIED.md for what was fixed
3. Check INSTALLATION.md for detailed setup
4. Check README.md for project overview

## Project Info

- **Type**: Student Project
- **Course**: Software Engineering 3rd Year
- **Tech Stack**: PHP, MySQL, HTML, CSS, JavaScript
- **Server**: Apache (XAMPP)
- **Database**: MySQL
- **Theme**: Ethiopian House Rental

## Success Indicators

Your setup is successful if:
- Homepage loads and shows 8 properties
- You can login with demo accounts
- Each role redirects to correct dashboard
- Properties display with images
- Search functionality works
- Forms submit without errors
- Ethiopian colors (green, yellow, red) display
- Amharic text shows in yellow

## Next Steps

After successful setup:
1. Test all features using TEST_INSTRUCTIONS.md
2. Add your own properties as landlord
3. Test messaging between tenant and landlord
4. Customize for your needs
5. Prepare demo/presentation

---

**Ready to start?** Just follow Steps 1-4 above and you'll be running in 5 minutes!
