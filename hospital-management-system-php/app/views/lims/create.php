<?php
$title = 'Nouvelle Demande - LIMS';
$pageTitle = 'Nouvelle Demande - LIMS';
$currentModule = 'lims';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Nouvelle Demande d'Analyse</h4>
                <small class="text-muted">Créer une demande d'analyse de laboratoire pour un patient</small>
            </div>
            <div>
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
                <form id="limsRequestForm" method="POST" action="/lims/store">
                    <div class="row">
                        <!-- Sélection du patient -->
                        <div class="col-md-6 mb-3">
                            <label for="patient_id" class="form-label">Patient <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="patient_search" 
                                       placeholder="Rechercher un patient..." autocomplete="off">
                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#patientSearchModal">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                            <input type="hidden" id="patient_id" name="patient_id" required>
                            <div id="patient_info" class="mt-2" style="display: none;">
                                <div class="alert alert-info">
                                    <strong id="selected_patient_name"></strong><br>
                                    <small>ID: <span id="selected_patient_id"></span></small>
                                </div>
                            </div>
                        </div>

                        <!-- Médecin prescripteur -->
                        <div class="col-md-6 mb-3">
                            <label for="requesting_doctor" class="form-label">Médecin Prescripteur <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="requesting_doctor" name="requesting_doctor" 
                                   placeholder="Nom du médecin prescripteur" required>
                        </div>

                        <!-- Type d'échantillon -->
                        <div class="col-md-6 mb-3">
                            <label for="sample_type" class="form-label">Type d'Échantillon <span class="text-danger">*</span></label>
                            <select class="form-select" id="sample_type" name="sample_type" required>
                                <option value="">Sélectionner...</option>
                                <option value="BLOOD">Sang</option>
                                <option value="URINE">Urine</option>
                                <option value="STOOL">Selles</option>
                                <option value="SPUTUM">Expectoration</option>
                                <option value="CSF">Liquide céphalo-rachidien</option>
                                <option value="TISSUE">Tissu</option>
                                <option value="SWAB">Écouvillon</option>
                                <option value="OTHER">Autre</option>
                            </select>
                        </div>

                        <!-- Priorité -->
                        <div class="col-md-6 mb-3">
                            <label for="priority" class="form-label">Priorité</label>
                            <select class="form-select" id="priority" name="priority">
                                <option value="ROUTINE" selected>Routine</option>
                                <option value="URGENT">Urgent</option>
                                <option value="STAT">STAT</option>
                                <option value="EMERGENCY">Urgence</option>
                            </select>
                        </div>

                        <!-- Date de prélèvement -->
                        <div class="col-md-6 mb-3">
                            <label for="collection_date" class="form-label">Date de Prélèvement</label>
                            <input type="datetime-local" class="form-control" id="collection_date" name="collection_date" 
                                   value="<?= date('Y-m-d\TH:i') ?>">
                        </div>

                        <!-- Date souhaitée pour les résultats -->
                        <div class="col-md-6 mb-3">
                            <label for="expected_date" class="form-label">Date Souhaitée pour les Résultats</label>
                            <input type="date" class="form-control" id="expected_date" name="expected_date" 
                                   min="<?= date('Y-m-d') ?>">
                        </div>

                        <!-- Analyses demandées -->
                        <div class="col-12 mb-3">
                            <label class="form-label">Analyses Demandées <span class="text-danger">*</span></label>
                            <div class="row" id="test_categories">
                                <!-- Hématologie -->
                                <div class="col-md-6 mb-3">
                                    <h6 class="text-primary">Hématologie</h6>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tests[]" value="CBC" id="test_cbc">
                                        <label class="form-check-label" for="test_cbc">
                                            Numération Formule Sanguine (NFS)
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tests[]" value="ESR" id="test_esr">
                                        <label class="form-check-label" for="test_esr">
                                            Vitesse de Sédimentation (VS)
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tests[]" value="COAGULATION" id="test_coag">
                                        <label class="form-check-label" for="test_coag">
                                            Bilan de Coagulation
                                        </label>
                                    </div>
                                </div>

                                <!-- Biochimie -->
                                <div class="col-md-6 mb-3">
                                    <h6 class="text-success">Biochimie</h6>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tests[]" value="GLUCOSE" id="test_glucose">
                                        <label class="form-check-label" for="test_glucose">
                                            Glycémie
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tests[]" value="LIPID_PROFILE" id="test_lipid">
                                        <label class="form-check-label" for="test_lipid">
                                            Bilan Lipidique
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tests[]" value="LIVER_FUNCTION" id="test_liver">
                                        <label class="form-check-label" for="test_liver">
                                            Bilan Hépatique
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tests[]" value="KIDNEY_FUNCTION" id="test_kidney">
                                        <label class="form-check-label" for="test_kidney">
                                            Bilan Rénal
                                        </label>
                                    </div>
                                </div>

                                <!-- Microbiologie -->
                                <div class="col-md-6 mb-3">
                                    <h6 class="text-warning">Microbiologie</h6>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tests[]" value="CULTURE" id="test_culture">
                                        <label class="form-check-label" for="test_culture">
                                            Culture et Antibiogramme
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tests[]" value="GRAM_STAIN" id="test_gram">
                                        <label class="form-check-label" for="test_gram">
                                            Coloration de Gram
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tests[]" value="AFB" id="test_afb">
                                        <label class="form-check-label" for="test_afb">
                                            Recherche de BAAR
                                        </label>
                                    </div>
                                </div>

                                <!-- Sérologie -->
                                <div class="col-md-6 mb-3">
                                    <h6 class="text-info">Sérologie</h6>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tests[]" value="HIV" id="test_hiv">
                                        <label class="form-check-label" for="test_hiv">
                                            Test VIH
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tests[]" value="HEPATITIS" id="test_hepatitis">
                                        <label class="form-check-label" for="test_hepatitis">
                                            Sérologie Hépatite B/C
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tests[]" value="SYPHILIS" id="test_syphilis">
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
                            <textarea class="form-control" id="clinical_indication" name="clinical_indication" rows="3" 
                                      placeholder="Motif de la demande, symptômes, diagnostic suspecté..." required></textarea>
                        </div>

                        <!-- Instructions spéciales -->
                        <div class="col-12 mb-3">
                            <label for="special_instructions" class="form-label">Instructions Spéciales</label>
                            <textarea class="form-control" id="special_instructions" name="special_instructions" rows="2" 
                                      placeholder="Instructions particulières pour le prélèvement ou l'analyse..."></textarea>
                        </div>

                        <!-- Statut -->
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Statut</label>
                            <select class="form-select" id="status" name="status">
                                <option value="REQUESTED" selected>Demandé</option>
                                <option value="COLLECTED">Prélevé</option>
                                <option value="IN_PROGRESS">En cours d'analyse</option>
                                <option value="COMPLETED">Terminé</option>
                                <option value="CANCELLED">Annulé</option>
                            </select>
                        </div>

                        <!-- Coût estimé -->
                        <div class="col-md-6 mb-3">
                            <label for="estimated_cost" class="form-label">Coût Estimé (FCFA)</label>
                            <input type="number" class="form-control" id="estimated_cost" name="estimated_cost" 
                                   min="0" step="100" placeholder="0" readonly>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="/lims" class="btn btn-secondary">Annuler</a>
                        <button type="submit" name="action" value="save_draft" class="btn btn-outline-primary">
                            <i class="fas fa-save me-2"></i>
                            Sauvegarder Brouillon
                        </button>
                        <button type="submit" name="action" value="submit" class="btn btn-primary">
                            <i class="fas fa-flask me-2"></i>
                            Soumettre la Demande
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Protocoles standards -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Protocoles Standards</h6>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <button type="button" class="list-group-item list-group-item-action" 
                            onclick="loadProtocol('checkup')">
                        <i class="fas fa-heartbeat me-2"></i>
                        Bilan de Santé Complet
                    </button>
                    <button type="button" class="list-group-item list-group-item-action" 
                            onclick="loadProtocol('diabetes')">
                        <i class="fas fa-tint me-2"></i>
                        Suivi Diabète
                    </button>
                    <button type="button" class="list-group-item list-group-item-action" 
                            onclick="loadProtocol('infection')">
                        <i class="fas fa-virus me-2"></i>
                        Bilan Infectieux
                    </button>
                    <button type="button" class="list-group-item list-group-item-action" 
                            onclick="loadProtocol('pregnancy')">
                        <i class="fas fa-baby me-2"></i>
                        Suivi Grossesse
                    </button>
                </div>
            </div>
        </div>

        <!-- Tarifs -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">Tarifs des Analyses</h6>
            </div>
            <div class="card-body">
                <div id="test_prices">
                    <div class="d-flex justify-content-between mb-2">
                        <span>NFS</span>
                        <strong>5,000 FCFA</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Glycémie</span>
                        <strong>2,500 FCFA</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Bilan Hépatique</span>
                        <strong>8,000 FCFA</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Culture</span>
                        <strong>12,000 FCFA</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Total Estimé:</strong>
                        <strong id="total_cost">0 FCFA</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Demandes récentes -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">Demandes Récentes</h6>
            </div>
            <div class="card-body">
                <div id="recent_requests">
                    <p class="text-muted">Chargement...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de recherche de patient -->
