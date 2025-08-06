<?php
$title = 'Nouvelle Admission - Hospitalisation';
$pageTitle = 'Nouvelle Admission - Hospitalisation';
$currentModule = 'hospitalization';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Nouvelle Admission</h4>
                <small class="text-muted">Admettre un patient en hospitalisation</small>
            </div>
            <div>
                <a href="/hospitalization" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>
                    Retour à l'Hospitalisation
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
                <form id="hospitalizationForm" method="POST" action="/hospitalization/store">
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

                        <!-- Médecin responsable -->
                        <div class="col-md-6 mb-3">
                            <label for="attending_doctor" class="form-label">Médecin Responsable <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="attending_doctor" name="attending_doctor" 
                                   placeholder="Nom du médecin responsable" required>
                        </div>

                        <!-- Service -->
                        <div class="col-md-6 mb-3">
                            <label for="department" class="form-label">Service <span class="text-danger">*</span></label>
                            <select class="form-select" id="department" name="department" required>
                                <option value="">Sélectionner...</option>
                                <option value="MEDICINE">Médecine Interne</option>
                                <option value="SURGERY">Chirurgie</option>
                                <option value="PEDIATRICS">Pédiatrie</option>
                                <option value="GYNECOLOGY">Gynécologie</option>
                                <option value="CARDIOLOGY">Cardiologie</option>
                                <option value="NEUROLOGY">Neurologie</option>
                                <option value="ORTHOPEDICS">Orthopédie</option>
                                <option value="ICU">Soins Intensifs</option>
                                <option value="EMERGENCY">Urgences</option>
                            </select>
                        </div>

                        <!-- Lit -->
                        <div class="col-md-6 mb-3">
                            <label for="bed_id" class="form-label">Lit <span class="text-danger">*</span></label>
                            <select class="form-select" id="bed_id" name="bed_id" required>
                                <option value="">Sélectionner un lit...</option>
                                <!-- Les lits seront chargés dynamiquement selon le service -->
                            </select>
                        </div>

                        <!-- Date d'admission -->
                        <div class="col-md-6 mb-3">
                            <label for="admission_date" class="form-label">Date d'Admission <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control" id="admission_date" name="admission_date" 
                                   value="<?= date('Y-m-d\TH:i') ?>" required>
                        </div>

                        <!-- Type d'admission -->
                        <div class="col-md-6 mb-3">
                            <label for="admission_type" class="form-label">Type d'Admission</label>
                            <select class="form-select" id="admission_type" name="admission_type">
                                <option value="EMERGENCY">Urgence</option>
                                <option value="SCHEDULED" selected>Programmée</option>
                                <option value="TRANSFER">Transfert</option>
                                <option value="READMISSION">Réadmission</option>
                            </select>
                        </div>

                        <!-- Diagnostic d'admission -->
                        <div class="col-12 mb-3">
                            <label for="admission_diagnosis" class="form-label">Diagnostic d'Admission <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="admission_diagnosis" name="admission_diagnosis" rows="3" 
                                      placeholder="Diagnostic principal et diagnostics secondaires..." required></textarea>
                        </div>

                        <!-- Motif d'hospitalisation -->
                        <div class="col-12 mb-3">
                            <label for="reason" class="form-label">Motif d'Hospitalisation</label>
                            <textarea class="form-control" id="reason" name="reason" rows="2" 
                                      placeholder="Raison de l'hospitalisation..."></textarea>
                        </div>

                        <!-- Antécédents médicaux -->
                        <div class="col-12 mb-3">
                            <label for="medical_history" class="form-label">Antécédents Médicaux</label>
                            <textarea class="form-control" id="medical_history" name="medical_history" rows="2" 
                                      placeholder="Antécédents médicaux pertinents..."></textarea>
                        </div>

                        <!-- Allergies -->
                        <div class="col-md-6 mb-3">
                            <label for="allergies" class="form-label">Allergies</label>
                            <input type="text" class="form-control" id="allergies" name="allergies" 
                                   placeholder="Allergies connues">
                        </div>

                        <!-- Assurance -->
                        <div class="col-md-6 mb-3">
                            <label for="insurance" class="form-label">Assurance</label>
                            <input type="text" class="form-control" id="insurance" name="insurance" 
                                   placeholder="Compagnie d'assurance">
                        </div>

                        <!-- Contact d'urgence -->
                        <div class="col-md-6 mb-3">
                            <label for="emergency_contact_name" class="form-label">Contact d'Urgence (Nom)</label>
                            <input type="text" class="form-control" id="emergency_contact_name" name="emergency_contact_name" 
                                   placeholder="Nom du contact d'urgence">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="emergency_contact_phone" class="form-label">Contact d'Urgence (Téléphone)</label>
                            <input type="tel" class="form-control" id="emergency_contact_phone" name="emergency_contact_phone" 
                                   placeholder="Téléphone du contact d'urgence">
                        </div>

                        <!-- Instructions spéciales -->
                        <div class="col-12 mb-3">
                            <label for="special_instructions" class="form-label">Instructions Spéciales</label>
                            <textarea class="form-control" id="special_instructions" name="special_instructions" rows="2" 
                                      placeholder="Instructions particulières pour les soins..."></textarea>
                        </div>

                        <!-- Statut -->
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Statut</label>
                            <select class="form-select" id="status" name="status">
                                <option value="ADMITTED" selected>Admis</option>
                                <option value="PENDING">En attente</option>
                                <option value="TRANSFERRED">Transféré</option>
                                <option value="DISCHARGED">Sorti</option>
                            </select>
                        </div>

                        <!-- Durée estimée -->
                        <div class="col-md-6 mb-3">
                            <label for="estimated_duration" class="form-label">Durée Estimée (jours)</label>
                            <input type="number" class="form-control" id="estimated_duration" name="estimated_duration" 
                                   min="1" placeholder="Nombre de jours estimé">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="/hospitalization" class="btn btn-secondary">Annuler</a>
                        <button type="submit" name="action" value="save_draft" class="btn btn-outline-primary">
                            <i class="fas fa-save me-2"></i>
                            Sauvegarder Brouillon
                        </button>
                        <button type="submit" name="action" value="admit" class="btn btn-primary">
                            <i class="fas fa-bed me-2"></i>
                            Admettre le Patient
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Disponibilité des lits -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Disponibilité des Lits</h6>
            </div>
            <div class="card-body">
                <div id="bed_availability">
                    <p class="text-muted">Sélectionnez un service pour voir les lits disponibles</p>
                </div>
            </div>
        </div>

        <!-- Statistiques du service -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">Statistiques du Service</h6>
            </div>
            <div class="card-body">
                <div id="department_stats">
                    <div class="row text-center">
                        <div class="col-6">
                            <h5 class="text-primary" id="occupied_beds">-</h5>
                            <small class="text-muted">Lits Occupés</small>
                        </div>
                        <div class="col-6">
                            <h5 class="text-success" id="available_beds">-</h5>
                            <small class="text-muted">Lits Libres</small>
                        </div>
                    </div>
                    <hr>
                    <div class="row text-center">
                        <div class="col-12">
                            <h6 class="text-info" id="occupancy_rate">-</h6>
                            <small class="text-muted">Taux d'Occupation</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Admissions récentes -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">Admissions Récentes</h6>
            </div>
            <div class="card-body">
                <div id="recent_admissions">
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
    const departmentSelect = document.getElementById('department');
    const bedSelect = document.getElementById('bed_id');
    
    // Charger les lits selon le service sélectionné
    departmentSelect.addEventListener('change', function() {
        const department = this.value;
        if (department) {
            loadBeds(department);
            loadDepartmentStats(department);
        } else {
            bedSelect.innerHTML = '<option value="">Sélectionner un lit...</option>';
        }
    });

    // Auto-complétion pour la recherche de patient
    const patientSearch = document.getElementById('patient_search');
    patientSearch.addEventListener('input', function() {
        const query = this.value;
        if (query.length >= 2) {
            searchPatients(query);
        }
    });

    // Charger les admissions récentes
    loadRecentAdmissions();
});

