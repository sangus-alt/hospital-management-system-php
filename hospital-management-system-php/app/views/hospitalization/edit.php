<?php
$title = 'Modifier Admission - Hospitalisation';
$pageTitle = 'Modifier Admission - Hospitalisation';
$currentModule = 'hospitalization';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Modifier l'Admission</h4>
                <small class="text-muted">Admission #<?= $admission['id'] ?? 'N/A' ?> - <?= htmlspecialchars($admission['patient_name'] ?? '') ?></small>
            </div>
            <div>
                <a href="/hospitalization/view/<?= $admission['id'] ?? '' ?>" class="btn btn-outline-info me-2">
                    <i class="fas fa-eye me-2"></i>
                    Voir
                </a>
                <a href="/hospitalization" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>
                    Retour
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Informations d'Admission</h6>
            </div>
            <div class="card-body">
                <form id="hospitalizationEditForm" method="POST" action="/hospitalization/update/<?= $admission['id'] ?? '' ?>">
                    <input type="hidden" name="_method" value="PUT">
                    
                    <div class="row">
                        <!-- Informations patient (lecture seule) -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Patient</label>
                            <div class="form-control-plaintext border rounded p-2 bg-light">
                                <strong><?= htmlspecialchars($admission['patient_name'] ?? '') ?></strong><br>
                                <small class="text-muted">ID: <?= htmlspecialchars($admission['patient_id'] ?? '') ?></small>
                            </div>
                        </div>

                        <!-- Médecin responsable -->
                        <div class="col-md-6 mb-3">
                            <label for="attending_doctor" class="form-label">Médecin Responsable <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="attending_doctor" name="attending_doctor" 
                                   value="<?= htmlspecialchars($admission['attending_doctor'] ?? '') ?>" required>
                        </div>

                        <!-- Service -->
                        <div class="col-md-6 mb-3">
                            <label for="department" class="form-label">Service <span class="text-danger">*</span></label>
                            <select class="form-select" id="department" name="department" required>
                                <option value="">Sélectionner...</option>
                                <option value="MEDICINE" <?= ($admission['department'] ?? '') === 'MEDICINE' ? 'selected' : '' ?>>Médecine Interne</option>
                                <option value="SURGERY" <?= ($admission['department'] ?? '') === 'SURGERY' ? 'selected' : '' ?>>Chirurgie</option>
                                <option value="PEDIATRICS" <?= ($admission['department'] ?? '') === 'PEDIATRICS' ? 'selected' : '' ?>>Pédiatrie</option>
                                <option value="GYNECOLOGY" <?= ($admission['department'] ?? '') === 'GYNECOLOGY' ? 'selected' : '' ?>>Gynécologie</option>
                                <option value="CARDIOLOGY" <?= ($admission['department'] ?? '') === 'CARDIOLOGY' ? 'selected' : '' ?>>Cardiologie</option>
                                <option value="NEUROLOGY" <?= ($admission['department'] ?? '') === 'NEUROLOGY' ? 'selected' : '' ?>>Neurologie</option>
                                <option value="ORTHOPEDICS" <?= ($admission['department'] ?? '') === 'ORTHOPEDICS' ? 'selected' : '' ?>>Orthopédie</option>
                                <option value="ICU" <?= ($admission['department'] ?? '') === 'ICU' ? 'selected' : '' ?>>Soins Intensifs</option>
                                <option value="EMERGENCY" <?= ($admission['department'] ?? '') === 'EMERGENCY' ? 'selected' : '' ?>>Urgences</option>
                            </select>
                        </div>

                        <!-- Lit -->
                        <div class="col-md-6 mb-3">
                            <label for="bed_id" class="form-label">Lit <span class="text-danger">*</span></label>
                            <select class="form-select" id="bed_id" name="bed_id" required>
                                <option value="">Sélectionner un lit...</option>
                                <!-- Les lits seront chargés dynamiquement -->
                            </select>
                            <small class="text-muted">Lit actuel: <?= htmlspecialchars($admission['current_bed'] ?? 'N/A') ?></small>
                        </div>

                        <!-- Date d'admission -->
                        <div class="col-md-6 mb-3">
                            <label for="admission_date" class="form-label">Date d'Admission <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control" id="admission_date" name="admission_date" 
                                   value="<?= isset($admission['admission_date']) ? date('Y-m-d\TH:i', strtotime($admission['admission_date'])) : '' ?>" required>
                        </div>

                        <!-- Type d'admission -->
                        <div class="col-md-6 mb-3">
                            <label for="admission_type" class="form-label">Type d'Admission</label>
                            <select class="form-select" id="admission_type" name="admission_type">
                                <option value="EMERGENCY" <?= ($admission['admission_type'] ?? '') === 'EMERGENCY' ? 'selected' : '' ?>>Urgence</option>
                                <option value="SCHEDULED" <?= ($admission['admission_type'] ?? '') === 'SCHEDULED' ? 'selected' : '' ?>>Programmée</option>
                                <option value="TRANSFER" <?= ($admission['admission_type'] ?? '') === 'TRANSFER' ? 'selected' : '' ?>>Transfert</option>
                                <option value="READMISSION" <?= ($admission['admission_type'] ?? '') === 'READMISSION' ? 'selected' : '' ?>>Réadmission</option>
                            </select>
                        </div>

                        <!-- Diagnostic d'admission -->
                        <div class="col-12 mb-3">
                            <label for="admission_diagnosis" class="form-label">Diagnostic d'Admission <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="admission_diagnosis" name="admission_diagnosis" rows="3" required><?= htmlspecialchars($admission['admission_diagnosis'] ?? '') ?></textarea>
                        </div>

                        <!-- Motif d'hospitalisation -->
                        <div class="col-12 mb-3">
                            <label for="reason" class="form-label">Motif d'Hospitalisation</label>
                            <textarea class="form-control" id="reason" name="reason" rows="2"><?= htmlspecialchars($admission['reason'] ?? '') ?></textarea>
                        </div>

                        <!-- Antécédents médicaux -->
                        <div class="col-12 mb-3">
                            <label for="medical_history" class="form-label">Antécédents Médicaux</label>
                            <textarea class="form-control" id="medical_history" name="medical_history" rows="2"><?= htmlspecialchars($admission['medical_history'] ?? '') ?></textarea>
                        </div>

                        <!-- Allergies -->
                        <div class="col-md-6 mb-3">
                            <label for="allergies" class="form-label">Allergies</label>
                            <input type="text" class="form-control" id="allergies" name="allergies" 
                                   value="<?= htmlspecialchars($admission['allergies'] ?? '') ?>">
                        </div>

                        <!-- Assurance -->
                        <div class="col-md-6 mb-3">
                            <label for="insurance" class="form-label">Assurance</label>
                            <input type="text" class="form-control" id="insurance" name="insurance" 
                                   value="<?= htmlspecialchars($admission['insurance'] ?? '') ?>">
                        </div>

                        <!-- Contact d'urgence -->
                        <div class="col-md-6 mb-3">
                            <label for="emergency_contact_name" class="form-label">Contact d'Urgence (Nom)</label>
                            <input type="text" class="form-control" id="emergency_contact_name" name="emergency_contact_name" 
                                   value="<?= htmlspecialchars($admission['emergency_contact_name'] ?? '') ?>">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="emergency_contact_phone" class="form-label">Contact d'Urgence (Téléphone)</label>
                            <input type="tel" class="form-control" id="emergency_contact_phone" name="emergency_contact_phone" 
                                   value="<?= htmlspecialchars($admission['emergency_contact_phone'] ?? '') ?>">
                        </div>

                        <!-- Instructions spéciales -->
                        <div class="col-12 mb-3">
                            <label for="special_instructions" class="form-label">Instructions Spéciales</label>
                            <textarea class="form-control" id="special_instructions" name="special_instructions" rows="2"><?= htmlspecialchars($admission['special_instructions'] ?? '') ?></textarea>
                        </div>

                        <!-- Statut -->
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Statut</label>
                            <select class="form-select" id="status" name="status">
                                <option value="ADMITTED" <?= ($admission['status'] ?? '') === 'ADMITTED' ? 'selected' : '' ?>>Admis</option>
                                <option value="PENDING" <?= ($admission['status'] ?? '') === 'PENDING' ? 'selected' : '' ?>>En attente</option>
                                <option value="TRANSFERRED" <?= ($admission['status'] ?? '') === 'TRANSFERRED' ? 'selected' : '' ?>>Transféré</option>
                                <option value="DISCHARGED" <?= ($admission['status'] ?? '') === 'DISCHARGED' ? 'selected' : '' ?>>Sorti</option>
                            </select>
                        </div>

                        <!-- Durée estimée -->
                        <div class="col-md-6 mb-3">
                            <label for="estimated_duration" class="form-label">Durée Estimée (jours)</label>
                            <input type="number" class="form-control" id="estimated_duration" name="estimated_duration" 
                                   value="<?= $admission['estimated_duration'] ?? '' ?>" min="1">
                        </div>

                        <!-- Date de sortie (si applicable) -->
                        <?php if (($admission['status'] ?? '') === 'DISCHARGED'): ?>
                        <div class="col-md-6 mb-3">
                            <label for="discharge_date" class="form-label">Date de Sortie</label>
                            <input type="datetime-local" class="form-control" id="discharge_date" name="discharge_date" 
                                   value="<?= isset($admission['discharge_date']) ? date('Y-m-d\TH:i', strtotime($admission['discharge_date'])) : '' ?>">
                        </div>

                        <!-- Diagnostic de sortie -->
                        <div class="col-12 mb-3">
                            <label for="discharge_diagnosis" class="form-label">Diagnostic de Sortie</label>
                            <textarea class="form-control" id="discharge_diagnosis" name="discharge_diagnosis" rows="3"><?= htmlspecialchars($admission['discharge_diagnosis'] ?? '') ?></textarea>
                        </div>

                        <!-- Instructions de sortie -->
                        <div class="col-12 mb-3">
                            <label for="discharge_instructions" class="form-label">Instructions de Sortie</label>
                            <textarea class="form-control" id="discharge_instructions" name="discharge_instructions" rows="3"><?= htmlspecialchars($admission['discharge_instructions'] ?? '') ?></textarea>
                        </div>
                        <?php endif; ?>

                        <!-- Notes internes -->
                        <div class="col-12 mb-3">
                            <label for="internal_notes" class="form-label">Notes Internes</label>
                            <textarea class="form-control" id="internal_notes" name="internal_notes" rows="2"><?= htmlspecialchars($admission['internal_notes'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="/hospitalization/view/<?= $admission['id'] ?? '' ?>" class="btn btn-secondary">Annuler</a>
                        <button type="submit" name="action" value="update" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Mettre à Jour
                        </button>
                        <?php if (($admission['status'] ?? '') === 'ADMITTED'): ?>
                        <button type="submit" name="action" value="transfer" class="btn btn-warning">
                            <i class="fas fa-exchange-alt me-2"></i>
                            Transférer
                        </button>
                        <button type="submit" name="action" value="discharge" class="btn btn-success">
                            <i class="fas fa-sign-out-alt me-2"></i>
                            Sortir le Patient
                        </button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Historique -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Historique de l'Admission</h6>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker bg-primary"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Patient admis</h6>
                            <p class="timeline-text">Service: <?= htmlspecialchars($admission['department'] ?? 'N/A') ?></p>
                            <small class="text-muted"><?= isset($admission['admission_date']) ? date('d/m/Y H:i', strtotime($admission['admission_date'])) : '' ?></small>
                        </div>
                    </div>
                    
                    <?php if (!empty($admission['transfers'])): ?>
                        <?php foreach ($admission['transfers'] as $transfer): ?>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Transfert</h6>
                                <p class="timeline-text">Vers: <?= htmlspecialchars($transfer['to_department']) ?></p>
                                <small class="text-muted"><?= date('d/m/Y H:i', strtotime($transfer['transfer_date'])) ?></small>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    
                    <?php if (($admission['status'] ?? '') === 'DISCHARGED'): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-success"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Patient sorti</h6>
                            <small class="text-muted"><?= isset($admission['discharge_date']) ? date('d/m/Y H:i', strtotime($admission['discharge_date'])) : '' ?></small>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Informations patient -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Informations Patient</h6>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar-circle me-3">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <strong><?= htmlspecialchars($admission['patient_name'] ?? '') ?></strong><br>
                        <small class="text-muted">ID: <?= htmlspecialchars($admission['patient_id'] ?? '') ?></small>
                    </div>
                </div>
                <div class="row text-center">
                    <div class="col-6">
                        <small class="text-muted">Âge</small><br>
                        <strong><?= $admission['patient_age'] ?? 'N/A' ?> ans</strong>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Sexe</small><br>
                        <strong><?= $admission['patient_gender'] ?? 'N/A' ?></strong>
                    </div>
                </div>
                <hr>
                <a href="/patients/view/<?= $admission['patient_id'] ?? '' ?>" class="btn btn-sm btn-outline-primary w-100">
                    <i class="fas fa-user me-2"></i>
                    Voir le Dossier Patient
                </a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const departmentSelect = document.getElementById('department');
    const bedSelect = document.getElementById('bed_id');
    
    // Charger les lits selon le service sélectionné
    departmentSelect.addEventListener('change', function() {
        const department = this.value;
        if (department) {
            loadBeds(department);
        } else {
            bedSelect.innerHTML = '<option value="">Sélectionner un lit...</option>';
        }
    });

    // Charger les lits du service actuel
    if (departmentSelect.value) {
        loadBeds(departmentSelect.value);
    }
});

