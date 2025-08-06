<?php
$title = 'Détails de l\'Assurance';
$pageTitle = 'Détails de l\'Assurance';
$currentModule = 'assurance';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/assurance">Assurances</a></li>
                        <li class="breadcrumb-item active">Détails</li>
                    </ol>
                </nav>
            </div>
            <div>
                <a href="/assurance/edit/<?= $assurance['id'] ?>" class="btn btn-warning me-2">
                    <i class="fas fa-edit me-2"></i>
                    Modifier
                </a>
                <a href="/assurance" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>
                    Retour
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Informations principales -->
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-shield-alt me-2"></i>
                    Informations de l'Assurance
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted">Nom</label>
                        <p class="fw-bold"><?= htmlspecialchars($assurance['name']) ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted">Code</label>
                        <p><?= htmlspecialchars($assurance['code'] ?? 'N/A') ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted">Type</label>
                        <p>
                            <span class="badge bg-<?= $assurance['type'] === 'public' ? 'info' : 'secondary' ?> fs-6">
                                <?= ucfirst($assurance['type']) ?>
                            </span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted">Taux de couverture</label>
                        <p class="fw-bold text-primary"><?= $assurance['coverage_rate'] ?>%</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted">Téléphone</label>
                        <p>
                            <?php if (!empty($assurance['phone'])): ?>
                                <i class="fas fa-phone me-2"></i>
                                <a href="tel:<?= $assurance['phone'] ?>"><?= htmlspecialchars($assurance['phone']) ?></a>
                            <?php else: ?>
                                N/A
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted">Email</label>
                        <p>
                            <?php if (!empty($assurance['email'])): ?>
                                <i class="fas fa-envelope me-2"></i>
                                <a href="mailto:<?= $assurance['email'] ?>"><?= htmlspecialchars($assurance['email']) ?></a>
                            <?php else: ?>
                                N/A
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-muted">Adresse</label>
                        <p><?= nl2br(htmlspecialchars($assurance['address'] ?? 'N/A')) ?></p>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-muted">Description</label>
                        <p><?= nl2br(htmlspecialchars($assurance['description'] ?? 'Aucune description')) ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Patients assurés -->
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-users me-2"></i>
                        Patients Assurés
                    </h5>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addPatientModal">
                        <i class="fas fa-plus me-1"></i>
                        Ajouter Patient
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Patient</th>
                                <th>N° Police</th>
                                <th>Date début</th>
                                <th>Date fin</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($patientAssurances)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-3">
                                        <i class="fas fa-users fa-2x text-muted mb-2"></i>
                                        <p class="text-muted mb-0">Aucun patient assuré</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($patientAssurances as $patientAssurance): ?>
                                    <tr>
                                        <td>
                                            <strong><?= htmlspecialchars($patientAssurance['patient_name']) ?></strong>
                                            <br><small class="text-muted">ID: <?= $patientAssurance['patient_id'] ?></small>
                                        </td>
                                        <td><?= htmlspecialchars($patientAssurance['policy_number']) ?></td>
                                        <td><?= date('d/m/Y', strtotime($patientAssurance['start_date'])) ?></td>
                                        <td>
                                            <?= $patientAssurance['end_date'] ? date('d/m/Y', strtotime($patientAssurance['end_date'])) : 'Indéterminée' ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?= $patientAssurance['active'] ? 'success' : 'danger' ?>">
                                                <?= $patientAssurance['active'] ? 'Actif' : 'Inactif' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn btn-outline-warning" 
                                                        onclick="editPatientAssurance(<?= $patientAssurance['id'] ?>)"
                                                        title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-outline-danger" 
                                                        onclick="removePatientAssurance(<?= $patientAssurance['id'] ?>)"
                                                        title="Supprimer">
                                                    <i class="fas fa-trash"></i>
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

    <!-- Informations complémentaires -->
    <div class="col-md-4">
        <!-- Statut -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Statut</h6>
            </div>
            <div class="card-body text-center">
                <div class="mb-3">
                    <span class="badge bg-<?= $assurance['active'] ? 'success' : 'danger' ?> fs-5">
                        <?= $assurance['active'] ? 'Actif' : 'Inactif' ?>
                    </span>
                </div>
                <?php if (!$assurance['active']): ?>
                    <button type="button" class="btn btn-success btn-sm" onclick="activateAssurance(<?= $assurance['id'] ?>)">
                        <i class="fas fa-check me-1"></i>
                        Activer
                    </button>
                <?php else: ?>
                    <button type="button" class="btn btn-warning btn-sm" onclick="deactivateAssurance(<?= $assurance['id'] ?>)">
                        <i class="fas fa-pause me-1"></i>
                        Désactiver
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Statistiques</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <h4 class="text-primary mb-0"><?= count($patientAssurances) ?></h4>
                        <small class="text-muted">Patients</small>
                    </div>
                    <div class="col-6">
                        <h4 class="text-success mb-0"><?= count(array_filter($patientAssurances, fn($p) => $p['active'])) ?></h4>
                        <small class="text-muted">Actifs</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dates -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Informations système</h6>
            </div>
            <div class="card-body">
                <small class="text-muted">Créé le:</small>
                <p class="mb-2"><?= date('d/m/Y H:i', strtotime($assurance['created_at'])) ?></p>
                
                <small class="text-muted">Modifié le:</small>
                <p class="mb-0"><?= date('d/m/Y H:i', strtotime($assurance['updated_at'])) ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ajouter Patient -->
<div class="modal fade" id="addPatientModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-user-plus me-2"></i>
                    Ajouter un Patient
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addPatientForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="patient_id" class="form-label">Patient *</label>
                        <select class="form-select" id="patient_id" name="patient_id" required>
                            <option value="">Sélectionner un patient...</option>
                            <!-- Options will be loaded via AJAX -->
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="policy_number" class="form-label">Numéro de police *</label>
                        <input type="text" class="form-control" id="policy_number" name="policy_number" required>
                    </div>
                    <div class="mb-3">
                        <label for="start_date" class="form-label">Date de début *</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" required>
                    </div>
                    <div class="mb-3">
                        <label for="end_date" class="form-label">Date de fin</label>
                        <input type="date" class="form-control" id="end_date" name="end_date">
                        <div class="form-text">Laisser vide pour une couverture indéterminée</div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="patient_active" name="active" checked>
                            <label class="form-check-label" for="patient_active">
                                Police active
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>
                        Ajouter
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
function activateAssurance(id) {
    if (confirm('Êtes-vous sûr de vouloir activer cette assurance ?')) {
        updateAssuranceStatus(id, true);
    }
}

function deactivateAssurance(id) {
    if (confirm('Êtes-vous sûr de vouloir désactiver cette assurance ?')) {
        updateAssuranceStatus(id, false);
    }
}

function updateAssuranceStatus(id, active) {
    fetch(`/assurance/update-status/${id}`, {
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

function editPatientAssurance(id) {
    // Rediriger vers la page d'édition ou ouvrir un modal
    window.location.href = `/assurance/patient-assurance/edit/${id}`;
}

function removePatientAssurance(id) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette police d\'assurance ?')) {
        fetch(`/assurance/patient-assurance/delete/${id}`, {
            method: 'DELETE'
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

// Charger la liste des patients au chargement de la page
document.addEventListener('DOMContentLoaded', function() {
    loadPatients();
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

// Gestion du formulaire d'ajout de patient
document.getElementById('addPatientForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    data.assurance_id = <?= $assurance['id'] ?>;
    data.active = document.getElementById('patient_active').checked;
    
    fetch('/assurance/patient-assurance/create', {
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