<div class="modal fade" id="patientSearchModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Rechercher un Patient</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <input type="text" class="form-control" id="modal_patient_search" 
                           placeholder="Nom, prénom, ID patient...">
                </div>
                <div id="patient_search_results">
                    <!-- Résultats de recherche -->
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tarifs des analyses
    const testPrices = {
        'CBC': 5000,
        'ESR': 3000,
        'COAGULATION': 8000,
        'GLUCOSE': 2500,
        'LIPID_PROFILE': 6000,
        'LIVER_FUNCTION': 8000,
        'KIDNEY_FUNCTION': 7000,
        'CULTURE': 12000,
        'GRAM_STAIN': 3000,
        'AFB': 4000,
        'HIV': 5000,
        'HEPATITIS': 8000,
        'SYPHILIS': 4000
    };

    // Auto-complétion pour la recherche de patient
    const patientSearch = document.getElementById('patient_search');
    patientSearch.addEventListener('input', function() {
        const query = this.value;
        if (query.length >= 2) {
            searchPatients(query);
        }
    });

    // Calcul automatique du coût
    const testCheckboxes = document.querySelectorAll('input[name="tests[]"]');
    testCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', calculateTotalCost);
    });

    // Charger les demandes récentes
    loadRecentRequests();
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

    document.getElementById('estimated_cost').value = total;
    document.getElementById('total_cost').textContent = total.toLocaleString() + ' FCFA';
}

