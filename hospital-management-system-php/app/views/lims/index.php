<?php
$title = 'Laboratoire - LIMS';
$pageTitle = 'Laboratoire - LIMS';
$currentModule = 'lims';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Système de Gestion du Laboratoire</h4>
                <small class="text-muted">Gérez les tests, demandes et résultats de laboratoire</small>
            </div>
            <div>
                <div class="btn-group">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createRequestModal">
                        <i class="fas fa-plus me-2"></i>
                        Nouvelle Demande
                    </button>
                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#createTestModal">
                        <i class="fas fa-flask me-2"></i>
                        Nouveau Test
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistiques rapides -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['pending_requests'] ?? 0 ?></h4>
                        <small>Demandes en attente</small>
                    </div>
                    <i class="fas fa-hourglass-half fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['in_progress'] ?? 0 ?></h4>
                        <small>En cours</small>
                    </div>
                    <i class="fas fa-spinner fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['completed_today'] ?? 0 ?></h4>
                        <small>Terminés aujourd'hui</small>
                    </div>
                    <i class="fas fa-check-circle fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['total_tests'] ?? 0 ?></h4>
                        <small>Tests disponibles</small>
                    </div>
                    <i class="fas fa-flask fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Onglets -->
<ul class="nav nav-tabs mb-4" id="limsTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="requests-tab" data-bs-toggle="tab" data-bs-target="#requests" type="button" role="tab">
            <i class="fas fa-file-medical me-2"></i>Demandes
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="tests-tab" data-bs-toggle="tab" data-bs-target="#tests" type="button" role="tab">
            <i class="fas fa-flask me-2"></i>Tests
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="results-tab" data-bs-toggle="tab" data-bs-target="#results" type="button" role="tab">
            <i class="fas fa-chart-line me-2"></i>Résultats
        </button>
    </li>
</ul>

