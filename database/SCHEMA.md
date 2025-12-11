## Database Schema Documentation
# Alumni Portal Database Structure

## Overview
Complete database schema for the UCC Alumni Portal system with separate tables for different user types and comprehensive alumni tracking.

---

## User Management

### uap_user_roles
**Purpose:** Defines all system roles
**Type:** Reference table

| Column | Type | Description |
|--------|------|-------------|
| id | INT(11) PK | Role ID |
| role_name | VARCHAR(50) UNIQUE | Role identifier |
| role_description | VARCHAR(255) | Role description |
| permissions | TEXT | JSON permissions |
| created_at | TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | Last update |

**Roles:**
- 1 = superadmin (Full system access)
- 2 = admin (Data management)
- 3 = alumni (Alumni users)
- 4 = guest (Public access)
- 5 = partner (Job posting partners)

---

### uap_alumni
**Purpose:** Main table for alumni users
**Type:** User data

| Column | Type | Description |
|--------|------|-------------|
| id | INT(11) PK | Alumni ID |
| student_no | VARCHAR(20) UNIQUE | Student number |
| email | VARCHAR(255) UNIQUE | Email address |
| first_name | VARCHAR(255) | First name |
| middle_name | VARCHAR(255) | Middle name |
| last_name | VARCHAR(255) | Last name |
| birthdate | DATE | Date of birth |
| gender | ENUM | Male/Female/Prefer not to say |
| civil_status | ENUM | Marital status |
| contact_number | VARCHAR(50) | Phone number |
| current_address | TEXT | Current address |
| emergency_contact | VARCHAR(255) | Emergency contact |
| profile_picture | VARCHAR(255) | Profile image path |
| password | VARCHAR(255) | Hashed password |
| status | ENUM | approved/pending/rejected |
| alumni_no | VARCHAR(20) UNIQUE | Auto-generated alumni number |
| activation_token | VARCHAR(255) | Email verification token |
| role_id | INT(11) FK | Foreign key to uap_user_roles (default: 3) |
| is_active | TINYINT(1) | Account active status |
| created_at | TIMESTAMP | Registration date |
| updated_at | TIMESTAMP | Last update |

**Indexes:**
- PRIMARY KEY (id)
- UNIQUE (student_no, email, alumni_no)
- INDEX (status, email)
- FOREIGN KEY (role_id) → uap_user_roles(id)

---

### uap_academic_info
**Purpose:** Alumni academic information
**Type:** Related data (1:1 with alumni)

| Column | Type | Description |
|--------|------|-------------|
| id | INT(11) PK | Record ID |
| alumni_id | INT(11) FK | Foreign key to uap_alumni |
| degree_program | VARCHAR(255) | Degree/course name |
| year_graduated | YEAR(4) | Graduation year |
| campus | ENUM | Campus location |
| proof_document | VARCHAR(255) | Uploaded proof file |
| created_at | TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | Last update |

**Campus Options:**
- Biglang Awa Campus
- Congressional Extension
- Camarin Extension
- Sangandaan Campus
- Tandang Sora

**Foreign Keys:**
- alumni_id → uap_alumni(id) ON DELETE CASCADE

---

### uap_employment_status
**Purpose:** Current employment status
**Type:** Related data (1:1 with alumni)

| Column | Type | Description |
|--------|------|-------------|
| id | INT(11) PK | Record ID |
| alumni_id | INT(11) FK | Foreign key to uap_alumni |
| employment_status | ENUM | Current status |
| other_status | VARCHAR(255) | If "Other" selected |
| job_search_start | DATE | When started looking |
| first_job_duration | ENUM | Time to first job |
| created_at | TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | Last update |

**Employment Status Options:**
- Employed (Full-time)
- Employed (Part-time)
- Self-employed
- Unemployed (Looking for work)
- Unemployed (Not looking for work)
- Other

**Foreign Keys:**
- alumni_id → uap_alumni(id) ON DELETE CASCADE

---

### uap_current_jobs
**Purpose:** Current job information
**Type:** Related data (1:1 with alumni)

