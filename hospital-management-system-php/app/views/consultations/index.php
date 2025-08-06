<?php
$title = 'Gestion des Consultations';
$pageTitle = 'Gestion des Consultations';
$currentModule = 'consultations';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Liste des Consultations</h4>
                <small class="text-muted">Gérez les consultations médicales</small>
            </div>
            <div>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createConsultationModal">
                    <i class="fas fa-plus me-2"></i>
                    Nouvelle Consultation
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Filtres et recherche -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label for="search" class="form-label">Rechercher</label>
                <input type="text" class="form-control" id="search" name="search" 
                       placeholder="Patient, médecin..." value="<?= $_GET['search'] ?? '' ?>">
            </div>
            <div class="col-md-3">
                <label for="start_date" class="form-label">Date début</label>
                <input type="date" class="form-control" id="start_date" name="start_date" 
                       value="<?= $_GET['start_date'] ?? '' ?>">
            </div>
            <div class="col-md-3">
                <label for="end_date" class="form-label">Date fin</label>
                <input type="date" class="form-control" id="end_date" name="end_date" 
                       value="<?= $_GET['end_date'] ?? '' ?>">
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Statut</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Tous</option>
                    <option value="scheduled" <?= ($_GET['status'] ?? '') === 'scheduled' ? 'selected' : '' ?>>Programmée</option>
                    <option value="in_progress" <?= ($_GET['status'] ?? '') === 'in_progress' ? 'selected' : '' ?>>En cours</option>
                    <option value="completed" <?= ($_GET['status'] ?? '') === 'completed' ? 'selected' : '' ?>>Terminée</option>
                    <option value="cancelled" <?= ($_GET['status'] ?? '') === 'cancelled' ? 'selected' : '' ?>>Annulée</option>
                </select>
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

