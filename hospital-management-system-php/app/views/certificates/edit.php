<?php
$title = 'Modifier Certificat - Certificats Médicaux';
$pageTitle = 'Modifier Certificat - Certificats Médicaux';
$currentModule = 'certificates';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Modifier le Certificat #<?= $certificate['certificate_number'] ?></h4>
                <small class="text-muted">
                    Patient: <?= htmlspecialchars($certificate['patient_name']) ?>
                    - Type: <?= $certificate['certificate_type'] ?>
                </small>
            </div>
            <div>
                <a href="/certificates" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>
                    Retour aux Certificats
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Informations du Certificat</h6>
            </div>
            <div class="card-body">
                <form id="certificateForm" method="POST" action="/certificates/update/<?= $certificate['id'] ?>">
                    <input type="hidden" name="_method" value="PUT">
                    
                    <div class="row">
                        <!-- Informations du patient (lecture seule) -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Patient</label>
                            <div class="alert alert-info">
                                <strong><?= htmlspecialchars($certificate['patient_name']) ?></strong><br>
                                <small>ID: <?= $certificate['patient_id'] ?></small>
                            </div>
                            <input type="hidden" name="patient_id" value="<?= $certificate['patient_id'] ?>">
                        </div>

                        <!-- Type de certificat -->
                        <div class="col-md-6 mb-3">
                            <label for="certificate_type" class="form-label">Type de Certificat <span class="text-danger">*</span></label>
                            <select class="form-select" id="certificate_type" name="certificate_type" required>
                                <option value="">Sélectionner...</option>
                                <option value="MEDICAL_LEAVE" <?= $certificate['certificate_type'] === 'MEDICAL_LEAVE' ? 'selected' : '' ?>>Arrêt de travail</option>
                                <option value="FITNESS" <?= $certificate['certificate_type'] === 'FITNESS' ? 'selected' : '' ?>>Aptitude physique</option>
                                <option value="VACCINATION" <?= $certificate['certificate_type'] === 'VACCINATION' ? 'selected' : '' ?>>Vaccination</option>
                                <option value="BIRTH" <?= $certificate['certificate_type'] === 'BIRTH' ? 'selected' : '' ?>>Naissance</option>
                                <option value="DEATH" <?= $certificate['certificate_type'] === 'DEATH' ? 'selected' : '' ?>>Décès</option>
                                <option value="DISABILITY" <?= $certificate['certificate_type'] === 'DISABILITY' ? 'selected' : '' ?>>Handicap</option>
                                <option value="SPORT" <?= $certificate['certificate_type'] === 'SPORT' ? 'selected' : '' ?>>Sport</option>
                                <option value="TRAVEL" <?= $certificate['certificate_type'] === 'TRAVEL' ? 'selected' : '' ?>>Voyage</option>
                                <option value="OTHER" <?= $certificate['certificate_type'] === 'OTHER' ? 'selected' : '' ?>>Autre</option>
                            </select>
                        </div>

                        <!-- Médecin -->
                        <div class="col-md-6 mb-3">
                            <label for="doctor_name" class="form-label">Médecin <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="doctor_name" name="doctor_name" 
                                   value="<?= htmlspecialchars($certificate['doctor_name']) ?>"
                                   placeholder="Nom du médecin" required>
                        </div>

                        <!-- Spécialité -->
                        <div class="col-md-6 mb-3">
                            <label for="doctor_specialty" class="form-label">Spécialité</label>
                            <input type="text" class="form-control" id="doctor_specialty" name="doctor_specialty" 
                                   value="<?= htmlspecialchars($certificate['doctor_specialty'] ?? '') ?>"
                                   placeholder="Spécialité du médecin">
                        </div>

                        <!-- Date d'émission -->
                        <div class="col-md-6 mb-3">
                            <label for="issue_date" class="form-label">Date d'Émission <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="issue_date" name="issue_date" 
                                   value="<?= date('Y-m-d', strtotime($certificate['issue_date'])) ?>" required>
                        </div>

                        <!-- Date d'expiration -->
                        <div class="col-md-6 mb-3">
                            <label for="expiry_date" class="form-label">Date d'Expiration</label>
                            <input type="date" class="form-control" id="expiry_date" name="expiry_date"
                                   value="<?= !empty($certificate['expiry_date']) ? date('Y-m-d', strtotime($certificate['expiry_date'])) : '' ?>">
                        </div>

                        <!-- Durée (pour arrêt de travail) -->
                        <div class="col-md-6 mb-3" id="duration_field" style="display: <?= $certificate['certificate_type'] === 'MEDICAL_LEAVE' ? 'block' : 'none' ?>;">
                            <label for="duration_days" class="form-label">Durée (jours)</label>
                            <input type="number" class="form-control" id="duration_days" name="duration_days" 
                                   value="<?= $certificate['duration_days'] ?? '' ?>"
                                   min="1" placeholder="Nombre de jours">
                        </div>

                        <!-- Numéro de certificat -->
                        <div class="col-md-6 mb-3">
                            <label for="certificate_number" class="form-label">Numéro de Certificat</label>
                            <input type="text" class="form-control" id="certificate_number" name="certificate_number" 
                                   value="<?= htmlspecialchars($certificate['certificate_number']) ?>"
                                   placeholder="Numéro de certificat">
                        </div>

                        <!-- Diagnostic -->
                        <div class="col-12 mb-3">
                            <label for="diagnosis" class="form-label">Diagnostic</label>
                            <textarea class="form-control" id="diagnosis" name="diagnosis" rows="3" 
                                      placeholder="Diagnostic médical..."><?= htmlspecialchars($certificate['diagnosis'] ?? '') ?></textarea>
                        </div>

                        <!-- Contenu du certificat -->
                        <div class="col-12 mb-3">
                            <label for="content" class="form-label">Contenu du Certificat <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="content" name="content" rows="6" 
                                      placeholder="Je soussigné(e), Docteur [Nom], certifie que..." required><?= htmlspecialchars($certificate['content']) ?></textarea>
                            <small class="form-text text-muted">
                                Utilisez [PATIENT_NAME], [PATIENT_AGE], [DATE] pour les remplacements automatiques
                            </small>
                        </div>

                        <!-- Recommandations -->
                        <div class="col-12 mb-3">
                            <label for="recommendations" class="form-label">Recommandations</label>
                            <textarea class="form-control" id="recommendations" name="recommendations" rows="3" 
                                      placeholder="Recommandations médicales..."><?= htmlspecialchars($certificate['recommendations'] ?? '') ?></textarea>
                        </div>

                        <!-- Statut -->
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Statut</label>
                            <select class="form-select" id="status" name="status">
                                <option value="DRAFT" <?= $certificate['status'] === 'DRAFT' ? 'selected' : '' ?>>Brouillon</option>
                                <option value="ISSUED" <?= $certificate['status'] === 'ISSUED' ? 'selected' : '' ?>>Émis</option>
                                <option value="CANCELLED" <?= $certificate['status'] === 'CANCELLED' ? 'selected' : '' ?>>Annulé</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="/certificates" class="btn btn-secondary">Annuler</a>
                        <button type="submit" name="action" value="save_draft" class="btn btn-outline-primary">
                            <i class="fas fa-save me-2"></i>
                            Sauvegarder Brouillon
                        </button>
                        <button type="submit" name="action" value="update" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Mettre à Jour
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Historique des modifications -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Historique</h6>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker bg-primary"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Certificat créé</h6>
                            <p class="timeline-text">
                                <?= date('d/m/Y à H:i', strtotime($certificate['created_at'])) ?>
                            </p>
                        </div>
                    </div>
                    
                    <?php if ($certificate['updated_at'] !== $certificate['created_at']): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-warning"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Dernière modification</h6>
                            <p class="timeline-text">
                                <?= date('d/m/Y à H:i', strtotime($certificate['updated_at'])) ?>
                            </p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if ($certificate['status'] === 'ISSUED'): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-success"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Certificat émis</h6>
                            <p class="timeline-text">
                                <?= date('d/m/Y à H:i', strtotime($certificate['issue_date'])) ?>
                            </p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Aperçu -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">Aperçu</h6>
            </div>
            <div class="card-body">
                <div id="certificate_preview" class="border p-3 bg-light">
                    <!-- Aperçu initial -->
                    <div class="text-center mb-3">
                        <h6>CERTIFICAT MÉDICAL</h6>
                    </div>
                    <div style="white-space: pre-line;"><?= htmlspecialchars($certificate['content']) ?></div>
                    <div class="mt-3 text-end">
                        <p>Dr. <?= htmlspecialchars($certificate['doctor_name']) ?></p>
                    </div>
                </div>
                <div class="mt-3">
                    <button type="button" class="btn btn-sm btn-outline-primary w-100" onclick="updatePreview()">
                        <i class="fas fa-eye me-2"></i>
                        Actualiser l'Aperçu
                    </button>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="/certificates/view/<?= $certificate['id'] ?>" class="btn btn-outline-info">
                        <i class="fas fa-eye me-2"></i>
                        Voir le Certificat
                    </a>
                    <button type="button" class="btn btn-outline-secondary" onclick="printCertificate()">
                        <i class="fas fa-print me-2"></i>
                        Imprimer
                    </button>
                    <?php if ($certificate['status'] !== 'CANCELLED'): ?>
                    <button type="button" class="btn btn-outline-danger" onclick="cancelCertificate()">
                        <i class="fas fa-ban me-2"></i>
                        Annuler le Certificat
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const certificateType = document.getElementById('certificate_type');
    const durationField = document.getElementById('duration_field');
    
    // Afficher/masquer le champ durée selon le type
    certificateType.addEventListener('change', function() {
        if (this.value === 'MEDICAL_LEAVE') {
            durationField.style.display = 'block';
        } else {
            durationField.style.display = 'none';
        }
    });
});

