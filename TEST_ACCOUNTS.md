# Test Accounts

This document contains the test accounts created by the seeders for development and testing purposes.

## Admin Accounts

### Admin User
- **Email:** admin@example.com
- **Password:** password
- **User Type:** admin
- **Name:** Admin User
- **Phone:** +1234567890

### Super Admin User
- **Email:** superadmin@example.com
- **Password:** password
- **User Type:** admin
- **Name:** Super Admin
- **Phone:** +1234567891

## Customer Accounts

### Customer 1
- **Email:** john.doe@example.com
- **Password:** password
- **User Type:** customer
- **Name:** John Doe
- **Phone:** +1234567892

### Customer 2
- **Email:** jane.smith@example.com
- **Password:** password
- **User Type:** customer
- **Name:** Jane Smith
- **Phone:** +1234567893

### Customer 3
- **Email:** mike.johnson@example.com
- **Password:** password
- **User Type:** customer
- **Name:** Mike Johnson
- **Phone:** +1234567894

### Customer 4
- **Email:** sarah.wilson@example.com
- **Password:** password
- **User Type:** customer
- **Name:** Sarah Wilson
- **Phone:** +1234567895

### Customer 5
- **Email:** david.brown@example.com
- **Password:** password
- **User Type:** customer
- **Name:** David Brown
- **Phone:** +1234567896

## Admin Login

**Admin Login:** Use the main login modal on the homepage

Admins now use the same login modal as regular users. The system will automatically redirect admin users to the admin dashboard after login.

## Admin Routes

The following admin routes are now protected and require admin authentication:

- `/admin/dashboard` - Admin Dashboard
- `/admin/appointment` - Appointment Management
- `/admin/therapist` - Therapist Management
- `/admin/dservice` - Service Management
- `/admin/reports` - Reports
- `/admin/historylogs` - History Logs
- `/admin/backup&restore` - Backup & Restore

## Security Notes

- All admin routes are now protected by the `admin` middleware
- Users must be authenticated and have `user_type = 'admin'` to access admin routes
- Non-admin users will receive a 403 Forbidden error when trying to access admin routes
- Unauthenticated users will be redirected to the login page

## Running Seeders

To create these test accounts, run:

```bash
php artisan db:seed
```

Or to run specific seeders:

```bash
php artisan db:seed --class=AdminSeeder
php artisan db:seed --class=CustomerSeeder
```