<div class="tab-content" id="limsTabContent">
    <!-- Onglet Demandes -->
    <div class="tab-pane fade show active" id="requests" role="tabpanel">
        <!-- Filtres pour les demandes -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <input type="hidden" name="tab" value="requests">
                    <div class="col-md-3">
                        <label for="search_request" class="form-label">Rechercher</label>
                        <input type="text" class="form-control" id="search_request" name="search" 
                               placeholder="Patient, ID demande..." value="<?= $_GET['search'] ?? '' ?>">
                    </div>
                    <div class="col-md-3">
                        <label for="status_request" class="form-label">Statut</label>
                        <select class="form-select" id="status_request" name="status">
                            <option value="">Tous</option>
                            <option value="PENDING" <?= ($_GET['status'] ?? '') === 'PENDING' ? 'selected' : '' ?>>En attente</option>
                            <option value="COLLECTED" <?= ($_GET['status'] ?? '') === 'COLLECTED' ? 'selected' : '' ?>>Échantillon collecté</option>
                            <option value="IN_PROGRESS" <?= ($_GET['status'] ?? '') === 'IN_PROGRESS' ? 'selected' : '' ?>>En cours</option>
                            <option value="COMPLETED" <?= ($_GET['status'] ?? '') === 'COMPLETED' ? 'selected' : '' ?>>Terminé</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="date_from" class="form-label">Du</label>
                        <input type="date" class="form-control" id="date_from" name="date_from" 
                               value="<?= $_GET['date_from'] ?? '' ?>">
                    </div>
                    <div class="col-md-2">
                        <label for="date_to" class="form-label">Au</label>
                        <input type="date" class="form-control" id="date_to" name="date_to" 
                               value="<?= $_GET['date_to'] ?? '' ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Liste des demandes -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Patient</th>
                                <th>Tests demandés</th>
                                <th>Date demande</th>
                                <th>Médecin</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($labRequests)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="fas fa-file-medical fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Aucune demande trouvée</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($labRequests as $request): ?>
                                    <tr>
                                        <td>
                                            <strong><?= $request['id'] ?></strong>
                                            <br><small class="text-muted"><?= $request['request_number'] ?></small>
                                        </td>
                                        <td>
                                            <strong><?= htmlspecialchars($request['patient_name']) ?></strong>
                                            <br><small class="text-muted">ID: <?= $request['patient_id'] ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary"><?= count($request['tests']) ?> test(s)</span>
                                            <br><small class="text-muted"><?= implode(', ', array_slice($request['test_names'], 0, 2)) ?><?= count($request['test_names']) > 2 ? '...' : '' ?></small>
                                        </td>
                                        <td>
                                            <strong><?= date('d/m/Y', strtotime($request['request_date'])) ?></strong>
                                            <br><small class="text-muted"><?= date('H:i', strtotime($request['created_at'])) ?></small>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($request['doctor_name']) ?>
                                            <br><small class="text-muted"><?= htmlspecialchars($request['department']) ?></small>
                                        </td>
                                        <td>
                                            <?php
                                            $statusColors = [
                                                'PENDING' => 'warning',
                                                'COLLECTED' => 'info',
                                                'IN_PROGRESS' => 'primary',
                                                'COMPLETED' => 'success'
                                            ];
                                            $statusLabels = [
                                                'PENDING' => 'En attente',
                                                'COLLECTED' => 'Collecté',
                                                'IN_PROGRESS' => 'En cours',
                                                'COMPLETED' => 'Terminé'
                                            ];
                                            ?>
                                            <span class="badge bg-<?= $statusColors[$request['status']] ?? 'secondary' ?>">
                                                <?= $statusLabels[$request['status']] ?? $request['status'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn btn-outline-primary" 
                                                        onclick="viewRequest(<?= $request['id'] ?>)"
                                                        title="Voir les détails">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <?php if ($request['status'] === 'PENDING'): ?>
                                                    <button type="button" class="btn btn-outline-success" 
                                                            onclick="collectSample(<?= $request['id'] ?>)"
                                                            title="Marquer comme collecté">
                                                        <i class="fas fa-vial"></i>
                                                    </button>
                                                <?php endif; ?>
                                                <?php if (in_array($request['status'], ['COLLECTED', 'IN_PROGRESS'])): ?>
                                                    <button type="button" class="btn btn-outline-info" 
                                                            onclick="addResults(<?= $request['id'] ?>)"
                                                            title="Ajouter résultats">
                                                        <i class="fas fa-plus-circle"></i>
                                                    </button>
                                                <?php endif; ?>
                                                <?php if ($request['status'] === 'COMPLETED'): ?>
                                                    <button type="button" class="btn btn-outline-secondary" 
                                                            onclick="printReport(<?= $request['id'] ?>)"
                                                            title="Imprimer rapport">
                                                        <i class="fas fa-print"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Onglet Tests -->
    <div class="tab-pane fade" id="tests" role="tabpanel">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom du test</th>
                                <th>Catégorie</th>
                                <th>Prix</th>
                                <th>Unité</th>
                                <th>Valeurs normales</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($labTests)): ?>
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <i class="fas fa-flask fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Aucun test trouvé</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($labTests as $test): ?>
                                    <tr>
                                        <td><?= $test['id'] ?></td>
                                        <td>
                                            <strong><?= htmlspecialchars($test['name']) ?></strong>
                                            <?php if (!empty($test['code'])): ?>
                                                <br><small class="text-muted">Code: <?= htmlspecialchars($test['code']) ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                <?= htmlspecialchars($test['category']) ?>
                                            </span>
                                        </td>
                                        <td><?= number_format($test['price'], 0, ',', ' ') ?> FCFA</td>
                                        <td><?= htmlspecialchars($test['unit'] ?? 'N/A') ?></td>
                                        <td>
                                            <?php if (!empty($test['normal_range'])): ?>
                                                <small><?= htmlspecialchars($test['normal_range']) ?></small>
                                            <?php else: ?>
                                                <small class="text-muted">N/A</small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?= $test['active'] ? 'success' : 'danger' ?>">
                                                <?= $test['active'] ? 'Actif' : 'Inactif' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn btn-outline-warning" 
                                                        onclick="editTest(<?= $test['id'] ?>)"
                                                        title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-outline-<?= $test['active'] ? 'danger' : 'success' ?>" 
                                                        onclick="toggleTestStatus(<?= $test['id'] ?>, <?= $test['active'] ? 'false' : 'true' ?>)"
                                                        title="<?= $test['active'] ? 'Désactiver' : 'Activer' ?>">
                                                    <i class="fas fa-<?= $test['active'] ? 'pause' : 'play' ?>"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Onglet Résultats -->
    <div class="tab-pane fade" id="results" role="tabpanel">
        <div class="card">
            <div class="card-body">
                <p class="text-muted">Les résultats sont gérés dans les détails de chaque demande.</p>
                <a href="#requests" class="btn btn-primary" data-bs-toggle="tab">
                    <i class="fas fa-arrow-left me-2"></i>
                    Voir les demandes
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Création Demande -->
<div class="modal fade" id="createRequestModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-file-medical me-2"></i>
                    Nouvelle Demande de Laboratoire
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="createRequestForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="patient_id" class="form-label">Patient *</label>
                            <select class="form-select" id="patient_id" name="patient_id" required>
                                <option value="">Sélectionner un patient...</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="doctor_id" class="form-label">Médecin prescripteur *</label>
                            <select class="form-select" id="doctor_id" name="doctor_id" required>
                                <option value="">Sélectionner un médecin...</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="request_date" class="form-label">Date de demande *</label>
                            <input type="date" class="form-control" id="request_date" name="request_date" required>
                        </div>
                        <div class="col-md-6">
                            <label for="priority" class="form-label">Priorité</label>
                            <select class="form-select" id="priority" name="priority">
                                <option value="NORMAL">Normale</option>
                                <option value="URGENT">Urgente</option>
                                <option value="STAT">STAT</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="tests" class="form-label">Tests demandés *</label>
                            <div class="border rounded p-3" style="max-height: 200px; overflow-y: auto;">
                                <div id="testsList">
                                    <!-- Tests will be loaded here -->
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="clinical_info" class="form-label">Informations cliniques</label>
                            <textarea class="form-control" id="clinical_info" name="clinical_info" rows="3" 
                                      placeholder="Informations cliniques pertinentes..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>
                        Créer la demande
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Création Test -->
<div class="modal fade" id="createTestModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-flask me-2"></i>
                    Nouveau Test de Laboratoire
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="createTestForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="test_name" class="form-label">Nom du test *</label>
                            <input type="text" class="form-control" id="test_name" name="name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="test_code" class="form-label">Code</label>
                            <input type="text" class="form-control" id="test_code" name="code">
                        </div>
                        <div class="col-md-6">
                            <label for="category" class="form-label">Catégorie *</label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="">Sélectionner...</option>
                                <option value="Hématologie">Hématologie</option>
                                <option value="Biochimie">Biochimie</option>
                                <option value="Microbiologie">Microbiologie</option>
                                <option value="Immunologie">Immunologie</option>
                                <option value="Parasitologie">Parasitologie</option>
                                <option value="Urologie">Urologie</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="price" class="form-label">Prix (FCFA) *</label>
                            <input type="number" class="form-control" id="price" name="price" min="0" required>
                        </div>
                        <div class="col-md-6">
                            <label for="unit" class="form-label">Unité</label>
                            <input type="text" class="form-control" id="unit" name="unit" placeholder="mg/dL, g/L, etc.">
                        </div>
                        <div class="col-md-6">
                            <label for="sample_type" class="form-label">Type d'échantillon</label>
                            <select class="form-select" id="sample_type" name="sample_type">
                                <option value="">Sélectionner...</option>
                                <option value="Sang">Sang</option>
                                <option value="Urine">Urine</option>
                                <option value="Selles">Selles</option>
                                <option value="Salive">Salive</option>
                                <option value="Autre">Autre</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="normal_range" class="form-label">Valeurs normales</label>
                            <input type="text" class="form-control" id="normal_range" name="normal_range" 
                                   placeholder="Ex: 3.5-5.0 g/dL">
                        </div>
                        <div class="col-12">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="2"></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="test_active" name="active" checked>
                                <label class="form-check-label" for="test_active">
                                    Test actif
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>
                        Créer le test
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();

