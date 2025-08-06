<?php
$title = 'Nouveau Ticket - File d\'Attente';
$pageTitle = 'Nouveau Ticket - File d\'Attente';
$currentModule = 'queue';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Nouveau Ticket de File d'Attente</h4>
                <small class="text-muted">Créer un nouveau ticket pour un patient</small>
            </div>
            <div>
                <a href="/queue" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>
                    Retour à la File d'Attente
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Informations du Ticket</h6>
            </div>
            <div class="card-body">
                <form id="queueCreateForm" method="POST" action="/queue/store">
                    <div class="row">
                        <!-- Sélection du patient -->
                        <div class="col-md-6 mb-3">
                            <label for="patient_id" class="form-label">Patient <span class="text-danger">*</span></label>
                            <select class="form-select" id="patient_id" name="patient_id" required>
                                <option value="">Rechercher un patient...</option>
                            </select>
                            <small class="text-muted">Tapez pour rechercher un patient existant</small>
                        </div>

                        <!-- Service/Département -->
                        <div class="col-md-6 mb-3">
                            <label for="department" class="form-label">Service <span class="text-danger">*</span></label>
                            <select class="form-select" id="department" name="department" required>
                                <option value="">Sélectionner...</option>
                                <option value="CONSULTATION">Consultation Générale</option>
                                <option value="EMERGENCY">Urgences</option>
                                <option value="CARDIOLOGY">Cardiologie</option>
                                <option value="PEDIATRICS">Pédiatrie</option>
                                <option value="GYNECOLOGY">Gynécologie</option>
                                <option value="ORTHOPEDICS">Orthopédie</option>
                                <option value="NEUROLOGY">Neurologie</option>
                                <option value="DERMATOLOGY">Dermatologie</option>
                                <option value="OPHTHALMOLOGY">Ophtalmologie</option>
                                <option value="ENT">ORL</option>
                                <option value="LABORATORY">Laboratoire</option>
                                <option value="RADIOLOGY">Radiologie</option>
                                <option value="PHARMACY">Pharmacie</option>
                                <option value="CASHIER">Caisse</option>
                            </select>
                        </div>

                        <!-- Type de service -->
                        <div class="col-md-6 mb-3">
                            <label for="service_type" class="form-label">Type de Service <span class="text-danger">*</span></label>
                            <select class="form-select" id="service_type" name="service_type" required>
                                <option value="">Sélectionner...</option>
                                <option value="CONSULTATION">Consultation</option>
                                <option value="FOLLOW_UP">Suivi</option>
                                <option value="EMERGENCY">Urgence</option>
                                <option value="PROCEDURE">Procédure</option>
                                <option value="LAB_TEST">Analyse de Laboratoire</option>
                                <option value="IMAGING">Imagerie Médicale</option>
                                <option value="VACCINATION">Vaccination</option>
                                <option value="PRESCRIPTION">Prescription</option>
                                <option value="PAYMENT">Paiement</option>
                                <option value="ADMINISTRATIVE">Administratif</option>
                            </select>
                        </div>

                        <!-- Priorité -->
                        <div class="col-md-6 mb-3">
                            <label for="priority" class="form-label">Priorité</label>
                            <select class="form-select" id="priority" name="priority">
                                <option value="NORMAL">Normale</option>
                                <option value="HIGH">Élevée</option>
                                <option value="URGENT">Urgente</option>
                                <option value="EMERGENCY">Urgence Vitale</option>
                            </select>
                        </div>

                        <!-- Médecin demandé -->
                        <div class="col-md-6 mb-3">
                            <label for="requested_doctor" class="form-label">Médecin Demandé</label>
                            <input type="text" class="form-control" id="requested_doctor" name="requested_doctor" 
                                   placeholder="Nom du médecin (optionnel)">
                        </div>

                        <!-- Rendez-vous programmé -->
                        <div class="col-md-6 mb-3">
                            <label for="appointment_time" class="form-label">Heure de Rendez-vous</label>
                            <input type="datetime-local" class="form-control" id="appointment_time" name="appointment_time">
                            <small class="text-muted">Laissez vide pour un ticket immédiat</small>
                        </div>

                        <!-- Motif de la visite -->
                        <div class="col-12 mb-3">
                            <label for="reason" class="form-label">Motif de la Visite <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="reason" name="reason" rows="3" required 
                                      placeholder="Décrivez brièvement le motif de la consultation..."></textarea>
                        </div>

                        <!-- Symptômes -->
                        <div class="col-12 mb-3">
                            <label for="symptoms" class="form-label">Symptômes</label>
                            <textarea class="form-control" id="symptoms" name="symptoms" rows="2" 
                                      placeholder="Symptômes rapportés par le patient..."></textarea>
                        </div>

                        <!-- Assurance -->
                        <div class="col-md-6 mb-3">
                            <label for="insurance_type" class="form-label">Type d'Assurance</label>
                            <select class="form-select" id="insurance_type" name="insurance_type">
                                <option value="">Aucune assurance</option>
                                <option value="CNSS">CNSS</option>
                                <option value="PRIVATE">Assurance Privée</option>
                                <option value="COMPANY">Assurance Entreprise</option>
                                <option value="INTERNATIONAL">Assurance Internationale</option>
                                <option value="GOVERNMENT">Assurance Gouvernementale</option>
                            </select>
                        </div>

                        <!-- Numéro d'assurance -->
                        <div class="col-md-6 mb-3">
                            <label for="insurance_number" class="form-label">Numéro d'Assurance</label>
                            <input type="text" class="form-control" id="insurance_number" name="insurance_number" 
                                   placeholder="Numéro de police d'assurance">
                        </div>

                        <!-- Contact d'urgence -->
                        <div class="col-md-6 mb-3">
                            <label for="emergency_contact" class="form-label">Contact d'Urgence</label>
                            <input type="text" class="form-control" id="emergency_contact" name="emergency_contact" 
                                   placeholder="Nom du contact d'urgence">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="emergency_phone" class="form-label">Téléphone d'Urgence</label>
                            <input type="tel" class="form-control" id="emergency_phone" name="emergency_phone" 
                                   placeholder="Numéro de téléphone d'urgence">
                        </div>

                        <!-- Instructions spéciales -->
                        <div class="col-12 mb-3">
                            <label for="special_instructions" class="form-label">Instructions Spéciales</label>
                            <textarea class="form-control" id="special_instructions" name="special_instructions" rows="2" 
                                      placeholder="Instructions particulières pour le personnel..."></textarea>
                        </div>

                        <!-- Options -->
                        <div class="col-12 mb-3">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_walk_in" name="is_walk_in" value="1">
                                        <label class="form-check-label" for="is_walk_in">
                                            Patient sans rendez-vous
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="requires_wheelchair" name="requires_wheelchair" value="1">
                                        <label class="form-check-label" for="requires_wheelchair">
                                            Fauteuil roulant requis
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_follow_up" name="is_follow_up" value="1">
                                        <label class="form-check-label" for="is_follow_up">
                                            Visite de suivi
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Notes internes -->
                        <div class="col-12 mb-3">
                            <label for="internal_notes" class="form-label">Notes Internes</label>
                            <textarea class="form-control" id="internal_notes" name="internal_notes" rows="2" 
                                      placeholder="Notes pour le personnel médical..."></textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="/queue" class="btn btn-secondary">Annuler</a>
                        <button type="submit" name="action" value="save_draft" class="btn btn-outline-primary">
                            <i class="fas fa-save me-2"></i>
                            Sauvegarder Brouillon
                        </button>
                        <button type="submit" name="action" value="create" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>
                            Créer le Ticket
                        </button>
                        <button type="submit" name="action" value="create_and_call" class="btn btn-success">
                            <i class="fas fa-bullhorn me-2"></i>
                            Créer et Appeler
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Informations de la file d'attente -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">État de la File d'Attente</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <h4 class="text-primary mb-0" id="total_waiting">-</h4>
                            <small class="text-muted">En attente</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <h4 class="text-success mb-0" id="avg_wait_time">-</h4>
                            <small class="text-muted">Temps moyen</small>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="d-grid">
                    <button type="button" class="btn btn-outline-info" onclick="refreshQueueStats()">
                        <i class="fas fa-sync me-2"></i>
                        Actualiser
                    </button>
                </div>
            </div>
        </div>

        <!-- Recherche rapide patient -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Recherche Rapide Patient</h6>
            </div>
            <div class="card-body">
                <div class="input-group mb-3">
                    <input type="text" class="form-control" id="quick_search" placeholder="Nom, ID ou téléphone">
                    <button class="btn btn-outline-primary" type="button" onclick="quickSearchPatient()">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                <div id="search_results"></div>
            </div>
        </div>

        <!-- Raccourcis -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Raccourcis</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-outline-primary" onclick="fillEmergency()">
                        <i class="fas fa-ambulance me-2"></i>
                        Urgence
                    </button>
                    <button type="button" class="btn btn-outline-info" onclick="fillConsultation()">
                        <i class="fas fa-stethoscope me-2"></i>
                        Consultation
                    </button>
                    <button type="button" class="btn btn-outline-warning" onclick="fillLab()">
                        <i class="fas fa-flask me-2"></i>
                        Laboratoire
                    </button>
                </div>
            </div>
        </div>

        <!-- Aide -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Aide</h6>
            </div>
            <div class="card-body">
                <small class="text-muted">
                    <strong>Conseils:</strong><br>
                    • Vérifiez l'identité du patient<br>
                    • Sélectionnez la bonne priorité<br>
                    • Remplissez le motif clairement<br>
                    • Vérifiez l'assurance si applicable
                </small>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialiser la recherche de patients
    initPatientSearch();
    
    // Charger les statistiques de la file d'attente
    refreshQueueStats();
    
    // Mise à jour automatique des coûts selon le service
    const departmentSelect = document.getElementById('department');
    departmentSelect.addEventListener('change', updateServiceOptions);
});

