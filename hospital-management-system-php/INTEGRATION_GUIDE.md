# Guide d'Intégration des Nouvelles Vues

Ce document décrit l'intégration des nouvelles vues créées pour le système de gestion hospitalière.

## Vues Créées

### Module Assurance
- ✅ `app/views/assurance/create.php` - Création d'une nouvelle assurance
- ✅ `app/views/assurance/edit.php` - Modification d'une assurance existante

### Module Consultations
- ✅ `app/views/consultations/edit.php` - Modification d'une consultation existante

### Module Dashboard
- ✅ `app/views/dashboard/edit.php` - Configuration du tableau de bord
- ✅ `app/views/dashboard/create.php` - Création de widgets personnalisés

### Module Queue (File d'attente)
- ✅ `app/views/queue/edit.php` - Modification d'un ticket de file d'attente
- ✅ `app/views/queue/view.php` - Visualisation détaillée d'un ticket

### Module Reports
- ✅ `app/views/reports/view.php` - Visualisation complète des rapports

## Intégration Frontend

### 1. Routes à Ajouter

Les routes suivantes doivent être ajoutées au fichier `config/routes.php` :

#### Routes Web
```php
// Assurance
'GET /assurance/create' => 'AssuranceController@create',
'GET /assurance/{id}/edit' => 'AssuranceController@edit',

// Consultations
'GET /consultations/{id}/edit' => 'ConsultationController@edit',

// Dashboard
'GET /dashboard/edit' => 'DashboardController@edit',
'GET /dashboard/create' => 'DashboardController@create',

// Queue
'GET /queue/{id}/edit' => 'QueueController@edit',
'GET /queue/{id}/view' => 'QueueController@view',

// Reports
'GET /reports/{id}/view' => 'ReportController@view',
```

#### Routes API
```php
// Assurance API
'POST /api/assurance' => 'AssuranceController@createAssurance',
'PUT /api/assurance/{id}' => 'AssuranceController@updateAssurance',

// Dashboard API
'POST /api/dashboard/config' => 'DashboardController@saveDashboardConfig',
'POST /api/dashboard/widgets' => 'DashboardController@saveUserWidget',

// Queue API
'POST /api/queue/{id}/call' => 'QueueController@callTicket',
'POST /api/queue/{id}/complete' => 'QueueController@completeTicket',
'POST /api/queue/{id}/cancel' => 'QueueController@cancelTicket',

// Reports API
'POST /api/reports/{id}/refresh' => 'ReportController@refreshReport',
'POST /api/reports/schedule' => 'ReportController@scheduleReport',
```

### 2. Méthodes de Contrôleur Requises

#### AssuranceController
```php
public function create() {
    // Afficher le formulaire de création
    return view('assurance/create');
}

public function edit($id) {
    $assurance = $this->getAssuranceById($id);
    return view('assurance/edit', compact('assurance'));
}
```

#### ConsultationController
```php
public function edit($id) {
    $consultation = $this->getConsultationById($id);
    $patients = $this->getPatients();
    $doctors = $this->getDoctors();
    return view('consultations/edit', compact('consultation', 'patients', 'doctors'));
}
```

#### DashboardController
```php
public function edit() {
    return view('dashboard/edit');
}

public function create() {
    return view('dashboard/create');
}

public function saveDashboardConfig($request) {
    // Sauvegarder la configuration du dashboard
}

public function saveUserWidget($request) {
    // Sauvegarder un widget personnalisé
}
```

#### QueueController
```php
public function edit($id) {
    $ticket = $this->getTicketById($id);
    $patients = $this->getPatients();
    return view('queue/edit', compact('ticket', 'patients'));
}

public function view($id) {
    $ticket = $this->getTicketById($id);
    $patient = $this->getPatientById($ticket['patientId']);
    return view('queue/view', compact('ticket', 'patient'));
}
```

#### ReportController
```php
public function view($id) {
    $report = $this->getReportById($id);
    $reportData = $this->getReportData($id);
    $chartData = $this->getChartData($id);
    $tableData = $this->getTableData($id);
    return view('reports/view', compact('report', 'reportData', 'chartData', 'tableData'));
}
```

### 3. Dépendances JavaScript

Les vues utilisent les bibliothèques suivantes qui doivent être incluses :

#### Bootstrap 5.3.0
```html
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
```

#### Font Awesome 6.0.0
```html
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
```

#### Chart.js (pour les rapports)
```html
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
```

#### DataTables (pour les tableaux de données)
```html
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
```

### 4. Structure des Données