function loadBeds(department) {
    fetch(`/api/hospitalization/beds?department=${department}&status=available`)
        .then(response => response.json())
        .then(data => {
            const bedSelect = document.getElementById('bed_id');
            const currentBedId = '<?= $admission['bed_id'] ?? '' ?>';
            
            bedSelect.innerHTML = '<option value="">Sélectionner un lit...</option>';
            
            data.forEach(bed => {
                const option = document.createElement('option');
                option.value = bed.id;
                option.textContent = `${bed.room_number} - Lit ${bed.bed_number} (${bed.bed_type})`;
                if (bed.id == currentBedId) {
                    option.selected = true;
                }
                bedSelect.appendChild(option);
            });
        })
        .catch(error => {
            console.error('Erreur lors du chargement des lits:', error);
        });
}
</script>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -35px;
    top: 5px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
}

.timeline-item:not(:last-child)::before {
    content: '';
    position: absolute;
    left: -30px;
    top: 17px;
    width: 2px;
    height: calc(100% + 5px);
    background-color: #dee2e6;
}

.timeline-title {
    font-size: 0.9rem;
    margin-bottom: 0.25rem;
}

.timeline-text {
    font-size: 0.8rem;
    margin-bottom: 0.25rem;
    color: #6c757d;
}

.avatar-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
}
</style>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>