function loadBeds(department) {
    fetch(`/api/hospitalization/beds?department=${department}&status=available`)
        .then(response => response.json())
        .then(data => {
            const bedSelect = document.getElementById('bed_id');
            bedSelect.innerHTML = '<option value="">Sélectionner un lit...</option>';
            
            data.forEach(bed => {
                const option = document.createElement('option');
                option.value = bed.id;
                option.textContent = `${bed.room_number} - Lit ${bed.bed_number} (${bed.bed_type})`;
                bedSelect.appendChild(option);
            });
            
            updateBedAvailability(data);
        })
        .catch(error => {
            console.error('Erreur lors du chargement des lits:', error);
        });
}

function loadDepartmentStats(department) {
    fetch(`/api/hospitalization/stats?department=${department}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('occupied_beds').textContent = data.occupied_beds || 0;
            document.getElementById('available_beds').textContent = data.available_beds || 0;
            document.getElementById('occupancy_rate').textContent = (data.occupancy_rate || 0) + '%';
        })
        .catch(error => {
            console.error('Erreur lors du chargement des statistiques:', error);
        });
}

function updateBedAvailability(beds) {
    const container = document.getElementById('bed_availability');
    if (beds.length === 0) {
        container.innerHTML = '<p class="text-warning">Aucun lit disponible dans ce service</p>';
        return;
    }

    let html = '<div class="row">';
    beds.forEach(bed => {
        html += `
            <div class="col-6 mb-2">
                <div class="card card-sm">
                    <div class="card-body p-2 text-center">
                        <small><strong>${bed.room_number}</strong></small><br>
                        <small>Lit ${bed.bed_number}</small><br>
                        <span class="badge bg-success">Libre</span>
                    </div>
                </div>
            </div>
        `;
    });
    html += '</div>';
    
    container.innerHTML = html;
}

function loadRecentAdmissions() {
    fetch('/api/hospitalization/recent-admissions?limit=5')
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('recent_admissions');
            if (data.length === 0) {
                container.innerHTML = '<p class="text-muted">Aucune admission récente</p>';
                return;
            }

            let html = '';
            data.forEach(admission => {
                html += `
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <small><strong>${admission.patient_name}</strong></small><br>
                            <small class="text-muted">${admission.department}</small>
                        </div>
                        <small class="text-muted">${admission.admission_date}</small>
                    </div>
                `;
            });
            
            container.innerHTML = html;
        })
        .catch(error => {
            console.error('Erreur lors du chargement des admissions récentes:', error);
            document.getElementById('recent_admissions').innerHTML = '<p class="text-muted">Erreur de chargement</p>';
        });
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
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>

