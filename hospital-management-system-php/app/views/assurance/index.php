<?php
$title = 'Gestion des Assurances';
$pageTitle = 'Gestion des Assurances';
$currentModule = 'assurance';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Liste des Assurances</h4>
                <small class="text-muted">Gérez les compagnies d'assurance et les polices</small>
            </div>
            <div>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createAssuranceModal">
                    <i class="fas fa-plus me-2"></i>
                    Nouvelle Assurance
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Filtres et recherche -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="search" class="form-label">Rechercher</label>
                <input type="text" class="form-control" id="search" name="search" 
                       placeholder="Nom de l'assurance..." value="<?= $_GET['search'] ?? '' ?>">
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label">Statut</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Tous</option>
                    <option value="active" <?= ($_GET['status'] ?? '') === 'active' ? 'selected' : '' ?>>Actif</option>
                    <option value="inactive" <?= ($_GET['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactif</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="type" class="form-label">Type</label>
                <select class="form-select" id="type" name="type">
                    <option value="">Tous</option>
                    <option value="public" <?= ($_GET['type'] ?? '') === 'public' ? 'selected' : '' ?>>Public</option>
                    <option value="private" <?= ($_GET['type'] ?? '') === 'private' ? 'selected' : '' ?>>Privé</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Liste des assurances -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Type</th>
                        <th>Taux de couverture</th>
                        <th>Contact</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($assurances)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-shield-alt fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Aucune assurance trouvée</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($assurances as $assurance): ?>
                            <tr>
                                <td><?= $assurance['id'] ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($assurance['name']) ?></strong>
                                    <?php if (!empty($assurance['code'])): ?>
                                        <br><small class="text-muted">Code: <?= htmlspecialchars($assurance['code']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $assurance['type'] === 'public' ? 'info' : 'secondary' ?>">
                                        <?= ucfirst($assurance['type']) ?>
                                    </span>
                                </td>
                                <td><?= $assurance['coverage_rate'] ?>%</td>
                                <td>
                                    <?php if (!empty($assurance['phone'])): ?>
                                        <i class="fas fa-phone me-1"></i><?= htmlspecialchars($assurance['phone']) ?><br>
                                    <?php endif; ?>
                                    <?php if (!empty($assurance['email'])): ?>
                                        <i class="fas fa-envelope me-1"></i><?= htmlspecialchars($assurance['email']) ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $assurance['active'] ? 'success' : 'danger' ?>">
                                        <?= $assurance['active'] ? 'Actif' : 'Inactif' ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-primary" 
                                                onclick="viewAssurance(<?= $assurance['id'] ?>)"
                                                title="Voir les détails">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-warning" 
                                                onclick="editAssurance(<?= $assurance['id'] ?>)"
                                                title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-info" 
                                                onclick="managePatients(<?= $assurance['id'] ?>)"
                                                title="Gérer les patients">
                                            <i class="fas fa-users"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Création Assurance -->
<div class="modal fade" id="createAssuranceModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-shield-alt me-2"></i>
                    Nouvelle Assurance
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="createAssuranceForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Nom de l'assurance *</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="code" class="form-label">Code</label>
                            <input type="text" class="form-control" id="code" name="code">
                        </div>
                        <div class="col-md-6">
                            <label for="type" class="form-label">Type *</label>
                            <select class="form-select" id="type" name="type" required>
                                <option value="">Sélectionner...</option>
                                <option value="public">Public</option>
                                <option value="private">Privé</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="coverage_rate" class="form-label">Taux de couverture (%)</label>
                            <input type="number" class="form-control" id="coverage_rate" name="coverage_rate" 
                                   min="0" max="100" step="0.01">
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Téléphone</label>
                            <input type="tel" class="form-control" id="phone" name="phone">
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email">
                        </div>
                        <div class="col-12">
                            <label for="address" class="form-label">Adresse</label>
                            <textarea class="form-control" id="address" name="address" rows="2"></textarea>
                        </div>
                        <div class="col-12">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="active" name="active" checked>
                                <label class="form-check-label" for="active">
                                    Assurance active
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();

// Scripts spécifiques à la page
ob_start();
?>
<script>
function viewAssurance(id) {
    window.location.href = `/assurance/view/${id}`;
}

function editAssurance(id) {
    window.location.href = `/assurance/edit/${id}`;
}

function managePatients(id) {
    window.location.href = `/assurance/patients/${id}`;
}

// Gestion du formulaire de création
document.getElementById('createAssuranceForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    // Convertir la checkbox active
    data.active = document.getElementById('active').checked;
    
    fetch('/assurance/create', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            location.reload();
        } else {
            alert('Erreur: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Une erreur est survenue');
    });
});
</script>
<?php
$scripts = ob_get_clean();

include __DIR__ . '/../layouts/main.php';
?>

