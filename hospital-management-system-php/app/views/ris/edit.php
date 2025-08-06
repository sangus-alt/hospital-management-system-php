<?php
$title = 'Modifier Examen - RIS';
$pageTitle = 'Modifier Examen - RIS';
$currentModule = 'ris';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Modifier l'Examen Radiologique</h4>
                <small class="text-muted">Examen #<?= $exam['id'] ?? 'N/A' ?> - <?= htmlspecialchars($exam['patient_name'] ?? '') ?></small>
            </div>
            <div>
                <a href="/ris/view/<?= $exam['id'] ?? '' ?>" class="btn btn-outline-info me-2">
                    <i class="fas fa-eye me-2"></i>
                    Voir
                </a>
                <a href="/ris" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>
                    Retour au RIS
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Informations de l'Examen</h6>
            </div>
            <div class="card-body">
                <form id="risEditForm" method="POST" action="/ris/update/<?= $exam['id'] ?? '' ?>">
                    <input type="hidden" name="_method" value="PUT">
                    
                    <div class="row">
                        <!-- Informations patient (lecture seule) -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Patient</label>
                            <div class="form-control-plaintext border rounded p-2 bg-light">
                                <strong><?= htmlspecialchars($exam['patient_name'] ?? '') ?></strong><br>
                                <small class="text-muted">ID: <?= htmlspecialchars($exam['patient_id'] ?? '') ?></small>
                            </div>
                        </div>

                        <!-- Type d'examen -->
                        <div class="col-md-6 mb-3">
                            <label for="exam_type" class="form-label">Type d'Examen <span class="text-danger">*</span></label>
                            <select class="form-select" id="exam_type" name="exam_type" required>
                                <option value="">Sélectionner...</option>
                                <option value="RADIOGRAPHY" <?= ($exam['exam_type'] ?? '') === 'RADIOGRAPHY' ? 'selected' : '' ?>>Radiographie</option>
                                <option value="CT_SCAN" <?= ($exam['exam_type'] ?? '') === 'CT_SCAN' ? 'selected' : '' ?>>Scanner (CT)</option>
                                <option value="MRI" <?= ($exam['exam_type'] ?? '') === 'MRI' ? 'selected' : '' ?>>IRM</option>
                                <option value="ULTRASOUND" <?= ($exam['exam_type'] ?? '') === 'ULTRASOUND' ? 'selected' : '' ?>>Échographie</option>
                                <option value="MAMMOGRAPHY" <?= ($exam['exam_type'] ?? '') === 'MAMMOGRAPHY' ? 'selected' : '' ?>>Mammographie</option>
                                <option value="FLUOROSCOPY" <?= ($exam['exam_type'] ?? '') === 'FLUOROSCOPY' ? 'selected' : '' ?>>Fluoroscopie</option>
                                <option value="ANGIOGRAPHY" <?= ($exam['exam_type'] ?? '') === 'ANGIOGRAPHY' ? 'selected' : '' ?>>Angiographie</option>
                                <option value="NUCLEAR_MEDICINE" <?= ($exam['exam_type'] ?? '') === 'NUCLEAR_MEDICINE' ? 'selected' : '' ?>>Médecine nucléaire</option>
                            </select>
                        </div>

                        <!-- Région anatomique -->
                        <div class="col-md-6 mb-3">
                            <label for="body_part" class="form-label">Région Anatomique <span class="text-danger">*</span></label>
                            <select class="form-select" id="body_part" name="body_part" required>
                                <option value="">Sélectionner...</option>
                                <option value="HEAD" <?= ($exam['body_part'] ?? '') === 'HEAD' ? 'selected' : '' ?>>Tête</option>
                                <option value="NECK" <?= ($exam['body_part'] ?? '') === 'NECK' ? 'selected' : '' ?>>Cou</option>
                                <option value="CHEST" <?= ($exam['body_part'] ?? '') === 'CHEST' ? 'selected' : '' ?>>Thorax</option>
                                <option value="ABDOMEN" <?= ($exam['body_part'] ?? '') === 'ABDOMEN' ? 'selected' : '' ?>>Abdomen</option>
                                <option value="PELVIS" <?= ($exam['body_part'] ?? '') === 'PELVIS' ? 'selected' : '' ?>>Bassin</option>
                                <option value="SPINE" <?= ($exam['body_part'] ?? '') === 'SPINE' ? 'selected' : '' ?>>Colonne vertébrale</option>
                                <option value="UPPER_LIMB" <?= ($exam['body_part'] ?? '') === 'UPPER_LIMB' ? 'selected' : '' ?>>Membre supérieur</option>
                                <option value="LOWER_LIMB" <?= ($exam['body_part'] ?? '') === 'LOWER_LIMB' ? 'selected' : '' ?>>Membre inférieur</option>
                                <option value="WHOLE_BODY" <?= ($exam['body_part'] ?? '') === 'WHOLE_BODY' ? 'selected' : '' ?>>Corps entier</option>
                            </select>
                        </div>

                        <!-- Médecin prescripteur -->
                        <div class="col-md-6 mb-3">
                            <label for="referring_doctor" class="form-label">Médecin Prescripteur <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="referring_doctor" name="referring_doctor" 
                                   value="<?= htmlspecialchars($exam['referring_doctor'] ?? '') ?>" required>
                        </div>

                        <!-- Date et heure prévues -->
                        <div class="col-md-6 mb-3">
                            <label for="scheduled_date" class="form-label">Date Prévue <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="scheduled_date" name="scheduled_date" 
                                   value="<?= isset($exam['scheduled_date']) ? date('Y-m-d', strtotime($exam['scheduled_date'])) : '' ?>" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="scheduled_time" class="form-label">Heure Prévue <span class="text-danger">*</span></label>
                            <input type="time" class="form-control" id="scheduled_time" name="scheduled_time" 
                                   value="<?= isset($exam['scheduled_time']) ? date('H:i', strtotime($exam['scheduled_time'])) : '' ?>" required>
                        </div>

                        <!-- Priorité -->
                        <div class="col-md-6 mb-3">
                            <label for="priority" class="form-label">Priorité</label>
                            <select class="form-select" id="priority" name="priority">
                                <option value="ROUTINE" <?= ($exam['priority'] ?? '') === 'ROUTINE' ? 'selected' : '' ?>>Routine</option>
                                <option value="URGENT" <?= ($exam['priority'] ?? '') === 'URGENT' ? 'selected' : '' ?>>Urgent</option>
                                <option value="EMERGENCY" <?= ($exam['priority'] ?? '') === 'EMERGENCY' ? 'selected' : '' ?>>Urgence</option>
                                <option value="STAT" <?= ($exam['priority'] ?? '') === 'STAT' ? 'selected' : '' ?>>STAT</option>
                            </select>
                        </div>

                        <!-- Salle d'examen -->
                        <div class="col-md-6 mb-3">
                            <label for="exam_room" class="form-label">Salle d'Examen</label>
                            <select class="form-select" id="exam_room" name="exam_room">
                                <option value="">Sélectionner...</option>
                                <option value="RADIO_1" <?= ($exam['exam_room'] ?? '') === 'RADIO_1' ? 'selected' : '' ?>>Radiologie 1</option>
                                <option value="RADIO_2" <?= ($exam['exam_room'] ?? '') === 'RADIO_2' ? 'selected' : '' ?>>Radiologie 2</option>
                                <option value="CT_1" <?= ($exam['exam_room'] ?? '') === 'CT_1' ? 'selected' : '' ?>>Scanner 1</option>
                                <option value="CT_2" <?= ($exam['exam_room'] ?? '') === 'CT_2' ? 'selected' : '' ?>>Scanner 2</option>
                                <option value="MRI_1" <?= ($exam['exam_room'] ?? '') === 'MRI_1' ? 'selected' : '' ?>>IRM 1</option>
                                <option value="ECHO_1" <?= ($exam['exam_room'] ?? '') === 'ECHO_1' ? 'selected' : '' ?>>Échographie 1</option>
                                <option value="ECHO_2" <?= ($exam['exam_room'] ?? '') === 'ECHO_2' ? 'selected' : '' ?>>Échographie 2</option>
                                <option value="MAMMO_1" <?= ($exam['exam_room'] ?? '') === 'MAMMO_1' ? 'selected' : '' ?>>Mammographie 1</option>
                            </select>
                        </div>

                        <!-- Indication clinique -->
                        <div class="col-12 mb-3">
                            <label for="clinical_indication" class="form-label">Indication Clinique <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="clinical_indication" name="clinical_indication" rows="3" required><?= htmlspecialchars($exam['clinical_indication'] ?? '') ?></textarea>
                        </div>

                        <!-- Instructions spéciales -->
                        <div class="col-12 mb-3">
                            <label for="special_instructions" class="form-label">Instructions Spéciales</label>
                            <textarea class="form-control" id="special_instructions" name="special_instructions" rows="2"><?= htmlspecialchars($exam['special_instructions'] ?? '') ?></textarea>
                        </div>

                        <!-- Produit de contraste -->
                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="contrast_required" name="contrast_required" value="1"
                                       <?= !empty($exam['contrast_required']) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="contrast_required">
                                    Produit de contraste requis
                                </label>
                            </div>
                        </div>

                        <!-- Préparation requise -->
                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="preparation_required" name="preparation_required" value="1"
                                       <?= !empty($exam['preparation_required']) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="preparation_required">
                                    Préparation spéciale requise
                                </label>
                            </div>
                        </div>

                        <!-- Statut -->
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Statut</label>
                            <select class="form-select" id="status" name="status">
                                <option value="SCHEDULED" <?= ($exam['status'] ?? '') === 'SCHEDULED' ? 'selected' : '' ?>>Programmé</option>
                                <option value="CONFIRMED" <?= ($exam['status'] ?? '') === 'CONFIRMED' ? 'selected' : '' ?>>Confirmé</option>
                                <option value="IN_PROGRESS" <?= ($exam['status'] ?? '') === 'IN_PROGRESS' ? 'selected' : '' ?>>En cours</option>
                                <option value="COMPLETED" <?= ($exam['status'] ?? '') === 'COMPLETED' ? 'selected' : '' ?>>Terminé</option>
                                <option value="CANCELLED" <?= ($exam['status'] ?? '') === 'CANCELLED' ? 'selected' : '' ?>>Annulé</option>
                            </select>
                        </div>

                        <!-- Coût -->
                        <div class="col-md-6 mb-3">
                            <label for="cost" class="form-label">Coût (FCFA)</label>
                            <input type="number" class="form-control" id="cost" name="cost" 
                                   value="<?= $exam['cost'] ?? 0 ?>" min="0" step="100">
                        </div>

                        <!-- Rapport (si examen terminé) -->
                        <?php if (($exam['status'] ?? '') === 'COMPLETED'): ?>
                        <div class="col-12 mb-3">
                            <label for="report" class="form-label">Rapport d'Examen</label>
                            <textarea class="form-control" id="report" name="report" rows="6" 
                                      placeholder="Saisir le rapport radiologique..."><?= htmlspecialchars($exam['report'] ?? '') ?></textarea>
                        </div>

                        <!-- Radiologue -->
                        <div class="col-md-6 mb-3">
                            <label for="radiologist" class="form-label">Radiologue</label>
                            <input type="text" class="form-control" id="radiologist" name="radiologist" 
                                   value="<?= htmlspecialchars($exam['radiologist'] ?? '') ?>" 
                                   placeholder="Nom du radiologue">
                        </div>

                        <!-- Date de validation -->
                        <div class="col-md-6 mb-3">
                            <label for="validated_date" class="form-label">Date de Validation</label>
                            <input type="datetime-local" class="form-control" id="validated_date" name="validated_date" 
                                   value="<?= isset($exam['validated_date']) ? date('Y-m-d\TH:i', strtotime($exam['validated_date'])) : '' ?>">
                        </div>
                        <?php endif; ?>

                        <!-- Notes techniques -->
                        <div class="col-12 mb-3">
                            <label for="technical_notes" class="form-label">Notes Techniques</label>
                            <textarea class="form-control" id="technical_notes" name="technical_notes" rows="2" 
                                      placeholder="Notes pour les techniciens..."><?= htmlspecialchars($exam['technical_notes'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="/ris/view/<?= $exam['id'] ?? '' ?>" class="btn btn-secondary">Annuler</a>
                        <?php if (($exam['status'] ?? '') !== 'COMPLETED'): ?>
                        <button type="submit" name="action" value="update" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Mettre à Jour
                        </button>
                        <?php endif; ?>
                        <?php if (($exam['status'] ?? '') === 'SCHEDULED'): ?>
                        <button type="submit" name="action" value="confirm" class="btn btn-success">
                            <i class="fas fa-check me-2"></i>
                            Confirmer l'Examen
                        </button>
                        <?php endif; ?>
                        <?php if (($exam['status'] ?? '') === 'CONFIRMED'): ?>
                        <button type="submit" name="action" value="start" class="btn btn-warning">
                            <i class="fas fa-play me-2"></i>
                            Commencer l'Examen
                        </button>
                        <?php endif; ?>
                        <?php if (($exam['status'] ?? '') === 'IN_PROGRESS'): ?>
                        <button type="submit" name="action" value="complete" class="btn btn-success">
                            <i class="fas fa-check-circle me-2"></i>
                            Marquer Terminé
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
                <h6 class="card-title mb-0">Historique de l'Examen</h6>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker bg-primary"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Examen programmé</h6>
                            <p class="timeline-text">Par <?= htmlspecialchars($exam['created_by'] ?? 'Système') ?></p>
                            <small class="text-muted"><?= isset($exam['created_at']) ? date('d/m/Y H:i', strtotime($exam['created_at'])) : '' ?></small>
                        </div>
                    </div>
                    
                    <?php if (($exam['status'] ?? '') !== 'SCHEDULED'): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-success"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Examen confirmé</h6>
                            <small class="text-muted"><?= isset($exam['confirmed_at']) ? date('d/m/Y H:i', strtotime($exam['confirmed_at'])) : 'Date non disponible' ?></small>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (in_array($exam['status'] ?? '', ['IN_PROGRESS', 'COMPLETED'])): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-warning"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Examen démarré</h6>
                            <small class="text-muted"><?= isset($exam['started_at']) ? date('d/m/Y H:i', strtotime($exam['started_at'])) : 'Date non disponible' ?></small>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (($exam['status'] ?? '') === 'COMPLETED'): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-success"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Examen terminé</h6>
                            <p class="timeline-text">Validé par <?= htmlspecialchars($exam['radiologist'] ?? 'N/A') ?></p>
                            <small class="text-muted"><?= isset($exam['validated_date']) ? date('d/m/Y H:i', strtotime($exam['validated_date'])) : '' ?></small>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Actions rapides -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Actions Rapides</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-outline-primary" onclick="printExam()">
                        <i class="fas fa-print me-2"></i>
                        Imprimer la Demande
                    </button>
                    <?php if (($exam['status'] ?? '') === 'COMPLETED'): ?>
                    <button type="button" class="btn btn-outline-success" onclick="printReport()">
                        <i class="fas fa-file-medical me-2"></i>
                        Imprimer le Rapport
                    </button>
                    <button type="button" class="btn btn-outline-info" onclick="sendToPatient()">
                        <i class="fas fa-envelope me-2"></i>
                        Envoyer au Patient
                    </button>
                    <?php endif; ?>
                    <button type="button" class="btn btn-outline-warning" onclick="rescheduleExam()">
                        <i class="fas fa-calendar-alt me-2"></i>
                        Reprogrammer
                    </button>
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
                        <strong><?= htmlspecialchars($exam['patient_name'] ?? '') ?></strong><br>
                        <small class="text-muted">ID: <?= htmlspecialchars($exam['patient_id'] ?? '') ?></small>
                    </div>
                </div>
                <div class="row text-center">
                    <div class="col-6">
                        <small class="text-muted">Âge</small><br>
                        <strong><?= $exam['patient_age'] ?? 'N/A' ?> ans</strong>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Sexe</small><br>
                        <strong><?= $exam['patient_gender'] ?? 'N/A' ?></strong>
                    </div>
                </div>
                <hr>
                <a href="/patients/view/<?= $exam['patient_id'] ?? '' ?>" class="btn btn-sm btn-outline-primary w-100">
                    <i class="fas fa-user me-2"></i>
                    Voir le Dossier Patient
                </a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mise à jour du coût selon le type d'examen
    const examType = document.getElementById('exam_type');
    const cost = document.getElementById('cost');
    
    examType.addEventListener('change', function() {
        const costs = {
            'RADIOGRAPHY': 15000,
            'CT_SCAN': 75000,
            'MRI': 150000,
            'ULTRASOUND': 25000,
            'MAMMOGRAPHY': 35000,
            'FLUOROSCOPY': 45000,
            'ANGIOGRAPHY': 200000,
            'NUCLEAR_MEDICINE': 100000
        };
        
        if (costs[this.value] && cost.value == 0) {
            cost.value = costs[this.value];
        }
    });
});

function printExam() {
    window.open(`/ris/print/<?= $exam['id'] ?? '' ?>`, '_blank');
}

function printReport() {
    window.open(`/ris/print-report/<?= $exam['id'] ?? '' ?>`, '_blank');
}

function sendToPatient() {
    if (confirm('Envoyer le rapport au patient par email ?')) {
        fetch(`/api/ris/send-report/<?= $exam['id'] ?? '' ?>`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Rapport envoyé avec succès');
            } else {
                alert('Erreur lors de l\'envoi: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors de l\'envoi');
        });
    }
}

function rescheduleExam() {
    // Ouvrir un modal pour reprogrammer l'examen
    // Implémentation à faire selon les besoins
    alert('Fonctionnalité de reprogrammation à implémenter');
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

