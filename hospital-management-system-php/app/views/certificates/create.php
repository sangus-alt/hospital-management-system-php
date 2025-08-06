<?php
$title = 'Nouveau Certificat - Certificats Médicaux';
$pageTitle = 'Nouveau Certificat - Certificats Médicaux';
$currentModule = 'certificates';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Nouveau Certificat Médical</h4>
                <small class="text-muted">Créer un certificat médical pour un patient</small>
            </div>
            <div>
                <a href="/certificates" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>
                    Retour aux Certificats
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Informations du Certificat</h6>
            </div>
            <div class="card-body">
                <form id="certificateForm" method="POST" action="/certificates/store">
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

                        <!-- Type de certificat -->
                        <div class="col-md-6 mb-3">
                            <label for="certificate_type" class="form-label">Type de Certificat <span class="text-danger">*</span></label>
                            <select class="form-select" id="certificate_type" name="certificate_type" required>
                                <option value="">Sélectionner...</option>
                                <option value="MEDICAL_LEAVE">Arrêt de travail</option>
                                <option value="FITNESS">Aptitude physique</option>
                                <option value="VACCINATION">Vaccination</option>
                                <option value="BIRTH">Naissance</option>
                                <option value="DEATH">Décès</option>
                                <option value="DISABILITY">Handicap</option>
                                <option value="SPORT">Sport</option>
                                <option value="TRAVEL">Voyage</option>
                                <option value="OTHER">Autre</option>
                            </select>
                        </div>

                        <!-- Médecin -->
                        <div class="col-md-6 mb-3">
                            <label for="doctor_name" class="form-label">Médecin <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="doctor_name" name="doctor_name" 
                                   placeholder="Nom du médecin" required>
                        </div>

                        <!-- Spécialité -->
                        <div class="col-md-6 mb-3">
                            <label for="doctor_specialty" class="form-label">Spécialité</label>
                            <input type="text" class="form-control" id="doctor_specialty" name="doctor_specialty" 
                                   placeholder="Spécialité du médecin">
                        </div>

                        <!-- Date d'émission -->
                        <div class="col-md-6 mb-3">
                            <label for="issue_date" class="form-label">Date d'Émission <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="issue_date" name="issue_date" 
                                   value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <!-- Date d'expiration -->
                        <div class="col-md-6 mb-3">
                            <label for="expiry_date" class="form-label">Date d'Expiration</label>
                            <input type="date" class="form-control" id="expiry_date" name="expiry_date">
                        </div>

                        <!-- Durée (pour arrêt de travail) -->
                        <div class="col-md-6 mb-3" id="duration_field" style="display: none;">
                            <label for="duration_days" class="form-label">Durée (jours)</label>
                            <input type="number" class="form-control" id="duration_days" name="duration_days" 
                                   min="1" placeholder="Nombre de jours">
                        </div>

                        <!-- Diagnostic -->
                        <div class="col-12 mb-3">
                            <label for="diagnosis" class="form-label">Diagnostic</label>
                            <textarea class="form-control" id="diagnosis" name="diagnosis" rows="3" 
                                      placeholder="Diagnostic médical..."></textarea>
                        </div>

                        <!-- Contenu du certificat -->
                        <div class="col-12 mb-3">
                            <label for="content" class="form-label">Contenu du Certificat <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="content" name="content" rows="6" 
                                      placeholder="Je soussigné(e), Docteur [Nom], certifie que..." required></textarea>
                            <small class="form-text text-muted">
                                Utilisez [PATIENT_NAME], [PATIENT_AGE], [DATE] pour les remplacements automatiques
                            </small>
                        </div>

                        <!-- Recommandations -->
                        <div class="col-12 mb-3">
                            <label for="recommendations" class="form-label">Recommandations</label>
                            <textarea class="form-control" id="recommendations" name="recommendations" rows="3" 
                                      placeholder="Recommandations médicales..."></textarea>
                        </div>

                        <!-- Statut -->
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Statut</label>
                            <select class="form-select" id="status" name="status">
                                <option value="DRAFT">Brouillon</option>
                                <option value="ISSUED" selected>Émis</option>
                                <option value="CANCELLED">Annulé</option>
                            </select>
                        </div>

                        <!-- Numéro de certificat -->
                        <div class="col-md-6 mb-3">
                            <label for="certificate_number" class="form-label">Numéro de Certificat</label>
                            <input type="text" class="form-control" id="certificate_number" name="certificate_number" 
                                   placeholder="Auto-généré si vide">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="/certificates" class="btn btn-secondary">Annuler</a>
                        <button type="submit" name="action" value="save_draft" class="btn btn-outline-primary">
                            <i class="fas fa-save me-2"></i>
                            Sauvegarder Brouillon
                        </button>
                        <button type="submit" name="action" value="issue" class="btn btn-primary">
                            <i class="fas fa-certificate me-2"></i>
                            Émettre le Certificat
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Modèles de certificats -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Modèles de Certificats</h6>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <button type="button" class="list-group-item list-group-item-action" 
                            onclick="loadTemplate('medical_leave')">
                        <i class="fas fa-bed me-2"></i>
                        Arrêt de travail
                    </button>
                    <button type="button" class="list-group-item list-group-item-action" 
                            onclick="loadTemplate('fitness')">
                        <i class="fas fa-running me-2"></i>
                        Aptitude physique
                    </button>
                    <button type="button" class="list-group-item list-group-item-action" 
                            onclick="loadTemplate('vaccination')">
                        <i class="fas fa-syringe me-2"></i>
                        Vaccination
                    </button>
                    <button type="button" class="list-group-item list-group-item-action" 
                            onclick="loadTemplate('sport')">
                        <i class="fas fa-trophy me-2"></i>
                        Sport
                    </button>
                </div>
            </div>
        </div>

        <!-- Aperçu -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">Aperçu</h6>
            </div>
            <div class="card-body">
                <div id="certificate_preview" class="border p-3 bg-light">
                    <p class="text-muted text-center">Remplissez les informations pour voir l'aperçu</p>
                </div>
                <div class="mt-3">
                    <button type="button" class="btn btn-sm btn-outline-primary w-100" onclick="updatePreview()">
                        <i class="fas fa-eye me-2"></i>
                        Actualiser l'Aperçu
                    </button>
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
    const certificateType = document.getElementById('certificate_type');
    const durationField = document.getElementById('duration_field');
    const contentField = document.getElementById('content');
    
    // Afficher/masquer le champ durée selon le type
    certificateType.addEventListener('change', function() {
        if (this.value === 'MEDICAL_LEAVE') {
            durationField.style.display = 'block';
        } else {
            durationField.style.display = 'none';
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

function loadTemplate(type) {
    const templates = {
        medical_leave: {
            type: 'MEDICAL_LEAVE',
            content: `Je soussigné(e), Docteur [DOCTOR_NAME], certifie avoir examiné [PATIENT_NAME], né(e) le [PATIENT_DOB], et atteste que son état de santé nécessite un arrêt de travail de [DURATION] jours à compter du [DATE].

Ce certificat est délivré pour faire valoir ce que de droit.`,
            recommendations: 'Repos complet. Éviter les efforts physiques.'
        },
        fitness: {
            type: 'FITNESS',
            content: `Je soussigné(e), Docteur [DOCTOR_NAME], certifie que [PATIENT_NAME], né(e) le [PATIENT_DOB], est apte physiquement et ne présente aucune contre-indication médicale.

Ce certificat est délivré à la demande de l'intéressé(e) pour faire valoir ce que de droit.`,
            recommendations: 'Aucune restriction particulière.'
        },
        vaccination: {
            type: 'VACCINATION',
            content: `Je soussigné(e), Docteur [DOCTOR_NAME], certifie que [PATIENT_NAME], né(e) le [PATIENT_DOB], a reçu les vaccinations suivantes conformément au calendrier vaccinal en vigueur.

Ce certificat est délivré pour faire valoir ce que de droit.`,
            recommendations: 'Respecter le calendrier vaccinal.'
        },
        sport: {
            type: 'SPORT',
            content: `Je soussigné(e), Docteur [DOCTOR_NAME], certifie que [PATIENT_NAME], né(e) le [PATIENT_DOB], ne présente aucune contre-indication à la pratique sportive.

Ce certificat est délivré pour faire valoir ce que de droit.`,
            recommendations: 'Échauffement recommandé avant toute activité sportive.'
        }
    };

    const template = templates[type];
    if (template) {
        document.getElementById('certificate_type').value = template.type;
        document.getElementById('content').value = template.content;
        document.getElementById('recommendations').value = template.recommendations;
        
        // Déclencher l'événement change pour afficher les champs appropriés
        document.getElementById('certificate_type').dispatchEvent(new Event('change'));
    }
}

function updatePreview() {
    const formData = new FormData(document.getElementById('certificateForm'));
    const content = formData.get('content');
    const patientName = document.getElementById('selected_patient_name').textContent;
    const doctorName = formData.get('doctor_name');
    const date = formData.get('issue_date');
    
    if (content && patientName && doctorName) {
        let preview = content
            .replace(/\[PATIENT_NAME\]/g, patientName)
            .replace(/\[DOCTOR_NAME\]/g, doctorName)
            .replace(/\[DATE\]/g, new Date(date).toLocaleDateString('fr-FR'));
        
        document.getElementById('certificate_preview').innerHTML = `
            <div class="text-center mb-3">
                <h6>CERTIFICAT MÉDICAL</h6>
            </div>
            <div style="white-space: pre-line;">${preview}</div>
            <div class="mt-3 text-end">
                <p>Dr. ${doctorName}</p>
            </div>
        `;
    }
}
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>