// Scripts spécifiques à la page
ob_start();
?>
<script>
// Fonctions pour les demandes
function viewRequest(id) {
    window.location.href = `/lims/request/view/${id}`;
}

function collectSample(id) {
    if (confirm('Marquer l\'échantillon comme collecté ?')) {
        updateRequestStatus(id, 'COLLECTED');
    }
}

function addResults(id) {
    window.location.href = `/lims/request/results/${id}`;
}

function printReport(id) {
    window.open(`/lims/request/report/${id}`, '_blank');
}

function updateRequestStatus(id, status) {
    fetch(`/lims/request/update-status/${id}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ status: status })
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            location.reload();
        } else {
            alert('Erreur: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Une erreur est survenue');
    });
}

// Fonctions pour les tests
function editTest(id) {
    window.location.href = `/lims/test/edit/${id}`;
}

function toggleTestStatus(id, active) {
    const action = active ? 'activer' : 'désactiver';
    if (confirm(`Êtes-vous sûr de vouloir ${action} ce test ?`)) {
        fetch(`/lims/test/update-status/${id}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ active: active })
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                location.reload();
            } else {
                alert('Erreur: ' + result.message);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Une erreur est survenue');
        });
    }
}

// Chargement des données
document.addEventListener('DOMContentLoaded', function() {
    loadPatients();
    loadDoctors();
    loadTests();
    
    // Définir la date par défaut à aujourd'hui
    document.getElementById('request_date').value = new Date().toISOString().split('T')[0];
});

