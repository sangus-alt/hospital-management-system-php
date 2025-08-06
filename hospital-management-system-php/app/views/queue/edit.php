<?php
$title = 'Modifier Ticket';
$pageTitle = 'Modifier Ticket de File d\'Attente';
$currentModule = 'queue';

ob_start();
?>

<div class="row">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Accueil</a></li>
                <li class="breadcrumb-item"><a href="/queue">File d'attente</a></li>
                <li class="breadcrumb-item active">Modifier Ticket</li>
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
                    Modifier le ticket #<?= htmlspecialchars($ticket['ticketNumber'] ?? '') ?>
                </h5>
                <div>
                    <span class="badge bg-<?= getStatusColor($ticket['status'] ?? '') ?> fs-6">
                        <?= getStatusLabel($ticket['status'] ?? '') ?>
                    </span>
                </div>
            </div>
            <div class="card-body">
                <form id="editTicketForm" method="POST" action="/queue/update/<?= $ticket['id'] ?? '' ?>">
                    <input type="hidden" name="_method" value="PUT">
                    <input type="hidden" name="id" value="<?= $ticket['id'] ?? '' ?>">
                    
                    <div class="row g-3">
                        <!-- Informations du ticket -->
                        <div class="col-12">
                            <h6 class="text-primary border-bottom pb-2 mb-3">
                                <i class="fas fa-ticket-alt me-2"></i>
                                Informations du ticket
                            </h6>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="ticketNumber" class="form-label">Numéro de ticket</label>
                            <input type="text" class="form-control" id="ticketNumber" name="ticketNumber" 
                                   value="<?= htmlspecialchars($ticket['ticketNumber'] ?? '') ?>" readonly>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="patientId" class="form-label">Patient *</label>
                            <select class="form-select" id="patientId" name="patientId" required>
                                <option value="">Sélectionner un patient...</option>
                                <?php if (isset($patients)): ?>
                                    <?php foreach ($patients as $patient): ?>
                                        <option value="<?= $patient['id'] ?>" 
                                                <?= ($ticket['patientId'] ?? '') == $patient['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($patient['firstName'] . ' ' . $patient['lastName']) ?>
                                            (<?= htmlspecialchars($patient['patientNumber'] ?? '') ?>)
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <div class="invalid-feedback">
                                Veuillez sélectionner un patient.
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="serviceType" class="form-label">Type de service *</label>
                            <select class="form-select" id="serviceType" name="serviceType" required>
                                <option value="">Sélectionner un service...</option>
                                <option value="CONSULTATION" <?= ($ticket['serviceType'] ?? '') === 'CONSULTATION' ? 'selected' : '' ?>>Consultation</option>
                                <option value="LAB" <?= ($ticket['serviceType'] ?? '') === 'LAB' ? 'selected' : '' ?>>Laboratoire</option>
                                <option value="RADIOLOGY" <?= ($ticket['serviceType'] ?? '') === 'RADIOLOGY' ? 'selected' : '' ?>>Radiologie</option>
                                <option value="PHARMACY" <?= ($ticket['serviceType'] ?? '') === 'PHARMACY' ? 'selected' : '' ?>>Pharmacie</option>
                                <option value="CASHIER" <?= ($ticket['serviceType'] ?? '') === 'CASHIER' ? 'selected' : '' ?>>Caisse</option>
                                <option value="ADMISSION" <?= ($ticket['serviceType'] ?? '') === 'ADMISSION' ? 'selected' : '' ?>>Admission</option>
                            </select>
                            <div class="invalid-feedback">
                                Veuillez sélectionner un type de service.
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="priority" class="form-label">Priorité</label>
                            <select class="form-select" id="priority" name="priority">
                                <option value="NORMAL" <?= ($ticket['priority'] ?? '') === 'NORMAL' ? 'selected' : '' ?>>Normale</option>
                                <option value="URGENT" <?= ($ticket['priority'] ?? '') === 'URGENT' ? 'selected' : '' ?>>Urgente</option>
                                <option value="EMERGENCY" <?= ($ticket['priority'] ?? '') === 'EMERGENCY' ? 'selected' : '' ?>>Urgence</option>
                            </select>
                        </div>
                        
                        <!-- Statut et timing -->
                        <div class="col-12 mt-4">
                            <h6 class="text-primary border-bottom pb-2 mb-3">
                                <i class="fas fa-clock me-2"></i>
                                Statut et timing
                            </h6>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="status" class="form-label">Statut</label>
                            <select class="form-select" id="status" name="status">
                                <option value="WAITING" <?= ($ticket['status'] ?? '') === 'WAITING' ? 'selected' : '' ?>>En attente</option>
                                <option value="SERVING" <?= ($ticket['status'] ?? '') === 'SERVING' ? 'selected' : '' ?>>En cours de service</option>
                                <option value="COMPLETED" <?= ($ticket['status'] ?? '') === 'COMPLETED' ? 'selected' : '' ?>>Terminé</option>
                                <option value="CANCELLED" <?= ($ticket['status'] ?? '') === 'CANCELLED' ? 'selected' : '' ?>>Annulé</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="issueTime" class="form-label">Heure d'émission</label>
                            <input type="datetime-local" class="form-control" id="issueTime" name="issueTime" 
                                   value="<?= isset($ticket['issueTime']) ? date('Y-m-d\TH:i', strtotime($ticket['issueTime'])) : '' ?>" readonly>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="startTime" class="form-label">Heure de début de service</label>
                            <input type="datetime-local" class="form-control" id="startTime" name="startTime" 
                                   value="<?= isset($ticket['startTime']) ? date('Y-m-d\TH:i', strtotime($ticket['startTime'])) : '' ?>">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="endTime" class="form-label">Heure de fin de service</label>
                            <input type="datetime-local" class="form-control" id="endTime" name="endTime" 
                                   value="<?= isset($ticket['endTime']) ? date('Y-m-d\TH:i', strtotime($ticket['endTime'])) : '' ?>">
                        </div>
                        
                        <!-- Notes -->
                        <div class="col-12 mt-4">
                            <h6 class="text-primary border-bottom pb-2 mb-3">
                                <i class="fas fa-sticky-note me-2"></i>
                                Notes et observations
                            </h6>
                        </div>
                        
                        <div class="col-12">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3" 
                                      placeholder="Notes ou observations particulières..."><?= htmlspecialchars($ticket['notes'] ?? '') ?></textarea>
                        </div>
                        
                        <!-- Statistiques -->
                        <?php if (isset($ticket['waitingTime']) || isset($ticket['serviceTime'])): ?>
                        <div class="col-12 mt-4">
                            <h6 class="text-muted border-bottom pb-2 mb-3">
                                <i class="fas fa-chart-line me-2"></i>
                                Statistiques
                            </h6>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Temps d'attente</label>
                            <div class="input-group">
                                <input type="text" class="form-control" 
                                       value="<?= isset($ticket['waitingTime']) ? $ticket['waitingTime'] : '0' ?>" readonly>
                                <span class="input-group-text">minutes</span>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Temps de service</label>
                            <div class="input-group">
                                <input type="text" class="form-control" 
                                       value="<?= isset($ticket['serviceTime']) ? $ticket['serviceTime'] : '0' ?>" readonly>
                                <span class="input-group-text">minutes</span>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Informations système -->
                        <?php if (isset($ticket['createdAt'])): ?>
                        <div class="col-12 mt-4">
                            <h6 class="text-muted border-bottom pb-2 mb-3">
                                <i class="fas fa-info-circle me-2"></i>
                                Informations système
                            </h6>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Date de création</label>
                            <input type="text" class="form-control" 
                                   value="<?= date('d/m/Y H:i', strtotime($ticket['createdAt'])) ?>" readonly>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Dernière modification</label>
                            <input type="text" class="form-control" 
                                   value="<?= date('d/m/Y H:i', strtotime($ticket['updatedAt'])) ?>" readonly>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="/queue" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>
                                    Retour
                                </a>
                                <div>
                                    <?php if (($ticket['status'] ?? '') === 'WAITING'): ?>
                                        <button type="button" class="btn btn-success me-2" onclick="callTicket()">
                                            <i class="fas fa-play me-2"></i>
                                            Appeler
                                        </button>
                                    <?php endif; ?>
                                    
                                    <?php if (($ticket['status'] ?? '') === 'SERVING'): ?>
                                        <button type="button" class="btn btn-info me-2" onclick="completeTicket()">
                                            <i class="fas fa-check me-2"></i>
                                            Terminer
                                        </button>
                                    <?php endif; ?>
                                    
                                    <button type="button" class="btn btn-outline-danger me-2" onclick="cancelTicket()">
                                        <i class="fas fa-times me-2"></i>
                                        Annuler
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

<?php
$content = ob_get_clean();

// Scripts spécifiques à la page
ob_start();
?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('editTicketForm');
    
    // Validation du formulaire
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validation côté client
        if (!form.checkValidity()) {
            e.stopPropagation();
            form.classList.add('was-validated');
            return;
        }
        
        updateTicket();
    });
    
    // Validation des heures
    document.getElementById('startTime').addEventListener('change', function() {
        const startTime = this.value;
        const endTimeField = document.getElementById('endTime');
        
        if (startTime && !endTimeField.value) {
            // Suggérer une heure de fin (30 minutes après le début)
            const start = new Date(startTime);
            start.setMinutes(start.getMinutes() + 30);
            endTimeField.value = start.toISOString().slice(0, 16);
        }
    });
    
    document.getElementById('endTime').addEventListener('change', function() {
        const startTime = document.getElementById('startTime').value;
        const endTime = this.value;
        
        if (startTime && endTime && new Date(endTime) <= new Date(startTime)) {
            alert('L\'heure de fin doit être postérieure à l\'heure de début');
            this.value = '';
        }
    });
});