<!-- Statistiques rapides -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['today'] ?? 0 ?></h4>
                        <small>Aujourd'hui</small>
                    </div>
                    <i class="fas fa-calendar-day fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['completed'] ?? 0 ?></h4>
                        <small>Terminées</small>
                    </div>
                    <i class="fas fa-check-circle fa-2x opacity-75"></i>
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
                    <i class="fas fa-clock fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['scheduled'] ?? 0 ?></h4>
                        <small>Programmées</small>
                    </div>
                    <i class="fas fa-calendar-plus fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Liste des consultations -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Patient</th>
                        <th>Médecin</th>
                        <th>Date/Heure</th>
                        <th>Type</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($consultations)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-stethoscope fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Aucune consultation trouvée</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($consultations as $consultation): ?>
                            <tr>
                                <td><?= $consultation['id'] ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($consultation['patient_name']) ?></strong>
                                    <br><small class="text-muted">ID: <?= $consultation['patient_id'] ?></small>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($consultation['doctor_name']) ?></strong>
                                    <br><small class="text-muted"><?= htmlspecialchars($consultation['department']) ?></small>
                                </td>
                                <td>
                                    <strong><?= date('d/m/Y', strtotime($consultation['consultation_date'])) ?></strong>
                                    <br><small class="text-muted"><?= date('H:i', strtotime($consultation['consultation_time'])) ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">
                                        <?= ucfirst($consultation['consultation_type']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                    $statusColors = [
                                        'scheduled' => 'info',
                                        'in_progress' => 'warning',
                                        'completed' => 'success',
                                        'cancelled' => 'danger'
                                    ];
                                    $statusLabels = [
                                        'scheduled' => 'Programmée',
                                        'in_progress' => 'En cours',
                                        'completed' => 'Terminée',
                                        'cancelled' => 'Annulée'
                                    ];
                                    ?>
                                    <span class="badge bg-<?= $statusColors[$consultation['status']] ?? 'secondary' ?>">
                                        <?= $statusLabels[$consultation['status']] ?? $consultation['status'] ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-primary" 
                                                onclick="viewConsultation(<?= $consultation['id'] ?>)"
                                                title="Voir les détails">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <?php if ($consultation['status'] !== 'completed'): ?>
                                            <button type="button" class="btn btn-outline-warning" 
                                                    onclick="editConsultation(<?= $consultation['id'] ?>)"
                                                    title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        <?php endif; ?>
                                        <?php if ($consultation['status'] === 'scheduled'): ?>
                                            <button type="button" class="btn btn-outline-success" 
                                                    onclick="startConsultation(<?= $consultation['id'] ?>)"
                                                    title="Démarrer">
                                                <i class="fas fa-play"></i>
                                            </button>
                                        <?php endif; ?>
                                        <?php if ($consultation['status'] === 'in_progress'): ?>
                                            <button type="button" class="btn btn-outline-info" 
                                                    onclick="completeConsultation(<?= $consultation['id'] ?>)"
                                                    title="Terminer">
                                                <i class="fas fa-check"></i>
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

<!-- Modal Création Consultation -->
<div class="modal fade" id="createConsultationModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-stethoscope me-2"></i>
                    Nouvelle Consultation
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="createConsultationForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="patient_id" class="form-label">Patient *</label>
                            <select class="form-select" id="patient_id" name="patient_id" required>
                                <option value="">Sélectionner un patient...</option>
                                <!-- Options will be loaded via AJAX -->
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="doctor_id" class="form-label">Médecin *</label>
                            <select class="form-select" id="doctor_id" name="doctor_id" required>
                                <option value="">Sélectionner un médecin...</option>
                                <!-- Options will be loaded via AJAX -->
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="consultation_date" class="form-label">Date *</label>
                            <input type="date" class="form-control" id="consultation_date" name="consultation_date" required>
                        </div>
                        <div class="col-md-6">
                            <label for="consultation_time" class="form-label">Heure *</label>
                            <input type="time" class="form-control" id="consultation_time" name="consultation_time" required>
                        </div>
                        <div class="col-md-6">
                            <label for="consultation_type" class="form-label">Type de consultation *</label>
                            <select class="form-select" id="consultation_type" name="consultation_type" required>
                                <option value="">Sélectionner...</option>
                                <option value="consultation">Consultation</option>
                                <option value="follow_up">Suivi</option>
                                <option value="emergency">Urgence</option>
                                <option value="routine">Routine</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="department" class="form-label">Service</label>
                            <select class="form-select" id="department" name="department">
                                <option value="">Sélectionner...</option>
                                <option value="general">Médecine générale</option>
                                <option value="cardiology">Cardiologie</option>
                                <option value="neurology">Neurologie</option>
                                <option value="pediatrics">Pédiatrie</option>
                                <option value="orthopedics">Orthopédie</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="reason" class="form-label">Motif de consultation</label>
                            <textarea class="form-control" id="reason" name="reason" rows="3" 
                                      placeholder="Décrivez le motif de la consultation..."></textarea>
                        </div>
                        <div class="col-12">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="2" 
                                      placeholder="Notes additionnelles..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>
                        Programmer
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
function viewConsultation(id) {
    window.location.href = `/consultations/view/${id}`;
}

function editConsultation(id) {
    window.location.href = `/consultations/edit/${id}`;
}

function startConsultation(id) {
    if (confirm('Démarrer cette consultation ?')) {
        updateConsultationStatus(id, 'in_progress');
    }
}

function completeConsultation(id) {
    if (confirm('Marquer cette consultation comme terminée ?')) {
        updateConsultationStatus(id, 'completed');
    }
}

function updateConsultationStatus(id, status) {
    fetch(`/consultations/update-status/${id}`, {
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

// Charger les données au chargement de la page
document.addEventListener('DOMContentLoaded', function() {
    loadPatients();
    loadDoctors();
    
    // Définir la date par défaut à aujourd'hui
    document.getElementById('consultation_date').value = new Date().toISOString().split('T')[0];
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

// Gestion du formulaire de création
document.getElementById('createConsultationForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    fetch('/consultations/create', {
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

