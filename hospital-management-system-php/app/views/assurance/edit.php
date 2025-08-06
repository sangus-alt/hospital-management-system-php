<?php
$title = 'Modifier Assurance';
$pageTitle = 'Modifier Assurance';
$currentModule = 'assurance';

ob_start();
?>

<div class="row">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Accueil</a></li>
                <li class="breadcrumb-item"><a href="/assurance">Assurances</a></li>
                <li class="breadcrumb-item active">Modifier</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-edit me-2"></i>
                    Modifier l'assurance
                </h5>
                <div>
                    <a href="/assurance/view/<?= $assurance['id'] ?? '' ?>" class="btn btn-outline-info btn-sm">
                        <i class="fas fa-eye me-1"></i>
                        Voir détails
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form id="editAssuranceForm" method="POST" action="/assurance/update/<?= $assurance['id'] ?? '' ?>">
                    <input type="hidden" name="_method" value="PUT">
                    <input type="hidden" name="id" value="<?= $assurance['id'] ?? '' ?>">
                    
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
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?= htmlspecialchars($assurance['name'] ?? '') ?>" required>
                            <div class="invalid-feedback">
                                Veuillez saisir le nom de l'assurance.
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="code" class="form-label">Code d'identification</label>
                            <input type="text" class="form-control" id="code" name="code" 
                                   value="<?= htmlspecialchars($assurance['code'] ?? '') ?>"
                                   placeholder="Ex: CNSS, CNOPS, etc.">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="coveragePercentage" class="form-label">Taux de couverture (%)</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="coveragePercentage" 
                                       name="coveragePercentage" min="0" max="100" step="0.01" 
                                       value="<?= $assurance['coveragePercentage'] ?? 80 ?>">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="active" class="form-label">Statut</label>
                            <select class="form-select" id="active" name="active">
                                <option value="1" <?= ($assurance['active'] ?? true) ? 'selected' : '' ?>>Actif</option>
                                <option value="0" <?= !($assurance['active'] ?? true) ? 'selected' : '' ?>>Inactif</option>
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
                                   value="<?= htmlspecialchars($assurance['phone'] ?? '') ?>"
                                   placeholder="+212 5XX-XXXXXX">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?= htmlspecialchars($assurance['email'] ?? '') ?>"
                                   placeholder="contact@assurance.ma">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="contactPerson" class="form-label">Personne de contact</label>
                            <input type="text" class="form-control" id="contactPerson" name="contactPerson" 
                                   value="<?= htmlspecialchars($assurance['contactPerson'] ?? '') ?>"
                                   placeholder="Nom du responsable">
                        </div>
                        
                        <div class="col-12">
                            <label for="address" class="form-label">Adresse complète</label>
                            <textarea class="form-control" id="address" name="address" rows="3" 
                                      placeholder="Adresse, ville, code postal"><?= htmlspecialchars($assurance['address'] ?? '') ?></textarea>
                        </div>
                        
                        <!-- Informations système -->
                        <?php if (isset($assurance['createdAt'])): ?>
                        <div class="col-12 mt-4">
                            <h6 class="text-muted border-bottom pb-2 mb-3">
                                <i class="fas fa-clock me-2"></i>
                                Informations système
                            </h6>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Date de création</label>
                            <input type="text" class="form-control" 
                                   value="<?= date('d/m/Y H:i', strtotime($assurance['createdAt'])) ?>" readonly>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Dernière modification</label>
                            <input type="text" class="form-control" 
                                   value="<?= date('d/m/Y H:i', strtotime($assurance['updatedAt'])) ?>" readonly>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="/assurance" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>
                                    Retour
                                </a>
                                <div>
                                    <button type="button" class="btn btn-outline-danger me-2" onclick="confirmDelete()">
                                        <i class="fas fa-trash me-2"></i>
                                        Supprimer
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>
                                        Mettre à jour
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

<!-- Modal de confirmation de suppression -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Confirmer la suppression
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir supprimer cette assurance ?</p>
                <p class="text-muted">Cette action est irréversible et supprimera également toutes les données associées.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-danger" onclick="deleteAssurance()">
                    <i class="fas fa-trash me-2"></i>
                    Supprimer définitivement
                </button>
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
    const form = document.getElementById('editAssuranceForm');
    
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
        fetch(`/api/assurance/${data.id}`, {
            method: 'PUT',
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
                    Assurance mise à jour avec succès !
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                form.parentNode.insertBefore(alert, form);
                
                // Redirection après 2 secondes
                setTimeout(() => {
                    window.location.href = '/assurance';
                }, 2000);
            } else {
                throw new Error(result.message || 'Erreur lors de la mise à jour');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            
            // Afficher un message d'erreur
            const alert = document.createElement('div');
            alert.className = 'alert alert-danger alert-dismissible fade show';
            alert.innerHTML = `
                <i class="fas fa-exclamation-circle me-2"></i>
                Erreur lors de la mise à jour : ${error.message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            form.parentNode.insertBefore(alert, form);
        });
    });
    
    // Validation du taux de couverture
    document.getElementById('coveragePercentage').addEventListener('input', function() {
        const value = parseFloat(this.value);
        if (value < 0) this.value = 0;
        if (value > 100) this.value = 100;
    });
});

function confirmDelete() {
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

function deleteAssurance() {
    const assuranceId = document.querySelector('input[name="id"]').value;
    
    fetch(`/api/assurance/${assuranceId}`, {
        method: 'DELETE',
        headers: {
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Erreur réseau');
        }
        return response.json();
    })
    .then(result => {
        if (result.success) {
            // Redirection vers la liste
            window.location.href = '/assurance';
        } else {
            throw new Error(result.message || 'Erreur lors de la suppression');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors de la suppression : ' + error.message);
    });
}
</script>
<?php
$scripts = ob_get_clean();

include __DIR__ . '/../layouts/main.php';
?>