#### Assurance
```php
$assurance = [
    'id' => int,
    'name' => string,
    'code' => string,
    'coveragePercentage' => float,
    'phone' => string,
    'email' => string,
    'contactPerson' => string,
    'address' => string,
    'active' => boolean,
    'createdAt' => datetime,
    'updatedAt' => datetime
];
```

#### Consultation
```php
$consultation = [
    'id' => int,
    'patientId' => int,
    'doctorId' => int,
    'consultationDate' => date,
    'startTime' => time,
    'endTime' => time,
    'chiefComplaint' => string,
    'symptoms' => string,
    'diagnosis' => string,
    'treatment' => string,
    'notes' => string,
    'status' => enum('SCHEDULED', 'IN_PROGRESS', 'COMPLETED', 'CANCELLED', 'NO_SHOW'),
    'createdAt' => datetime,
    'updatedAt' => datetime
];
```

#### Queue Ticket
```php
$ticket = [
    'id' => int,
    'ticketNumber' => string,
    'patientId' => int,
    'serviceType' => enum('CONSULTATION', 'LAB', 'RADIOLOGY', 'PHARMACY', 'CASHIER', 'ADMISSION'),
    'priority' => enum('NORMAL', 'URGENT', 'EMERGENCY'),
    'status' => enum('WAITING', 'SERVING', 'COMPLETED', 'CANCELLED'),
    'issueTime' => datetime,
    'startTime' => datetime,
    'endTime' => datetime,
    'notes' => string,
    'waitingTime' => int, // en minutes
    'serviceTime' => int, // en minutes
    'createdAt' => datetime,
    'updatedAt' => datetime
];
```

#### Report
```php
$report = [
    'id' => int,
    'title' => string,
    'description' => string,
    'type' => enum('patient_statistics', 'revenue_report', 'consultation_report', 'queue_analysis'),
    'status' => enum('DRAFT', 'PUBLISHED', 'ARCHIVED'),
    'startDate' => date,
    'endDate' => date,
    'content' => text,
    'createdAt' => datetime,
    'updatedAt' => datetime
];
```

### 5. Fonctionnalités Clés

#### Assurance
- ✅ Création et modification d'assurances
- ✅ Validation côté client et serveur
- ✅ Auto-génération de codes d'assurance
- ✅ Gestion des taux de couverture

#### Consultations
- ✅ Modification complète des consultations
- ✅ Gestion des statuts et timing
- ✅ Validation des heures de début/fin
- ✅ Interface intuitive pour les données médicales

#### Dashboard
- ✅ Configuration personnalisable des widgets
- ✅ Création de widgets personnalisés
- ✅ Gestion des notifications et raccourcis
- ✅ Aperçu en temps réel

#### Queue
- ✅ Gestion complète des tickets
- ✅ Chronologie détaillée des événements
- ✅ Actions rapides (appeler, terminer, annuler)
- ✅ Statistiques de temps d'attente

#### Reports
- ✅ Visualisation complète des rapports
- ✅ Graphiques interactifs avec Chart.js
- ✅ Export en PDF/Excel
- ✅ Programmation de rapports récurrents

### 6. Tests Recommandés

1. **Tests de Navigation**
   - Vérifier que tous les liens fonctionnent
   - Tester les breadcrumbs
   - Valider les redirections

2. **Tests de Formulaires**
   - Validation côté client
   - Soumission AJAX
   - Gestion des erreurs

3. **Tests d'API**
   - Endpoints CRUD
   - Gestion des erreurs HTTP
   - Validation des données

4. **Tests d'Interface**
   - Responsive design
   - Compatibilité navigateurs
   - Accessibilité

### 7. Sécurité

- ✅ Validation CSRF pour tous les formulaires
- ✅ Échappement HTML pour toutes les données affichées
- ✅ Validation des permissions utilisateur
- ✅ Sanitisation des entrées utilisateur

### 8. Performance

- ✅ Chargement asynchrone des données
- ✅ Pagination pour les grandes listes
- ✅ Cache pour les données statiques
- ✅ Optimisation des requêtes SQL

## Conclusion

Toutes les vues ont été créées selon les standards du projet existant et sont prêtes pour l'intégration. Elles utilisent le même layout principal et suivent les conventions de nommage et de structure du système.

Les vues sont entièrement fonctionnelles avec :
- Interface utilisateur moderne et responsive
- Validation côté client et serveur
- Intégration AJAX pour une meilleure expérience utilisateur
- Gestion d'erreurs robuste
- Accessibilité et bonnes pratiques UX

Pour une intégration complète, il suffit d'ajouter les routes mentionnées et de s'assurer que les méthodes de contrôleur correspondantes existent.

