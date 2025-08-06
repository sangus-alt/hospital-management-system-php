<?php
$title = 'Détails du Ticket';
$pageTitle = 'Détails du Ticket de File d\'Attente';
$currentModule = 'queue';

ob_start();
?>

<div class="row">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Accueil</a></li>
                <li class="breadcrumb-item"><a href="/queue">File d'attente</a></li>
                <li class="breadcrumb-item active">Ticket #<?= htmlspecialchars($ticket['ticketNumber'] ?? '') ?></li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <!-- En-tête du ticket -->
        <div class="card mb-4">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h4 class="mb-0">
                            <i class="fas fa-ticket-alt me-2"></i>
                            Ticket #<?= htmlspecialchars($ticket['ticketNumber'] ?? '') ?>
                        </h4>
                        <small class="text-muted">
                            Émis le <?= isset($ticket['issueTime']) ? date('d/m/Y à H:i', strtotime($ticket['issueTime'])) : '' ?>
                        </small>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <span class="badge bg-<?= getStatusColor($ticket['status'] ?? '') ?> fs-5 me-2">
                            <?= getStatusLabel($ticket['status'] ?? '') ?>
                        </span>
                        <span class="badge bg-<?= getPriorityColor($ticket['priority'] ?? '') ?> fs-6">
                            <?= getPriorityLabel($ticket['priority'] ?? '') ?>
                        </span>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-muted">Patient</h6>
                        <p class="mb-2">
                            <strong><?= htmlspecialchars($patient['firstName'] ?? '') ?> <?= htmlspecialchars($patient['lastName'] ?? '') ?></strong><br>
                            <small class="text-muted">ID: <?= htmlspecialchars($patient['patientNumber'] ?? $ticket['patientId']) ?></small>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Service demandé</h6>
                        <p class="mb-2">
                            <i class="fas fa-<?= getServiceIcon($ticket['serviceType'] ?? '') ?> me-2"></i>
                            <strong><?= getServiceLabel($ticket['serviceType'] ?? '') ?></strong>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chronologie du ticket -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-history me-2"></i>
                    Chronologie
                </h5>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <!-- Émission du ticket -->
                    <div class="timeline-item">
                        <div class="timeline-marker bg-primary">
                            <i class="fas fa-plus"></i>
                        </div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Ticket émis</h6>
                            <p class="text-muted mb-0">
                                <?= isset($ticket['issueTime']) ? date('d/m/Y à H:i:s', strtotime($ticket['issueTime'])) : '' ?>
                            </p>
                        </div>
                    </div>

                    <!-- Début de service -->
                    <?php if (!empty($ticket['startTime'])): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-info">
                            <i class="fas fa-play"></i>
                        </div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Service commencé</h6>
                            <p class="text-muted mb-0">
                                <?= date('d/m/Y à H:i:s', strtotime($ticket['startTime'])) ?>
                            </p>
                            <?php if (isset($ticket['waitingTime'])): ?>
                            <small class="text-success">
                                <i class="fas fa-clock me-1"></i>
                                Temps d'attente: <?= $ticket['waitingTime'] ?> minutes
                            </small>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Fin de service -->
                    <?php if (!empty($ticket['endTime'])): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-success">
                            <i class="fas fa-check"></i>
                        </div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Service terminé</h6>
                            <p class="text-muted mb-0">
                                <?= date('d/m/Y à H:i:s', strtotime($ticket['endTime'])) ?>
                            </p>
                            <?php if (isset($ticket['serviceTime'])): ?>
                            <small class="text-info">
                                <i class="fas fa-stopwatch me-1"></i>
                                Durée de service: <?= $ticket['serviceTime'] ?> minutes
                            </small>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Ticket annulé -->
                    <?php if (($ticket['status'] ?? '') === 'CANCELLED'): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-danger">
                            <i class="fas fa-times"></i>
                        </div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Ticket annulé</h6>
                            <p class="text-muted mb-0">
                                <?= isset($ticket['updatedAt']) ? date('d/m/Y à H:i:s', strtotime($ticket['updatedAt'])) : '' ?>
                            </p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="display-6 text-warning">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h5 class="card-title"><?= $ticket['waitingTime'] ?? 0 ?></h5>
                        <p class="card-text text-muted">Minutes d'attente</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="display-6 text-info">
                            <i class="fas fa-stopwatch"></i>
                        </div>
                        <h5 class="card-title"><?= $ticket['serviceTime'] ?? 0 ?></h5>
                        <p class="card-text text-muted">Minutes de service</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="display-6 text-success">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h5 class="card-title"><?= ($ticket['waitingTime'] ?? 0) + ($ticket['serviceTime'] ?? 0) ?></h5>
                        <p class="card-text text-muted">Temps total</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notes et observations -->
        <?php if (!empty($ticket['notes'])): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-sticky-note me-2"></i>
                    Notes et observations
                </h5>
            </div>
            <div class="card-body">
                <p class="mb-0"><?= nl2br(htmlspecialchars($ticket['notes'])) ?></p>
            </div>
        </div>
        <?php endif; ?>

        <!-- Informations détaillées -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    Informations détaillées
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="text-muted">ID du ticket:</td>
                                <td><strong><?= $ticket['id'] ?? '' ?></strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Numéro:</td>
                                <td><strong><?= htmlspecialchars($ticket['ticketNumber'] ?? '') ?></strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Patient ID:</td>
                                <td><?= $ticket['patientId'] ?? '' ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Type de service:</td>
                                <td><?= getServiceLabel($ticket['serviceType'] ?? '') ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Priorité:</td>
                                <td>
                                    <span class="badge bg-<?= getPriorityColor($ticket['priority'] ?? '') ?>">
                                        <?= getPriorityLabel($ticket['priority'] ?? '') ?>
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="text-muted">Statut:</td>
                                <td>
                                    <span class="badge bg-<?= getStatusColor($ticket['status'] ?? '') ?>">
                                        <?= getStatusLabel($ticket['status'] ?? '') ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted">Créé le:</td>
                                <td><?= isset($ticket['createdAt']) ? date('d/m/Y H:i', strtotime($ticket['createdAt'])) : '' ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Modifié le:</td>
                                <td><?= isset($ticket['updatedAt']) ? date('d/m/Y H:i', strtotime($ticket['updatedAt'])) : '' ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Émis à:</td>
                                <td><?= isset($ticket['issueTime']) ? date('H:i:s', strtotime($ticket['issueTime'])) : '' ?></td>
                            </tr>
                            <?php if (!empty($ticket['startTime'])): ?>
                            <tr>
                                <td class="text-muted">Commencé à:</td>
                                <td><?= date('H:i:s', strtotime($ticket['startTime'])) ?></td>
                            </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <a href="/queue" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>
                        Retour à la file d'attente
                    </a>
                    <div>
                        <?php if (($ticket['status'] ?? '') === 'WAITING'): ?>
                            <button type="button" class="btn btn-success me-2" onclick="callTicket(<?= $ticket['id'] ?>)">
                                <i class="fas fa-play me-2"></i>
                                Appeler le patient
                            </button>
                        <?php endif; ?>
                        
                        <?php if (($ticket['status'] ?? '') === 'SERVING'): ?>
                            <button type="button" class="btn btn-info me-2" onclick="completeTicket(<?= $ticket['id'] ?>)">
                                <i class="fas fa-check me-2"></i>
                                Marquer comme terminé
                            </button>
                        <?php endif; ?>
                        
                        <?php if (in_array($ticket['status'] ?? '', ['WAITING', 'SERVING'])): ?>
                            <button type="button" class="btn btn-outline-danger me-2" onclick="cancelTicket(<?= $ticket['id'] ?>)">
                                <i class="fas fa-times me-2"></i>
                                Annuler
                            </button>
                        <?php endif; ?>
                        
                        <a href="/queue/edit/<?= $ticket['id'] ?>" class="btn btn-primary">
                            <i class="fas fa-edit me-2"></i>
                            Modifier
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();

