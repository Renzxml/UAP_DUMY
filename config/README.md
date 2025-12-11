# Config Folder

## Files

### db.php
Database connection configuration. Update with your credentials:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'alumni_portal');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### alumni.sql
Complete database dump for the Alumni Portal system.

**To create this file:**

#### Option 1: Export from phpMyAdmin
1. Open phpMyAdmin
2. Select your database (`alumni-dumy`)
3. Click "Export" tab
4. Choose "Custom" export method
5. Check "Add CREATE DATABASE / USE statement"
6. Check "Add DROP TABLE / VIEW / PROCEDURE / FUNCTION / EVENT / TRIGGER statement"
7. Save as `config/alumni.sql`

#### Option 2: Use mysqldump command
```bash
cd config
mysqldump -u root -p --routines --triggers --events alumni-dumy > alumni.sql
```

#### Option 3: Use the PHP script
```bash
php config/create_alumni_sql.php
```

#### Option 4: Manual copy
Copy the SQL dump you provided earlier and save it as `config/alumni.sql`

### DATABASE_SETUP.md
Complete guide for setting up the database, including:
- Import instructions
- Database structure overview
- Verification queries
- Troubleshooting

### create_alumni_sql.php
Helper script to export your current database to alumni.sql

## Quick Start

1. Create `alumni.sql` using one of the methods above
2. Update `db.php` with your database credentials
3. Import the database:
   ```bash
   mysql -u root -p alumni_portal < config/alumni.sql
   ```
4. Access the application

## Important Notes

- **alumni.sql** should contain the complete database structure and data
- Keep this file updated when you make schema changes
- Never commit sensitive data (passwords, emails) to version control
- Use `.gitignore` to exclude `alumni.sql` if it contains real user data
