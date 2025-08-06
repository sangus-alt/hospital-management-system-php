<?php
$title = 'Gestion de la File d\'Attente';
$pageTitle = 'Gestion de la File d\'Attente';
$currentModule = 'queue';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Système de File d'Attente</h4>
                <small class="text-muted">Gérez les tickets et les points de service</small>
            </div>
            <div>
                <div class="btn-group">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#issueTicketModal">
                        <i class="fas fa-ticket-alt me-2"></i>
                        Émettre un Ticket
                    </button>
                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#createServicePointModal">
                        <i class="fas fa-map-marker-alt me-2"></i>
                        Nouveau Point de Service
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistiques rapides -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['waiting'] ?? 0 ?></h4>
                        <small>En attente</small>
                    </div>
                    <i class="fas fa-hourglass-half fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['serving'] ?? 0 ?></h4>
                        <small>En cours</small>
                    </div>
                    <i class="fas fa-user-clock fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['completed_today'] ?? 0 ?></h4>
                        <small>Terminés aujourd'hui</small>
                    </div>
                    <i class="fas fa-check-circle fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['avg_wait_time'] ?? 0 ?></h4>
                        <small>Temps d'attente moyen (min)</small>
                    </div>
                    <i class="fas fa-clock fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Onglets -->
<ul class="nav nav-tabs mb-4" id="queueTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="display-tab" data-bs-toggle="tab" data-bs-target="#display" type="button" role="tab">
            <i class="fas fa-tv me-2"></i>Affichage
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="tickets-tab" data-bs-toggle="tab" data-bs-target="#tickets" type="button" role="tab">
            <i class="fas fa-ticket-alt me-2"></i>Tickets
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="service-points-tab" data-bs-toggle="tab" data-bs-target="#service-points" type="button" role="tab">
            <i class="fas fa-map-marker-alt me-2"></i>Points de Service
        </button>
    </li>
</ul>

