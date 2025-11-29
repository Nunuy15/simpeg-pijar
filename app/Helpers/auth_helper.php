<?php

if (!function_exists('isLoggedIn')) {
    /**
     * Check if user is logged in
     */
    function isLoggedIn(): bool
    {
        $session = \Config\Services::session();
        return $session->get('isLoggedIn') === true;
    }
}

if (!function_exists('userId')) {
    /**
     * Get current user ID
     */
    function userId(): ?int
    {
        $session = \Config\Services::session();
        return $session->get('user_id');
    }
}

if (!function_exists('userRole')) {
    /**
     * Get current user role
     */
    function userRole(): ?string
    {
        $session = \Config\Services::session();
        return $session->get('role');
    }
}

if (!function_exists('isAdmin')) {
    /**
     * Check if user is admin
     */
    function isAdmin(): bool
    {
        return userRole() === 'admin';
    }
}

if (!function_exists('isHR')) {
    /**
     * Check if user is HR
     */
    function isHR(): bool
    {
        return userRole() === 'hr';
    }
}

if (!function_exists('isManager')) {
    /**
     * Check if user is manager
     */
    function isManager(): bool
    {
        return userRole() === 'manager';
    }
}

if (!function_exists('isEmployee')) {
    /**
     * Check if user is employee
     */
    function isEmployee(): bool
    {
        return userRole() === 'employee';
    }
}

if (!function_exists('hasRole')) {
    /**
     * Check if user has one of the specified roles
     */
    function hasRole(array $roles): bool
    {
        return in_array(userRole(), $roles);
    }
}

if (!function_exists('employeeId')) {
    /**
     * Get current user employee ID
     */
    function employeeId(): ?int
    {
        $session = \Config\Services::session();
        return $session->get('employee_id');
    }
}

