# Database Setup Guide

## Quick Setup

### Option 1: Import Full Database (Recommended)
1. Copy your complete SQL dump to `config/alumni.sql`
2. Open phpMyAdmin or MySQL command line
3. Create database: `CREATE DATABASE IF NOT EXISTS alumni_portal;`
4. Import the SQL file:
   ```bash
   mysql -u root -p alumni_portal < config/alumni.sql
   ```

### Option 2: Manual Import via phpMyAdmin
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create new database: `alumni_portal`
3. Click on the database
4. Go to "Import" tab
5. Choose your SQL file
6. Click "Go"

## Database Configuration

Update `config/db.php` with your database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'alumni_portal');  // or 'alumni-dumy'
define('DB_USER', 'root');
define('DB_PASS', '');
```

## Database Structure Overview

### Core Tables

#### User Management
- **uap_users** - Admin and SuperAdmin accounts only
- **uap_alumni** - Alumni user accounts
- **uap_partners** - Partner company accounts
- **uap_user_roles** - Role definitions (1=superadmin, 2=admin, 3=alumni, 4=guest, 5=partner)

#### Alumni Information
- **uap_academic_info** - Degree, year graduated, campus, proof documents
- **uap_employment_status** - Current employment status
- **uap_current_jobs** - Current job information
- **uap_alumni_no_counter** - Alumni number sequence tracking

#### Content Management
- **uap_announcements** - System announcements
- **uap_events** - Events and activities
- **uap_careers** - Career opportunities (legacy)
- **uap_documents** - Document request guides

#### Partner System
- **uap_partner_jobs** - Job postings by partners
- **uap_partner_quota** - Monthly job posting quotas

#### System
- **theme_settings** - Theme customization settings
- **uap_contacts** - Contact directory
- **uap_executive_officials** - University officials

### Important Stored Procedures

#### generate_alumni_no
Generates alumni numbers in format: `YYYY-CODE-####`
- Example: `2021-BSIT-0001`

#### manual_generate_alumni_numbers
Batch generates alumni numbers for all approved alumni without numbers

### Important Functions

#### generate_course_code
Maps degree programs to course codes:
- Computer Science → BSCS
- Information Technology → BSIT
- Business → BSB
- Education → BSED
- Engineering → BSENG
- Nursing → BSN
- Other → GEN

### Database Triggers

#### assign_alumni_no_on_approval
Automatically generates alumni_no when alumni status changes to 'approved'

## Verification Queries

### Check if database is set up correctly:

```sql
-- Check all tables exist
SHOW TABLES;

-- Check user roles
SELECT * FROM uap_user_roles;

-- Check if procedures exist
SHOW PROCEDURE STATUS WHERE Db = 'alumni_portal';

-- Check if functions exist
SHOW FUNCTION STATUS WHERE Db = 'alumni_portal';

-- Check if triggers exist
SHOW TRIGGERS;
```

### Test Alumni Number Generation:

```sql
-- Check counter table
SELECT * FROM uap_alumni_no_counter;

-- Check alumni with numbers
SELECT alumni_no, student_no, email, status 
FROM uap_alumni 
WHERE alumni_no IS NOT NULL;
```

## Common Issues

### Issue: Alumni number not generating
**Solution:** Make sure:
1. Alumni status is 'approved'
2. Academic info exists in uap_academic_info
3. Trigger `assign_alumni_no_on_approval` exists
4. Procedure `generate_alumni_no` exists
5. Function `generate_course_code` exists

### Issue: Cannot login
**Solution:** Check:
1. User exists in correct table (uap_users, uap_alumni, or uap_partners)
2. Status is 'approved' (for alumni and partners)
3. is_active = 1
4. Password is hashed correctly

### Issue: Foreign key errors
**Solution:** Import tables in correct order:
1. uap_user_roles (first)
2. uap_alumni
3. uap_academic_info
4. uap_employment_status
5. uap_current_jobs
6. Other tables

## Default Accounts

After importing, you may need to create default accounts:

### Create SuperAdmin:
```sql
INSERT INTO uap_users 
(email, first_name, last_name, password, role_id, is_active) 
VALUES 
('admin@ucc.edu.ph', 'Super', 'Admin', 
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 
 1, 1);
-- Password: password
```

### Create Admin:
```sql
INSERT INTO uap_users 
(email, first_name, last_name, password, role_id, is_active) 
VALUES 
('staff@ucc.edu.ph', 'Admin', 'Staff', 
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 
 2, 1);
-- Password: password
```

## Backup

Always backup your database before making changes:

```bash
mysqldump -u root -p alumni_portal > backup_$(date +%Y%m%d).sql
```

## Migration from Old Structure

If migrating from old uap_users structure:

1. Export existing data
2. Import new structure
3. Run migration script to move alumni from uap_users to uap_alumni
4. Update role_id values
5. Generate alumni numbers for approved alumni

## Support

For issues, check:
1. PHP error logs
2. MySQL error logs
3. Application logs in app/models/guest/debug.log
4. Browser console for JavaScript errors