| Column | Type | Description |
|--------|------|-------------|
| id | INT(11) PK | Record ID |
| alumni_id | INT(11) FK | Foreign key to uap_alumni |
| company_name | VARCHAR(255) | Employer name |
| company_address | TEXT | Company location |
| job_title | VARCHAR(255) | Position title |
| employment_type | ENUM | Employment type |
| industry | VARCHAR(255) | Industry sector |
| job_relation | ENUM | Relation to degree |
| monthly_salary | ENUM | Salary range |
| created_at | TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | Last update |

**Employment Type:**
- Permanent/Regular
- Contractual/Fixed Term
- Casual/Job Order

**Job Relation:**
- Directly Related
- Somewhat Related
- Not Related

**Salary Ranges:**
- Below ₱15,000
- ₱15,000 to ₱25,000
- ₱25,001 to ₱45,000
- ₱45,001 to ₱65,000
- Above ₱65,000

**Foreign Keys:**
- alumni_id → uap_alumni(id) ON DELETE CASCADE

---

## Alumni Number System

### uap_alumni_no_counter
**Purpose:** Tracks alumni number sequences
**Type:** System table

| Column | Type | Description |
|--------|------|-------------|
| id | INT(11) PK | Counter ID |
| year_graduated | YEAR(4) | Graduation year |
| course_code | VARCHAR(10) | Course abbreviation |
| counter | INT(11) | Current sequence number |
| created_at | TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | Last update |

**Unique Constraint:** (year_graduated, course_code)

**Course Codes:**
- BSCS = Computer Science
- BSIT = Information Technology
- BSB = Business
- BSED = Education
- BSENG = Engineering
- BSN = Nursing
- BSP = Psychology
- GEN = General/Other

---

## Admin/SuperAdmin

### uap_users
**Purpose:** Admin and SuperAdmin accounts ONLY
**Type:** User data

| Column | Type | Description |
|--------|------|-------------|
| id | INT(11) PK | User ID |
| first_name | VARCHAR(255) | First name |
| middle_name | VARCHAR(255) | Middle name |
| last_name | VARCHAR(255) | Last name |
| email | VARCHAR(255) | Email address |
| password | VARCHAR(255) | Hashed password |
| contact_number | VARCHAR(50) | Phone number |
| address | VARCHAR(255) | Address |
| profile_picture | VARCHAR(255) | Profile image |
| birthdate | DATE | Date of birth |
| gender | ENUM | Gender |
| department | VARCHAR(255) | Department |
| position | VARCHAR(255) | Job position |
| employee_id | VARCHAR(50) | Employee ID |
| role_id | INT(11) FK | Role (1=superadmin, 2=admin) |
| is_active | TINYINT(1) | Account status |
| status | ENUM | Account status |
| activation_token | VARCHAR(255) | Verification token |
| created_at | TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | Last update |

---

## Partner System

### uap_partners
**Purpose:** Partner company accounts
**Type:** User data

| Column | Type | Description |
|--------|------|-------------|
| id | INT(11) PK | Partner ID |
| company_name | VARCHAR(255) | Company name |
| email | VARCHAR(255) UNIQUE | Email address |
| password | VARCHAR(255) | Hashed password |
| contact_person | VARCHAR(255) | Contact name |
| contact_number | VARCHAR(50) | Phone number |
| company_type | VARCHAR(100) | Company type |
| industry | VARCHAR(100) | Industry sector |
| company_description | TEXT | About company |
| company_logo | VARCHAR(255) | Logo image |
| website | VARCHAR(255) | Company website |
| address | TEXT | Company address |
| status | ENUM | pending/approved/rejected/suspended |
| activation_token | VARCHAR(255) | Verification token |
| role_id | INT(11) FK | Role (default: 5) |
| approved_at | TIMESTAMP | Approval date |
| approved_by | INT(11) | Admin who approved |
| created_at | TIMESTAMP | Registration date |
| updated_at | TIMESTAMP | Last update |

**Indexes:**
- UNIQUE (email)
- INDEX (status)

---

### uap_partner_jobs
**Purpose:** Job postings by partners
**Type:** Content data

