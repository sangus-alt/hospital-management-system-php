<?php
$title = 'Modifier Demande - LIMS';
$pageTitle = 'Modifier Demande - LIMS';
$currentModule = 'lims';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Modifier la Demande d'Analyse</h4>
                <small class="text-muted">Demande #<?= $request['id'] ?? 'N/A' ?> - <?= htmlspecialchars($request['patient_name'] ?? '') ?></small>
            </div>
            <div>
                <a href="/lims/view/<?= $request['id'] ?? '' ?>" class="btn btn-outline-info me-2">
                    <i class="fas fa-eye me-2"></i>
                    Voir
                </a>
                <a href="/lims" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>
                    Retour au LIMS
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Informations de la Demande</h6>
            </div>
            <div class="card-body">
                <form id="limsEditForm" method="POST" action="/lims/update/<?= $request['id'] ?? '' ?>">
                    <input type="hidden" name="_method" value="PUT">
                    
                    <div class="row">
                        <!-- Informations patient (lecture seule) -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Patient</label>
                            <div class="form-control-plaintext border rounded p-2 bg-light">
                                <strong><?= htmlspecialchars($request['patient_name'] ?? '') ?></strong><br>
                                <small class="text-muted">ID: <?= htmlspecialchars($request['patient_id'] ?? '') ?></small>
                            </div>
                        </div>

                        <!-- Médecin prescripteur -->
                        <div class="col-md-6 mb-3">
                            <label for="requesting_doctor" class="form-label">Médecin Prescripteur <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="requesting_doctor" name="requesting_doctor" 
                                   value="<?= htmlspecialchars($request['requesting_doctor'] ?? '') ?>" required>
                        </div>

                        <!-- Type d'échantillon -->
                        <div class="col-md-6 mb-3">
                            <label for="sample_type" class="form-label">Type d'Échantillon <span class="text-danger">*</span></label>
                            <select class="form-select" id="sample_type" name="sample_type" required>
                                <option value="">Sélectionner...</option>
                                <option value="BLOOD" <?= ($request['sample_type'] ?? '') === 'BLOOD' ? 'selected' : '' ?>>Sang</option>
                                <option value="URINE" <?= ($request['sample_type'] ?? '') === 'URINE' ? 'selected' : '' ?>>Urine</option>
                                <option value="STOOL" <?= ($request['sample_type'] ?? '') === 'STOOL' ? 'selected' : '' ?>>Selles</option>
                                <option value="SPUTUM" <?= ($request['sample_type'] ?? '') === 'SPUTUM' ? 'selected' : '' ?>>Expectoration</option>
                                <option value="CSF" <?= ($request['sample_type'] ?? '') === 'CSF' ? 'selected' : '' ?>>Liquide céphalo-rachidien</option>
                                <option value="TISSUE" <?= ($request['sample_type'] ?? '') === 'TISSUE' ? 'selected' : '' ?>>Tissu</option>
                                <option value="SWAB" <?= ($request['sample_type'] ?? '') === 'SWAB' ? 'selected' : '' ?>>Écouvillon</option>
                                <option value="OTHER" <?= ($request['sample_type'] ?? '') === 'OTHER' ? 'selected' : '' ?>>Autre</option>
                            </select>
                        </div>

                        <!-- Priorité -->
                        <div class="col-md-6 mb-3">
                            <label for="priority" class="form-label">Priorité</label>
                            <select class="form-select" id="priority" name="priority">
                                <option value="ROUTINE" <?= ($request['priority'] ?? '') === 'ROUTINE' ? 'selected' : '' ?>>Routine</option>
                                <option value="URGENT" <?= ($request['priority'] ?? '') === 'URGENT' ? 'selected' : '' ?>>Urgent</option>
                                <option value="STAT" <?= ($request['priority'] ?? '') === 'STAT' ? 'selected' : '' ?>>STAT</option>
                                <option value="EMERGENCY" <?= ($request['priority'] ?? '') === 'EMERGENCY' ? 'selected' : '' ?>>Urgence</option>
                            </select>
                        </div>

                        <!-- Date de prélèvement -->
                        <div class="col-md-6 mb-3">
                            <label for="collection_date" class="form-label">Date de Prélèvement</label>
                            <input type="datetime-local" class="form-control" id="collection_date" name="collection_date" 
                                   value="<?= isset($request['collection_date']) ? date('Y-m-d\TH:i', strtotime($request['collection_date'])) : '' ?>">
                        </div>

                        <!-- Date souhaitée pour les résultats -->
                        <div class="col-md-6 mb-3">
                            <label for="expected_date" class="form-label">Date Souhaitée pour les Résultats</label>
                            <input type="date" class="form-control" id="expected_date" name="expected_date" 
                                   value="<?= isset($request['expected_date']) ? date('Y-m-d', strtotime($request['expected_date'])) : '' ?>">
                        </div>

                        <!-- Analyses demandées -->
                        <div class="col-12 mb-3">
                            <label class="form-label">Analyses Demandées <span class="text-danger">*</span></label>
                            <?php $selectedTests = json_decode($request['tests'] ?? '[]', true); ?>
                            <div class="row" id="test_categories">
                                <!-- Hématologie -->
                                <div class="col-md-6 mb-3">
                                    <h6 class="text-primary">Hématologie</h6>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tests[]" value="CBC" id="test_cbc"
                                               <?= in_array('CBC', $selectedTests) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="test_cbc">
                                            Numération Formule Sanguine (NFS)
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tests[]" value="ESR" id="test_esr"
                                               <?= in_array('ESR', $selectedTests) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="test_esr">
                                            Vitesse de Sédimentation (VS)
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tests[]" value="COAGULATION" id="test_coag"
                                               <?= in_array('COAGULATION', $selectedTests) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="test_coag">
                                            Bilan de Coagulation
                                        </label>
                                    </div>
                                </div>

                                <!-- Biochimie -->
                                <div class="col-md-6 mb-3">
                                    <h6 class="text-success">Biochimie</h6>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tests[]" value="GLUCOSE" id="test_glucose"
                                               <?= in_array('GLUCOSE', $selectedTests) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="test_glucose">
                                            Glycémie
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tests[]" value="LIPID_PROFILE" id="test_lipid"
                                               <?= in_array('LIPID_PROFILE', $selectedTests) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="test_lipid">
                                            Bilan Lipidique
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tests[]" value="LIVER_FUNCTION" id="test_liver"
                                               <?= in_array('LIVER_FUNCTION', $selectedTests) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="test_liver">
                                            Bilan Hépatique
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tests[]" value="KIDNEY_FUNCTION" id="test_kidney"
                                               <?= in_array('KIDNEY_FUNCTION', $selectedTests) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="test_kidney">
                                            Bilan Rénal
                                        </label>
                                    </div>
                                </div>

                                <!-- Microbiologie -->
                                <div class="col-md-6 mb-3">
                                    <h6 class="text-warning">Microbiologie</h6>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tests[]" value="CULTURE" id="test_culture"
                                               <?= in_array('CULTURE', $selectedTests) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="test_culture">
                                            Culture et Antibiogramme
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tests[]" value="GRAM_STAIN" id="test_gram"
                                               <?= in_array('GRAM_STAIN', $selectedTests) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="test_gram">
                                            Coloration de Gram
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tests[]" value="AFB" id="test_afb"
                                               <?= in_array('AFB', $selectedTests) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="test_afb">
                                            Recherche de BAAR
                                        </label>
                                    </div>
                                </div>

                                <!-- Sérologie -->
                                <div class="col-md-6 mb-3">
                                    <h6 class="text-info">Sérologie</h6>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tests[]" value="HIV" id="test_hiv"
                                               <?= in_array('HIV', $selectedTests) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="test_hiv">
                                            Test VIH
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tests[]" value="HEPATITIS" id="test_hepatitis"
                                               <?= in_array('HEPATITIS', $selectedTests) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="test_hepatitis">
                                            Sérologie Hépatite B/C
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tests[]" value="SYPHILIS" id="test_syphilis"
                                               <?= in_array('SYPHILIS', $selectedTests) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="test_syphilis">
                                            Test Syphilis (VDRL/TPHA)
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Indication clinique -->
                        <div class="col-12 mb-3">
                            <label for="clinical_indication" class="form-label">Indication Clinique <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="clinical_indication" name="clinical_indication" rows="3" required><?= htmlspecialchars($request['clinical_indication'] ?? '') ?></textarea>
                        </div>

                        <!-- Instructions spéciales -->
                        <div class="col-12 mb-3">
                            <label for="special_instructions" class="form-label">Instructions Spéciales</label>
                            <textarea class="form-control" id="special_instructions" name="special_instructions" rows="2"><?= htmlspecialchars($request['special_instructions'] ?? '') ?></textarea>
                        </div>

                        <!-- Statut -->
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Statut</label>
                            <select class="form-select" id="status" name="status">
                                <option value="REQUESTED" <?= ($request['status'] ?? '') === 'REQUESTED' ? 'selected' : '' ?>>Demandé</option>
                                <option value="COLLECTED" <?= ($request['status'] ?? '') === 'COLLECTED' ? 'selected' : '' ?>>Prélevé</option>
                                <option value="IN_PROGRESS" <?= ($request['status'] ?? '') === 'IN_PROGRESS' ? 'selected' : '' ?>>En cours d'analyse</option>
                                <option value="COMPLETED" <?= ($request['status'] ?? '') === 'COMPLETED' ? 'selected' : '' ?>>Terminé</option>
                                <option value="CANCELLED" <?= ($request['status'] ?? '') === 'CANCELLED' ? 'selected' : '' ?>>Annulé</option>
                            </select>
                        </div>

                        <!-- Coût -->
                        <div class="col-md-6 mb-3">
                            <label for="total_cost" class="form-label">Coût Total (FCFA)</label>
                            <input type="number" class="form-control" id="total_cost" name="total_cost" 
                                   value="<?= $request['total_cost'] ?? 0 ?>" min="0" step="100">
                        </div>

                        <!-- Résultats (si disponibles) -->
                        <?php if (($request['status'] ?? '') === 'COMPLETED'): ?>
                        <div class="col-12 mb-3">
                            <label for="results" class="form-label">Résultats</label>
                            <textarea class="form-control" id="results" name="results" rows="4" 
                                      placeholder="Saisir les résultats des analyses..."><?= htmlspecialchars($request['results'] ?? '') ?></textarea>
                        </div>

                        <!-- Date de validation -->
                        <div class="col-md-6 mb-3">
                            <label for="validated_date" class="form-label">Date de Validation</label>
                            <input type="datetime-local" class="form-control" id="validated_date" name="validated_date" 
                                   value="<?= isset($request['validated_date']) ? date('Y-m-d\TH:i', strtotime($request['validated_date'])) : '' ?>">
                        </div>

                        <!-- Validé par -->
                        <div class="col-md-6 mb-3">
                            <label for="validated_by" class="form-label">Validé par</label>
                            <input type="text" class="form-control" id="validated_by" name="validated_by" 
                                   value="<?= htmlspecialchars($request['validated_by'] ?? '') ?>" 
                                   placeholder="Nom du biologiste/technicien">
                        </div>
                        <?php endif; ?>

                        <!-- Notes internes -->
                        <div class="col-12 mb-3">
                            <label for="internal_notes" class="form-label">Notes Internes</label>
                            <textarea class="form-control" id="internal_notes" name="internal_notes" rows="2" 
                                      placeholder="Notes pour l'équipe du laboratoire..."><?= htmlspecialchars($request['internal_notes'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="/lims/view/<?= $request['id'] ?? '' ?>" class="btn btn-secondary">Annuler</a>
                        <?php if (($request['status'] ?? '') !== 'COMPLETED'): ?>
                        <button type="submit" name="action" value="update" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Mettre à Jour
                        </button>
                        <?php endif; ?>
                        <?php if (($request['status'] ?? '') === 'COLLECTED'): ?>
                        <button type="submit" name="action" value="start_analysis" class="btn btn-warning">
                            <i class="fas fa-play me-2"></i>
                            Commencer l'Analyse
                        </button>
                        <?php endif; ?>
                        <?php if (($request['status'] ?? '') === 'IN_PROGRESS'): ?>
                        <button type="submit" name="action" value="complete" class="btn btn-success">
                            <i class="fas fa-check me-2"></i>
                            Marquer Terminé
                        </button>
                        <?php endif; ?>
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
                            <h6 class="timeline-title">Demande créée</h6>
                            <p class="timeline-text">Par <?= htmlspecialchars($request['created_by'] ?? 'Système') ?></p>
                            <small class="text-muted"><?= isset($request['created_at']) ? date('d/m/Y H:i', strtotime($request['created_at'])) : '' ?></small>
                        </div>
                    </div>
                    
                    <?php if (!empty($request['collection_date'])): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-info"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Échantillon prélevé</h6>
                            <small class="text-muted"><?= date('d/m/Y H:i', strtotime($request['collection_date'])) ?></small>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (($request['status'] ?? '') === 'COMPLETED'): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-success"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Analyse terminée</h6>
                            <p class="timeline-text">Validé par <?= htmlspecialchars($request['validated_by'] ?? 'N/A') ?></p>
                            <small class="text-muted"><?= isset($request['validated_date']) ? date('d/m/Y H:i', strtotime($request['validated_date'])) : '' ?></small>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Actions rapides -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">Actions Rapides</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-outline-primary" onclick="printRequest()">
                        <i class="fas fa-print me-2"></i>
                        Imprimer la Demande
                    </button>
                    <button type="button" class="btn btn-outline-info" onclick="sendToPatient()">
                        <i class="fas fa-envelope me-2"></i>
                        Envoyer au Patient
                    </button>
                    <?php if (($request['status'] ?? '') === 'COMPLETED'): ?>
                    <button type="button" class="btn btn-outline-success" onclick="printResults()">
                        <i class="fas fa-file-medical me-2"></i>
                        Imprimer les Résultats
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Informations patient -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">Informations Patient</h6>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar-circle me-3">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <strong><?= htmlspecialchars($request['patient_name'] ?? '') ?></strong><br>
                        <small class="text-muted">ID: <?= htmlspecialchars($request['patient_id'] ?? '') ?></small>
                    </div>
                </div>
                <div class="row text-center">
                    <div class="col-6">
                        <small class="text-muted">Âge</small><br>
                        <strong><?= $request['patient_age'] ?? 'N/A' ?> ans</strong>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Sexe</small><br>
                        <strong><?= $request['patient_gender'] ?? 'N/A' ?></strong>
                    </div>
                </div>
                <hr>
                <a href="/patients/view/<?= $request['patient_id'] ?? '' ?>" class="btn btn-sm btn-outline-primary w-100">
                    <i class="fas fa-user me-2"></i>
                    Voir le Dossier Patient
                </a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Calcul automatique du coût
    const testCheckboxes = document.querySelectorAll('input[name="tests[]"]');
    testCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', calculateTotalCost);
    });

    // Calcul initial
    calculateTotalCost();
});

function calculateTotalCost() {
    const testPrices = {
        'CBC': 5000, 'ESR': 3000, 'COAGULATION': 8000, 'GLUCOSE': 2500,
        'LIPID_PROFILE': 6000, 'LIVER_FUNCTION': 8000, 'KIDNEY_FUNCTION': 7000,
        'CULTURE': 12000, 'GRAM_STAIN': 3000, 'AFB': 4000,
        'HIV': 5000, 'HEPATITIS': 8000, 'SYPHILIS': 4000
    };

    let total = 0;
    const checkedTests = document.querySelectorAll('input[name="tests[]"]:checked');
    
    checkedTests.forEach(test => {
        total += testPrices[test.value] || 0;
    });

    document.getElementById('total_cost').value = total;
}

function printRequest() {
    window.open(`/lims/print/<?= $request['id'] ?? '' ?>`, '_blank');
}

function printResults() {
    window.open(`/lims/print-results/<?= $request['id'] ?? '' ?>`, '_blank');
}

function sendToPatient() {
    if (confirm('Envoyer les résultats au patient par email ?')) {
        fetch(`/api/lims/send-results/<?= $request['id'] ?? '' ?>`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Résultats envoyés avec succès');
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