function loadPatients() {
    fetch('/patients/api/list')
    .then(response => response.json())
    .then(patients => {
        const select = document.getElementById('patient_id');
        select.innerHTML = '<option value="">Sélectionner un patient...</option>';
        
        patients.forEach(patient => {
            const option = document.createElement('option');
            option.value = patient.id;
            option.textContent = `${patient.first_name} ${patient.last_name} (${patient.unique_id})`;
            select.appendChild(option);
        });
    })
    .catch(error => {
        console.error('Erreur lors du chargement des patients:', error);
    });
}

function loadDoctors() {
    fetch('/doctors/api/list')
    .then(response => response.json())
    .then(doctors => {
        const select = document.getElementById('doctor_id');
        select.innerHTML = '<option value="">Sélectionner un médecin...</option>';
        
        doctors.forEach(doctor => {
            const option = document.createElement('option');
            option.value = doctor.id;
            option.textContent = `Dr. ${doctor.first_name} ${doctor.last_name} - ${doctor.speciality}`;
            select.appendChild(option);
        });
    })
    .catch(error => {
        console.error('Erreur lors du chargement des médecins:', error);
    });
}

function loadTests() {
    fetch('/lims/tests/api/list')
    .then(response => response.json())
    .then(tests => {
        const container = document.getElementById('testsList');
        container.innerHTML = '';
        
        tests.forEach(test => {
            const div = document.createElement('div');
            div.className = 'form-check';
            div.innerHTML = `
                <input class="form-check-input" type="checkbox" value="${test.id}" id="test_${test.id}" name="tests[]">
                <label class="form-check-label" for="test_${test.id}">
                    <strong>${test.name}</strong> - ${test.category}
                    <br><small class="text-muted">${test.price} FCFA</small>
                </label>
            `;
            container.appendChild(div);
        });
    })
    .catch(error => {
        console.error('Erreur lors du chargement des tests:', error);
    });
}

// Gestion des formulaires
document.getElementById('createRequestForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    // Récupérer les tests sélectionnés
    const selectedTests = [];
    document.querySelectorAll('input[name="tests[]"]:checked').forEach(checkbox => {
        selectedTests.push(parseInt(checkbox.value));
    });
    data.tests = selectedTests;
    
    if (selectedTests.length === 0) {
        alert('Veuillez sélectionner au moins un test');
        return;
    }
    
    fetch('/lims/request/create', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            location.reload();
        } else {
            alert('Erreur: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Une erreur est survenue');
    });
});

document.getElementById('createTestForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    data.active = document.getElementById('test_active').checked;
    
    fetch('/lims/test/create', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            location.reload();
        } else {
            alert('Erreur: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Une erreur est survenue');
    });
});

// Gérer les onglets avec l'URL
const urlParams = new URLSearchParams(window.location.search);
const activeTab = urlParams.get('tab');
if (activeTab) {
    const tabElement = document.getElementById(`${activeTab}-tab`);
    if (tabElement) {
        const tab = new bootstrap.Tab(tabElement);
        tab.show();
    }
}
</script>
<?php
$scripts = ob_get_clean();

include __DIR__ . '/../layouts/main.php';
?>

