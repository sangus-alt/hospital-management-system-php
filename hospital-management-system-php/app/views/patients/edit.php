<?php
$title = 'Modifier Patient - ' . ($patient['first_name'] ?? '') . ' ' . ($patient['last_name'] ?? '');
$pageTitle = 'Modifier Patient';
$currentModule = 'patients';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Modifier Patient</h4>
                <small class="text-muted">Mettre à jour les informations du patient</small>
            </div>
            <div>
                <a href="/patients/view/<?= $patient['id'] ?? 0 ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour au dossier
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
                    <i class="fas fa-user-edit me-2"></i>
                    Informations du Patient
                </h5>
            </div>
            <div class="card-body">
                <form id="editPatientForm">
                    <input type="hidden" name="patient_id" value="<?= $patient['id'] ?? 0 ?>">
                    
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
                                    <input type="text" class="form-control" id="first_name" name="first_name" value="<?= htmlspecialchars($patient['first_name'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="last_name" class="form-label">Nom de famille *</label>
                                    <input type="text" class="form-control" id="last_name" name="last_name" value="<?= htmlspecialchars($patient['last_name'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="date_of_birth" class="form-label">Date de naissance *</label>
                                    <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" value="<?= $patient['date_of_birth'] ?? '' ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="gender" class="form-label">Sexe *</label>
                                    <select class="form-select" id="gender" name="gender" required>
                                        <option value="">Sélectionner...</option>
                                        <option value="M" <?= ($patient['gender'] ?? '') === 'M' ? 'selected' : '' ?>>Masculin</option>
                                        <option value="F" <?= ($patient['gender'] ?? '') === 'F' ? 'selected' : '' ?>>Féminin</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="blood_type" class="form-label">Groupe sanguin</label>
                                    <select class="form-select" id="blood_type" name="blood_type">
                                        <option value="">Sélectionner...</option>
                                        <option value="A+" <?= ($patient['blood_type'] ?? '') === 'A+' ? 'selected' : '' ?>>A+</option>
                                        <option value="A-" <?= ($patient['blood_type'] ?? '') === 'A-' ? 'selected' : '' ?>>A-</option>
                                        <option value="B+" <?= ($patient['blood_type'] ?? '') === 'B+' ? 'selected' : '' ?>>B+</option>
                                        <option value="B-" <?= ($patient['blood_type'] ?? '') === 'B-' ? 'selected' : '' ?>>B-</option>
                                        <option value="AB+" <?= ($patient['blood_type'] ?? '') === 'AB+' ? 'selected' : '' ?>>AB+</option>
                                        <option value="AB-" <?= ($patient['blood_type'] ?? '') === 'AB-' ? 'selected' : '' ?>>AB-</option>
                                        <option value="O+" <?= ($patient['blood_type'] ?? '') === 'O+' ? 'selected' : '' ?>>O+</option>
                                        <option value="O-" <?= ($patient['blood_type'] ?? '') === 'O-' ? 'selected' : '' ?>>O-</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="place_of_birth" class="form-label">Lieu de naissance</label>
                                    <input type="text" class="form-control" id="place_of_birth" name="place_of_birth" value="<?= htmlspecialchars($patient['place_of_birth'] ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="nationality" class="form-label">Nationalité</label>
                                    <input type="text" class="form-control" id="nationality" name="nationality" value="<?= htmlspecialchars($patient['nationality'] ?? 'Camerounaise') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="occupation" class="form-label">Profession</label>
                                    <input type="text" class="form-control" id="occupation" name="occupation" value="<?= htmlspecialchars($patient['occupation'] ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="marital_status" class="form-label">État civil</label>
                                    <select class="form-select" id="marital_status" name="marital_status">
                                        <option value="">Sélectionner...</option>
                                        <option value="SINGLE" <?= ($patient['marital_status'] ?? '') === 'SINGLE' ? 'selected' : '' ?>>Célibataire</option>
                                        <option value="MARRIED" <?= ($patient['marital_status'] ?? '') === 'MARRIED' ? 'selected' : '' ?>>Marié(e)</option>
                                        <option value="DIVORCED" <?= ($patient['marital_status'] ?? '') === 'DIVORCED' ? 'selected' : '' ?>>Divorcé(e)</option>
                                        <option value="WIDOWED" <?= ($patient['marital_status'] ?? '') === 'WIDOWED' ? 'selected' : '' ?>>Veuf/Veuve</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="identification_number" class="form-label">Numéro d'identification (CNI, Passeport)</label>
                                    <input type="text" class="form-control" id="identification_number" name="identification_number" value="<?= htmlspecialchars($patient['identification_number'] ?? '') ?>">
                                </div>
                            </div>
                        </div>

                        <!-- Onglet Contact -->
                        <div class="tab-pane fade" id="contact" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Téléphone principal *</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($patient['phone'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone_secondary" class="form-label">Téléphone secondaire</label>
                                    <input type="tel" class="form-control" id="phone_secondary" name="phone_secondary" value="<?= htmlspecialchars($patient['phone_secondary'] ?? '') ?>">
                                </div>
                                <div class="col-12">
                                    <label for="email" class="form-label">Adresse email</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($patient['email'] ?? '') ?>">
                                </div>
                                <div class="col-12">
                                    <label for="address" class="form-label">Adresse complète *</label>
                                    <textarea class="form-control" id="address" name="address" rows="3" required><?= htmlspecialchars($patient['address'] ?? '') ?></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label for="city" class="form-label">Ville *</label>
                                    <input type="text" class="form-control" id="city" name="city" value="<?= htmlspecialchars($patient['city'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="postal_code" class="form-label">Code postal</label>
                                    <input type="text" class="form-control" id="postal_code" name="postal_code" value="<?= htmlspecialchars($patient['postal_code'] ?? '') ?>">
                                </div>
                                
                                <div class="col-12">
                                    <hr>
                                    <h6 class="text-muted">Contact d'urgence</h6>
                                </div>
                                <div class="col-md-6">
                                    <label for="emergency_contact_name" class="form-label">Nom du contact d'urgence *</label>
                                    <input type="text" class="form-control" id="emergency_contact_name" name="emergency_contact_name" value="<?= htmlspecialchars($patient['emergency_contact_name'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="emergency_contact_relationship" class="form-label">Relation *</label>
                                    <select class="form-select" id="emergency_contact_relationship" name="emergency_contact_relationship" required>
                                        <option value="">Sélectionner...</option>
                                        <option value="PARENT" <?= ($patient['emergency_contact_relationship'] ?? '') === 'PARENT' ? 'selected' : '' ?>>Parent</option>
                                        <option value="SPOUSE" <?= ($patient['emergency_contact_relationship'] ?? '') === 'SPOUSE' ? 'selected' : '' ?>>Conjoint(e)</option>
                                        <option value="CHILD" <?= ($patient['emergency_contact_relationship'] ?? '') === 'CHILD' ? 'selected' : '' ?>>Enfant</option>
                                        <option value="SIBLING" <?= ($patient['emergency_contact_relationship'] ?? '') === 'SIBLING' ? 'selected' : '' ?>>Frère/Sœur</option>
                                        <option value="FRIEND" <?= ($patient['emergency_contact_relationship'] ?? '') === 'FRIEND' ? 'selected' : '' ?>>Ami(e)</option>
                                        <option value="OTHER" <?= ($patient['emergency_contact_relationship'] ?? '') === 'OTHER' ? 'selected' : '' ?>>Autre</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="emergency_contact_phone" class="form-label">Téléphone du contact d'urgence *</label>
                                    <input type="tel" class="form-control" id="emergency_contact_phone" name="emergency_contact_phone" value="<?= htmlspecialchars($patient['emergency_contact_phone'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="emergency_contact_address" class="form-label">Adresse du contact d'urgence</label>
                                    <input type="text" class="form-control" id="emergency_contact_address" name="emergency_contact_address" value="<?= htmlspecialchars($patient['emergency_contact_address'] ?? '') ?>">
                                </div>
                            </div>
                        </div>

                        <!-- Onglet Informations Médicales -->
                        <div class="tab-pane fade" id="medical" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="medical_history" class="form-label">Antécédents médicaux</label>
                                    <textarea class="form-control" id="medical_history" name="medical_history" rows="4" placeholder="Décrivez les antécédents médicaux du patient..."><?= htmlspecialchars($patient['medical_history'] ?? '') ?></textarea>
                                </div>
                                <div class="col-12">
                                    <label for="allergies" class="form-label">Allergies connues</label>
                                    <textarea class="form-control" id="allergies" name="allergies" rows="3" placeholder="Listez les allergies connues du patient..."><?= htmlspecialchars($patient['allergies'] ?? '') ?></textarea>
                                </div>
                                <div class="col-12">
                                    <label for="current_medications" class="form-label">Traitements en cours</label>
                                    <textarea class="form-control" id="current_medications" name="current_medications" rows="3" placeholder="Listez les médicaments actuellement pris par le patient..."><?= htmlspecialchars($patient['current_medications'] ?? '') ?></textarea>
                                </div>
                                <div class="col-12">
                                    <label for="medical_notes" class="form-label">Notes médicales</label>
                                    <textarea class="form-control" id="medical_notes" name="medical_notes" rows="3" placeholder="Notes supplémentaires concernant le patient..."><?= htmlspecialchars($patient['medical_notes'] ?? '') ?></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label for="height" class="form-label">Taille (cm)</label>
                                    <input type="number" class="form-control" id="height" name="height" min="50" max="250" value="<?= $patient['height'] ?? '' ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="weight" class="form-label">Poids (kg)</label>
                                    <input type="number" class="form-control" id="weight" name="weight" min="1" max="300" step="0.1" value="<?= $patient['weight'] ?? '' ?>">
                                </div>
                            </div>
                        </div>

                        <!-- Onglet Assurance -->
                        <div class="tab-pane fade" id="insurance" role="tabpanel">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                Les informations d'assurance sont gérées séparément. Utilisez l'onglet "Assurance" dans le dossier patient pour les modifier.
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
                                    <button type="button" class="btn btn-outline-danger" onclick="deletePatient(<?= $patient['id'] ?? 0 ?>)">
                                        <i class="fas fa-trash me-2"></i>Supprimer
                                    </button>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-save me-2"></i>Enregistrer les modifications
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
let originalFormData = {};

// Fonctions principales
function resetForm() {
    if (confirm('Êtes-vous sûr de vouloir réinitialiser le formulaire ? Toutes les modifications seront perdues.')) {
        // Restaurer les valeurs originales
        Object.keys(originalFormData).forEach(key => {
            const field = document.querySelector(`[name="${key}"]`);
            if (field) {
                field.value = originalFormData[key];
            }
        });
    }
}

function deletePatient(patientId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce patient ? Cette action est irréversible.')) {
        if (confirm('ATTENTION: Toutes les données associées (consultations, factures, etc.) seront également supprimées. Confirmer la suppression ?')) {
            fetch(`/patients/delete/${patientId}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    alert('Patient supprimé avec succès');
                    window.location.href = '/patients';
                } else {
                    alert('Erreur lors de la suppression: ' + result.message);
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Une erreur est survenue lors de la suppression');
            });
        }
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
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function isValidPhone(phone) {
    const phoneRegex = /^[\+]?[0-9\s\-\(\)]{8,}$/;
    return phoneRegex.test(phone);
}

function hasChanges() {
    const formData = new FormData(document.getElementById('editPatientForm'));
    const currentData = Object.fromEntries(formData.entries());
    
    return Object.keys(originalFormData).some(key => {
        return originalFormData[key] !== (currentData[key] || '');
    });
}

// Gestion du formulaire
document.getElementById('editPatientForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (!validateForm()) {
        alert('Veuillez corriger les erreurs dans le formulaire avant de continuer.');
        return;
    }
    
    if (!hasChanges()) {
        alert('Aucune modification détectée.');
        return;
    }
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    fetch('/patients/update', {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            alert('Patient modifié avec succès!');
            window.location.href = `/patients/view/${data.patient_id}`;
        } else {
            alert('Erreur lors de la modification: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Une erreur est survenue lors de la modification');
    });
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

// Avertissement avant de quitter la page
window.addEventListener('beforeunload', function(e) {
    if (hasChanges()) {
        e.preventDefault();
        e.returnValue = '';
    }
});

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    // Sauvegarder les données originales
    const formData = new FormData(document.getElementById('editPatientForm'));
    originalFormData = Object.fromEntries(formData.entries());
    
    // Définir la date maximale pour la date de naissance (aujourd'hui)
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('date_of_birth').setAttribute('max', today);
});
</script>
<?php
$scripts = ob_get_clean();

include __DIR__ . '/../layouts/main.php';
?>

