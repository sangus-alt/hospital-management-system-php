<?php
$title = 'Nouvelle Consultation';
$pageTitle = 'Nouvelle Consultation';
$currentModule = 'consultations';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Nouvelle Consultation</h4>
                <small class="text-muted">Programmer une nouvelle consultation</small>
            </div>
            <div>
                <a href="/consultations" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour au planning
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-stethoscope me-2"></i>
                    Détails de la Consultation
                </h5>
            </div>
            <div class="card-body">
                <form id="createConsultationForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="patient_id" class="form-label">Patient *</label>
                            <select class="form-select" id="patient_id" name="patient_id" required>
                                <option value="">Sélectionner un patient...</option>
                                <?php foreach ($patients ?? [] as $patient): ?>
                                    <option value="<?= $patient['id'] ?>" data-phone="<?= htmlspecialchars($patient['phone'] ?? '') ?>" data-age="<?= $patient['age'] ?? '' ?>">
                                        <?= htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']) ?>
                                        (ID: <?= $patient['unique_id'] ?? $patient['id'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div id="patient_info" class="mt-2" style="display: none;">
                                <small class="text-muted">
                                    <i class="fas fa-phone me-1"></i><span id="patient_phone"></span> |
                                    <i class="fas fa-birthday-cake me-1"></i><span id="patient_age"></span> ans
                                </small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="doctor_id" class="form-label">Médecin *</label>
                            <select class="form-select" id="doctor_id" name="doctor_id" required>
                                <option value="">Sélectionner un médecin...</option>
                                <?php foreach ($doctors ?? [] as $doctor): ?>
                                    <option value="<?= $doctor['id'] ?>">
                                        Dr. <?= htmlspecialchars($doctor['first_name'] . ' ' . $doctor['last_name']) ?>
                                        <?php if (!empty($doctor['specialization'])): ?>
                                            - <?= htmlspecialchars($doctor['specialization']) ?>
                                        <?php endif; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="consultation_date" class="form-label">Date de consultation *</label>
                            <input type="date" class="form-control" id="consultation_date" name="consultation_date" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="start_time" class="form-label">Heure de début *</label>
                            <input type="time" class="form-control" id="start_time" name="start_time" required>
                        </div>
                        <div class="col-md-4">
                            <label for="duration" class="form-label">Durée (minutes)</label>
                            <select class="form-select" id="duration" name="duration">
                                <option value="15">15 minutes</option>
                                <option value="30" selected>30 minutes</option>
                                <option value="45">45 minutes</option>
                                <option value="60">1 heure</option>
                                <option value="90">1h30</option>
                                <option value="120">2 heures</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="consultation_type" class="form-label">Type de consultation *</label>
                            <select class="form-select" id="consultation_type" name="consultation_type" required>
                                <option value="CONSULTATION">Consultation générale</option>
                                <option value="FOLLOW_UP">Suivi</option>
                                <option value="EMERGENCY">Urgence</option>
                                <option value="SPECIALIST">Consultation spécialisée</option>
                                <option value="PREVENTIVE">Consultation préventive</option>
                                <option value="VACCINATION">Vaccination</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="priority" class="form-label">Priorité</label>
                            <select class="form-select" id="priority" name="priority">
                                <option value="LOW">Faible</option>
                                <option value="NORMAL" selected>Normale</option>
                                <option value="HIGH">Élevée</option>
                                <option value="URGENT">Urgente</option>
                            </select>
                        </div>
                        
                        <div class="col-12">
                            <label for="reason" class="form-label">Motif de consultation *</label>
                            <textarea class="form-control" id="reason" name="reason" rows="3" placeholder="Décrivez le motif de la consultation..." required></textarea>
                        </div>
                        
                        <div class="col-12">
                            <label for="symptoms" class="form-label">Symptômes</label>
                            <textarea class="form-control" id="symptoms" name="symptoms" rows="3" placeholder="Listez les symptômes du patient..."></textarea>
                        </div>
                        
                        <div class="col-12">
                            <label for="notes" class="form-label">Notes supplémentaires</label>
                            <textarea class="form-control" id="notes" name="notes" rows="2" placeholder="Notes pour le médecin ou instructions particulières..."></textarea>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="room_id" class="form-label">Salle de consultation</label>
                            <select class="form-select" id="room_id" name="room_id">
                                <option value="">Sélectionner une salle...</option>
                                <?php foreach ($rooms ?? [] as $room): ?>
                                    <option value="<?= $room['id'] ?>">
                                        <?= htmlspecialchars($room['name']) ?>
                                        <?php if (!empty($room['location'])): ?>
                                            - <?= htmlspecialchars($room['location']) ?>
                                        <?php endif; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label">Statut</label>
                            <select class="form-select" id="status" name="status">
                                <option value="SCHEDULED" selected>Programmée</option>
                                <option value="CONFIRMED">Confirmée</option>
                                <option value="IN_PROGRESS">En cours</option>
                                <option value="COMPLETED">Terminée</option>
                                <option value="CANCELLED">Annulée</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <hr>
                            <div class="d-flex justify-content-between">
                                <div>
                                    <button type="button" class="btn btn-outline-secondary" onclick="resetForm()">
                                        <i class="fas fa-undo me-2"></i>Réinitialiser
                                    </button>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-outline-primary" onclick="saveAsDraft()">
                                        <i class="fas fa-save me-2"></i>Sauvegarder comme brouillon
                                    </button>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-calendar-plus me-2"></i>Programmer la Consultation
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Disponibilités du médecin -->
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-clock me-2"></i>
                    Disponibilités
                </h6>
            </div>
            <div class="card-body">
                <div id="doctor_availability">
                    <p class="text-muted">Sélectionnez un médecin pour voir ses disponibilités</p>
                </div>
            </div>
        </div>
        
        <!-- Consultations du jour -->
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-calendar-day me-2"></i>
                    Consultations du jour
                </h6>
            </div>
            <div class="card-body">
                <div id="today_consultations">
                    <p class="text-muted">Chargement...</p>
                </div>
            </div>
        </div>
        
        <!-- Historique patient -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-history me-2"></i>
                    Historique Patient
                </h6>
            </div>
            <div class="card-body">
                <div id="patient_history">
                    <p class="text-muted">Sélectionnez un patient pour voir son historique</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();

ob_start();
?>
<script>
// Variables globales
let selectedPatientId = null;
let selectedDoctorId = null;

// Fonctions principales
function resetForm() {
    if (confirm('Êtes-vous sûr de vouloir réinitialiser le formulaire ?')) {
        document.getElementById('createConsultationForm').reset();
        document.getElementById('patient_info').style.display = 'none';
        document.getElementById('doctor_availability').innerHTML = '<p class="text-muted">Sélectionnez un médecin pour voir ses disponibilités</p>';
        document.getElementById('patient_history').innerHTML = '<p class="text-muted">Sélectionnez un patient pour voir son historique</p>';
    }
}

function saveAsDraft() {
    const formData = new FormData(document.getElementById('createConsultationForm'));
    const data = Object.fromEntries(formData.entries());
    data.status = 'DRAFT';
    
    fetch('/consultations/draft', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            alert('Brouillon sauvegardé avec succès!');
        } else {
            alert('Erreur lors de la sauvegarde: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Une erreur est survenue lors de la sauvegarde');
    });
}

function loadPatientInfo(patientId) {
    if (!patientId) {
        document.getElementById('patient_info').style.display = 'none';
        document.getElementById('patient_history').innerHTML = '<p class="text-muted">Sélectionnez un patient pour voir son historique</p>';
        return;
    }
    
    const selectedOption = document.querySelector(`#patient_id option[value="${patientId}"]`);
    if (selectedOption) {
        document.getElementById('patient_phone').textContent = selectedOption.dataset.phone || 'N/A';
        document.getElementById('patient_age').textContent = selectedOption.dataset.age || 'N/A';
        document.getElementById('patient_info').style.display = 'block';
    }
    
    // Charger l'historique du patient
    fetch(`/patients/${patientId}/consultations`)
        .then(response => response.json())
        .then(consultations => {
            let historyHtml = '';
            if (consultations.length > 0) {
                consultations.slice(0, 5).forEach(consultation => {
                    historyHtml += `
                        <div class="mb-2">
                            <small class="text-muted">${new Date(consultation.consultation_date).toLocaleDateString()}</small>
                            <br>
                            <span class="badge bg-${getStatusColor(consultation.status)}">${consultation.status}</span>
                            <br>
                            <small>${consultation.reason || 'Consultation'}</small>
                        </div>
                    `;
                });
            } else {
                historyHtml = '<p class="text-muted">Aucune consultation précédente</p>';
            }
            document.getElementById('patient_history').innerHTML = historyHtml;
        })
        .catch(error => {
            console.error('Erreur:', error);
            document.getElementById('patient_history').innerHTML = '<p class="text-danger">Erreur lors du chargement</p>';
        });
}

function loadDoctorAvailability(doctorId) {
    if (!doctorId) {
        document.getElementById('doctor_availability').innerHTML = '<p class="text-muted">Sélectionnez un médecin pour voir ses disponibilités</p>';
        return;
    }
    
    const selectedDate = document.getElementById('consultation_date').value;
    if (!selectedDate) return;
    
    fetch(`/doctors/${doctorId}/availability?date=${selectedDate}`)
        .then(response => response.json())
        .then(availability => {
            let availabilityHtml = '';
            if (availability.available_slots && availability.available_slots.length > 0) {
                availabilityHtml = '<h6 class="text-success">Créneaux disponibles:</h6>';
                availability.available_slots.forEach(slot => {
                    availabilityHtml += `
                        <button class="btn btn-outline-primary btn-sm me-1 mb-1" onclick="selectTimeSlot('${slot}')">
                            ${slot}
                        </button>
                    `;
                });
            } else {
                availabilityHtml = '<p class="text-warning">Aucun créneau disponible pour cette date</p>';
            }
            
            if (availability.busy_slots && availability.busy_slots.length > 0) {
                availabilityHtml += '<h6 class="text-danger mt-3">Créneaux occupés:</h6>';
                availability.busy_slots.forEach(slot => {
                    availabilityHtml += `<span class="badge bg-danger me-1 mb-1">${slot}</span>`;
                });
            }
            
            document.getElementById('doctor_availability').innerHTML = availabilityHtml;
        })
        .catch(error => {
            console.error('Erreur:', error);
            document.getElementById('doctor_availability').innerHTML = '<p class="text-danger">Erreur lors du chargement</p>';
        });
}

function selectTimeSlot(time) {
    document.getElementById('start_time').value = time;
}

function loadTodayConsultations() {
    const today = new Date().toISOString().split('T')[0];
    
    fetch(`/consultations/by-date/${today}`)
        .then(response => response.json())
        .then(consultations => {
            let consultationsHtml = '';
            if (consultations.length > 0) {
                consultations.forEach(consultation => {
                    consultationsHtml += `
                        <div class="mb-2">
                            <small class="text-muted">${consultation.start_time}</small>
                            <br>
                            <strong>${consultation.patient_name}</strong>
                            <br>
                            <small>Dr. ${consultation.doctor_name}</small>
                            <br>
                            <span class="badge bg-${getStatusColor(consultation.status)}">${consultation.status}</span>
                        </div>
                        <hr>
                    `;
                });
            } else {
                consultationsHtml = '<p class="text-muted">Aucune consultation aujourd\'hui</p>';
            }
            document.getElementById('today_consultations').innerHTML = consultationsHtml;
        })
        .catch(error => {
            console.error('Erreur:', error);
            document.getElementById('today_consultations').innerHTML = '<p class="text-danger">Erreur lors du chargement</p>';
        });
}

function getStatusColor(status) {
    switch (status) {
        case 'COMPLETED': return 'success';
        case 'IN_PROGRESS': return 'primary';
        case 'CONFIRMED': return 'info';
        case 'CANCELLED': return 'danger';
        default: return 'secondary';
    }
}

function validateForm() {
    const requiredFields = document.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
    return isValid;
}

// Gestion du formulaire
document.getElementById('createConsultationForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (!validateForm()) {
        alert('Veuillez remplir tous les champs obligatoires.');
        return;
    }
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    fetch('/consultations/create', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            alert('Consultation programmée avec succès!');
            window.location.href = `/consultations/view/${result.consultation_id}`;
        } else {
            alert('Erreur lors de la programmation: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Une erreur est survenue lors de la programmation');
    });
});

