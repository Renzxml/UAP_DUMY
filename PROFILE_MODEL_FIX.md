# Profile Model Fix - Database Structure Update

## Problem
The profileModel was trying to use tables that don't exist in the new database structure:
- ❌ `uap_work_experience` - doesn't exist
- ❌ Querying `uap_users` table for alumni data
- ❌ Using old column names and structure

## ✅ Fixed Database Structure

### Actual Tables (from your database)
1. **uap_alumni** - Main alumni information
2. **uap_academic_info** - Degree, year graduated, campus, proof
3. **uap_employment_status** - Employment status (employed, unemployed, etc.)
4. **uap_current_jobs** - Current job information (one per alumni)

### Removed References
- ❌ `uap_work_experience` (doesn't exist)
- ❌ `uap_users` for alumni data
- ❌ Old column names (city_id, industry_id, job_field_id)

## 🔧 Changes Made

### 1. getUserById() - Updated Query
**Before:** Queried `uap_users` and joined with `uap_alumni`
**After:** Queries `uap_alumni` directly with proper joins

```php
SELECT 
    a.*,                          // All alumni fields
    ai.degree_program,            // From uap_academic_info
    ai.year_graduated,
    ai.campus,
    es.employment_status,         // From uap_employment_status
    cj.company_name,              // From uap_current_jobs
    cj.job_title,
    cj.industry,
    cj.monthly_salary
FROM uap_alumni a
LEFT JOIN uap_academic_info ai ON a.id = ai.alumni_id
LEFT JOIN uap_employment_status es ON a.id = es.alumni_id
LEFT JOIN uap_current_jobs cj ON a.id = cj.alumni_id
WHERE a.id = :id
```

### 2. updatePersonalInfo() - Updated to Alumni Table
**Before:** Updated `uap_users` table
**After:** Updates `uap_alumni` table with correct columns

**Updated Fields:**
- `first_name`, `middle_name`, `last_name`
- `email`, `contact_number`
- `birthdate`, `gender`, `civil_status`
- `emergency_contact`, `current_address`
- `profile_picture`

### 3. updatePersonalRecord() - Employment & Job Updates
**Before:** Updated single `uap_users` table with all fields
**After:** Updates two separate tables:

**uap_employment_status:**
- `employment_status` (enum)
- `other_status` (if "Other" selected)

**uap_current_jobs:**
- `company_name`, `company_address`
- `job_title`, `employment_type`
- `industry`, `job_relation`
- `monthly_salary`

Uses `INSERT ... ON DUPLICATE KEY UPDATE` for upsert functionality.

### 4. getJobHistory() - Simplified
**Before:** Queried non-existent `uap_work_experience` table
**After:** Returns current job from `uap_current_jobs`

Returns array format for compatibility with existing views.

### 5. New Helper Methods Added

```php
getEmploymentStatus($userId)  // Get employment status
getCurrentJob($userId)        // Get current job info
getAcademicInfo($userId)      // Get academic information
updateAcademicInfo($userId)   // Update degree/year/campus
```

### 6. Removed Methods
- ❌ `logJobHistory()` - No work experience table
- ❌ `getAllCities()` - Not used in new structure
- ❌ `getAllIndustries()` - Not used in new structure
- ❌ `getAllJobFields()` - Not used in new structure
- ❌ `getJobHistoryByUser()` - Replaced with getJobHistory()
- ❌ `toggleJobStatus()` - No work experience table

## 📊 Database Schema Reference

### uap_alumni
```sql
- id (PK)
- student_no (unique)
- alumni_no (unique, auto-generated on approval)
- email (unique)
- first_name, middle_name, last_name
- birthdate, gender, civil_status
- contact_number
- current_address
- emergency_contact
- profile_picture
- password
- status (pending/approved/rejected)
- is_active
- role_id (3 = alumni)
- created_at, updated_at
```

### uap_academic_info
```sql
- id (PK)
- alumni_id (FK to uap_alumni)
- degree_program
- year_graduated
- campus (enum)
- proof_document
- created_at, updated_at
```

### uap_employment_status
```sql
- id (PK)
- alumni_id (FK to uap_alumni)
- employment_status (enum)
- other_status
- job_search_start
- first_job_duration
- created_at, updated_at
```

### uap_current_jobs
```sql
- id (PK)
- alumni_id (FK to uap_alumni)
- company_name, company_address
- job_title, employment_type
- industry, job_relation
- monthly_salary
- created_at, updated_at
```

## 🎯 Key Points

1. **One Alumni = One Record** in each table (1:1 relationships)
2. **No Job History** - Only current job is stored
3. **Academic Info** - Stored separately in uap_academic_info
4. **Employment Status** - Separate from job details
5. **Upsert Pattern** - Uses INSERT ... ON DUPLICATE KEY UPDATE

## 🧪 Testing Checklist

- [ ] Alumni can view their profile
- [ ] Alumni can update personal information
- [ ] Alumni can update employment status
- [ ] Alumni can update current job information
- [ ] Profile picture upload works
- [ ] Academic information displays correctly
- [ ] Employment status displays correctly
- [ ] Current job displays correctly
- [ ] No errors about missing tables

## 📝 Notes

- The database doesn't track job history (no uap_work_experience table)
- Only current job is stored in uap_current_jobs
- Each alumni can have only one current job record
- Academic info is set during registration and can be updated
- Employment status is separate from job details for flexibility
