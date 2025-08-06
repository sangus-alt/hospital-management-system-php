<?php
$title = 'Gestion des Patients';
$pageTitle = 'Gestion des Patients';
$currentModule = 'patients';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Gestion des Patients</h4>
                <small class="text-muted">Gérez les dossiers patients et leurs informations</small>
            </div>
            <div>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPatientModal">
                    <i class="fas fa-user-plus me-2"></i>
                    Nouveau Patient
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
                        <h4 class="mb-0"><?= $stats['total_patients'] ?? 0 ?></h4>
                        <small>Total Patients</small>
                    </div>
                    <i class="fas fa-users fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['new_today'] ?? 0 ?></h4>
                        <small>Nouveaux aujourd'hui</small>
                    </div>
                    <i class="fas fa-user-plus fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['active_consultations'] ?? 0 ?></h4>
                        <small>Consultations actives</small>
                    </div>
                    <i class="fas fa-stethoscope fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['pending_payments'] ?? 0 ?></h4>
                        <small>Paiements en attente</small>
                    </div>
                    <i class="fas fa-credit-card fa-2x opacity-75"></i>
                </div>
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
                       placeholder="Nom, prénom, ID..." value="<?= $_GET['search'] ?? '' ?>">
            </div>
            <div class="col-md-2">
                <label for="gender" class="form-label">Sexe</label>
                <select class="form-select" id="gender" name="gender">
                    <option value="">Tous</option>
                    <option value="M" <?= ($_GET['gender'] ?? '') === 'M' ? 'selected' : '' ?>>Masculin</option>
                    <option value="F" <?= ($_GET['gender'] ?? '') === 'F' ? 'selected' : '' ?>>Féminin</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="age_group" class="form-label">Tranche d'âge</label>
                <select class="form-select" id="age_group" name="age_group">
                    <option value="">Toutes</option>
                    <option value="0-17" <?= ($_GET['age_group'] ?? '') === '0-17' ? 'selected' : '' ?>>0-17 ans</option>
                    <option value="18-64" <?= ($_GET['age_group'] ?? '') === '18-64' ? 'selected' : '' ?>>18-64 ans</option>
                    <option value="65+" <?= ($_GET['age_group'] ?? '') === '65+' ? 'selected' : '' ?>>65+ ans</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="department" class="form-label">Service</label>
                <select class="form-select" id="department" name="department">
                    <option value="">Tous</option>
                    <?php foreach ($departments ?? [] as $dept): ?>
                        <option value="<?= $dept['id'] ?>" <?= ($_GET['department'] ?? '') == $dept['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($dept['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label for="insurance_status" class="form-label">Assurance</label>
                <select class="form-select" id="insurance_status" name="insurance_status">
                    <option value="">Tous</option>
                    <option value="insured" <?= ($_GET['insurance_status'] ?? '') === 'insured' ? 'selected' : '' ?>>Assuré</option>
                    <option value="uninsured" <?= ($_GET['insurance_status'] ?? '') === 'uninsured' ? 'selected' : '' ?>>Non assuré</option>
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

<!-- Liste des patients -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID Unique</th>
                        <th>Patient</th>
                        <th>Contact</th>
                        <th>Âge/Sexe</th>
                        <th>Assurance</th>
                        <th>Dernière visite</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($patients)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="fas fa-user-injured fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Aucun patient trouvé</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($patients as $patient): ?>
                            <tr>
                                <td>
                                    <strong class="text-primary"><?= $patient['unique_id'] ?></strong>
                                    <br><small class="text-muted">ID: <?= $patient['id'] ?></small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle me-2">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <div>
                                            <strong><?= htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']) ?></strong>
                                            <br><small class="text-muted"><?= htmlspecialchars($patient['id_number'] ?? 'N/A') ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php if (!empty($patient['phone'])): ?>
                                        <i class="fas fa-phone me-1"></i><?= htmlspecialchars($patient['phone']) ?><br>
                                    <?php endif; ?>
                                    <?php if (!empty($patient['email'])): ?>
                                        <i class="fas fa-envelope me-1"></i><?= htmlspecialchars($patient['email']) ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?= $patient['age'] ?? 'N/A' ?> ans</strong>
                                    <br>
                                    <span class="badge bg-<?= $patient['gender'] === 'M' ? 'info' : 'pink' ?>">
                                        <?= $patient['gender'] === 'M' ? 'Masculin' : 'Féminin' ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (!empty($patient['insurance_name'])): ?>
                                        <span class="badge bg-success"><?= htmlspecialchars($patient['insurance_name']) ?></span>
                                        <br><small class="text-muted"><?= $patient['coverage_rate'] ?>% couverture</small>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Non assuré</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($patient['last_visit'])): ?>
                                        <strong><?= date('d/m/Y', strtotime($patient['last_visit'])) ?></strong>
                                        <br><small class="text-muted"><?= date('H:i', strtotime($patient['last_visit'])) ?></small>
                                    <?php else: ?>
                                        <span class="text-muted">Aucune visite</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $statusColors = [
                                        'active' => 'success',
                                        'inactive' => 'secondary',
                                        'hospitalized' => 'warning',
                                        'deceased' => 'dark'
                                    ];
                                    $statusLabels = [
                                        'active' => 'Actif',
                                        'inactive' => 'Inactif',
                                        'hospitalized' => 'Hospitalisé',
                                        'deceased' => 'Décédé'
                                    ];
                                    ?>
                                    <span class="badge bg-<?= $statusColors[$patient['status']] ?? 'secondary' ?>">
                                        <?= $statusLabels[$patient['status']] ?? $patient['status'] ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-primary" 
                                                onclick="viewPatient(<?= $patient['id'] ?>)"
                                                title="Voir le dossier">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-warning" 
                                                onclick="editPatient(<?= $patient['id'] ?>)"
                                                title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-success" 
                                                onclick="newConsultation(<?= $patient['id'] ?>)"
                                                title="Nouvelle consultation">
                                            <i class="fas fa-stethoscope"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-info" 
                                                onclick="patientHistory(<?= $patient['id'] ?>)"
                                                title="Historique">
                                            <i class="fas fa-history"></i>
                                        </button>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-secondary dropdown-toggle" 
                                                    data-bs-toggle="dropdown" title="Plus d'actions">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="#" onclick="printPatientCard(<?= $patient['id'] ?>)">
                                                    <i class="fas fa-id-card me-2"></i>Imprimer carte
                                                </a></li>
                                                <li><a class="dropdown-item" href="#" onclick="patientDocuments(<?= $patient['id'] ?>)">
                                                    <i class="fas fa-file-medical me-2"></i>Documents
                                                </a></li>
                                                <li><a class="dropdown-item" href="#" onclick="patientInvoices(<?= $patient['id'] ?>)">
                                                    <i class="fas fa-file-invoice me-2"></i>Factures
                                                </a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item text-danger" href="#" onclick="archivePatient(<?= $patient['id'] ?>)">
                                                    <i class="fas fa-archive me-2"></i>Archiver
                                                </a></li>
                                            </ul>
                                        </div>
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