function updateTicket() {
    const formData = new FormData(document.getElementById('editTicketForm'));
    const data = Object.fromEntries(formData.entries());
    
    // Conversion des types
    data.patientId = parseInt(data.patientId);
    
    fetch(`/api/queue/${data.id}`, {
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
            showAlert('success', 'Ticket mis à jour avec succès !');
            setTimeout(() => {
                window.location.href = '/queue';
            }, 2000);
        } else {
            throw new Error(result.message || 'Erreur lors de la mise à jour');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        showAlert('danger', 'Erreur lors de la mise à jour : ' + error.message);
    });
}

function callTicket() {
    const ticketId = document.querySelector('input[name="id"]').value;
    
    // Demander le point de service
    const servicePointId = prompt('ID du point de service :');
    if (!servicePointId) return;
    
    fetch(`/api/queue/${ticketId}/call`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ servicePointId: parseInt(servicePointId) })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Erreur réseau');
        }
        return response.json();
    })
    .then(result => {
        if (result.success) {
            showAlert('success', 'Ticket appelé avec succès !');
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            throw new Error(result.message || 'Erreur lors de l\'appel');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        showAlert('danger', 'Erreur lors de l\'appel : ' + error.message);
    });
}

function completeTicket() {
    const ticketId = document.querySelector('input[name="id"]').value;
    
    if (confirm('Êtes-vous sûr de vouloir marquer ce ticket comme terminé ?')) {
        fetch(`/api/queue/${ticketId}/complete`, {
            method: 'POST',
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
                showAlert('success', 'Ticket terminé avec succès !');
                setTimeout(() => {
                    location.reload();
                }, 1500);
            } else {
                throw new Error(result.message || 'Erreur lors de la finalisation');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            showAlert('danger', 'Erreur lors de la finalisation : ' + error.message);
        });
    }
}