function loadProtocol(protocolType) {
    const protocols = {
        checkup: {
            tests: ['CBC', 'ESR', 'GLUCOSE', 'LIPID_PROFILE', 'LIVER_FUNCTION', 'KIDNEY_FUNCTION'],
            indication: 'Bilan de santé général - contrôle annuel'
        },
        diabetes: {
            tests: ['GLUCOSE', 'KIDNEY_FUNCTION'],
            indication: 'Suivi diabétique - contrôle glycémique et fonction rénale'
        },
        infection: {
            tests: ['CBC', 'ESR', 'CULTURE', 'GRAM_STAIN'],
            indication: 'Suspicion d\'infection - bilan infectieux'
        },
        pregnancy: {
            tests: ['CBC', 'GLUCOSE', 'HIV', 'HEPATITIS', 'SYPHILIS'],
            indication: 'Suivi de grossesse - bilan prénatal'
        }
    };

    const protocol = protocols[protocolType];
    if (protocol) {
        // Décocher toutes les cases
        document.querySelectorAll('input[name="tests[]"]').forEach(cb => cb.checked = false);
        
        // Cocher les tests du protocole
        protocol.tests.forEach(test => {
            const checkbox = document.getElementById('test_' + test.toLowerCase());
            if (checkbox) {
                checkbox.checked = true;
            }
        });

        // Remplir l'indication
        document.getElementById('clinical_indication').value = protocol.indication;
        
        // Recalculer le coût
        calculateTotalCost();
    }
}

function searchPatients(query) {
    fetch(`/api/patients/search?q=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(data => {
            displayPatientResults(data);
        })
        .catch(error => {
            console.error('Erreur lors de la recherche:', error);
        });
}

function displayPatientResults(patients) {
    // Logique d'affichage des résultats
}

function selectPatient(patient) {
    document.getElementById('patient_id').value = patient.id;
    document.getElementById('patient_search').value = `${patient.firstName} ${patient.lastName}`;
    document.getElementById('selected_patient_name').textContent = `${patient.firstName} ${patient.lastName}`;
    document.getElementById('selected_patient_id').textContent = patient.uniqueId;
    document.getElementById('patient_info').style.display = 'block';
    
    // Fermer le modal si ouvert
    const modal = bootstrap.Modal.getInstance(document.getElementById('patientSearchModal'));
    if (modal) {
        modal.hide();
    }
}

function loadRecentRequests() {
    fetch('/api/lims/recent-requests?limit=5')
        .then(response => response.json())
        .then(data => {
            displayRecentRequests(data);
        })
        .catch(error => {
            console.error('Erreur lors du chargement des demandes récentes:', error);
            document.getElementById('recent_requests').innerHTML = '<p class="text-muted">Erreur de chargement</p>';
        });
}

function displayRecentRequests(requests) {
    const container = document.getElementById('recent_requests');
    if (requests.length === 0) {
        container.innerHTML = '<p class="text-muted">Aucune demande récente</p>';
        return;
    }

    let html = '';
    requests.forEach(request => {
        html += `
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <small><strong>${request.patient_name}</strong></small><br>
                    <small class="text-muted">${request.tests_count} analyses</small>
                </div>
                <span class="badge bg-${request.status === 'COMPLETED' ? 'success' : 'warning'}">${request.status}</span>
            </div>
        `;
    });
    
    container.innerHTML = html;
}
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>

