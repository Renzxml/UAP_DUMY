<?php
/**
 * User Permissions Helper Class
 * Manages role-based permissions for the alumni system
 */

class UserPermissions {
    
    /**
     * Check if user can manage themes
     */
    public static function canManageThemes($userRole) {
        $permissions = [
            'superadmin' => true,
            'admin' => false,
            'alumni' => false,
            'guest' => false
        ];
        return $permissions[$userRole] ?? false;
    }
    
    /**
     * Check if user can manage other users
     */
    public static function canManageUsers($userRole) {
        $permissions = [
            'superadmin' => true,
            'admin' => true,
            'alumni' => false,
            'guest' => false
        ];
        return $permissions[$userRole] ?? false;
    }
    
    /**
     * Check if user can approve alumni
     */
    public static function canApproveAlumni($userRole) {
        $permissions = [
            'superadmin' => true,
            'admin' => true,
            'alumni' => false,
            'guest' => false
        ];
        return $permissions[$userRole] ?? false;
    }
    
    /**
     * Check if user can manage content (events, announcements, etc.)
     */
    public static function canManageContent($userRole) {
        $permissions = [
            'superadmin' => true,
            'admin' => true,
            'alumni' => false,
            'guest' => false
        ];
        return $permissions[$userRole] ?? false;
    }
    
    /**
     * Check if user can view reports
     */
    public static function canViewReports($userRole) {
        $permissions = [
            'superadmin' => true,
            'admin' => true,
            'alumni' => false,
            'guest' => false
        ];
        return $permissions[$userRole] ?? false;
    }
    
    /**
     * Check if user can edit their own profile
     */
    public static function canEditProfile($userRole) {
        $permissions = [
            'superadmin' => true,
            'admin' => true,
            'alumni' => true,
            'partner' => true,
            'guest' => false
        ];
        return $permissions[$userRole] ?? false;
    }
    
    /**
     * Check if user can view events
     */
    public static function canViewEvents($userRole) {
        $permissions = [
            'superadmin' => true,
            'admin' => true,
            'alumni' => true,
            'guest' => true
        ];
        return $permissions[$userRole] ?? false;
    }
    
    /**
     * Check if user can view job postings
     */
    public static function canViewJobs($userRole) {
        $permissions = [
            'superadmin' => true,
            'admin' => true,
            'alumni' => true,
            'guest' => true
        ];
        return $permissions[$userRole] ?? false;
    }
    
    /**
     * Check if user can post jobs (partners only)
     */
    public static function canPostJobs($userRole) {
        $permissions = [
            'superadmin' => false,
            'admin' => false,
            'partner' => true,
            'alumni' => false,
            'guest' => false
        ];
        return $permissions[$userRole] ?? false;
    }
    
    /**
     * Check if user can manage their own jobs (partners only)
     */
    public static function canManageOwnJobs($userRole) {
        $permissions = [
            'superadmin' => false,
            'admin' => false,
            'partner' => true,
            'alumni' => false,
            'guest' => false
        ];
        return $permissions[$userRole] ?? false;
    }
    
    /**
     * Check if user can approve partners (admin/superadmin only)
     */
    public static function canApprovePartners($userRole) {
        $permissions = [
            'superadmin' => true,
            'admin' => true,
            'partner' => false,
            'alumni' => false,
            'guest' => false
        ];
        return $permissions[$userRole] ?? false;
    }
    
    /**
     * Check if user can manage partners (admin/superadmin only)
     */
    public static function canManagePartners($userRole) {
        $permissions = [
            'superadmin' => true,
            'admin' => true,
            'partner' => false,
            'alumni' => false,
            'guest' => false
        ];
        return $permissions[$userRole] ?? false;
    }
    
    /**
     * Get numeric access level for role
     * Higher number = more access
     */
    public static function getAccessLevel($userRole) {
        $levels = [
            'superadmin' => 5,
            'admin' => 4,
            'alumni' => 3,
            'partner' => 2,
            'guest' => 1
        ];
        return $levels[$userRole] ?? 1;
    }
    
    /**
     * Check if user has specific permission
     * @param string $userRole User's role name
     * @param string $permission Permission to check
     * @return bool
     */
    public static function hasPermission($userRole, $permission) {
        $method = 'can' . str_replace('_', '', ucwords($permission, '_'));
        
        if (method_exists(self::class, $method)) {
            return self::$method($userRole);
        }
        
        return false;
    }
    
    /**
     * Get all permissions for a role
     * @param string $userRole User's role name
     * @return array
     */
    public static function getAllPermissions($userRole) {
        return [
            'manage_themes' => self::canManageThemes($userRole),
            'manage_users' => self::canManageUsers($userRole),
            'approve_alumni' => self::canApproveAlumni($userRole),
            'manage_content' => self::canManageContent($userRole),
            'view_reports' => self::canViewReports($userRole),
            'edit_profile' => self::canEditProfile($userRole),
            'view_events' => self::canViewEvents($userRole),
            'view_jobs' => self::canViewJobs($userRole),
            'post_jobs' => self::canPostJobs($userRole),
            'manage_own_jobs' => self::canManageOwnJobs($userRole),
            'approve_partners' => self::canApprovePartners($userRole),
            'manage_partners' => self::canManagePartners($userRole),
            'access_level' => self::getAccessLevel($userRole)
        ];
    }
    
    /**
     * Require specific permission or redirect
     * @param string $userRole User's role name
     * @param string $permission Required permission
     * @param string $redirectUrl Where to redirect if no permission
     */
    public static function requirePermission($userRole, $permission, $redirectUrl = '/unauthorized') {
        if (!self::hasPermission($userRole, $permission)) {
            header("Location: $redirectUrl");
            exit;
        }
    }
    
    /**
     * Require minimum access level or redirect
     * @param string $userRole User's role name
     * @param int $minLevel Minimum required access level
     * @param string $redirectUrl Where to redirect if insufficient level
     */
    public static function requireAccessLevel($userRole, $minLevel, $redirectUrl = '/unauthorized') {
        if (self::getAccessLevel($userRole) < $minLevel) {
            header("Location: $redirectUrl");
            exit;
        }
    }
}