// Scripts spécifiques à la page
ob_start();
?>
<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #dee2e6;
}

.timeline-item {
    position: relative;
    margin-bottom: 30px;
}

.timeline-marker {
    position: absolute;
    left: -22px;
    top: 0;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 12px;
}

.timeline-content {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    border-left: 3px solid #dee2e6;
}
</style>

<script>
function callTicket(ticketId) {
    // Demander le point de service
    const servicePointId = prompt('Veuillez saisir l\'ID du point de service :');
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
            showAlert('success', 'Patient appelé avec succès !');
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

function completeTicket(ticketId) {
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

function cancelTicket(ticketId) {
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
    document.querySelector('.container-fluid .row .col-lg-8').insertBefore(alert, document.querySelector('.container-fluid .row .col-lg-8 .card'));
}
</script>
<?php
$scripts = ob_get_clean();

// Fonctions helper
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
        case 'SERVING': return 'En cours de service';
        case 'COMPLETED': return 'Terminé';
        case 'CANCELLED': return 'Annulé';
        default: return 'Inconnu';
    }
}

function getPriorityColor($priority) {
    switch ($priority) {
        case 'NORMAL': return 'secondary';
        case 'URGENT': return 'warning';
        case 'EMERGENCY': return 'danger';
        default: return 'secondary';
    }
}

function getPriorityLabel($priority) {
    switch ($priority) {
        case 'NORMAL': return 'Normale';
        case 'URGENT': return 'Urgente';
        case 'EMERGENCY': return 'Urgence';
        default: return 'Normale';
    }
}

function getServiceIcon($serviceType) {
    switch ($serviceType) {
        case 'CONSULTATION': return 'stethoscope';
        case 'LAB': return 'flask';
        case 'RADIOLOGY': return 'x-ray';
        case 'PHARMACY': return 'pills';
        case 'CASHIER': return 'cash-register';
        case 'ADMISSION': return 'hospital';
        default: return 'question';
    }
}

function getServiceLabel($serviceType) {
    switch ($serviceType) {
        case 'CONSULTATION': return 'Consultation';
        case 'LAB': return 'Laboratoire';
        case 'RADIOLOGY': return 'Radiologie';
        case 'PHARMACY': return 'Pharmacie';
        case 'CASHIER': return 'Caisse';
        case 'ADMISSION': return 'Admission';
        default: return 'Service inconnu';
    }
}

include __DIR__ . '/../layouts/main.php';
?>

