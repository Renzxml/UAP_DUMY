# Database Structure Fixes - Complete Guide

## Overview
The database has been restructured to properly separate user types:
- **uap_users** → Admin and SuperAdmin only
- **uap_partners** → Partners only (approved/rejected/pending)
- **uap_alumni** → Alumni only (get alumni_no when approved)

## ✅ Completed Changes

### 1. Authentication Model (app/models/guest/authModel.php)
- ✅ Updated `login()` to check all three tables (uap_users, uap_alumni, uap_partners)
- ✅ Updated `registerUser()` to insert into uap_alumni + uap_academic_info tables
- ✅ Updated `getUserByEmail()` to check all three tables
- ✅ Updated `activateAccount()` to work with uap_alumni table

### 2. Model Organization
- ✅ Moved PartnerModel.php to app/models/partner/
- ✅ Moved PartnerJobModel.php to app/models/partner/
- ✅ AlumniModel.php already exists in app/models/admin/alumniModel.php
- ✅ Updated all controller references

## 🔧 Required Changes

### 3. Admin Controller - Alumni Management

The AdminController needs to be updated to work with the new uap_alumni structure:

**File:** `app/controllers/AdminController.php`

#### Changes needed:
1. Alumni approval should trigger alumni_no generation
2. Update queries to use uap_alumni instead of uap_users
3. Join with uap_academic_info for degree/year data

```php
// Example: Approve Alumni
public function approveAlumni($alumniId) {
    try {
        $this->pdo->beginTransaction();
        
        // Update status to approved (trigger will generate alumni_no)
        $sql = "UPDATE uap_alumni SET status = 'approved', is_active = 1 WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$alumniId]);
        
        // The trigger 'assign_alumni_no_on_approval' will automatically generate alumni_no
        
        $this->pdo->commit();
        return true;
    } catch (Exception $e) {
        $this->pdo->rollBack();
        return false;
    }
}
```

### 4. Session Helper Updates

**File:** `app/controllers/session_helper.php`

Update session initialization to handle different user types:

```php
function initializeSession($user) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['first_name'] = $user['first_name'];
    $_SESSION['last_name'] = $user['last_name'] ?? '';
    $_SESSION['role'] = $user['role'];
    $_SESSION['logged_in'] = true;
    
    // Store alumni_no if alumni
    if ($user['role'] === 'alumni' && !empty($user['alumni_no'])) {
        $_SESSION['alumni_no'] = $user['alumni_no'];
    }
    
    // Store partner_id if partner
    if ($user['role'] === 'partner') {
        $_SESSION['partner_id'] = $user['id'];
    }
}
```

### 5. User Profile Model Updates

**File:** `app/models/user/profileModel.php`

Update to query uap_alumni table:

```php
public function getUserProfile($userId) {
    $sql = "SELECT 
                a.*,
                ai.degree_program,
                ai.year_graduated,
                ai.campus,
                es.employment_status,
                cj.company_name,
                cj.job_title
            FROM uap_alumni a
            LEFT JOIN uap_academic_info ai ON a.id = ai.alumni_id
            LEFT JOIN uap_employment_status es ON a.id = es.alumni_id
            LEFT JOIN uap_current_jobs cj ON a.id = cj.alumni_id
            WHERE a.id = ?";
    
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([$userId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
```

### 6. Registration Form Updates

**File:** `app/views/guest/register.php` (if exists)

Add campus field:

```html
<select name="campus" required>
    <option value="Biglang Awa Campus">Biglang Awa Campus</option>
    <option value="Congressional Extension">Congressional Extension</option>
    <option value="Camarin Extension">Camarin Extension</option>
    <option value="Sangandaan Campus">Sangandaan Campus</option>
    <option value="Tandang Sora">Tandang Sora</option>
</select>
```

### 7. Admin Dashboard Updates

Update queries to use uap_alumni:

```php
// Get pending alumni
$sql = "SELECT 
            a.id,
            a.student_no,
            a.email,
            CONCAT(a.first_name, ' ', a.last_name) as full_name,
            ai.degree_program,
            ai.year_graduated,
            a.created_at
        FROM uap_alumni a
        LEFT JOIN uap_academic_info ai ON a.id = ai.alumni_id
        WHERE a.status = 'pending'
        ORDER BY a.created_at DESC";
```

## 🎯 Key Points

### Alumni Number Generation
- Alumni numbers are automatically generated when status changes to 'approved'
- Format: `{YEAR}-{COURSE_CODE}-{SEQUENCE}`
- Example: `2021-BSIT-0001`
- Handled by database trigger: `assign_alumni_no_on_approval`

### Role IDs
- 1 = superadmin
- 2 = admin
- 3 = alumni
- 4 = guest
- 5 = partner

### Status Values
- **uap_alumni**: 'pending', 'approved', 'rejected'
- **uap_partners**: 'pending', 'approved', 'rejected', 'suspended'
- **uap_users**: No status field (always active if is_active = 1)

## 📋 Testing Checklist

- [ ] Alumni registration creates records in both uap_alumni and uap_academic_info
- [ ] Alumni login works after approval
- [ ] Alumni number is generated on approval
- [ ] Partner login works for approved partners
- [ ] Admin/SuperAdmin login works from uap_users table
- [ ] Profile updates work with new structure
- [ ] Alumni directory shows correct data
- [ ] Partner job posting respects quota system

## 🔍 SQL Queries for Verification

```sql
-- Check alumni with alumni numbers
SELECT a.alumni_no, a.student_no, a.email, a.status, ai.degree_program, ai.year_graduated
FROM uap_alumni a
LEFT JOIN uap_academic_info ai ON a.id = ai.alumni_id
WHERE a.status = 'approved';

-- Check partner accounts
SELECT id, company_name, email, status, created_at
FROM uap_partners
ORDER BY created_at DESC;

-- Check admin/superadmin accounts
SELECT u.id, u.email, u.first_name, u.last_name, r.role_name
FROM uap_users u
LEFT JOIN uap_user_roles r ON u.role_id = r.id;
```

## 🚀 Next Steps

1. Update all admin panel queries to use uap_alumni
2. Update user profile pages to use new structure
3. Test alumni approval workflow
4. Test alumni number generation
5. Update any reports/analytics to use correct tables
6. Update network/directory features to use uap_alumni