function updatePreview() {
    const formData = new FormData(document.getElementById('certificateForm'));
    const content = formData.get('content');
    const patientName = '<?= htmlspecialchars($certificate['patient_name']) ?>';
    const doctorName = formData.get('doctor_name');
    const date = formData.get('issue_date');
    
    if (content && patientName && doctorName) {
        let preview = content
            .replace(/\[PATIENT_NAME\]/g, patientName)
            .replace(/\[DOCTOR_NAME\]/g, doctorName)
            .replace(/\[DATE\]/g, new Date(date).toLocaleDateString('fr-FR'));
        
        document.getElementById('certificate_preview').innerHTML = `
            <div class="text-center mb-3">
                <h6>CERTIFICAT MÉDICAL</h6>
            </div>
            <div style="white-space: pre-line;">${preview}</div>
            <div class="mt-3 text-end">
                <p>Dr. ${doctorName}</p>
            </div>
        `;
    }
}

function printCertificate() {
    window.open('/certificates/print/<?= $certificate['id'] ?>', '_blank');
}

function cancelCertificate() {
    if (confirm('Êtes-vous sûr de vouloir annuler ce certificat ?')) {
        fetch('/api/certificates/cancel/<?= $certificate['id'] ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erreur lors de l\'annulation du certificat');
            }
        });
    }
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
    width: 10px;
    height: 10px;
    border-radius: 50%;
}

.timeline-item:not(:last-child)::before {
    content: '';
    position: absolute;
    left: -31px;
    top: 15px;
    width: 2px;
    height: calc(100% + 5px);
    background-color: #dee2e6;
}

.timeline-title {
    font-size: 0.9rem;
    margin-bottom: 5px;
}

.timeline-text {
    font-size: 0.8rem;
    color: #6c757d;
    margin-bottom: 0;
}
</style>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>