<!-- Modal Création Patient -->
<div class="modal fade" id="createPatientModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-user-plus me-2"></i>
                    Nouveau Patient
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="createPatientForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <!-- Informations personnelles -->
                        <div class="col-12">
                            <h6 class="border-bottom pb-2">Informations personnelles</h6>
                        </div>
                        <div class="col-md-6">
                            <label for="first_name" class="form-label">Prénom *</label>
                            <input type="text" class="form-control" id="first_name" name="first_name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="last_name" class="form-label">Nom *</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="date_of_birth" class="form-label">Date de naissance *</label>
                            <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" required>
                        </div>
                        <div class="col-md-6">
                            <label for="gender" class="form-label">Sexe *</label>
                            <select class="form-select" id="gender" name="gender" required>
                                <option value="">Sélectionner...</option>
                                <option value="M">Masculin</option>
                                <option value="F">Féminin</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Téléphone *</label>
                            <input type="tel" class="form-control" id="phone" name="phone" required>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email">
                        </div>
                        <div class="col-12">
                            <label for="address" class="form-label">Adresse</label>
                            <textarea class="form-control" id="address" name="address" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>
                        Enregistrer le Patient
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
<style>
.avatar-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 16px;
}

.bg-pink {
    background-color: #e91e63 !important;
}
</style>

<script>
// Fonctions principales
function viewPatient(id) {
    window.location.href = `/patients/view/${id}`;
}

function editPatient(id) {
    window.location.href = `/patients/edit/${id}`;
}

function newConsultation(id) {
    window.location.href = `/consultations/create?patient_id=${id}`;
}

function patientHistory(id) {
    window.location.href = `/patients/history/${id}`;
}

function printPatientCard(id) {
    window.open(`/patients/print-card/${id}`, '_blank');
}

function patientDocuments(id) {
    window.location.href = `/patients/documents/${id}`;
}

function patientInvoices(id) {
    window.location.href = `/facturation?patient_id=${id}`;
}

function archivePatient(id) {
    if (confirm('Êtes-vous sûr de vouloir archiver ce patient ?')) {
        fetch(`/patients/archive/${id}`, {
            method: 'POST'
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

// Gestion du formulaire de création
document.getElementById('createPatientForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    fetch('/patients/create', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            alert(`Patient créé avec succès!\nID Unique: ${result.patient.unique_id}`);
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

