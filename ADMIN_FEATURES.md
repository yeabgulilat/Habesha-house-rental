# Admin Features Documentation

## Overview

The admin panel provides comprehensive system management capabilities for the Habesha House Rental system.

## Admin Dashboard

**URL**: `admin/dashboard.php`

### Features:
- System statistics overview (6 cards)
- Pending landlord approvals
- Recent users list
- Quick action buttons

### Statistics Displayed:
1. Total Tenants
2. Total Landlords
3. Pending Approvals
4. Total Properties
5. Available Properties
6. Total Messages

## Manage Users

**URL**: `admin/manage-users.php`

### Features:

#### User Statistics
- Total Users
- Total Tenants
- Total Landlords
- Pending Users
- Blocked Users

#### Filtering Options
- Filter by Role (Tenant, Landlord, Admin)
- Filter by Status (Active, Pending, Blocked)
- Search by Username, Email, or Full Name

#### User Actions
- **Activate**: Change user status to active
- **Block**: Block a user from accessing the system
- **Delete**: Permanently remove a user (except admins)

#### User Table Columns
- ID
- Username
- Full Name
- Email
- Phone
- Role (with color coding)
- Status (Active/Pending/Blocked)
- Join Date
- Action Buttons

### Important Notes:
- Admin accounts cannot be modified or deleted
- Deleting a user also deletes their properties and messages
- Blocked users cannot login

## Manage Properties

**URL**: `admin/manage-houses.php`

### Features:

#### Property Statistics
- Total Properties
- Available Properties
- Rented Properties
- Maintenance Properties
- Average Price

#### Filtering Options
- Filter by Status (Available, Rented, Maintenance)
- Filter by Type (Apartment, House, Villa, Studio)
- Search by Title, Location, or Landlord Name

#### Property Actions
- **View**: Open property details page
- **Mark as Available**: Change status to available
- **Mark as Rented**: Change status to rented
- **Mark as Maintenance**: Change status to maintenance
- **Delete**: Permanently remove property

#### Property Table Columns
- ID
- Image (thumbnail)
- Title (with bed/bath count)
- Location
- Price
- Property Type
- Landlord Name & Username
- Status (with color coding)
- Listed Date
- Action Buttons

### Important Notes:
- Deleting a property also deletes related messages
- Property images are displayed as thumbnails
- Can view full property details in new tab

## System Settings

**URL**: `admin/system-settings.php`

### Features:

#### System Overview
- Total Users
- Total Properties
- Total Messages
- New Users (last 7 days)
- New Properties (last 7 days)

#### Site Settings (Demo)
- Site Name (read-only)
- Site URL (from config)
- Admin Email
- Properties Per Page
- Allow New User Registration (checkbox)
- Require Landlord Approval (checkbox)

#### System Maintenance
- **Database Information**
  - Database name
  - Host
  - Tables list
  - PHP version

- **Maintenance Actions**
  - Clear System Cache
  - Backup Database
  - View System Logs (link)

- **Storage Information**
  - Upload directory path
  - Max upload file size
  - Max POST size

#### Quick Links
- Manage Users
- Manage Properties
- View Dashboard
- View Site (opens in new tab)

### Important Notes:
- Settings are demo only (not saved to database in this version)
- Maintenance actions show success messages but are simulated
- In production, these would perform actual operations

## Access Control

### Requirements:
- Must be logged in as admin
- Uses `requireRole('admin')` function
- Non-admin users are redirected to homepage

### Security:
- Session-based authentication
- Role verification on every page
- SQL injection protection via prepared statements
- XSS protection via htmlspecialchars()

## Navigation

### From Admin Dashboard:
- Manage Users → `manage-users.php`
- Manage Properties → `manage-houses.php`
- System Settings → `system-settings.php`

### Back Navigation:
- All pages have "Back to Dashboard" button
- Breadcrumb-style navigation

## Color Coding

### User Roles:
- **Admin**: Purple (#6f42c1)
- **Landlord**: Blue (#007bff)
- **Tenant**: Green (#28a745)

### User Status:
- **Active**: Green (#28a745)
- **Pending**: Yellow (#ffc107)
- **Blocked**: Red (#dc3545)

### Property Status:
- **Available**: Green (#28a745)
- **Rented**: Red (#dc3545)
- **Maintenance**: Yellow (#ffc107)

## Responsive Design

All admin pages are responsive and work on:
- Desktop (optimal)
- Tablet (good)
- Mobile (functional)

## Error Handling

### User Actions:
- Confirmation dialogs for destructive actions
- Success messages after operations
- Error messages if operations fail

### Data Validation:
- Server-side validation
- SQL injection protection
- XSS prevention

## Performance

### Optimizations:
- Efficient SQL queries with JOINs
- Prepared statements for security and speed
- Minimal database calls
- Indexed columns for fast searches

## Future Enhancements

Potential improvements for production:

1. **User Management**
   - Bulk actions (activate/block multiple users)
   - Export user list to CSV
   - User activity logs
   - Email notifications

2. **Property Management**
   - Bulk status updates
   - Property analytics
   - Featured property selection
   - Property verification system

3. **System Settings**
   - Actual settings storage in database
   - Email configuration
   - Payment gateway settings
   - Theme customization

4. **Reporting**
   - Revenue reports
   - User growth charts
   - Property performance metrics
   - Export reports to PDF

5. **Security**
   - Two-factor authentication
   - IP-based access control
   - Audit logs
   - Session timeout settings

## Testing Checklist

### Manage Users:
- [ ] Can view all users
- [ ] Filtering works correctly
- [ ] Search finds users
- [ ] Can activate pending users
- [ ] Can block active users
- [ ] Can delete non-admin users
- [ ] Admin accounts are protected
- [ ] Statistics update correctly

### Manage Properties:
- [ ] Can view all properties
- [ ] Filtering works correctly
- [ ] Search finds properties
- [ ] Can change property status
- [ ] Can delete properties
- [ ] Property images display
- [ ] View button opens details
- [ ] Statistics update correctly

### System Settings:
- [ ] Statistics display correctly
- [ ] Settings form displays
- [ ] Maintenance actions work
- [ ] Database info is accurate
- [ ] Quick links work
- [ ] System info displays

## Troubleshooting

### Common Issues:

**Problem**: Can't access admin pages
- **Solution**: Make sure you're logged in as admin (username: admin, password: password)

**Problem**: Users/Properties not displaying
- **Solution**: Check database has data, verify database connection

**Problem**: Actions not working
- **Solution**: Check for JavaScript errors, verify form submissions

**Problem**: Statistics showing 0
- **Solution**: Verify database has records, check SQL queries

## Demo Account

**Username**: admin  
**Password**: password

Use this account to test all admin features.

## Support

For issues or questions:
1. Check FIXES_APPLIED.md for known issues
2. Review TEST_INSTRUCTIONS.md for testing procedures
3. Check PROJECT_STATUS.md for system status
4. Review database.sql for data structure

---

**Last Updated**: January 16, 2026  
**Status**: Fully Functional  
**Version**: 1.0
