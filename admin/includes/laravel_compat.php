<?php
// Lightweight compatibility shims for common Laravel helpers when editing/previewing
// legacy admin PHP files outside the Laravel runtime (e.g., in VS Code).
// These are defined only if the real Laravel functions are not available.

if (!function_exists('route')) {
    function route($name, $parameters = [], $absolute = true) {
        // If Laravel runtime is present, defer to it
        if (function_exists('app') && class_exists('Illuminate\\Support\\Facades\\Route') && function_exists('\\route')) {
            return \route($name, $parameters, $absolute);
        }
        // Fallback map for common admin routes used in legacy templates
        $map = [
            'admin.dashboard' => '/admin/dashboard',
            'admin.academy' => '/admin/academy',
            'admin.academic' => '/admin/academic',
            'admin.applications.index' => '/admin/applications',
            'admin.form-management' => '/admin/form-management',
            'admin.form-builder.forms.index' => '/admin/form-builder/forms',
            'admin.form-builder.stats' => '/admin/form-builder/stats',
            'admin.form-builder.subjects' => '/admin/form-builder/subjects',
            'admin.form-builder.sri.get' => '/admin/form-builder/sri',
            'admin.form-builder.sri.update' => '/admin/form-builder/sri',
            'admin.departments' => '/admin/departments',
            'admin.finance' => '/admin/finance',
            'admin.accounting' => '/admin/accounting',
            'admin.form-builder' => '/admin/form-builder',
            'admin.reports' => '/admin/reports',
            'admin.website' => '/admin/website',
            'admin.settings' => '/admin/settings',
            'admin.help' => '/admin/help',
            'admin.profile' => '/admin/profile',
            'logout' => '/logout',
        ];
        return $map[$name] ?? '/';
    }
}

if (!function_exists('url')) {
    function url($path = '/') {
        if (function_exists('app') && function_exists('\\url')) {
            return \url($path);
        }
        return $path;
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field() {
        // When not in Laravel, fall back to session token if available
        $token = $_SESSION['csrf_token'] ?? '';
        return '<input type="hidden" name="_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }
}

if (!function_exists('old')) {
    function old($key, $default = null) {
        return $default;
    }
}
