<?php
$title = 'Nouvel Examen - RIS';
$pageTitle = 'Nouvel Examen - RIS';
$currentModule = 'ris';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Nouvel Examen Radiologique</h4>
                <small class="text-muted">Programmer un examen d'imagerie médicale</small>
            </div>
            <div>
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
                <form id="radiologyExamForm" method="POST" action="/ris/store">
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

                        <!-- Type d'examen -->
                        <div class="col-md-6 mb-3">
                            <label for="exam_type" class="form-label">Type d'Examen <span class="text-danger">*</span></label>
                            <select class="form-select" id="exam_type" name="exam_type" required>
                                <option value="">Sélectionner...</option>
                                <option value="RADIOGRAPHY">Radiographie</option>
                                <option value="CT_SCAN">Scanner (CT)</option>
                                <option value="MRI">IRM</option>
                                <option value="ULTRASOUND">Échographie</option>
                                <option value="MAMMOGRAPHY">Mammographie</option>
                                <option value="FLUOROSCOPY">Fluoroscopie</option>
                                <option value="ANGIOGRAPHY">Angiographie</option>
                                <option value="NUCLEAR_MEDICINE">Médecine nucléaire</option>
                            </select>
                        </div>

                        <!-- Région anatomique -->
                        <div class="col-md-6 mb-3">
                            <label for="body_part" class="form-label">Région Anatomique <span class="text-danger">*</span></label>
                            <select class="form-select" id="body_part" name="body_part" required>
                                <option value="">Sélectionner...</option>
                                <option value="HEAD">Tête</option>
                                <option value="NECK">Cou</option>
                                <option value="CHEST">Thorax</option>
                                <option value="ABDOMEN">Abdomen</option>
                                <option value="PELVIS">Bassin</option>
                                <option value="SPINE">Colonne vertébrale</option>
                                <option value="UPPER_LIMB">Membre supérieur</option>
                                <option value="LOWER_LIMB">Membre inférieur</option>
                                <option value="WHOLE_BODY">Corps entier</option>
                            </select>
                        </div>

                        <!-- Médecin prescripteur -->
                        <div class="col-md-6 mb-3">
                            <label for="referring_doctor" class="form-label">Médecin Prescripteur <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="referring_doctor" name="referring_doctor" 
                                   placeholder="Nom du médecin prescripteur" required>
                        </div>

                        <!-- Date et heure prévues -->
                        <div class="col-md-6 mb-3">
                            <label for="scheduled_date" class="form-label">Date Prévue <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="scheduled_date" name="scheduled_date" 
                                   min="<?= date('Y-m-d') ?>" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="scheduled_time" class="form-label">Heure Prévue <span class="text-danger">*</span></label>
                            <input type="time" class="form-control" id="scheduled_time" name="scheduled_time" required>
                        </div>

                        <!-- Priorité -->
                        <div class="col-md-6 mb-3">
                            <label for="priority" class="form-label">Priorité</label>
                            <select class="form-select" id="priority" name="priority">
                                <option value="ROUTINE" selected>Routine</option>
                                <option value="URGENT">Urgent</option>
                                <option value="EMERGENCY">Urgence</option>
                                <option value="STAT">STAT</option>
                            </select>
                        </div>

                        <!-- Salle d'examen -->
                        <div class="col-md-6 mb-3">
                            <label for="exam_room" class="form-label">Salle d'Examen</label>
                            <select class="form-select" id="exam_room" name="exam_room">
                                <option value="">Sélectionner...</option>
                                <option value="RADIO_1">Radiologie 1</option>
                                <option value="RADIO_2">Radiologie 2</option>
                                <option value="CT_1">Scanner 1</option>
                                <option value="CT_2">Scanner 2</option>
                                <option value="MRI_1">IRM 1</option>
                                <option value="ECHO_1">Échographie 1</option>
                                <option value="ECHO_2">Échographie 2</option>
                                <option value="MAMMO_1">Mammographie 1</option>
                            </select>
                        </div>

                        <!-- Indication clinique -->
                        <div class="col-12 mb-3">
                            <label for="clinical_indication" class="form-label">Indication Clinique <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="clinical_indication" name="clinical_indication" rows="3" 
                                      placeholder="Motif de l'examen, symptômes, diagnostic suspecté..." required></textarea>
                        </div>

                        <!-- Instructions spéciales -->
                        <div class="col-12 mb-3">
                            <label for="special_instructions" class="form-label">Instructions Spéciales</label>
                            <textarea class="form-control" id="special_instructions" name="special_instructions" rows="2" 
                                      placeholder="Préparation particulière, contre-indications, allergies..."></textarea>
                        </div>

                        <!-- Produit de contraste -->
                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="contrast_required" name="contrast_required" value="1">
                                <label class="form-check-label" for="contrast_required">
                                    Produit de contraste requis
                                </label>
                            </div>
                        </div>

                        <!-- Préparation requise -->
                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="preparation_required" name="preparation_required" value="1">
                                <label class="form-check-label" for="preparation_required">
                                    Préparation spéciale requise
                                </label>
                            </div>
                        </div>

                        <!-- Statut -->
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Statut</label>
                            <select class="form-select" id="status" name="status">
                                <option value="SCHEDULED" selected>Programmé</option>
                                <option value="CONFIRMED">Confirmé</option>
                                <option value="IN_PROGRESS">En cours</option>
                                <option value="COMPLETED">Terminé</option>
                                <option value="CANCELLED">Annulé</option>
                            </select>
                        </div>

                        <!-- Coût estimé -->
                        <div class="col-md-6 mb-3">
                            <label for="estimated_cost" class="form-label">Coût Estimé (FCFA)</label>
                            <input type="number" class="form-control" id="estimated_cost" name="estimated_cost" 
                                   min="0" step="100" placeholder="0">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="/ris" class="btn btn-secondary">Annuler</a>
                        <button type="submit" name="action" value="save_draft" class="btn btn-outline-primary">
                            <i class="fas fa-save me-2"></i>
                            Sauvegarder Brouillon
                        </button>
                        <button type="submit" name="action" value="schedule" class="btn btn-primary">
                            <i class="fas fa-calendar-plus me-2"></i>
                            Programmer l'Examen
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Protocoles d'examen -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Protocoles Standards</h6>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <button type="button" class="list-group-item list-group-item-action" 
                            onclick="loadProtocol('chest_xray')">
                        <i class="fas fa-lungs me-2"></i>
                        Radiographie thoracique
                    </button>
                    <button type="button" class="list-group-item list-group-item-action" 
                            onclick="loadProtocol('abdominal_ct')">
                        <i class="fas fa-procedures me-2"></i>
                        Scanner abdominal
                    </button>
                    <button type="button" class="list-group-item list-group-item-action" 
                            onclick="loadProtocol('brain_mri')">
                        <i class="fas fa-brain me-2"></i>
                        IRM cérébrale
                    </button>
                    <button type="button" class="list-group-item list-group-item-action" 
                            onclick="loadProtocol('pelvic_ultrasound')">
                        <i class="fas fa-baby me-2"></i>
                        Échographie pelvienne
                    </button>
                </div>
            </div>
        </div>

        <!-- Planning du jour -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">Planning du Jour</h6>
            </div>
            <div class="card-body">
                <div id="daily_schedule">
                    <p class="text-muted">Chargement du planning...</p>
                </div>
            </div>
        </div>

        <!-- Disponibilité des salles -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">Disponibilité des Salles</h6>
            </div>
            <div class="card-body">
                <div id="room_availability">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Radiologie 1</span>
                        <span class="badge bg-success">Libre</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Scanner 1</span>
                        <span class="badge bg-warning">Occupé</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>IRM 1</span>
                        <span class="badge bg-danger">Maintenance</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Échographie 1</span>
                        <span class="badge bg-success">Libre</span>
                    </div>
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
    // Auto-complétion pour la recherche de patient
    const patientSearch = document.getElementById('patient_search');
    patientSearch.addEventListener('input', function() {
        const query = this.value;
        if (query.length >= 2) {
            searchPatients(query);
        }
    });

    // Mise à jour du coût selon le type d'examen
    const examType = document.getElementById('exam_type');
    const estimatedCost = document.getElementById('estimated_cost');
    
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
        
        if (costs[this.value]) {
            estimatedCost.value = costs[this.value];
        }
    });

    // Charger le planning du jour
    loadDailySchedule();
});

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

