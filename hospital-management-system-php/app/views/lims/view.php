<?php
$title = 'Détails Demande - LIMS';
$pageTitle = 'Détails Demande - LIMS';
$currentModule = 'lims';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Demande d'Analyse #<?= $request['id'] ?? 'N/A' ?></h4>
                <small class="text-muted">
                    Patient: <?= htmlspecialchars($request['patient_name'] ?? '') ?> • 
                    Créée le <?= isset($request['created_at']) ? date('d/m/Y à H:i', strtotime($request['created_at'])) : 'N/A' ?>
                </small>
            </div>
            <div>
                <a href="/lims/edit/<?= $request['id'] ?? '' ?>" class="btn btn-outline-primary me-2">
                    <i class="fas fa-edit me-2"></i>
                    Modifier
                </a>
                <a href="/lims" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>
                    Retour au LIMS
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Statut et alertes -->
<div class="row mb-4">
    <div class="col-12">
        <?php
        $statusColors = [
            'REQUESTED' => 'secondary',
            'COLLECTED' => 'info',
            'IN_PROGRESS' => 'warning',
            'COMPLETED' => 'success',
            'CANCELLED' => 'danger'
        ];
        $statusLabels = [
            'REQUESTED' => 'Demandé',
            'COLLECTED' => 'Prélevé',
            'IN_PROGRESS' => 'En cours d\'analyse',
            'COMPLETED' => 'Terminé',
            'CANCELLED' => 'Annulé'
        ];
        $currentStatus = $request['status'] ?? 'REQUESTED';
        ?>
        
        <div class="alert alert-<?= $statusColors[$currentStatus] ?? 'secondary' ?> d-flex align-items-center">
            <i class="fas fa-info-circle me-2"></i>
            <div class="flex-grow-1">
                <strong>Statut: <?= $statusLabels[$currentStatus] ?? $currentStatus ?></strong>
                <?php if ($currentStatus === 'COMPLETED'): ?>
                    <br><small>Résultats disponibles - Validé par <?= htmlspecialchars($request['validated_by'] ?? 'N/A') ?></small>
                <?php elseif ($currentStatus === 'IN_PROGRESS'): ?>
                    <br><small>Analyse en cours au laboratoire</small>
                <?php elseif ($currentStatus === 'COLLECTED'): ?>
                    <br><small>Échantillon prélevé le <?= isset($request['collection_date']) ? date('d/m/Y à H:i', strtotime($request['collection_date'])) : 'N/A' ?></small>
                <?php endif; ?>
            </div>
            <?php if ($currentStatus === 'COMPLETED'): ?>
            <div>
                <button type="button" class="btn btn-outline-light btn-sm me-2" onclick="printResults()">
                    <i class="fas fa-print me-1"></i>Imprimer
                </button>
                <button type="button" class="btn btn-outline-light btn-sm" onclick="sendToPatient()">
                    <i class="fas fa-envelope me-1"></i>Envoyer
                </button>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- Informations générales -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Informations Générales</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless table-sm">
                            <tr>
                                <td class="text-muted" style="width: 40%;">Médecin prescripteur:</td>
                                <td><strong><?= htmlspecialchars($request['requesting_doctor'] ?? 'N/A') ?></strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Type d'échantillon:</td>
                                <td>
                                    <?php
                                    $sampleTypes = [
                                        'BLOOD' => 'Sang',
                                        'URINE' => 'Urine',
                                        'STOOL' => 'Selles',
                                        'SPUTUM' => 'Expectoration',
                                        'CSF' => 'Liquide céphalo-rachidien',
                                        'TISSUE' => 'Tissu',
                                        'SWAB' => 'Écouvillon',
                                        'OTHER' => 'Autre'
                                    ];
                                    echo $sampleTypes[$request['sample_type'] ?? ''] ?? ($request['sample_type'] ?? 'N/A');
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted">Priorité:</td>
                                <td>
                                    <?php
                                    $priorities = [
                                        'ROUTINE' => '<span class="badge bg-secondary">Routine</span>',
                                        'URGENT' => '<span class="badge bg-warning">Urgent</span>',
                                        'STAT' => '<span class="badge bg-danger">STAT</span>',
                                        'EMERGENCY' => '<span class="badge bg-danger">Urgence</span>'
                                    ];
                                    echo $priorities[$request['priority'] ?? 'ROUTINE'] ?? '<span class="badge bg-secondary">Routine</span>';
                                    ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless table-sm">
                            <tr>
                                <td class="text-muted" style="width: 40%;">Date de prélèvement:</td>
                                <td><?= isset($request['collection_date']) ? date('d/m/Y à H:i', strtotime($request['collection_date'])) : '<em class="text-muted">Non définie</em>' ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Date souhaitée:</td>
                                <td><?= isset($request['expected_date']) ? date('d/m/Y', strtotime($request['expected_date'])) : '<em class="text-muted">Non définie</em>' ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Coût total:</td>
                                <td><strong><?= number_format($request['total_cost'] ?? 0, 0, ',', ' ') ?> FCFA</strong></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Analyses demandées -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Analyses Demandées</h6>
            </div>
            <div class="card-body">
                <?php 
                $selectedTests = json_decode($request['tests'] ?? '[]', true);
                $testCategories = [
                    'Hématologie' => ['CBC' => 'Numération Formule Sanguine (NFS)', 'ESR' => 'Vitesse de Sédimentation (VS)', 'COAGULATION' => 'Bilan de Coagulation'],
                    'Biochimie' => ['GLUCOSE' => 'Glycémie', 'LIPID_PROFILE' => 'Bilan Lipidique', 'LIVER_FUNCTION' => 'Bilan Hépatique', 'KIDNEY_FUNCTION' => 'Bilan Rénal'],
                    'Microbiologie' => ['CULTURE' => 'Culture et Antibiogramme', 'GRAM_STAIN' => 'Coloration de Gram', 'AFB' => 'Recherche de BAAR'],
                    'Sérologie' => ['HIV' => 'Test VIH', 'HEPATITIS' => 'Sérologie Hépatite B/C', 'SYPHILIS' => 'Test Syphilis (VDRL/TPHA)']
                ];
                ?>
                
                <div class="row">
                    <?php foreach ($testCategories as $category => $tests): ?>
                        <?php 
                        $categoryTests = array_intersect_key($tests, array_flip($selectedTests));
                        if (!empty($categoryTests)): 
                        ?>
                        <div class="col-md-6 mb-3">
                            <h6 class="text-primary"><?= $category ?></h6>
                            <ul class="list-unstyled">
                                <?php foreach ($categoryTests as $code => $name): ?>
                                <li class="mb-1">
                                    <i class="fas fa-check text-success me-2"></i>
                                    <?= htmlspecialchars($name) ?>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                
                <?php if (empty($selectedTests)): ?>
                <p class="text-muted text-center">Aucune analyse sélectionnée</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Indication clinique -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Indication Clinique</h6>
            </div>
            <div class="card-body">
                <p><?= nl2br(htmlspecialchars($request['clinical_indication'] ?? 'Aucune indication fournie')) ?></p>
                
                <?php if (!empty($request['special_instructions'])): ?>
                <hr>
                <h6 class="text-muted">Instructions Spéciales</h6>
                <p><?= nl2br(htmlspecialchars($request['special_instructions'])) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Résultats -->
        <?php if ($currentStatus === 'COMPLETED' && !empty($request['results'])): ?>
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="card-title mb-0">Résultats d'Analyse</h6>
                <div>
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="printResults()">
                        <i class="fas fa-print me-1"></i>Imprimer
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-success" onclick="sendToPatient()">
                        <i class="fas fa-envelope me-1"></i>Envoyer
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="bg-light p-3 rounded">
                    <?= nl2br(htmlspecialchars($request['results'])) ?>
                </div>
                
                <?php if (!empty($request['validated_by']) || !empty($request['validated_date'])): ?>
                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <small class="text-muted">Validé par:</small><br>
                        <strong><?= htmlspecialchars($request['validated_by'] ?? 'N/A') ?></strong>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Date de validation:</small><br>
                        <strong><?= isset($request['validated_date']) ? date('d/m/Y à H:i', strtotime($request['validated_date'])) : 'N/A' ?></strong>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php elseif ($currentStatus !== 'COMPLETED'): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Résultats d'Analyse</h6>
            </div>
            <div class="card-body text-center">
                <i class="fas fa-hourglass-half fa-3x text-muted mb-3"></i>
                <p class="text-muted">Les résultats ne sont pas encore disponibles</p>
                <small class="text-muted">Statut actuel: <?= $statusLabels[$currentStatus] ?? $currentStatus ?></small>
            </div>
        </div>
        <?php endif; ?>

        <!-- Notes internes -->
        <?php if (!empty($request['internal_notes'])): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Notes Internes</h6>
            </div>
            <div class="card-body">
                <p><?= nl2br(htmlspecialchars($request['internal_notes'])) ?></p>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <div class="col-md-4">
        <!-- Informations patient -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Informations Patient</h6>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar-circle me-3">
                        <?php if (!empty($request['patient_photo'])): ?>
                            <img src="<?= $request['patient_photo'] ?>" alt="Photo" class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover;">
                        <?php else: ?>
                            <i class="fas fa-user fa-lg"></i>
                        <?php endif; ?>
                    </div>
                    <div>
                        <strong><?= htmlspecialchars($request['patient_name'] ?? '') ?></strong><br>
                        <small class="text-muted">ID: <?= htmlspecialchars($request['patient_id'] ?? '') ?></small>
                    </div>
                </div>
                
                <div class="row text-center mb-3">
                    <div class="col-4">
                        <small class="text-muted">Âge</small><br>
                        <strong><?= $request['patient_age'] ?? 'N/A' ?></strong>
                    </div>
                    <div class="col-4">
                        <small class="text-muted">Sexe</small><br>
                        <strong><?= $request['patient_gender'] ?? 'N/A' ?></strong>
                    </div>
                    <div class="col-4">
                        <small class="text-muted">Groupe</small><br>
                        <strong><?= $request['patient_blood_group'] ?? 'N/A' ?></strong>
                    </div>
                </div>
                
                <a href="/patients/view/<?= $request['patient_id'] ?? '' ?>" class="btn btn-outline-primary w-100">
                    <i class="fas fa-user me-2"></i>
                    Voir le Dossier Complet
                </a>
            </div>
        </div>

        <!-- Historique -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Historique de la Demande</h6>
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
                    
                    <?php if (in_array($currentStatus, ['IN_PROGRESS', 'COMPLETED'])): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-warning"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Analyse démarrée</h6>
                            <small class="text-muted"><?= isset($request['analysis_started_at']) ? date('d/m/Y H:i', strtotime($request['analysis_started_at'])) : 'Date non disponible' ?></small>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($currentStatus === 'COMPLETED'): ?>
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

        <!-- Actions -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-outline-primary" onclick="printRequest()">
                        <i class="fas fa-print me-2"></i>
                        Imprimer la Demande
                    </button>
                    
                    <?php if ($currentStatus === 'COMPLETED'): ?>
                    <button type="button" class="btn btn-outline-success" onclick="printResults()">
                        <i class="fas fa-file-medical me-2"></i>
                        Imprimer les Résultats
                    </button>
                    <button type="button" class="btn btn-outline-info" onclick="sendToPatient()">
                        <i class="fas fa-envelope me-2"></i>
                        Envoyer au Patient
                    </button>
                    <?php endif; ?>
                    
                    <?php if (in_array($currentStatus, ['REQUESTED', 'COLLECTED', 'IN_PROGRESS'])): ?>
                    <a href="/lims/edit/<?= $request['id'] ?? '' ?>" class="btn btn-outline-warning">
                        <i class="fas fa-edit me-2"></i>
                        Modifier la Demande
                    </a>
                    <?php endif; ?>
                    
                    <button type="button" class="btn btn-outline-secondary" onclick="duplicateRequest()">
                        <i class="fas fa-copy me-2"></i>
                        Dupliquer la Demande
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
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

function duplicateRequest() {
    if (confirm('Créer une nouvelle demande basée sur celle-ci ?')) {
        window.location.href = `/lims/create?duplicate=${<?= $request['id'] ?? '' ?>}`;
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
    width: 50px;
    height: 50px;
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