| Column | Type | Description |
|--------|------|-------------|
| id | INT(11) PK | Job ID |
| partner_id | INT(11) FK | Foreign key to uap_partners |
| job_title | VARCHAR(255) | Job title |
| job_description | TEXT | Job description |
| requirements | TEXT | Job requirements |
| salary_range | VARCHAR(100) | Salary range |
| location | VARCHAR(255) | Job location |
| employment_type | ENUM | Full-time/Part-time/Contract/Internship |
| status | ENUM | active/inactive/expired |
| view_count | INT(11) | Number of views |
| posted_date | DATE | Date posted |
| expiry_date | DATE | Expiration date |
| created_at | TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | Last update |

**Foreign Keys:**
- partner_id → uap_partners(id) ON DELETE CASCADE

---

### uap_partner_quota
**Purpose:** Monthly job posting limits
**Type:** System data

| Column | Type | Description |
|--------|------|-------------|
| id | INT(11) PK | Quota ID |
| partner_id | INT(11) FK | Foreign key to uap_partners |
| month_year | VARCHAR(7) | Format: YYYY-MM |
| jobs_posted | INT(11) | Jobs posted this month |
| quota_limit | INT(11) | Monthly limit (default: 3) |
| created_at | TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | Last update |

**Unique Constraint:** (partner_id, month_year)

**Foreign Keys:**
- partner_id → uap_partners(id) ON DELETE CASCADE

---

## Content Management

### uap_announcements
Stores system announcements

### uap_events
Stores events and activities

### uap_careers
Legacy career requests (before partner system)

### uap_documents
Document request guides and procedures

---

## System Tables

### theme_settings
Theme customization settings

### uap_contacts
Contact directory (offices and colleges)

### uap_executive_officials
University officials information

### uap_city
City reference data

### uap_industry
Industry reference data

### uap_job_field
Job field reference data

---

## Database Views

### v_active_partner_jobs
Active job postings with partner information

### v_admin_dashboard
Alumni overview for admin dashboard

### v_alumni_directory
Public alumni directory

### v_partner_statistics
Partner job posting statistics

---

## Stored Procedures

### generate_alumni_no(alumni_id, degree_program, year_graduated)
Generates alumni number for a single alumni

### manual_generate_alumni_numbers()
Batch generates alumni numbers for all approved alumni

---

## Functions

### generate_course_code(degree_program)
Converts degree program name to course code

---

## Triggers

### assign_alumni_no_on_approval
Automatically generates alumni_no when status changes to 'approved'

---

## Key Relationships

```
uap_user_roles (1) ←→ (many) uap_alumni
uap_user_roles (1) ←→ (many) uap_users
uap_user_roles (1) ←→ (many) uap_partners

uap_alumni (1) ←→ (1) uap_academic_info
uap_alumni (1) ←→ (1) uap_employment_status
uap_alumni (1) ←→ (1) uap_current_jobs

uap_partners (1) ←→ (many) uap_partner_jobs
uap_partners (1) ←→ (many) uap_partner_quota
```

---

## Data Flow

### Alumni Registration
1. User registers → Creates record in `uap_alumni` (status: pending)
2. Academic info saved → Creates record in `uap_academic_info`
3. Admin approves → Status changes to 'approved'
4. Trigger fires → Calls `generate_alumni_no()` procedure
5. Alumni number generated → Format: `YYYY-CODE-####`

### Partner Registration
1. Company applies → Creates record in `uap_partners` (status: pending)
2. Admin reviews → Changes status to 'approved' or 'rejected'
3. If approved → Partner receives login credentials
4. Partner can post jobs → Limited by monthly quota

---

## Important Notes

1. **Alumni numbers are auto-generated** - Don't manually insert
2. **One alumni = One record** in each related table (1:1 relationships)
3. **Partners have monthly quotas** - Default 3 jobs per month
4. **All passwords must be hashed** - Use password_hash() in PHP
5. **Foreign keys enforce data integrity** - Can't delete parent with children
6. **Timestamps auto-update** - No manual intervention needed
