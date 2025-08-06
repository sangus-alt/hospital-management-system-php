<?php
$title = 'Nouveau Patient';
$pageTitle = 'Nouveau Patient';
$currentModule = 'patients';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Nouveau Patient</h4>
                <small class="text-muted">Enregistrer un nouveau patient dans le système</small>
            </div>
            <div>
                <a href="/patients" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour à la liste
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-user-plus me-2"></i>
                    Informations du Patient
                </h5>
            </div>
            <div class="card-body">
                <form id="createPatientForm">
                    <!-- Onglets -->
                    <ul class="nav nav-tabs mb-4" id="patientFormTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="personal-tab" data-bs-toggle="tab" data-bs-target="#personal" type="button" role="tab">
                                <i class="fas fa-user me-2"></i>Informations Personnelles
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab">
                                <i class="fas fa-phone me-2"></i>Contact
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="medical-tab" data-bs-toggle="tab" data-bs-target="#medical" type="button" role="tab">
                                <i class="fas fa-heartbeat me-2"></i>Informations Médicales
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="insurance-tab" data-bs-toggle="tab" data-bs-target="#insurance" type="button" role="tab">
                                <i class="fas fa-shield-alt me-2"></i>Assurance
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="patientFormTabContent">
                        <!-- Onglet Informations Personnelles -->
                        <div class="tab-pane fade show active" id="personal" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="first_name" class="form-label">Prénom *</label>
                                    <input type="text" class="form-control" id="first_name" name="first_name" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="last_name" class="form-label">Nom de famille *</label>
                                    <input type="text" class="form-control" id="last_name" name="last_name" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="date_of_birth" class="form-label">Date de naissance *</label>
                                    <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="gender" class="form-label">Sexe *</label>
                                    <select class="form-select" id="gender" name="gender" required>
                                        <option value="">Sélectionner...</option>
                                        <option value="M">Masculin</option>
                                        <option value="F">Féminin</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="blood_type" class="form-label">Groupe sanguin</label>
                                    <select class="form-select" id="blood_type" name="blood_type">
                                        <option value="">Sélectionner...</option>
                                        <option value="A+">A+</option>
                                        <option value="A-">A-</option>
                                        <option value="B+">B+</option>
                                        <option value="B-">B-
                                        <option value="AB+">AB+</option>
                                        <option value="AB-">AB-</option>
                                        <option value="O+">O+</option>
                                        <option value="O-">O-</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="place_of_birth" class="form-label">Lieu de naissance</label>
                                    <input type="text" class="form-control" id="place_of_birth" name="place_of_birth">
                                </div>
                                <div class="col-md-6">
                                    <label for="nationality" class="form-label">Nationalité</label>
                                    <input type="text" class="form-control" id="nationality" name="nationality" value="Camerounaise">
                                </div>
                                <div class="col-md-6">
                                    <label for="occupation" class="form-label">Profession</label>
                                    <input type="text" class="form-control" id="occupation" name="occupation">
                                </div>
                                <div class="col-md-6">
                                    <label for="marital_status" class="form-label">État civil</label>
                                    <select class="form-select" id="marital_status" name="marital_status">
                                        <option value="">Sélectionner...</option>
                                        <option value="SINGLE">Célibataire</option>
                                        <option value="MARRIED">Marié(e)</option>
                                        <option value="DIVORCED">Divorcé(e)</option>
                                        <option value="WIDOWED">Veuf/Veuve</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="identification_number" class="form-label">Numéro d'identification (CNI, Passeport)</label>
                                    <input type="text" class="form-control" id="identification_number" name="identification_number">
                                </div>
                            </div>
                        </div>

                        <!-- Onglet Contact -->
                        <div class="tab-pane fade" id="contact" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Téléphone principal *</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone_secondary" class="form-label">Téléphone secondaire</label>
                                    <input type="tel" class="form-control" id="phone_secondary" name="phone_secondary">
                                </div>
                                <div class="col-12">
                                    <label for="email" class="form-label">Adresse email</label>
                                    <input type="email" class="form-control" id="email" name="email">
                                </div>
                                <div class="col-12">
                                    <label for="address" class="form-label">Adresse complète *</label>
                                    <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label for="city" class="form-label">Ville *</label>
                                    <input type="text" class="form-control" id="city" name="city" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="postal_code" class="form-label">Code postal</label>
                                    <input type="text" class="form-control" id="postal_code" name="postal_code">
                                </div>
                                
                                <div class="col-12">
                                    <hr>
                                    <h6 class="text-muted">Contact d'urgence</h6>
                                </div>
                                <div class="col-md-6">
                                    <label for="emergency_contact_name" class="form-label">Nom du contact d'urgence *</label>
                                    <input type="text" class="form-control" id="emergency_contact_name" name="emergency_contact_name" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="emergency_contact_relationship" class="form-label">Relation *</label>
                                    <select class="form-select" id="emergency_contact_relationship" name="emergency_contact_relationship" required>
                                        <option value="">Sélectionner...</option>
                                        <option value="PARENT">Parent</option>
                                        <option value="SPOUSE">Conjoint(e)</option>
                                        <option value="CHILD">Enfant</option>
                                        <option value="SIBLING">Frère/Sœur</option>
                                        <option value="FRIEND">Ami(e)</option>
                                        <option value="OTHER">Autre</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="emergency_contact_phone" class="form-label">Téléphone du contact d'urgence *</label>
                                    <input type="tel" class="form-control" id="emergency_contact_phone" name="emergency_contact_phone" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="emergency_contact_address" class="form-label">Adresse du contact d'urgence</label>
                                    <input type="text" class="form-control" id="emergency_contact_address" name="emergency_contact_address">
                                </div>
                            </div>
                        </div>

                        <!-- Onglet Informations Médicales -->
                        <div class="tab-pane fade" id="medical" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="medical_history" class="form-label">Antécédents médicaux</label>
                                    <textarea class="form-control" id="medical_history" name="medical_history" rows="4" placeholder="Décrivez les antécédents médicaux du patient..."></textarea>
                                </div>
                                <div class="col-12">
                                    <label for="allergies" class="form-label">Allergies connues</label>
                                    <textarea class="form-control" id="allergies" name="allergies" rows="3" placeholder="Listez les allergies connues du patient..."></textarea>
                                </div>
                                <div class="col-12">
                                    <label for="current_medications" class="form-label">Traitements en cours</label>
                                    <textarea class="form-control" id="current_medications" name="current_medications" rows="3" placeholder="Listez les médicaments actuellement pris par le patient..."></textarea>
                                </div>
                                <div class="col-12">
                                    <label for="medical_notes" class="form-label">Notes médicales</label>
                                    <textarea class="form-control" id="medical_notes" name="medical_notes" rows="3" placeholder="Notes supplémentaires concernant le patient..."></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label for="height" class="form-label">Taille (cm)</label>
                                    <input type="number" class="form-control" id="height" name="height" min="50" max="250">
                                </div>
                                <div class="col-md-6">
                                    <label for="weight" class="form-label">Poids (kg)</label>
                                    <input type="number" class="form-control" id="weight" name="weight" min="1" max="300" step="0.1">
                                </div>
                            </div>
                        </div>

                        <!-- Onglet Assurance -->
                        <div class="tab-pane fade" id="insurance" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="has_insurance" name="has_insurance">
                                        <label class="form-check-label" for="has_insurance">
                                            Le patient possède une assurance maladie
                                        </label>
                                    </div>
                                </div>
                                
                                <div id="insurance_fields" style="display: none;">
                                    <div class="col-12">
                                        <label for="insurance_company" class="form-label">Compagnie d'assurance</label>
                                        <select class="form-select" id="insurance_company" name="insurance_company">
                                            <option value="">Sélectionner une compagnie...</option>
                                            <?php foreach ($insuranceCompanies ?? [] as $company): ?>
                                                <option value="<?= $company['id'] ?>"><?= htmlspecialchars($company['name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="policy_number" class="form-label">Numéro de police</label>
                                        <input type="text" class="form-control" id="policy_number" name="policy_number">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="coverage_percentage" class="form-label">Pourcentage de couverture (%)</label>
                                        <input type="number" class="form-control" id="coverage_percentage" name="coverage_percentage" min="0" max="100">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="insurance_valid_from" class="form-label">Valide à partir du</label>
                                        <input type="date" class="form-control" id="insurance_valid_from" name="insurance_valid_from">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="insurance_valid_until" class="form-label">Valide jusqu'au</label>
                                        <input type="date" class="form-control" id="insurance_valid_until" name="insurance_valid_until">
                                    </div>
                                    <div class="col-12">
                                        <label for="insurance_notes" class="form-label">Notes sur l'assurance</label>
                                        <textarea class="form-control" id="insurance_notes" name="insurance_notes" rows="3"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Boutons d'action -->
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
                                        <i class="fas fa-user-plus me-2"></i>Enregistrer le Patient
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();

// Scripts spécifiques à la page
ob_start();
?>
<script>
// Variables globales
let currentTab = 0;

// Fonctions principales
function resetForm() {
    if (confirm('Êtes-vous sûr de vouloir réinitialiser le formulaire ? Toutes les données saisies seront perdues.')) {
        document.getElementById('createPatientForm').reset();
        toggleInsuranceFields();
    }
}

function saveAsDraft() {
    const formData = new FormData(document.getElementById('createPatientForm'));
    const data = Object.fromEntries(formData.entries());
    data.status = 'DRAFT';
    
    fetch('/patients/draft', {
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

function toggleInsuranceFields() {
    const hasInsurance = document.getElementById('has_insurance').checked;
    const insuranceFields = document.getElementById('insurance_fields');
    
    if (hasInsurance) {
        insuranceFields.style.display = 'block';
        insuranceFields.querySelectorAll('input, select, textarea').forEach(field => {
            field.removeAttribute('disabled');
        });
    } else {
        insuranceFields.style.display = 'none';
        insuranceFields.querySelectorAll('input, select, textarea').forEach(field => {
            field.setAttribute('disabled', 'disabled');
            field.value = '';
        });
    }
}

function calculateAge() {
    const birthDate = document.getElementById('date_of_birth').value;
    if (birthDate) {
        const today = new Date();
        const birth = new Date(birthDate);
        let age = today.getFullYear() - birth.getFullYear();
        const monthDiff = today.getMonth() - birth.getMonth();
        
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
            age--;
        }
        
        // Afficher l'âge quelque part si nécessaire
        console.log('Âge calculé:', age);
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
    
    // Validation spécifique pour l'email
    const email = document.getElementById('email');
    if (email.value && !isValidEmail(email.value)) {
        email.classList.add('is-invalid');
        isValid = false;
    }
    
    // Validation spécifique pour les numéros de téléphone
    const phone = document.getElementById('phone');
    if (phone.value && !isValidPhone(phone.value)) {
        phone.classList.add('is-invalid');
        isValid = false;
    }
    
    return isValid;
}

function isValidEmail(email) {
    const emailRegex = /^[^

function isValidPhone(phone) {
    const phoneRegex = /^[\+]?[0-9\s\-\(\)]{8,}$/;
    return phoneRegex.test(phone);
}

// Gestion du formulaire
document.getElementById('createPatientForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (!validateForm()) {
        alert('Veuillez corriger les erreurs dans le formulaire avant de continuer.');
        return;
    }
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    // Ajouter les données d'assurance si applicable
    if (document.getElementById('has_insurance').checked) {
        data.insurance_data = {
            company_id: data.insurance_company,
            policy_number: data.policy_number,
            coverage_percentage: data.coverage_percentage,
            valid_from: data.insurance_valid_from,
            valid_until: data.insurance_valid_until,
            notes: data.insurance_notes
        };
    }
    
    fetch('/patients/create', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            alert('Patient enregistré avec succès!');
            window.location.href = `/patients/view/${result.patient_id}`;
        } else {
            alert('Erreur lors de l\'enregistrement: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Une erreur est survenue lors de l\'enregistrement');
    });
});

// Event listeners
document.getElementById('has_insurance').addEventListener('change', toggleInsuranceFields);
document.getElementById('date_of_birth').addEventListener('change', calculateAge);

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
    toggleInsuranceFields();
    
    // Définir la date maximale pour la date de naissance (aujourd'hui)
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('date_of_birth').setAttribute('max', today);
    
    // Définir les dates par défaut pour l'assurance
    document.getElementById('insurance_valid_from').value = today;
    
    // Date d'expiration par défaut (1 an)
    const nextYear = new Date();
    nextYear.setFullYear(nextYear.getFullYear() + 1);
    document.getElementById('insurance_valid_until').value = nextYear.toISOString().split('T')[0];
});
</script>
<?php
$scripts = ob_get_clean();

include __DIR__ . '/../layouts/main.php';
?>