function initPatientSearch() {
    const patientSelect = document.getElementById('patient_id');
    
    // Simulation d'une recherche de patients (à remplacer par une vraie API)
    fetch('/api/patients/search')
        .then(response => response.json())
        .then(data => {
            patientSelect.innerHTML = '<option value="">Sélectionner un patient...</option>';
            data.forEach(patient => {
                const option = document.createElement('option');
                option.value = patient.id;
                option.textContent = `${patient.name} - ${patient.phone} (ID: ${patient.id})`;
                patientSelect.appendChild(option);
            });
        })
        .catch(error => {
            console.error('Erreur lors du chargement des patients:', error);
        });
}

function refreshQueueStats() {
    fetch('/api/queue/stats')
        .then(response => response.json())
        .then(data => {
            document.getElementById('total_waiting').textContent = data.total_waiting || 0;
            document.getElementById('avg_wait_time').textContent = data.avg_wait_time || '0 min';
        })
        .catch(error => {
            console.error('Erreur lors du chargement des statistiques:', error);
        });
}

function quickSearchPatient() {
    const searchTerm = document.getElementById('quick_search').value;
    if (searchTerm.length < 2) return;
    
    fetch(`/api/patients/search?q=${encodeURIComponent(searchTerm)}`)
        .then(response => response.json())
        .then(data => {
            const resultsDiv = document.getElementById('search_results');
            resultsDiv.innerHTML = '';
            
            if (data.length === 0) {
                resultsDiv.innerHTML = '<small class="text-muted">Aucun patient trouvé</small>';
                return;
            }
            
            data.slice(0, 3).forEach(patient => {
                const div = document.createElement('div');
                div.className = 'border rounded p-2 mb-2 cursor-pointer';
                div.innerHTML = `
                    <strong>${patient.name}</strong><br>
                    <small class="text-muted">ID: ${patient.id} • ${patient.phone}</small>
                `;
                div.onclick = () => selectPatient(patient);
                resultsDiv.appendChild(div);
            });
        })
        .catch(error => {
            console.error('Erreur lors de la recherche:', error);
        });
}

