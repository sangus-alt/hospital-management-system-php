<?php
$title = 'RIS - Système de Radiologie';
$pageTitle = 'RIS - Système de Radiologie';
$currentModule = 'ris';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">RIS - Système de Radiologie</h4>
                <small class="text-muted">Gestion des examens radiologiques et imagerie médicale</small>
            </div>
            <div>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createExamModal">
                    <i class="fas fa-x-ray me-2"></i>
                    Nouvel Examen
                </button>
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
                        <h4 class="mb-0"><?= $stats['scheduled_exams'] ?? 0 ?></h4>
                        <small>Examens programmés</small>
                    </div>
                    <i class="fas fa-calendar-alt fa-2x opacity-75"></i>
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
                    <i class="fas fa-hourglass-half fa-2x opacity-75"></i>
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
                        <h4 class="mb-0"><?= $stats['pending_reports'] ?? 0 ?></h4>
                        <small>Rapports en attente</small>
                    </div>
                    <i class="fas fa-file-medical-alt fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Onglets de navigation -->
<ul class="nav nav-tabs mb-4" id="risTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="exams-tab" data-bs-toggle="tab" data-bs-target="#exams" type="button" role="tab">
            <i class="fas fa-x-ray me-2"></i>Examens
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="schedule-tab" data-bs-toggle="tab" data-bs-target="#schedule" type="button" role="tab">
            <i class="fas fa-calendar me-2"></i>Planning
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="reports-tab" data-bs-toggle="tab" data-bs-target="#reports" type="button" role="tab">
            <i class="fas fa-file-medical me-2"></i>Rapports
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="equipment-tab" data-bs-toggle="tab" data-bs-target="#equipment" type="button" role="tab">
            <i class="fas fa-cogs me-2"></i>Équipements
        </button>
    </li>
</ul>