function cancelTicket() {
    const ticketId = document.querySelector('input[name="id"]').value;
    
    if (confirm('Êtes-vous sûr de vouloir annuler ce ticket ?')) {
        fetch(`/api/queue/${ticketId}/cancel`, {
            method: 'POST',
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
                showAlert('success', 'Ticket annulé avec succès !');
                setTimeout(() => {
                    location.reload();
                }, 1500);
            } else {
                throw new Error(result.message || 'Erreur lors de l\'annulation');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            showAlert('danger', 'Erreur lors de l\'annulation : ' + error.message);
        });
    }
}

function showAlert(type, message) {
    const alert = document.createElement('div');
    alert.className = `alert alert-${type} alert-dismissible fade show`;
    alert.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.querySelector('.card-body').insertBefore(alert, document.getElementById('editTicketForm'));
}
</script>
<?php
$scripts = ob_get_clean();

// Fonctions helper pour les statuts
function getStatusColor($status) {
    switch ($status) {
        case 'WAITING': return 'warning';
        case 'SERVING': return 'info';
        case 'COMPLETED': return 'success';
        case 'CANCELLED': return 'danger';
        default: return 'secondary';
    }
}

function getStatusLabel($status) {
    switch ($status) {
        case 'WAITING': return 'En attente';
        case 'SERVING': return 'En cours';
        case 'COMPLETED': return 'Terminé';
        case 'CANCELLED': return 'Annulé';
        default: return 'Inconnu';
    }
}

include __DIR__ . '/../layouts/main.php';
?>