function loadProtocol(protocolType) {
    const protocols = {
        chest_xray: {
            exam_type: 'RADIOGRAPHY',
            body_part: 'CHEST',
            clinical_indication: 'Radiographie thoracique de face et de profil',
            special_instructions: 'Patient debout, inspiration profonde',
            contrast_required: false,
            preparation_required: false
        },
        abdominal_ct: {
            exam_type: 'CT_SCAN',
            body_part: 'ABDOMEN',
            clinical_indication: 'Scanner abdomino-pelvien avec injection',
            special_instructions: 'Jeûne de 6 heures, vérifier fonction rénale',
            contrast_required: true,
            preparation_required: true
        },
        brain_mri: {
            exam_type: 'MRI',
            body_part: 'HEAD',
            clinical_indication: 'IRM cérébrale avec gadolinium',
            special_instructions: 'Vérifier absence de matériel ferromagnétique',
            contrast_required: true,
            preparation_required: false
        },
        pelvic_ultrasound: {
            exam_type: 'ULTRASOUND',
            body_part: 'PELVIS',
            clinical_indication: 'Échographie pelvienne',
            special_instructions: 'Vessie pleine (boire 1L d\'eau 1h avant)',
            contrast_required: false,
            preparation_required: true
        }
    };

    const protocol = protocols[protocolType];
    if (protocol) {
        document.getElementById('exam_type').value = protocol.exam_type;
        document.getElementById('body_part').value = protocol.body_part;
        document.getElementById('clinical_indication').value = protocol.clinical_indication;
        document.getElementById('special_instructions').value = protocol.special_instructions;
        document.getElementById('contrast_required').checked = protocol.contrast_required;
        document.getElementById('preparation_required').checked = protocol.preparation_required;
        
        // Déclencher l'événement change pour mettre à jour le coût
        document.getElementById('exam_type').dispatchEvent(new Event('change'));
    }
}

function loadDailySchedule() {
    const today = new Date().toISOString().split('T')[0];
    fetch(`/api/ris/schedule?date=${today}`)
        .then(response => response.json())
        .then(data => {
            displayDailySchedule(data);
        })
        .catch(error => {
            console.error('Erreur lors du chargement du planning:', error);
            document.getElementById('daily_schedule').innerHTML = '<p class="text-muted">Erreur de chargement</p>';
        });
}

function displayDailySchedule(schedule) {
    const container = document.getElementById('daily_schedule');
    if (schedule.length === 0) {
        container.innerHTML = '<p class="text-muted">Aucun examen programmé</p>';
        return;
    }

    let html = '';
    schedule.forEach(exam => {
        html += `
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <small><strong>${exam.time}</strong></small><br>
                    <small>${exam.patient_name}</small>
                </div>
                <span class="badge bg-info">${exam.exam_type}</span>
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