function selectPatient(patient) {
    document.getElementById('patient_id').value = patient.id;
    document.getElementById('search_results').innerHTML = '';
    document.getElementById('quick_search').value = '';
}

function updateServiceOptions() {
    const department = document.getElementById('department').value;
    const serviceType = document.getElementById('service_type');
    
    // Mettre à jour les options de type de service selon le département
    const serviceOptions = {
        'EMERGENCY': ['EMERGENCY', 'CONSULTATION'],
        'LABORATORY': ['LAB_TEST'],
        'RADIOLOGY': ['IMAGING'],
        'PHARMACY': ['PRESCRIPTION'],
        'CASHIER': ['PAYMENT']
    };
    
    if (serviceOptions[department]) {
        serviceType.value = serviceOptions[department][0];
    }
}

function fillEmergency() {
    document.getElementById('department').value = 'EMERGENCY';
    document.getElementById('service_type').value = 'EMERGENCY';
    document.getElementById('priority').value = 'EMERGENCY';
    document.getElementById('reason').value = 'Urgence médicale';
}

function fillConsultation() {
    document.getElementById('department').value = 'CONSULTATION';
    document.getElementById('service_type').value = 'CONSULTATION';
    document.getElementById('priority').value = 'NORMAL';
}

function fillLab() {
    document.getElementById('department').value = 'LABORATORY';
    document.getElementById('service_type').value = 'LAB_TEST';
    document.getElementById('priority').value = 'NORMAL';
    document.getElementById('reason').value = 'Analyses de laboratoire';
}
</script>

<style>
.cursor-pointer {
    cursor: pointer;
}

.cursor-pointer:hover {
    background-color: #f8f9fa;
}
</style>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>

