# Database Migrations

## Overview
This directory contains all database migration files for the Alumni Portal system. Each migration is numbered and should be run in order.

## Migration Files

### Core System
1. **001_create_user_roles_table.sql** - User roles (superadmin, admin, alumni, guest, partner)
2. **002_create_alumni_table.sql** - Main alumni table
3. **002b_create_degree_programs_table.sql** - Degree programs reference table
4. **003_create_academic_info_table.sql** - Alumni academic information
5. **004_create_employment_tables.sql** - Employment status and current jobs
6. **005_create_alumni_number_system.sql** - Alumni number counter system
7. **006_create_alumni_procedures.sql** - Stored procedures for alumni numbers
8. **007_create_alumni_trigger.sql** - Auto-generate alumni_no on approval
9. **008_create_users_table.sql** - Admin and SuperAdmin accounts
10. **009_create_partners_tables.sql** - Partner system (companies, jobs, quotas)
11. **010_create_content_tables.sql** - Announcements, events, careers, documents
12. **011_create_system_tables.sql** - Theme, contacts, officials, city, industry
13. **012_create_views.sql** - Database views for reporting

## Running Migrations

### Option 1: Run All Migrations (Recommended)
```bash
php database/run_migrations.php
```

### Option 2: Run Individual Migration
```bash
mysql -u root -p alumni_portal < database/migrations/001_create_user_roles_table.sql
```

### Option 3: Import via phpMyAdmin
1. Open phpMyAdmin
2. Select your database
3. Go to "Import" tab
4. Select migration file
5. Click "Go"
6. Repeat for each migration in order

## Migration Order

**IMPORTANT:** Migrations must be run in numerical order due to foreign key dependencies:

```
001 → User Roles (required by all user tables)
002 → Alumni (requires user_roles)
002b → Degree Programs (standalone reference table)
003 → Academic Info (requires alumni, degree_programs)
004 → Employment Tables (requires alumni)
005 → Alumni Number System (requires alumni, academic_info, degree_programs)
006 → Alumni Procedures (requires 005)
007 → Alumni Trigger (requires 005, 006)
008 → Users Table (requires user_roles)
009 → Partners Tables (requires user_roles)
010 → Content Tables (standalone)
011 → System Tables (requires alumni for theme_settings FK)
012 → Views (requires all tables)
```

## Database Structure

### User Types & Tables
- **SuperAdmin/Admin** → `uap_users` (role_id 1 or 2)
- **Alumni** → `uap_alumni` (role_id 3)
- **Partners** → `uap_partners` (role_id 5)

### Alumni Data Structure
```
uap_alumni (main record)
├── uap_academic_info (degree, year, campus)
├── uap_employment_status (employment status)
└── uap_current_jobs (current job details)
```

### Alumni Number System
- **Format:** `YYYYDDIIII` (Year + Degree ID + Counter)
- **Example:** `202102000**1**` (2021 + degree_id:2 + counter:1)
- **Auto-generated** when alumni status → 'approved'
- **Stored in:** `uap_alumni.alumni_no`
- **See:** `database/ALUMNI_NUMBER_FORMAT.md` for details

### Partner System
```
uap_partners (company accounts)
├── uap_partner_jobs (job postings)
└── uap_partner_quota (monthly posting limits)
```

## Key Features

### Stored Procedures
- `generate_alumni_no(alumni_id, degree_program_id, year_graduated)` - Generate single alumni number
- `manual_generate_alumni_numbers()` - Batch generate for all approved alumni

### Triggers
- `assign_alumni_no_on_approval` - Auto-generate alumni_no on approval

### Views
- `v_active_partner_jobs` - Active job postings with partner info
- `v_admin_dashboard` - Alumni overview for admin
- `v_alumni_directory` - Public alumni directory
- `v_partner_statistics` - Partner job posting statistics

## Verification

After running migrations, verify with:

```sql
-- Check all tables exist
SHOW TABLES;

-- Check roles
SELECT * FROM uap_user_roles;

-- Check procedures
SHOW PROCEDURE STATUS WHERE Db = DATABASE();

-- Check functions
SHOW FUNCTION STATUS WHERE Db = DATABASE();

-- Check triggers
SHOW TRIGGERS;

-- Check views
SHOW FULL TABLES WHERE Table_type = 'VIEW';
```

## Rollback

To rollback (drop all tables):
```sql
DROP VIEW IF EXISTS v_partner_statistics;
DROP VIEW IF EXISTS v_alumni_directory;
DROP VIEW IF EXISTS v_admin_dashboard;
DROP VIEW IF EXISTS v_active_partner_jobs;

DROP TRIGGER IF EXISTS assign_alumni_no_on_approval;
DROP PROCEDURE IF EXISTS manual_generate_alumni_numbers;
DROP PROCEDURE IF EXISTS generate_alumni_no;
DROP FUNCTION IF EXISTS generate_course_code;

DROP TABLE IF EXISTS uap_partner_quota;
DROP TABLE IF EXISTS uap_partner_jobs;
DROP TABLE IF EXISTS uap_partners;
DROP TABLE IF EXISTS uap_job_field;
DROP TABLE IF EXISTS uap_industry;
DROP TABLE IF EXISTS uap_city;
DROP TABLE IF EXISTS uap_executive_officials;
DROP TABLE IF EXISTS uap_contacts;
DROP TABLE IF EXISTS theme_settings;
DROP TABLE IF EXISTS uap_documents;
DROP TABLE IF EXISTS uap_careers;
DROP TABLE IF EXISTS uap_events;
DROP TABLE IF EXISTS uap_announcements;
DROP TABLE IF EXISTS uap_current_jobs;
DROP TABLE IF EXISTS uap_employment_status;
DROP TABLE IF EXISTS uap_academic_info;
DROP TABLE IF EXISTS uap_alumni_no_counter;
DROP TABLE IF EXISTS uap_users;
DROP TABLE IF EXISTS uap_alumni;
DROP TABLE IF EXISTS uap_user_roles;
```

## Notes

- All tables use `utf8mb4` charset with `utf8mb4_unicode_ci` collation
- Timestamps use `current_timestamp()` for created_at and updated_at
- Foreign keys use `ON DELETE CASCADE` or `ON DELETE SET NULL` appropriately
- Indexes are created for frequently queried columns
- Views are created with `OR REPLACE` for easy updates