<div class="tab-content" id="risTabContent">
    <!-- Onglet Examens -->
    <div class="tab-pane fade show active" id="exams" role="tabpanel">
        <!-- Filtres -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label for="search" class="form-label">Rechercher</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               placeholder="Patient, N° examen..." value="<?= $_GET['search'] ?? '' ?>">
                    </div>
                    <div class="col-md-2">
                        <label for="status" class="form-label">Statut</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">Tous</option>
                            <option value="SCHEDULED" <?= ($_GET['status'] ?? '') === 'SCHEDULED' ? 'selected' : '' ?>>Programmé</option>
                            <option value="IN_PROGRESS" <?= ($_GET['status'] ?? '') === 'IN_PROGRESS' ? 'selected' : '' ?>>En cours</option>
                            <option value="COMPLETED" <?= ($_GET['status'] ?? '') === 'COMPLETED' ? 'selected' : '' ?>>Terminé</option>
                            <option value="CANCELLED" <?= ($_GET['status'] ?? '') === 'CANCELLED' ? 'selected' : '' ?>>Annulé</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="exam_type" class="form-label">Type d'examen</label>
                        <select class="form-select" id="exam_type" name="exam_type">
                            <option value="">Tous</option>
                            <?php foreach ($examTypes ?? [] as $type): ?>
                                <option value="<?= $type['id'] ?>" <?= ($_GET['exam_type'] ?? '') == $type['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($type['name']) ?>
                                </option>
                            <?php endforeach; ?>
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
                    <div class="col-md-1">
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

        <!-- Liste des examens -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>N° Examen</th>
                                <th>Patient</th>
                                <th>Type d'examen</th>
                                <th>Date/Heure</th>
                                <th>Médecin prescripteur</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($radiologyExams)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="fas fa-x-ray fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Aucun examen trouvé</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($radiologyExams as $exam): ?>
                                    <tr>
                                        <td>
                                            <strong class="text-primary"><?= $exam['exam_number'] ?? 'RAD-' . $exam['id'] ?></strong>
                                            <br><small class="text-muted">ID: <?= $exam['id'] ?></small>
                                        </td>
                                        <td>
                                            <strong><?= htmlspecialchars($exam['patient_name']) ?></strong>
                                            <br><small class="text-muted">ID: <?= $exam['patient_id'] ?></small>
                                        </td>
                                        <td>
                                            <strong><?= htmlspecialchars($exam['exam_type']) ?></strong>
                                            <?php if (!empty($exam['body_part'])): ?>
                                                <br><small class="text-muted"><?= htmlspecialchars($exam['body_part']) ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong><?= date('d/m/Y', strtotime($exam['exam_date'])) ?></strong>
                                            <br><small class="text-muted"><?= date('H:i', strtotime($exam['exam_date'])) ?></small>
                                        </td>
                                        <td>
                                            <strong><?= htmlspecialchars($exam['referring_doctor'] ?? 'N/A') ?></strong>
                                            <?php if (!empty($exam['department'])): ?>
                                                <br><small class="text-muted"><?= htmlspecialchars($exam['department']) ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php
                                            $statusColors = [
                                                'SCHEDULED' => 'primary',
                                                'IN_PROGRESS' => 'warning',
                                                'COMPLETED' => 'success',
                                                'CANCELLED' => 'danger'
                                            ];
                                            $statusLabels = [
                                                'SCHEDULED' => 'Programmé',
                                                'IN_PROGRESS' => 'En cours',
                                                'COMPLETED' => 'Terminé',
                                                'CANCELLED' => 'Annulé'
                                            ];
                                            ?>
                                            <span class="badge bg-<?= $statusColors[$exam['status']] ?? 'secondary' ?>">
                                                <?= $statusLabels[$exam['status']] ?? $exam['status'] ?>
                                            </span>
                                            <?php if ($exam['status'] === 'COMPLETED' && !empty($exam['result_date'])): ?>
                                                <br><small class="text-muted">Terminé le <?= date('d/m/Y H:i', strtotime($exam['result_date'])) ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn btn-outline-primary" 
                                                        onclick="viewExam(<?= $exam['id'] ?>)"
                                                        title="Voir les détails">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <?php if ($exam['status'] === 'SCHEDULED'): ?>
                                                    <button type="button" class="btn btn-outline-warning" 
                                                            onclick="startExam(<?= $exam['id'] ?>)"
                                                            title="Commencer l'examen">
                                                        <i class="fas fa-play"></i>
                                                    </button>
                                                <?php endif; ?>
                                                <?php if ($exam['status'] === 'IN_PROGRESS'): ?>
                                                    <button type="button" class="btn btn-outline-success" 
                                                            onclick="completeExam(<?= $exam['id'] ?>)"
                                                            title="Terminer l'examen">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                <?php endif; ?>
                                                <?php if ($exam['status'] === 'COMPLETED'): ?>
                                                    <button type="button" class="btn btn-outline-info" 
                                                            onclick="viewResults(<?= $exam['id'] ?>)"
                                                            title="Voir les résultats">
                                                        <i class="fas fa-file-medical"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-outline-secondary" 
                                                            onclick="printReport(<?= $exam['id'] ?>)"
                                                            title="Imprimer le rapport">
                                                        <i class="fas fa-print"></i>
                                                    </button>
                                                <?php endif; ?>
                                                <?php if ($exam['status'] === 'SCHEDULED'): ?>
                                                    <button type="button" class="btn btn-outline-danger" 
                                                            onclick="cancelExam(<?= $exam['id'] ?>)"
                                                            title="Annuler l'examen">
                                                        <i class="fas fa-times"></i>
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

    <!-- Onglet Planning -->
    <div class="tab-pane fade" id="schedule" role="tabpanel">
        <div class="card">
            <div class="card-body">
                <div id="calendar"></div>
            </div>
        </div>
    </div>

    <!-- Onglet Rapports -->
    <div class="tab-pane fade" id="reports" role="tabpanel">
        <div class="card">
            <div class="card-body">
                <h5>Rapports en attente de validation</h5>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Examen</th>
                                <th>Patient</th>
                                <th>Date</th>
                                <th>Radiologue</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pendingReports ?? [] as $report): ?>
                                <tr>
                                    <td><?= htmlspecialchars($report['exam_type']) ?></td>
                                    <td><?= htmlspecialchars($report['patient_name']) ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($report['exam_date'])) ?></td>
                                    <td><?= htmlspecialchars($report['radiologist_name'] ?? 'N/A') ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" onclick="validateReport(<?= $report['id'] ?>)">
                                            <i class="fas fa-check me-1"></i>Valider
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Onglet Équipements -->
    <div class="tab-pane fade" id="equipment" role="tabpanel">
        <div class="row">
            <?php foreach ($equipment ?? [] as $item): ?>
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title"><?= htmlspecialchars($item['name']) ?></h6>
                            <p class="card-text">
                                <small class="text-muted"><?= htmlspecialchars($item['model']) ?></small><br>
                                <span class="badge bg-<?= $item['status'] === 'OPERATIONAL' ? 'success' : 'danger' ?>">
                                    <?= $item['status'] === 'OPERATIONAL' ? 'Opérationnel' : 'Hors service' ?>
                                </span>
                            </p>
                            <div class="d-flex justify-content-between">
                                <small>Dernière maintenance: <?= date('d/m/Y', strtotime($item['last_maintenance'])) ?></small>
                                <button class="btn btn-sm btn-outline-primary" onclick="viewEquipment(<?= $item['id'] ?>)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Modal Création Examen -->