// Event listeners
document.getElementById('patient_id').addEventListener('change', function() {
    selectedPatientId = this.value;
    loadPatientInfo(selectedPatientId);
});

document.getElementById('doctor_id').addEventListener('change', function() {
    selectedDoctorId = this.value;
    loadDoctorAvailability(selectedDoctorId);
});

document.getElementById('consultation_date').addEventListener('change', function() {
    if (selectedDoctorId) {
        loadDoctorAvailability(selectedDoctorId);
    }
});

// Validation en temps réel
document.querySelectorAll('input, select, textarea').forEach(field => {
    field.addEventListener('blur', function() {
        if (this.hasAttribute('required') && !this.value.trim()) {
            this.classList.add('is-invalid');
        } else {
            this.classList.remove('is-invalid');
        }
    });
});

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    // Définir l'heure par défaut (prochaine heure ronde)
    const now = new Date();
    now.setHours(now.getHours() + 1, 0, 0, 0);
    document.getElementById('start_time').value = now.toTimeString().slice(0, 5);
    
    // Charger les consultations du jour
    loadTodayConsultations();
    
    // Définir la date minimale (aujourd'hui)
    document.getElementById('consultation_date').setAttribute('min', new Date().toISOString().split('T')[0]);
});
</script>
<?php
$scripts = ob_get_clean();

include __DIR__ . '/../layouts/main.php';
?>