<div class="tab-content" id="queueTabContent">
    <!-- Onglet Affichage -->
    <div class="tab-pane fade show active" id="display" role="tabpanel">
        <div class="row">
            <!-- Écran d'affichage principal -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-dark text-white">
                        <h5 class="card-title mb-0 text-center">
                            <i class="fas fa-tv me-2"></i>
                            ÉCRAN D'AFFICHAGE - <?= date('d/m/Y H:i') ?>
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="row g-0">
                            <!-- Ticket en cours -->
                            <div class="col-md-6 border-end">
                                <div class="p-4 text-center bg-primary text-white">
                                    <h6 class="mb-3">TICKET EN COURS</h6>
                                    <div class="display-4 fw-bold mb-2" id="currentTicket">
                                        <?= $currentTicket['ticket_number'] ?? '---' ?>
                                    </div>
                                    <p class="mb-0">
                                        Point: <?= $currentTicket['service_point'] ?? '---' ?>
                                    </p>
                                </div>
                            </div>
                            <!-- Prochain ticket -->
                            <div class="col-md-6">
                                <div class="p-4 text-center bg-info text-white">
                                    <h6 class="mb-3">PROCHAIN TICKET</h6>
                                    <div class="display-4 fw-bold mb-2" id="nextTicket">
                                        <?= $nextTicket['ticket_number'] ?? '---' ?>
                                    </div>
                                    <p class="mb-0">
                                        Service: <?= $nextTicket['service_type'] ?? '---' ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- File d'attente par service -->
                        <div class="p-4">
                            <h6 class="mb-3">FILE D'ATTENTE PAR SERVICE</h6>
                            <div class="row">
                                <?php foreach ($serviceQueues as $service => $queue): ?>
                                    <div class="col-md-4 mb-3">
                                        <div class="card border-0 bg-light">
                                            <div class="card-body text-center">
                                                <h6 class="card-title text-uppercase"><?= $service ?></h6>
                                                <div class="h4 text-primary"><?= count($queue) ?></div>
                                                <small class="text-muted">en attente</small>
                                                <?php if (!empty($queue)): ?>
                                                    <div class="mt-2">
                                                        <small>Prochain: <strong><?= $queue[0]['ticket_number'] ?></strong></small>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Panneau de contrôle -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h6 class="card-title mb-0">Panneau de Contrôle</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="servicePointSelect" class="form-label">Point de service</label>
                            <select class="form-select" id="servicePointSelect">
                                <option value="">Sélectionner...</option>
                                <?php foreach ($servicePoints as $point): ?>
                                    <option value="<?= $point['id'] ?>"><?= $point['name'] ?> (<?= $point['service_type'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-success" onclick="callNextTicket()">
                                <i class="fas fa-phone me-2"></i>
                                Appeler le Prochain
                            </button>
                            <button type="button" class="btn btn-primary" onclick="completeCurrentTicket()">
                                <i class="fas fa-check me-2"></i>
                                Terminer le Ticket Actuel
                            </button>
                            <button type="button" class="btn btn-warning" onclick="refreshDisplay()">
                                <i class="fas fa-sync me-2"></i>
                                Actualiser l'Affichage
                            </button>
                        </div>
                        
                        <hr>
                        
                        <div class="mb-3">
                            <h6>Tickets d'urgence</h6>
                            <div id="emergencyTickets">
                                <?php foreach ($emergencyTickets as $ticket): ?>
                                    <div class="alert alert-danger alert-sm d-flex justify-content-between align-items-center">
                                        <strong><?= $ticket['ticket_number'] ?></strong>
                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                onclick="callTicket(<?= $ticket['id'] ?>)">
                                            Appeler
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Onglet Tickets -->
    <div class="tab-pane fade" id="tickets" role="tabpanel">
        <!-- Filtres -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <input type="hidden" name="tab" value="tickets">
                    <div class="col-md-3">
                        <label for="search_ticket" class="form-label">Rechercher</label>
                        <input type="text" class="form-control" id="search_ticket" name="search" 
                               placeholder="N° ticket, patient..." value="<?= $_GET['search'] ?? '' ?>">
                    </div>
                    <div class="col-md-3">
                        <label for="service_type" class="form-label">Service</label>
                        <select class="form-select" id="service_type" name="service_type">
                            <option value="">Tous</option>
                            <option value="consultation" <?= ($_GET['service_type'] ?? '') === 'consultation' ? 'selected' : '' ?>>Consultation</option>
                            <option value="laboratory" <?= ($_GET['service_type'] ?? '') === 'laboratory' ? 'selected' : '' ?>>Laboratoire</option>
                            <option value="radiology" <?= ($_GET['service_type'] ?? '') === 'radiology' ? 'selected' : '' ?>>Radiologie</option>
                            <option value="pharmacy" <?= ($_GET['service_type'] ?? '') === 'pharmacy' ? 'selected' : '' ?>>Pharmacie</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="status_ticket" class="form-label">Statut</label>
                        <select class="form-select" id="status_ticket" name="status">
                            <option value="">Tous</option>
                            <option value="WAITING" <?= ($_GET['status'] ?? '') === 'WAITING' ? 'selected' : '' ?>>En attente</option>
                            <option value="SERVING" <?= ($_GET['status'] ?? '') === 'SERVING' ? 'selected' : '' ?>>En cours</option>
                            <option value="COMPLETED" <?= ($_GET['status'] ?? '') === 'COMPLETED' ? 'selected' : '' ?>>Terminé</option>
                            <option value="CANCELLED" <?= ($_GET['status'] ?? '') === 'CANCELLED' ? 'selected' : '' ?>>Annulé</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="date_ticket" class="form-label">Date</label>
                        <input type="date" class="form-control" id="date_ticket" name="date" 
                               value="<?= $_GET['date'] ?? date('Y-m-d') ?>">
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

        <!-- Liste des tickets -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>N° Ticket</th>
                                <th>Patient</th>
                                <th>Service</th>
                                <th>Priorité</th>
                                <th>Heure d'émission</th>
                                <th>Temps d'attente</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($tickets)): ?>
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <i class="fas fa-ticket-alt fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Aucun ticket trouvé</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($tickets as $ticket): ?>
                                    <tr>
                                        <td>
                                            <strong class="<?= $ticket['priority'] === 'EMERGENCY' ? 'text-danger' : '' ?>">
                                                <?= $ticket['ticket_number'] ?>
                                            </strong>
                                        </td>
                                        <td>
                                            <strong><?= htmlspecialchars($ticket['patient_name']) ?></strong>
                                            <br><small class="text-muted">ID: <?= $ticket['patient_id'] ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                <?= ucfirst($ticket['service_type']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php
                                            $priorityColors = [
                                                'NORMAL' => 'success',
                                                'URGENT' => 'warning',
                                                'EMERGENCY' => 'danger'
                                            ];
                                            ?>
                                            <span class="badge bg-<?= $priorityColors[$ticket['priority']] ?? 'secondary' ?>">
                                                <?= $ticket['priority'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <strong><?= date('H:i', strtotime($ticket['issue_time'])) ?></strong>
                                            <br><small class="text-muted"><?= date('d/m/Y', strtotime($ticket['issue_time'])) ?></small>
                                        </td>
                                        <td>
                                            <?php
                                            $waitTime = $ticket['status'] === 'WAITING' 
                                                ? (time() - strtotime($ticket['issue_time'])) / 60 
                                                : ($ticket['start_time'] ? (strtotime($ticket['start_time']) - strtotime($ticket['issue_time'])) / 60 : 0);
                                            ?>
                                            <span class="<?= $waitTime > 30 ? 'text-danger' : ($waitTime > 15 ? 'text-warning' : 'text-success') ?>">
                                                <?= round($waitTime) ?> min
                                            </span>
                                        </td>
                                        <td>
                                            <?php
                                            $statusColors = [
                                                'WAITING' => 'warning',
                                                'SERVING' => 'info',
                                                'COMPLETED' => 'success',
                                                'CANCELLED' => 'danger'
                                            ];
                                            $statusLabels = [
                                                'WAITING' => 'En attente',
                                                'SERVING' => 'En cours',
                                                'COMPLETED' => 'Terminé',
                                                'CANCELLED' => 'Annulé'
                                            ];
                                            ?>
                                            <span class="badge bg-<?= $statusColors[$ticket['status']] ?? 'secondary' ?>">
                                                <?= $statusLabels[$ticket['status']] ?? $ticket['status'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <?php if ($ticket['status'] === 'WAITING'): ?>
                                                    <button type="button" class="btn btn-outline-success" 
                                                            onclick="callTicket(<?= $ticket['id'] ?>)"
                                                            title="Appeler">
                                                        <i class="fas fa-phone"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-outline-danger" 
                                                            onclick="cancelTicket(<?= $ticket['id'] ?>)"
                                                            title="Annuler">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                <?php elseif ($ticket['status'] === 'SERVING'): ?>
                                                    <button type="button" class="btn btn-outline-primary" 
                                                            onclick="completeTicket(<?= $ticket['id'] ?>)"
                                                            title="Terminer">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                <?php endif; ?>
                                                <button type="button" class="btn btn-outline-info" 
                                                        onclick="printTicket(<?= $ticket['id'] ?>)"
                                                        title="Imprimer">
                                                    <i class="fas fa-print"></i>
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
    </div>

    <!-- Onglet Points de Service -->
    <div class="tab-pane fade" id="service-points" role="tabpanel">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Type de service</th>
                                <th>Ticket actuel</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($servicePoints)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <i class="fas fa-map-marker-alt fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Aucun point de service trouvé</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($servicePoints as $point): ?>
                                    <tr>
                                        <td><?= $point['id'] ?></td>
                                        <td>
                                            <strong><?= htmlspecialchars($point['name']) ?></strong>
                                            <?php if (!empty($point['location'])): ?>
                                                <br><small class="text-muted"><?= htmlspecialchars($point['location']) ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                <?= ucfirst($point['service_type']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if (!empty($point['current_ticket'])): ?>
                                                <strong class="text-primary"><?= $point['current_ticket'] ?></strong>
                                            <?php else: ?>
                                                <span class="text-muted">Aucun</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?= $point['active'] ? 'success' : 'danger' ?>">
                                                <?= $point['active'] ? 'Actif' : 'Inactif' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn btn-outline-warning" 
                                                        onclick="editServicePoint(<?= $point['id'] ?>)"
                                                        title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-outline-<?= $point['active'] ? 'danger' : 'success' ?>" 
                                                        onclick="toggleServicePointStatus(<?= $point['id'] ?>, <?= $point['active'] ? 'false' : 'true' ?>)"
                                                        title="<?= $point['active'] ? 'Désactiver' : 'Activer' ?>">
                                                    <i class="fas fa-<?= $point['active'] ? 'pause' : 'play' ?>"></i>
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
    </div>
</div>

<!-- Modal Émettre Ticket -->
<div class="modal fade" id="issueTicketModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-ticket-alt me-2"></i>
                    Émettre un Ticket
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="issueTicketForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="patient_id" class="form-label">Patient *</label>
                            <select class="form-select" id="patient_id" name="patient_id" required>
                                <option value="">Sélectionner un patient...</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="service_type" class="form-label">Type de service *</label>
                            <select class="form-select" id="service_type" name="service_type" required>
                                <option value="">Sélectionner...</option>
                                <option value="consultation">Consultation</option>
                                <option value="laboratory">Laboratoire</option>
                                <option value="radiology">Radiologie</option>
                                <option value="pharmacy">Pharmacie</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="priority" class="form-label">Priorité</label>
                            <select class="form-select" id="priority" name="priority">
                                <option value="NORMAL">Normale</option>
                                <option value="URGENT">Urgente</option>
                                <option value="EMERGENCY">Urgence</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="2" 
                                      placeholder="Notes additionnelles..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-ticket-alt me-2"></i>
                        Émettre le Ticket
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Créer Point de Service -->
<div class="modal fade" id="createServicePointModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-map-marker-alt me-2"></i>
                    Nouveau Point de Service
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="createServicePointForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="point_name" class="form-label">Nom *</label>
                            <input type="text" class="form-control" id="point_name" name="name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="point_service_type" class="form-label">Type de service *</label>
                            <select class="form-select" id="point_service_type" name="service_type" required>
                                <option value="">Sélectionner...</option>
                                <option value="consultation">Consultation</option>
                                <option value="laboratory">Laboratoire</option>
                                <option value="radiology">Radiologie</option>
                                <option value="pharmacy">Pharmacie</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="location" class="form-label">Emplacement</label>
                            <input type="text" class="form-control" id="location" name="location" 
                                   placeholder="Ex: Rez-de-chaussée, Salle 101">
                        </div>
                        <div class="col-12">
                            <label for="point_description" class="form-label">Description</label>
                            <textarea class="form-control" id="point_description" name="description" rows="2"></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="point_active" name="active" checked>
                                <label class="form-check-label" for="point_active">
                                    Point de service actif
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>
                        Créer le Point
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
// Variables globales
let currentServicePoint = null;
let refreshInterval = null;

// Fonctions de gestion des tickets
function callNextTicket() {
    const servicePointId = document.getElementById('servicePointSelect').value;
    if (!servicePointId) {
        alert('Veuillez sélectionner un point de service');
        return;
    }
    
    fetch('/queue/call-next-ticket', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ service_point_id: servicePointId })
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            refreshDisplay();
        } else {
            alert('Erreur: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Une erreur est survenue');
    });
}

function callTicket(ticketId) {
    const servicePointId = document.getElementById('servicePointSelect').value;
    if (!servicePointId) {
        alert('Veuillez sélectionner un point de service');
        return;
    }
    
    fetch('/queue/call-ticket', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ 
            ticket_id: ticketId,
            service_point_id: servicePointId 
        })
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            refreshDisplay();
        } else {
            alert('Erreur: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Une erreur est survenue');
    });
}

