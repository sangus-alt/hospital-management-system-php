<?php

return [
    /*
    |--------------------------------------------------------------------------
    | API Routes Configuration
    |--------------------------------------------------------------------------
    */
    'api' => [
        'prefix' => 'api/v1',
        'middleware' => ['cors', 'auth:api'],
        'rate_limit' => 60,
        
        'routes' => [
            // Authentication Routes
            'auth' => [
                'prefix' => 'auth',
                'middleware' => ['cors'],
                'routes' => [
                    'POST /login' => 'AuthController@login',
                    'POST /logout' => 'AuthController@logout',
                    'POST /refresh' => 'AuthController@refresh',
                    'GET /me' => 'AuthController@me',
                    'POST /register' => 'AuthController@register',
                    'POST /forgot-password' => 'AuthController@forgotPassword',
                    'POST /reset-password' => 'AuthController@resetPassword',
                ],
            ],

            // Patient Routes
            'patients' => [
                'prefix' => 'patients',
                'controller' => 'PatientController',
                'routes' => [
                    'GET /' => 'index',
                    'POST /' => 'store',
                    'GET /{id}' => 'show',
                    'PUT /{id}' => 'update',
                    'DELETE /{id}' => 'destroy',
                    'GET /search' => 'search',
                    'POST /{id}/photo' => 'uploadPhoto',
                    'GET /{id}/consultations' => 'consultations',
                    'GET /{id}/lab-requests' => 'labRequests',
                    'GET /{id}/radiology-exams' => 'radiologyExams',
                    'GET /{id}/transactions' => 'transactions',
                    'GET /{id}/certificates' => 'certificates',
                    'GET /{id}/hospitalizations' => 'hospitalizations',
                ],
            ],

            // Consultation Routes
            'consultations' => [
                'prefix' => 'consultations',
                'controller' => 'ConsultationController',
                'routes' => [
                    'GET /' => 'index',
                    'POST /' => 'store',
                    'GET /{id}' => 'show',
                    'PUT /{id}' => 'update',
                    'DELETE /{id}' => 'destroy',
                    'POST /{id}/complete' => 'complete',
                    'POST /{id}/cancel' => 'cancel',
                ],
            ],

            // LIMS Routes
            'lims' => [
                'prefix' => 'lims',
                'controller' => 'LimsController',
                'routes' => [
                    'GET /requests' => 'requests',
                    'POST /requests' => 'createRequest',
                    'GET /requests/{id}' => 'showRequest',
                    'PUT /requests/{id}' => 'updateRequest',
                    'POST /requests/{id}/collect' => 'collectSample',
                    'POST /requests/{id}/results' => 'addResults',
                    'GET /tests' => 'tests',
                    'POST /tests' => 'createTest',
                    'GET /results' => 'results',
                    'GET /stats' => 'stats',
                ],
            ],

            // RIS Routes
            'ris' => [
                'prefix' => 'ris',
                'controller' => 'RisController',
                'routes' => [
                    'GET /exams' => 'exams',
                    'POST /exams' => 'createExam',
                    'GET /exams/{id}' => 'showExam',
                    'PUT /exams/{id}' => 'updateExam',
                    'POST /exams/{id}/complete' => 'completeExam',
                    'POST /exams/{id}/cancel' => 'cancelExam',
                    'GET /schedule' => 'schedule',
                    'GET /rooms' => 'rooms',
                    'GET /stats' => 'stats',
                ],
            ],

            // Cash Routes
            'cash' => [
                'prefix' => 'cash',
                'controller' => 'CashController',
                'routes' => [
                    'GET /transactions' => 'transactions',
                    'POST /transactions' => 'createTransaction',
                    'GET /transactions/{id}' => 'showTransaction',
                    'PUT /transactions/{id}' => 'updateTransaction',
                    'POST /transactions/{id}/complete' => 'completeTransaction',
                    'POST /transactions/{id}/cancel' => 'cancelTransaction',
                    'POST /transactions/{id}/refund' => 'refundTransaction',
                    'GET /stats' => 'stats',
                    'GET /daily-report' => 'dailyReport',
                ],
            ],

            // Certificate Routes
            'certificates' => [
                'prefix' => 'certificates',
                'controller' => 'CertificateController',
                'routes' => [
                    'GET /' => 'index',
                    'POST /' => 'store',
                    'GET /{id}' => 'show',
                    'PUT /{id}' => 'update',
                    'DELETE /{id}' => 'destroy',
                    'POST /{id}/issue' => 'issue',
                    'POST /{id}/cancel' => 'cancel',
                    'GET /{id}/pdf' => 'generatePdf',
                    'POST /{id}/send-email' => 'sendEmail',
                    'GET /templates' => 'templates',
                ],
            ],

            // Queue Routes
            'queue' => [
                'prefix' => 'queue',
                'controller' => 'QueueController',
                'routes' => [
                    'GET /tickets' => 'tickets',
                    'POST /tickets' => 'createTicket',
                    'GET /tickets/{id}' => 'showTicket',
                    'PUT /tickets/{id}' => 'updateTicket',
                    'POST /tickets/{id}/call' => 'callTicket',
                    'POST /tickets/{id}/complete' => 'completeTicket',
                    'POST /tickets/{id}/cancel' => 'cancelTicket',
                    'GET /service-points' => 'servicePoints',
                    'POST /service-points' => 'createServicePoint',
                    'GET /current' => 'currentTickets',
                    'GET /display' => 'displayData',
                    'GET /stats' => 'stats',
                ],
            ],

            // Hospitalization Routes
            'hospitalization' => [
                'prefix' => 'hospitalization',
                'controller' => 'HospitalizationController',
                'routes' => [
                    'GET /admissions' => 'admissions',
                    'POST /admissions' => 'createAdmission',
                    'GET /admissions/{id}' => 'showAdmission',
                    'PUT /admissions/{id}' => 'updateAdmission',
                    'POST /admissions/{id}/discharge' => 'discharge',
                    'POST /admissions/{id}/transfer' => 'transfer',
                    'GET /beds' => 'beds',
                    'POST /beds' => 'createBed',
                    'PUT /beds/{id}' => 'updateBed',
                    'GET /stats' => 'stats',
                ],
            ],

            // Dashboard Routes
            'dashboard' => [
                'prefix' => 'dashboard',
                'controller' => 'DashboardController',
                'routes' => [
                    'GET /stats' => 'stats',
                    'GET /widgets' => 'widgets',
                    'GET /recent-activities' => 'recentActivities',
                    'GET /notifications' => 'notifications',
                    'POST /widgets' => 'saveWidget',
                    'PUT /widgets/{id}' => 'updateWidget',
                    'DELETE /widgets/{id}' => 'deleteWidget',
                ],
            ],

            // Report Routes
            'reports' => [
                'prefix' => 'reports',
                'controller' => 'ReportController',
                'routes' => [
                    'GET /' => 'index',
                    'POST /generate' => 'generate',
                    'GET /{id}' => 'show',
                    'GET /{id}/download' => 'download',
                    'DELETE /{id}' => 'destroy',
                    'GET /templates' => 'templates',
                    'POST /schedule' => 'schedule',
                ],
            ],

            // System Routes
            'system' => [
                'prefix' => 'system',
                'controller' => 'SystemController',
                'routes' => [
                    'GET /config' => 'config',
                    'PUT /config' => 'updateConfig',
                    'GET /health' => 'health',
                    'GET /version' => 'version',
                    'POST /backup' => 'backup',
                    'GET /logs' => 'logs',
                ],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Web Routes Configuration
    |--------------------------------------------------------------------------
    */
    'web' => [
        'middleware' => ['web', 'auth'],
        
        'routes' => [
            // Dashboard
            'GET /' => 'DashboardController@index',
            'GET /dashboard' => 'DashboardController@index',

            // Patients
            'GET /patients' => 'PatientController@index',
            'GET /patients/create' => 'PatientController@create',
            'POST /patients' => 'PatientController@store',
            'GET /patients/{id}' => 'PatientController@show',
            'GET /patients/{id}/edit' => 'PatientController@edit',
            'PUT /patients/{id}' => 'PatientController@update',
            'DELETE /patients/{id}' => 'PatientController@destroy',

            // Consultations
            'GET /consultations' => 'ConsultationController@index',
            'GET /consultations/create' => 'ConsultationController@create',
            'POST /consultations' => 'ConsultationController@store',
            'GET /consultations/{id}' => 'ConsultationController@show',
            'GET /consultations/{id}/edit' => 'ConsultationController@edit',
            'PUT /consultations/{id}' => 'ConsultationController@update',

            // LIMS
            'GET /lims' => 'LimsController@index',
            'GET /lims/create' => 'LimsController@create',
            'POST /lims' => 'LimsController@store',

            // RIS
            'GET /ris' => 'RisController@index',
            'GET /ris/create' => 'RisController@create',
            'POST /ris' => 'RisController@store',

            // Cash
            'GET /cash' => 'CashController@index',
            'GET /cash/create' => 'CashController@create',
            'POST /cash' => 'CashController@store',
            'GET /cash/{id}' => 'CashController@show',
            'GET /cash/{id}/edit' => 'CashController@edit',
            'PUT /cash/{id}' => 'CashController@update',

            // Certificates
            'GET /certificates' => 'CertificateController@index',
            'GET /certificates/create' => 'CertificateController@create',
            'POST /certificates' => 'CertificateController@store',
            'GET /certificates/{id}' => 'CertificateController@show',
            'GET /certificates/{id}/edit' => 'CertificateController@edit',
            'PUT /certificates/{id}' => 'CertificateController@update',

            // Queue
            'GET /queue' => 'QueueController@index',

            // Hospitalization
            'GET /hospitalization' => 'HospitalizationController@index',

            // Reports
            'GET /reports' => 'ReportController@index',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Route Middleware
    |--------------------------------------------------------------------------
    */
    'middleware' => [
        'cors' => 'App\Middleware\CorsMiddleware',
        'auth' => 'App\Middleware\AuthMiddleware',
        'auth:api' => 'App\Middleware\ApiAuthMiddleware',
        'throttle' => 'App\Middleware\ThrottleMiddleware',
        'csrf' => 'App\Middleware\CsrfMiddleware',
    ],
];
?>

