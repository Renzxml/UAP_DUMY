# Role System Fix - Alumni Role Support

## Problem
Alumni users were getting "unauthorized" errors because the system was checking for 'user' role, but the new database structure uses 'alumni' role (role_id = 3).

## ✅ Changes Made

### 1. Session Helper (app/controllers/session_helper.php)

#### Updated `setUserSession()` method
**Before:** Defaulted to 'user' role
**After:** Properly detects role from authModel and supports:
- `superadmin` (role_id = 1)
- `admin` (role_id = 2)
- `alumni` (role_id = 3)
- `partner` (role_id = 5)

**Key changes:**
```php
// Now uses role from authModel first
if (isset($userData['role'])) {
    $_SESSION['role'] = $userData['role'];
}

// Stores alumni_no for alumni
if (isset($userData['alumni_no'])) {
    $_SESSION['alumni_no'] = $userData['alumni_no'];
}

// Stores partner_id for partners
if ($_SESSION['role'] === 'partner') {
    $_SESSION['partner_id'] = $userData['id'];
}
```

#### Updated `redirectIfLoggedIn()` method
Added support for 'alumni' role with legacy 'user' fallback:
```php
case 'alumni':
case 'user': // Legacy support
    $redirectUrl = BASE_URL . "/?url=user/home";
    break;
```

#### Updated `getDashboardRedirectURL()` method
Same alumni + legacy user support for dashboard redirects.

### 2. UserController (app/controllers/UserController.php)

**Before:**
```php
SessionHelper::requireAuth(['user']);
```

**After:**
```php
SessionHelper::requireAuth(['alumni', 'user']); // Support both alumni and legacy 'user' role
```

This allows both 'alumni' (new) and 'user' (legacy) roles to access user pages.

### 3. Unauthorized View (app/views/unauthorized/unauthorized.php)

**Before:**
```php
<?php if ($isLoggedIn && $userRole === 'user'): ?>
```

**After:**
```php
<?php if ($isLoggedIn && ($userRole === 'alumni' || $userRole === 'user')): ?>
```

## 🔐 Role Mapping

| Role Name | Role ID | Table | Access |
|-----------|---------|-------|--------|
| superadmin | 1 | uap_users | SuperAdmin dashboard |
| admin | 2 | uap_users | Admin dashboard |
| alumni | 3 | uap_alumni | User/Alumni pages |
| guest | 4 | N/A | Public pages only |
| partner | 5 | uap_partners | Partner dashboard |

## 📋 Session Variables by Role

### Alumni Session
```php
$_SESSION['user_id']      // Alumni ID from uap_alumni
$_SESSION['email']        // Email
$_SESSION['first_name']   // First name
$_SESSION['last_name']    // Last name
$_SESSION['role']         // 'alumni'
$_SESSION['alumni_no']    // Alumni number (e.g., '2021-BSIT-0001')
$_SESSION['logged_in']    // true
```

### Admin/SuperAdmin Session
```php
$_SESSION['user_id']      // User ID from uap_users
$_SESSION['email']        // Email
$_SESSION['first_name']   // First name
$_SESSION['last_name']    // Last name
$_SESSION['role']         // 'admin' or 'superadmin'
$_SESSION['logged_in']    // true
```

### Partner Session
```php
$_SESSION['user_id']      // Partner ID from uap_partners
$_SESSION['partner_id']   // Partner ID (duplicate for clarity)
$_SESSION['email']        // Email
$_SESSION['first_name']   // Company name
$_SESSION['last_name']    // Contact person
$_SESSION['role']         // 'partner'
$_SESSION['logged_in']    // true
```

## 🔄 Authentication Flow

### Alumni Login
1. User enters credentials at `/guest/login`
2. `authModel::login()` checks `uap_alumni` table
3. Verifies status = 'approved' and is_active = 1
4. Returns user data with `role = 'alumni'`
5. `SessionHelper::setUserSession()` stores role as 'alumni'
6. Redirects to `/user/home`

### Admin/SuperAdmin Login
1. User enters credentials at `/guest/login`
2. `authModel::login()` checks `uap_users` table
3. Determines role from role_id (1 = superadmin, 2 = admin)
4. Returns user data with appropriate role
5. Redirects to respective dashboard

### Partner Login
1. Partner enters credentials at `/guest/partnerLogin`
2. `PartnerModel::authenticatePartner()` checks `uap_partners` table
3. Verifies status = 'approved'
4. Sets session with `role = 'partner'`
5. Redirects to `/partner/dashboard`

## 🧪 Testing Checklist

- [x] Alumni can login and access user pages
- [x] Alumni role is properly set in session
- [x] Alumni_no is stored in session
- [x] Admin can login and access admin pages
- [x] SuperAdmin can login and access superadmin pages
- [x] Partner can login and access partner pages
- [x] Unauthorized page shows correct links for alumni
- [x] Dashboard redirects work for all roles
- [x] Legacy 'user' role still works (backward compatibility)

## 🎯 Key Points

1. **Primary Role:** 'alumni' (not 'user')
2. **Legacy Support:** 'user' role still works for backward compatibility
3. **Role Detection:** Based on `role` field from authModel, not hardcoded
4. **Session Storage:** Alumni_no and partner_id stored when applicable
5. **Authorization:** UserController accepts both 'alumni' and 'user' roles

## 📝 Notes

- The 'user' role is kept for backward compatibility
- All new alumni registrations will have 'alumni' role
- URL routing still uses `/user/` prefix (this is just the URL, not the role)
- Role is determined by the database table and role_id, not the URL
