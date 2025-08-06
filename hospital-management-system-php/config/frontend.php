<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Frontend Framework Configuration
    |--------------------------------------------------------------------------
    */
    'framework' => getenv('FRONTEND_FRAMEWORK') ?: 'react',

    /*
    |--------------------------------------------------------------------------
    | Frontend Build Configuration
    |--------------------------------------------------------------------------
    */
    'build' => [
        'path' => 'public/frontend',
        'assets_path' => 'public/assets',
        'manifest_file' => 'public/frontend/manifest.json',
    ],

    /*
    |--------------------------------------------------------------------------
    | API Integration
    |--------------------------------------------------------------------------
    */
    'api' => [
        'base_url' => getenv('API_BASE_URL') ?: '/api/v1',
        'timeout' => 30,
        'retry_attempts' => 3,
        'auth_header' => 'Authorization',
        'auth_prefix' => 'Bearer',
    ],

    /*
    |--------------------------------------------------------------------------
    | Real-time Features
    |--------------------------------------------------------------------------
    */
    'realtime' => [
        'enabled' => getenv('REALTIME_ENABLED') === 'true',
        'websocket_url' => getenv('WEBSOCKET_URL') ?: 'ws://localhost:8080',
        'channels' => [
            'queue_updates' => 'queue.updates',
            'patient_alerts' => 'patient.alerts',
            'system_notifications' => 'system.notifications',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | UI/UX Configuration
    |--------------------------------------------------------------------------
    */
    'ui' => [
        'theme' => getenv('UI_THEME') ?: 'light',
        'primary_color' => getenv('UI_PRIMARY_COLOR') ?: '#0d6efd',
        'secondary_color' => getenv('UI_SECONDARY_COLOR') ?: '#6c757d',
        'sidebar_collapsed' => false,
        'animations_enabled' => true,
        'language' => 'fr',
        'date_format' => 'DD/MM/YYYY',
        'time_format' => 'HH:mm',
        'currency' => 'FCFA',
    ],

    /*
    |--------------------------------------------------------------------------
    | Module Configuration
    |--------------------------------------------------------------------------
    */
    'modules' => [
        'patients' => [
            'enabled' => true,
            'features' => ['create', 'edit', 'view', 'delete', 'search', 'export'],
            'permissions' => ['patients.view', 'patients.create', 'patients.edit', 'patients.delete'],
        ],
        'consultations' => [
            'enabled' => true,
            'features' => ['create', 'edit', 'view', 'delete', 'schedule'],
            'permissions' => ['consultations.view', 'consultations.create', 'consultations.edit'],
        ],
        'lims' => [
            'enabled' => true,
            'features' => ['requests', 'tests', 'results', 'reports'],
            'permissions' => ['lims.view', 'lims.create', 'lims.edit', 'lims.results'],
        ],
        'ris' => [
            'enabled' => true,
            'features' => ['schedule', 'exams', 'reports', 'images'],
            'permissions' => ['ris.view', 'ris.schedule', 'ris.edit', 'ris.reports'],
        ],
        'cash' => [
            'enabled' => true,
            'features' => ['transactions', 'payments', 'refunds', 'reports'],
            'permissions' => ['cash.view', 'cash.create', 'cash.edit', 'cash.reports'],
        ],
        'certificates' => [
            'enabled' => true,
            'features' => ['create', 'edit', 'view', 'print', 'templates'],
            'permissions' => ['certificates.view', 'certificates.create', 'certificates.edit'],
        ],
        'queue' => [
            'enabled' => true,
            'features' => ['tickets', 'display', 'management', 'analytics'],
            'permissions' => ['queue.view', 'queue.manage', 'queue.analytics'],
        ],
        'hospitalization' => [
            'enabled' => true,
            'features' => ['admissions', 'beds', 'transfers', 'discharge'],
            'permissions' => ['hospitalization.view', 'hospitalization.manage'],
        ],
        'dashboard' => [
            'enabled' => true,
            'features' => ['widgets', 'charts', 'reports', 'notifications'],
            'permissions' => ['dashboard.view'],
        ],
        'reports' => [
            'enabled' => true,
            'features' => ['generate', 'schedule', 'export', 'templates'],
            'permissions' => ['reports.view', 'reports.generate', 'reports.export'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Navigation Configuration
    |--------------------------------------------------------------------------
    */
    'navigation' => [
        'main_menu' => [
            [
                'title' => 'Tableau de Bord',
                'icon' => 'fas fa-tachometer-alt',
                'route' => '/dashboard',
                'permission' => 'dashboard.view',
            ],
            [
                'title' => 'Patients',
                'icon' => 'fas fa-users',
                'route' => '/patients',
                'permission' => 'patients.view',
                'submenu' => [
                    ['title' => 'Liste des Patients', 'route' => '/patients'],
                    ['title' => 'Nouveau Patient', 'route' => '/patients/create'],
                    ['title' => 'Recherche Avancée', 'route' => '/patients/search'],
                ],
            ],
            [
                'title' => 'Consultations',
                'icon' => 'fas fa-stethoscope',
                'route' => '/consultations',
                'permission' => 'consultations.view',
            ],
            [
                'title' => 'Laboratoire (LIMS)',
                'icon' => 'fas fa-flask',
                'route' => '/lims',
                'permission' => 'lims.view',
            ],
            [
                'title' => 'Radiologie (RIS)',
                'icon' => 'fas fa-x-ray',
                'route' => '/ris',
                'permission' => 'ris.view',
            ],
            [
                'title' => 'Caisse',
                'icon' => 'fas fa-cash-register',
                'route' => '/cash',
                'permission' => 'cash.view',
            ],
            [
                'title' => 'Certificats',
                'icon' => 'fas fa-certificate',
                'route' => '/certificates',
                'permission' => 'certificates.view',
            ],
            [
                'title' => 'File d\'Attente',
                'icon' => 'fas fa-clock',
                'route' => '/queue',
                'permission' => 'queue.view',
            ],
            [
                'title' => 'Hospitalisation',
                'icon' => 'fas fa-bed',
                'route' => '/hospitalization',
                'permission' => 'hospitalization.view',
            ],
            [
                'title' => 'Rapports',
                'icon' => 'fas fa-chart-bar',
                'route' => '/reports',
                'permission' => 'reports.view',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Notification Configuration
    |--------------------------------------------------------------------------
    */
    'notifications' => [
        'enabled' => true,
        'position' => 'top-right',
        'auto_dismiss' => true,
        'dismiss_timeout' => 5000,
        'max_notifications' => 5,
        'types' => [
            'success' => ['color' => 'green', 'icon' => 'fas fa-check-circle'],
            'error' => ['color' => 'red', 'icon' => 'fas fa-exclamation-circle'],
            'warning' => ['color' => 'orange', 'icon' => 'fas fa-exclamation-triangle'],
            'info' => ['color' => 'blue', 'icon' => 'fas fa-info-circle'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Performance Configuration
    |--------------------------------------------------------------------------
    */
    'performance' => [
        'lazy_loading' => true,
        'code_splitting' => true,
        'cache_api_responses' => true,
        'cache_duration' => 300, // seconds
        'pagination_size' => 20,
        'search_debounce' => 300, // milliseconds
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Configuration
    |--------------------------------------------------------------------------
    */
    'security' => [
        'csrf_protection' => true,
        'xss_protection' => true,
        'content_security_policy' => true,
        'session_timeout_warning' => 300, // seconds before expiry
        'auto_logout_on_idle' => true,
        'idle_timeout' => 1800, // seconds
    ],
];
?>

