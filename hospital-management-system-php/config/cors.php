<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => explode(',', getenv('CORS_ORIGINS') ?: '*'),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => true,

    /*
    |--------------------------------------------------------------------------
    | Frontend Configuration
    |--------------------------------------------------------------------------
    */
    'frontend' => [
        'url' => getenv('FRONTEND_URL') ?: 'http://localhost:3000',
        'allowed_domains' => [
            'localhost:3000',
            'localhost:3001',
            '127.0.0.1:3000',
            '127.0.0.1:3001',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | API Endpoints Configuration
    |--------------------------------------------------------------------------
    */
    'api_endpoints' => [
        'base_url' => '/api/v1',
        'auth' => [
            'login' => '/auth/login',
            'logout' => '/auth/logout',
            'refresh' => '/auth/refresh',
            'me' => '/auth/me',
        ],
        'patients' => [
            'list' => '/patients',
            'create' => '/patients',
            'show' => '/patients/{id}',
            'update' => '/patients/{id}',
            'delete' => '/patients/{id}',
            'search' => '/patients/search',
        ],
        'consultations' => [
            'list' => '/consultations',
            'create' => '/consultations',
            'show' => '/consultations/{id}',
            'update' => '/consultations/{id}',
            'delete' => '/consultations/{id}',
            'by_patient' => '/patients/{patient_id}/consultations',
        ],
        'lims' => [
            'requests' => '/lims/requests',
            'tests' => '/lims/tests',
            'results' => '/lims/results',
            'by_patient' => '/patients/{patient_id}/lab-requests',
        ],
        'ris' => [
            'exams' => '/ris/exams',
            'schedule' => '/ris/schedule',
            'by_patient' => '/patients/{patient_id}/radiology-exams',
        ],
        'cash' => [
            'transactions' => '/cash/transactions',
            'by_patient' => '/patients/{patient_id}/transactions',
        ],
        'certificates' => [
            'list' => '/certificates',
            'create' => '/certificates',
            'show' => '/certificates/{id}',
            'by_patient' => '/patients/{patient_id}/certificates',
        ],
        'queue' => [
            'tickets' => '/queue/tickets',
            'service_points' => '/queue/service-points',
            'current' => '/queue/current',
        ],
        'hospitalization' => [
            'admissions' => '/hospitalization/admissions',
            'beds' => '/hospitalization/beds',
            'by_patient' => '/patients/{patient_id}/hospitalizations',
        ],
        'dashboard' => [
            'stats' => '/dashboard/stats',
            'widgets' => '/dashboard/widgets',
            'recent_activities' => '/dashboard/recent-activities',
        ],
        'reports' => [
            'generate' => '/reports/generate',
            'list' => '/reports',
            'download' => '/reports/{id}/download',
        ],
    ],
];
?>