<div class="modal fade" id="createExamModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-x-ray me-2"></i>
                    Nouvel Examen Radiologique
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="createExamForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="patient_id" class="form-label">Patient *</label>
                            <select class="form-select" id="patient_id" name="patient_id" required>
                                <option value="">Sélectionner un patient...</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="exam_type_id" class="form-label">Type d'examen *</label>
                            <select class="form-select" id="exam_type_id" name="exam_type_id" required>
                                <option value="">Sélectionner...</option>
                                <?php foreach ($examTypes ?? [] as $type): ?>
                                    <option value="<?= $type['id'] ?>"><?= htmlspecialchars($type['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="exam_date" class="form-label">Date et heure *</label>
                            <input type="datetime-local" class="form-control" id="exam_date" name="exam_date" required>
                        </div>
                        <div class="col-md-6">
                            <label for="referring_doctor" class="form-label">Médecin prescripteur</label>
                            <input type="text" class="form-control" id="referring_doctor" name="referring_doctor">
                        </div>
                        <div class="col-md-6">
                            <label for="body_part" class="form-label">Partie du corps</label>
                            <input type="text" class="form-control" id="body_part" name="body_part">
                        </div>
                        <div class="col-md-6">
                            <label for="equipment_id" class="form-label">Équipement</label>
                            <select class="form-select" id="equipment_id" name="equipment_id">
                                <option value="">Sélectionner...</option>
                                <?php foreach ($equipment ?? [] as $item): ?>
                                    <?php if ($item['status'] === 'OPERATIONAL'): ?>
                                        <option value="<?= $item['id'] ?>"><?= htmlspecialchars($item['name']) ?></option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="clinical_info" class="form-label">Informations cliniques</label>
                            <textarea class="form-control" id="clinical_info" name="clinical_info" rows="3" 
                                      placeholder="Symptômes, antécédents pertinents..."></textarea>
                        </div>
                        <div class="col-12">
                            <label for="instructions" class="form-label">Instructions spéciales</label>
                            <textarea class="form-control" id="instructions" name="instructions" rows="2" 
                                      placeholder="Préparation, contraste, etc."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>
                        Programmer l'Examen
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
// Fonctions principales
function viewExam(id) {
    window.location.href = `/ris/exam/${id}`;
}

function startExam(id) {
    if (confirm('Commencer cet examen ?')) {
        updateExamStatus(id, 'IN_PROGRESS');
    }
}

function completeExam(id) {
    window.location.href = `/ris/exam/${id}/complete`;
}

function viewResults(id) {
    window.location.href = `/ris/exam/${id}/results`;
}

function printReport(id) {
    window.open(`/ris/exam/${id}/report`, '_blank');
}

function cancelExam(id) {
    if (confirm('Annuler cet examen ?')) {
        updateExamStatus(id, 'CANCELLED');
    }
}

function updateExamStatus(id, status) {
    fetch(`/ris/exam/${id}/status`, {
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

function validateReport(id) {
    if (confirm('Valider ce rapport ?')) {
        fetch(`/ris/report/${id}/validate`, {
            method: 'POST'
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                location.reload();
            } else {
                alert('Erreur: ' + result.message);
            }
        });
    }
}

function viewEquipment(id) {
    window.location.href = `/ris/equipment/${id}`;
}

// Chargement des données
document.addEventListener('DOMContentLoaded', function() {
    loadPatients();
    
    // Définir la date par défaut à maintenant + 1 heure
    const now = new Date();
    now.setHours(now.getHours() + 1);
    document.getElementById('exam_date').value = now.toISOString().slice(0, 16);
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

// Gestion du formulaire de création
document.getElementById('createExamForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    fetch('/ris/exam/create', {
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
</script>
<?php
$scripts = ob_get_clean();

include __DIR__ . '/../layouts/main.php';
?>

