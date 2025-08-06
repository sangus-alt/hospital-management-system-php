<?php
$title = 'Nouvelle Assurance';
$pageTitle = 'Nouvelle Assurance';
$currentModule = 'assurance';

ob_start();
?>

<div class="row">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Accueil</a></li>
                <li class="breadcrumb-item"><a href="/assurance">Assurances</a></li>
                <li class="breadcrumb-item active">Nouvelle Assurance</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-shield-alt me-2"></i>
                    Créer une nouvelle assurance
                </h5>
            </div>
            <div class="card-body">
                <form id="createAssuranceForm" method="POST" action="/assurance/store">
                    <div class="row g-3">
                        <!-- Informations de base -->
                        <div class="col-12">
                            <h6 class="text-primary border-bottom pb-2 mb-3">
                                <i class="fas fa-info-circle me-2"></i>
                                Informations de base
                            </h6>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="name" class="form-label">Nom de l'assurance *</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                            <div class="invalid-feedback">
                                Veuillez saisir le nom de l'assurance.
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="code" class="form-label">Code d'identification</label>
                            <input type="text" class="form-control" id="code" name="code" 
                                   placeholder="Ex: CNSS, CNOPS, etc.">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="coveragePercentage" class="form-label">Taux de couverture (%)</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="coveragePercentage" 
                                       name="coveragePercentage" min="0" max="100" step="0.01" value="80">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="active" class="form-label">Statut</label>
                            <select class="form-select" id="active" name="active">
                                <option value="1" selected>Actif</option>
                                <option value="0">Inactif</option>
                            </select>
                        </div>
                        
                        <!-- Informations de contact -->
                        <div class="col-12 mt-4">
                            <h6 class="text-primary border-bottom pb-2 mb-3">
                                <i class="fas fa-address-book me-2"></i>
                                Informations de contact
                            </h6>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Téléphone</label>
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                   placeholder="+212 5XX-XXXXXX">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   placeholder="contact@assurance.ma">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="contactPerson" class="form-label">Personne de contact</label>
                            <input type="text" class="form-control" id="contactPerson" name="contactPerson" 
                                   placeholder="Nom du responsable">
                        </div>
                        
                        <div class="col-12">
                            <label for="address" class="form-label">Adresse complète</label>
                            <textarea class="form-control" id="address" name="address" rows="3" 
                                      placeholder="Adresse, ville, code postal"></textarea>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="/assurance" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>
                                    Retour
                                </a>
                                <div>
                                    <button type="reset" class="btn btn-outline-secondary me-2">
                                        <i class="fas fa-undo me-2"></i>
                                        Réinitialiser
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>
                                        Enregistrer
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
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('createAssuranceForm');
    
    // Validation du formulaire
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validation côté client
        if (!form.checkValidity()) {
            e.stopPropagation();
            form.classList.add('was-validated');
            return;
        }
        
        // Collecte des données
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());
        
        // Conversion des types
        data.active = parseInt(data.active);
        data.coveragePercentage = parseFloat(data.coveragePercentage) || 0;
        
        // Envoi des données
        fetch('/api/assurance', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Erreur réseau');
            }
            return response.json();
        })
        .then(result => {
            if (result.success || result.id) {
                // Afficher un message de succès
                const alert = document.createElement('div');
                alert.className = 'alert alert-success alert-dismissible fade show';
                alert.innerHTML = `
                    <i class="fas fa-check-circle me-2"></i>
                    Assurance créée avec succès !
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                form.parentNode.insertBefore(alert, form);
                
                // Redirection après 2 secondes
                setTimeout(() => {
                    window.location.href = '/assurance';
                }, 2000);
            } else {
                throw new Error(result.message || 'Erreur lors de la création');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            
            // Afficher un message d'erreur
            const alert = document.createElement('div');
            alert.className = 'alert alert-danger alert-dismissible fade show';
            alert.innerHTML = `
                <i class="fas fa-exclamation-circle me-2"></i>
                Erreur lors de la création : ${error.message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            form.parentNode.insertBefore(alert, form);
        });
    });
    
    // Auto-génération du code basé sur le nom
    document.getElementById('name').addEventListener('input', function() {
        const name = this.value.trim();
        const codeField = document.getElementById('code');
        
        if (name && !codeField.value) {
            // Générer un code simple basé sur le nom
            const code = name.toUpperCase()
                .replace(/[^A-Z0-9\s]/g, '')
                .split(' ')
                .map(word => word.substring(0, 3))
                .join('')
                .substring(0, 10);
            codeField.value = code;
        }
    });
    
    // Validation du taux de couverture
    document.getElementById('coveragePercentage').addEventListener('input', function() {
        const value = parseFloat(this.value);
        if (value < 0) this.value = 0;
        if (value > 100) this.value = 100;
    });
});
</script>
<?php
$scripts = ob_get_clean();

include __DIR__ . '/../layouts/main.php';
?>

