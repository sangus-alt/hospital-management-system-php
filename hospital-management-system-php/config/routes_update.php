<?php
/*
|--------------------------------------------------------------------------
| Routes supplémentaires pour les nouvelles vues
|--------------------------------------------------------------------------
| Ce fichier contient les routes supplémentaires nécessaires pour
| les nouvelles vues créées dans les modules assurance, consultation,
| dashboard, queue et reports.
*/

// Routes supplémentaires à ajouter au fichier routes.php existant

$additionalWebRoutes = [
    // Assurance Routes
    'GET /assurance' => 'AssuranceController@index',
    'GET /assurance/create' => 'AssuranceController@create',
    'POST /assurance' => 'AssuranceController@store',
    'GET /assurance/{id}' => 'AssuranceController@show',
    'GET /assurance/{id}/edit' => 'AssuranceController@edit',
    'PUT /assurance/{id}' => 'AssuranceController@update',
    'DELETE /assurance/{id}' => 'AssuranceController@destroy',

    // Consultation Routes supplémentaires
    'GET /consultations/{id}/edit' => 'ConsultationController@edit',
    'PUT /consultations/{id}' => 'ConsultationController@update',

    // Dashboard Routes supplémentaires
    'GET /dashboard/edit' => 'DashboardController@edit',
    'GET /dashboard/create' => 'DashboardController@create',
    'POST /dashboard/widgets' => 'DashboardController@storeWidget',
    'PUT /dashboard/config' => 'DashboardController@updateConfig',
    'GET /dashboard/preview' => 'DashboardController@preview',
    'GET /dashboard/widget-preview' => 'DashboardController@widgetPreview',

    // Queue Routes supplémentaires
    'GET /queue/create' => 'QueueController@create',
    'POST /queue' => 'QueueController@store',
    'GET /queue/{id}' => 'QueueController@show',
    'GET /queue/{id}/edit' => 'QueueController@edit',
    'PUT /queue/{id}' => 'QueueController@update',
    'DELETE /queue/{id}' => 'QueueController@destroy',

    // Reports Routes supplémentaires
    'GET /reports/create' => 'ReportController@create',
    'POST /reports' => 'ReportController@store',
    'GET /reports/{id}' => 'ReportController@show',
    'GET /reports/{id}/edit' => 'ReportController@edit',
    'PUT /reports/{id}' => 'ReportController@update',
    'GET /reports/{id}/view' => 'ReportController@view',
    'GET /reports/{id}/export' => 'ReportController@export',
    'POST /reports/{id}/refresh' => 'ReportController@refresh',
    'POST /reports/schedule' => 'ReportController@schedule',
];

$additionalApiRoutes = [
    // Assurance API Routes
    'assurance' => [
        'prefix' => 'assurance',
        'controller' => 'AssuranceController',
        'routes' => [
            'GET /' => 'getAllAssurances',
            'POST /' => 'createAssurance',
            'GET /{id}' => 'getAssuranceById',
            'PUT /{id}' => 'updateAssurance',
            'DELETE /{id}' => 'deleteAssurance',
            'GET /{id}/patients' => 'getPatientAssurances',
            'POST /{id}/patients' => 'addPatientAssurance',
            'PUT /patients/{id}' => 'updatePatientAssurance',
        ],
    ],

    // Dashboard API Routes supplémentaires
    'dashboard' => [
        'prefix' => 'dashboard',
        'controller' => 'DashboardController',
        'routes' => [
            'GET /summary' => 'getDashboardSummary',
            'GET /recent-patients' => 'getRecentPatients',
            'GET /today-appointments' => 'getTodayAppointments',
            'GET /config' => 'getUserDashboardConfig',
            'POST /config' => 'saveDashboardConfig',
            'POST /widgets' => 'saveUserWidget',
            'PUT /widgets/{id}' => 'updateUserWidget',
            'DELETE /widgets/{id}' => 'deleteUserWidget',
        ],
    ],

    // Queue API Routes supplémentaires
    'queue' => [
        'prefix' => 'queue',
        'controller' => 'QueueController',
        'routes' => [
            'POST /issue' => 'issueTicket',
            'GET /waiting/{serviceType}' => 'getWaitingTickets',
            'GET /next/{serviceType}' => 'getNextTicket',
            'POST /{id}/call' => 'callTicket',
            'POST /{id}/complete' => 'completeTicket',
            'POST /{id}/cancel' => 'cancelTicket',
            'GET /service-points' => 'getAllServicePoints',
            'GET /service-points/{serviceType}' => 'getServicePointsByType',
            'POST /service-points' => 'createServicePoint',
        ],
    ],

    // Reports API Routes supplémentaires
    'reports' => [
        'prefix' => 'reports',
        'controller' => 'ReportController',
        'routes' => [
            'GET /' => 'getAllReports',
            'POST /' => 'createReport',
            'GET /{id}' => 'getReportById',
            'PUT /{id}' => 'updateReport',
            'DELETE /{id}' => 'deleteReport',
            'GET /patient-statistics' => 'generatePatientStatistics',
            'GET /revenue-report' => 'generateRevenueReport',
            'GET /{id}/export' => 'exportReport',
            'POST /{id}/refresh' => 'refreshReport',
            'POST /schedule' => 'scheduleReport',
        ],
    ],
];

/*
|--------------------------------------------------------------------------
| Instructions d'intégration
|--------------------------------------------------------------------------
| 
| Pour intégrer ces routes dans le système existant :
| 
| 1. Ajouter les routes web supplémentaires dans la section 'web' > 'routes'
|    du fichier config/routes.php
| 
| 2. Ajouter les routes API supplémentaires dans la section 'api' > 'routes'
|    du fichier config/routes.php
| 
| 3. S'assurer que tous les contrôleurs mentionnés existent et ont les
|    méthodes correspondantes
| 
| 4. Vérifier que les middlewares appropriés sont appliqués
| 
| 5. Tester toutes les nouvelles routes pour s'assurer qu'elles fonctionnent
|    correctement avec les vues créées
|
*/

return [
    'web' => $additionalWebRoutes,
    'api' => $additionalApiRoutes,
];
?>

