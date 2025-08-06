<?php
$title = 'Modifier Consultation';
$pageTitle = 'Modifier Consultation';
$currentModule = 'consultations';

ob_start();
?>

<div class="row">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Accueil</a></li>
                <li class="breadcrumb-item"><a href="/consultations">Consultations</a></li>
                <li class="breadcrumb-item active">Modifier</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-lg-10 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-edit me-2"></i>
                    Modifier la consultation
                </h5>
                <div>
                    <a href="/consultations/view/<?= $consultation['id'] ?? '' ?>" class="btn btn-outline-info btn-sm">
                        <i class="fas fa-eye me-1"></i>
                        Voir détails
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form id="editConsultationForm" method="POST" action="/consultations/update/<?= $consultation['id'] ?? '' ?>">
                    <input type="hidden" name="_method" value="PUT">
                    <input type="hidden" name="id" value="<?= $consultation['id'] ?? '' ?>">
                    
                    <div class="row g-3">
                        <!-- Informations patient -->
                        <div class="col-12">
                            <h6 class="text-primary border-bottom pb-2 mb-3">
                                <i class="fas fa-user-injured me-2"></i>
                                Informations patient
                            </h6>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="patientId" class="form-label">Patient *</label>
                            <select class="form-select" id="patientId" name="patientId" required>
                                <option value="">Sélectionner un patient...</option>
                                <?php if (isset($patients)): ?>
                                    <?php foreach ($patients as $patient): ?>
                                        <option value="<?= $patient['id'] ?>" 
                                                <?= ($consultation['patientId'] ?? '') == $patient['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($patient['firstName'] . ' ' . $patient['lastName']) ?>
                                            (<?= htmlspecialchars($patient['patientNumber'] ?? '') ?>)
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <div class="invalid-feedback">
                                Veuillez sélectionner un patient.
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="doctorId" class="form-label">Médecin *</label>
                            <select class="form-select" id="doctorId" name="doctorId" required>
                                <option value="">Sélectionner un médecin...</option>
                                <?php if (isset($doctors)): ?>
                                    <?php foreach ($doctors as $doctor): ?>
                                        <option value="<?= $doctor['id'] ?>" 
                                                <?= ($consultation['doctorId'] ?? '') == $doctor['id'] ? 'selected' : '' ?>>
                                            Dr. <?= htmlspecialchars($doctor['firstName'] . ' ' . $doctor['lastName']) ?>
                                            - <?= htmlspecialchars($doctor['speciality'] ?? '') ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <div class="invalid-feedback">
                                Veuillez sélectionner un médecin.
                            </div>
                        </div>
                        
                        <!-- Planification -->
                        <div class="col-12 mt-4">
                            <h6 class="text-primary border-bottom pb-2 mb-3">
                                <i class="fas fa-calendar-alt me-2"></i>
                                Planification
                            </h6>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="consultationDate" class="form-label">Date de consultation *</label>
                            <input type="date" class="form-control" id="consultationDate" name="consultationDate" 
                                   value="<?= isset($consultation['consultationDate']) ? date('Y-m-d', strtotime($consultation['consultationDate'])) : '' ?>" required>
                            <div class="invalid-feedback">
                                Veuillez saisir la date de consultation.
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="startTime" class="form-label">Heure de début</label>
                            <input type="time" class="form-control" id="startTime" name="startTime" 
                                   value="<?= isset($consultation['startTime']) ? date('H:i', strtotime($consultation['startTime'])) : '' ?>">
                        </div>
                        
                        <div class="col-md-4">
                            <label for="endTime" class="form-label">Heure de fin</label>
                            <input type="time" class="form-control" id="endTime" name="endTime" 
                                   value="<?= isset($consultation['endTime']) ? date('H:i', strtotime($consultation['endTime'])) : '' ?>">
                        </div>
                        
                        <!-- Examen médical -->
                        <div class="col-12 mt-4">
                            <h6 class="text-primary border-bottom pb-2 mb-3">
                                <i class="fas fa-stethoscope me-2"></i>
                                Examen médical
                            </h6>
                        </div>
                        
                        <div class="col-12">
                            <label for="chiefComplaint" class="form-label">Motif de consultation</label>
                            <textarea class="form-control" id="chiefComplaint" name="chiefComplaint" rows="2" 
                                      placeholder="Raison principale de la visite..."><?= htmlspecialchars($consultation['chiefComplaint'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="symptoms" class="form-label">Symptômes observés</label>
                            <textarea class="form-control" id="symptoms" name="symptoms" rows="4" 
                                      placeholder="Description des symptômes..."><?= htmlspecialchars($consultation['symptoms'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="diagnosis" class="form-label">Diagnostic</label>
                            <textarea class="form-control" id="diagnosis" name="diagnosis" rows="4" 
                                      placeholder="Diagnostic médical..."><?= htmlspecialchars($consultation['diagnosis'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="col-12">
                            <label for="treatment" class="form-label">Traitement prescrit</label>
                            <textarea class="form-control" id="treatment" name="treatment" rows="3" 
                                      placeholder="Médicaments, posologie, recommandations..."><?= htmlspecialchars($consultation['treatment'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="col-12">
                            <label for="notes" class="form-label">Notes complémentaires</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3" 
                                      placeholder="Observations, recommandations, suivi..."><?= htmlspecialchars($consultation['notes'] ?? '') ?></textarea>
                        </div>
                        
                        <!-- Statut -->
                        <div class="col-12 mt-4">
                            <h6 class="text-primary border-bottom pb-2 mb-3">
                                <i class="fas fa-info-circle me-2"></i>
                                Statut
                            </h6>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="status" class="form-label">Statut de la consultation</label>
                            <select class="form-select" id="status" name="status">
                                <option value="SCHEDULED" <?= ($consultation['status'] ?? '') === 'SCHEDULED' ? 'selected' : '' ?>>Programmée</option>
                                <option value="IN_PROGRESS" <?= ($consultation['status'] ?? '') === 'IN_PROGRESS' ? 'selected' : '' ?>>En cours</option>
                                <option value="COMPLETED" <?= ($consultation['status'] ?? '') === 'COMPLETED' ? 'selected' : '' ?>>Terminée</option>
                                <option value="CANCELLED" <?= ($consultation['status'] ?? '') === 'CANCELLED' ? 'selected' : '' ?>>Annulée</option>
                                <option value="NO_SHOW" <?= ($consultation['status'] ?? '') === 'NO_SHOW' ? 'selected' : '' ?>>Absence</option>
                            </select>
                        </div>
                        
                        <!-- Informations système -->
                        <?php if (isset($consultation['createdAt'])): ?>
                        <div class="col-12 mt-4">
                            <h6 class="text-muted border-bottom pb-2 mb-3">
                                <i class="fas fa-clock me-2"></i>
                                Informations système
                            </h6>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Date de création</label>
                            <input type="text" class="form-control" 
                                   value="<?= date('d/m/Y H:i', strtotime($consultation['createdAt'])) ?>" readonly>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Dernière modification</label>
                            <input type="text" class="form-control" 
                                   value="<?= date('d/m/Y H:i', strtotime($consultation['updatedAt'])) ?>" readonly>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="/consultations" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>
                                    Retour
                                </a>
                                <div>
                                    <button type="button" class="btn btn-outline-danger me-2" onclick="confirmDelete()">
                                        <i class="fas fa-trash me-2"></i>
                                        Supprimer
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>
                                        Mettre à jour
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmation de suppression -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Confirmer la suppression
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir supprimer cette consultation ?</p>
                <p class="text-muted">Cette action est irréversible.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-danger" onclick="deleteConsultation()">
                    <i class="fas fa-trash me-2"></i>
                    Supprimer définitivement
                </button>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();

// Scripts spécifiques à la page
ob_start();
?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('editConsultationForm');
    
    // Validation du formulaire
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validation côté client
        if (!form.checkValidity()) {
            e.stopPropagation();
            form.classList.add('was-validated');
            return;
        }
        
        // Collecte des données
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());
        
        // Conversion des types
        data.patientId = parseInt(data.patientId);
        data.doctorId = parseInt(data.doctorId);
        
        // Envoi des données
        fetch(`/api/consultations/${data.id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Erreur réseau');
            }
            return response.json();
        })
        .then(result => {
            if (result.success || result.id) {
                // Afficher un message de succès
                const alert = document.createElement('div');
                alert.className = 'alert alert-success alert-dismissible fade show';
                alert.innerHTML = `
                    <i class="fas fa-check-circle me-2"></i>
                    Consultation mise à jour avec succès !
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                form.parentNode.insertBefore(alert, form);
                
                // Redirection après 2 secondes
                setTimeout(() => {
                    window.location.href = '/consultations';
                }, 2000);
            } else {
                throw new Error(result.message || 'Erreur lors de la mise à jour');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            
            // Afficher un message d'erreur
            const alert = document.createElement('div');
            alert.className = 'alert alert-danger alert-dismissible fade show';
            alert.innerHTML = `
                <i class="fas fa-exclamation-circle me-2"></i>
                Erreur lors de la mise à jour : ${error.message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            form.parentNode.insertBefore(alert, form);
        });
    });
    
    // Validation des heures
    document.getElementById('startTime').addEventListener('change', function() {
        const startTime = this.value;
        const endTimeField = document.getElementById('endTime');
        
        if (startTime && !endTimeField.value) {
            // Suggérer une heure de fin (1 heure après le début)
            const start = new Date(`2000-01-01T${startTime}`);
            start.setHours(start.getHours() + 1);
            endTimeField.value = start.toTimeString().slice(0, 5);
        }
    });
    
    document.getElementById('endTime').addEventListener('change', function() {
        const startTime = document.getElementById('startTime').value;
        const endTime = this.value;
        
        if (startTime && endTime && endTime <= startTime) {
            alert('L\'heure de fin doit être postérieure à l\'heure de début');
            this.value = '';
        }
    });
});

function confirmDelete() {
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

function deleteConsultation() {
    const consultationId = document.querySelector('input[name="id"]').value;
    
    fetch(`/api/consultations/${consultationId}`, {
        method: 'DELETE',
        headers: {
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Erreur réseau');
        }
        return response.json();
    })
    .then(result => {
        if (result.success) {
            // Redirection vers la liste
            window.location.href = '/consultations';
        } else {
            throw new Error(result.message || 'Erreur lors de la suppression');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors de la suppression : ' + error.message);
    });
}
</script>
<?php
$scripts = ob_get_clean();

include __DIR__ . '/../layouts/main.php';
?>

