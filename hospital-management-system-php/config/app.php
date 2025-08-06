<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Application Name
    |--------------------------------------------------------------------------
    */
    'name' => getenv('APP_NAME') ?: 'Hospital Management System',

    /*
    |--------------------------------------------------------------------------
    | Application Environment
    |--------------------------------------------------------------------------
    */
    'env' => getenv('APP_ENV') ?: 'production',

    /*
    |--------------------------------------------------------------------------
    | Application Debug Mode
    |--------------------------------------------------------------------------
    */
    'debug' => getenv('APP_DEBUG') === 'true',

    /*
    |--------------------------------------------------------------------------
    | Application URL
    |--------------------------------------------------------------------------
    */
    'url' => getenv('APP_URL') ?: 'http://localhost',

    /*
    |--------------------------------------------------------------------------
    | Application Timezone
    |--------------------------------------------------------------------------
    */
    'timezone' => 'Africa/Abidjan',

    /*
    |--------------------------------------------------------------------------
    | Application Locale Configuration
    |--------------------------------------------------------------------------
    */
    'locale' => 'fr',
    'fallback_locale' => 'en',

    /*
    |--------------------------------------------------------------------------
    | Application Key
    |--------------------------------------------------------------------------
    */
    'key' => getenv('APP_KEY') ?: 'base64:' . base64_encode(random_bytes(32)),

    /*
    |--------------------------------------------------------------------------
    | Autoloaded Service Providers
    |--------------------------------------------------------------------------
    */
    'providers' => [
        // Core Service Providers
        'App\Providers\DatabaseServiceProvider',
        'App\Providers\ViewServiceProvider',
        'App\Providers\RouteServiceProvider',
        'App\Providers\AuthServiceProvider',
        'App\Providers\SessionServiceProvider',
    ],

    /*
    |--------------------------------------------------------------------------
    | Class Aliases
    |--------------------------------------------------------------------------
    */
    'aliases' => [
        'DB' => 'App\Database\DB',
        'View' => 'App\View\View',
        'Route' => 'App\Routing\Route',
        'Auth' => 'App\Auth\Auth',
        'Session' => 'App\Session\Session',
    ],

    /*
    |--------------------------------------------------------------------------
    | Hospital Configuration
    |--------------------------------------------------------------------------
    */
    'hospital' => [
        'name' => getenv('HOSPITAL_NAME') ?: 'Centre Hospitalier Universitaire',
        'address' => getenv('HOSPITAL_ADDRESS') ?: 'Abidjan, Côte d\'Ivoire',
        'phone' => getenv('HOSPITAL_PHONE') ?: '+225 XX XX XX XX',
        'email' => getenv('HOSPITAL_EMAIL') ?: 'contact@hospital.ci',
        'logo' => getenv('HOSPITAL_LOGO') ?: '/assets/img/logo.png',
        'website' => getenv('HOSPITAL_WEBSITE') ?: 'https://hospital.ci',
    ],

    /*
    |--------------------------------------------------------------------------
    | File Upload Configuration
    |--------------------------------------------------------------------------
    */
    'upload' => [
        'max_size' => 10 * 1024 * 1024, // 10MB
        'allowed_types' => ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx'],
        'patient_photos_path' => 'storage/uploads/patients',
        'documents_path' => 'storage/uploads/documents',
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Configuration
    |--------------------------------------------------------------------------
    */
    'security' => [
        'password_min_length' => 8,
        'session_lifetime' => 120, // minutes
        'csrf_protection' => true,
        'force_https' => getenv('FORCE_HTTPS') === 'true',
    ],

    /*
    |--------------------------------------------------------------------------
    | API Configuration
    |--------------------------------------------------------------------------
    */
    'api' => [
        'version' => 'v1',
        'rate_limit' => 60, // requests per minute
        'cors_origins' => explode(',', getenv('CORS_ORIGINS') ?: '*'),
        'cors_methods' => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
        'cors_headers' => ['Content-Type', 'Authorization', 'X-Requested-With'],
    ],
];
?>