function completeCurrentTicket() {
    const servicePointId = document.getElementById('servicePointSelect').value;
    if (!servicePointId) {
        alert('Veuillez sélectionner un point de service');
        return;
    }
    
    fetch('/queue/complete-current-ticket', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ service_point_id: servicePointId })
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            refreshDisplay();
        } else {
            alert('Erreur: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Une erreur est survenue');
    });
}

function completeTicket(ticketId) {
    if (confirm('Marquer ce ticket comme terminé ?')) {
        fetch(`/queue/complete-ticket/${ticketId}`, {
            method: 'POST'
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
    }
}

function cancelTicket(ticketId) {
    if (confirm('Annuler ce ticket ?')) {
        fetch(`/queue/cancel-ticket/${ticketId}`, {
            method: 'POST'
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
    }
}

function printTicket(ticketId) {
    window.open(`/queue/print-ticket/${ticketId}`, '_blank');
}

function refreshDisplay() {
    fetch('/queue/display-data')
    .then(response => response.json())
    .then(data => {
        // Mettre à jour l'affichage
        document.getElementById('currentTicket').textContent = data.current_ticket?.ticket_number || '---';
        document.getElementById('nextTicket').textContent = data.next_ticket?.ticket_number || '---';
        
        // Mettre à jour les files d'attente
        // Cette partie nécessiterait une mise à jour plus complexe du DOM
        console.log('Display data updated:', data);
    })
    .catch(error => {
        console.error('Erreur lors de l\'actualisation:', error);
    });
}

// Fonctions pour les points de service
function editServicePoint(id) {
    window.location.href = `/queue/service-point/edit/${id}`;
}

function toggleServicePointStatus(id, active) {
    const action = active ? 'activer' : 'désactiver';
    if (confirm(`Êtes-vous sûr de vouloir ${action} ce point de service ?`)) {
        fetch(`/queue/service-point/update-status/${id}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ active: active })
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
    }
}

// Chargement des données
document.addEventListener('DOMContentLoaded', function() {
    loadPatients();
    
    // Démarrer l'actualisation automatique de l'affichage
    startAutoRefresh();
});

function loadPatients() {
    fetch('/patients/api/list')
    .then(response => response.json())
    .then(patients => {
        const select = document.getElementById('patient_id');
        select.innerHTML = '<option value="">Sélectionner un patient...</option>';
        
        patients.forEach(patient => {
            const option = document.createElement('option');
            option.value = patient.id;
            option.textContent = `${patient.first_name} ${patient.last_name} (${patient.unique_id})`;
            select.appendChild(option);
        });
    })
    .catch(error => {
        console.error('Erreur lors du chargement des patients:', error);
    });
}

function startAutoRefresh() {
    // Actualiser l'affichage toutes les 30 secondes
    refreshInterval = setInterval(refreshDisplay, 30000);
}

function stopAutoRefresh() {
    if (refreshInterval) {
        clearInterval(refreshInterval);
        refreshInterval = null;
    }
}

// Gestion des formulaires
document.getElementById('issueTicketForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    fetch('/queue/issue-ticket', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            // Afficher le ticket émis
            alert(`Ticket émis: ${result.ticket.ticket_number}`);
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

document.getElementById('createServicePointForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    data.active = document.getElementById('point_active').checked;
    
    fetch('/queue/service-point/create', {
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

// Gérer les onglets avec l'URL
const urlParams = new URLSearchParams(window.location.search);
const activeTab = urlParams.get('tab');
if (activeTab) {
    const tabElement = document.getElementById(`${activeTab}-tab`);
    if (tabElement) {
        const tab = new bootstrap.Tab(tabElement);
        tab.show();
    }
}

// Arrêter l'actualisation automatique quand on quitte la page
window.addEventListener('beforeunload', stopAutoRefresh);
</script>
<?php
$scripts = ob_get_clean();

include __DIR__ . '/../layouts/main.php';
?>

