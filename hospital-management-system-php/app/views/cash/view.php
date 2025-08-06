<?php
$title = 'Détails Transaction - Caisse';
$pageTitle = 'Détails Transaction - Caisse';
$currentModule = 'cash';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Transaction #<?= $transaction['id'] ?></h4>
                <small class="text-muted">
                    <?= date('d/m/Y à H:i', strtotime($transaction['created_at'])) ?>
                    <?php if (!empty($transaction['reference'])): ?>
                        - Réf: <?= htmlspecialchars($transaction['reference']) ?>
                    <?php endif; ?>
                </small>
            </div>
            <div>
                <div class="btn-group">
                    <a href="/cash/edit/<?= $transaction['id'] ?>" class="btn btn-outline-primary">
                        <i class="fas fa-edit me-2"></i>
                        Modifier
                    </a>
                    <button type="button" class="btn btn-outline-secondary" onclick="printTransaction()">
                        <i class="fas fa-print me-2"></i>
                        Imprimer
                    </button>
                    <a href="/cash" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>
                        Retour
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- Informations principales -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Informations de la Transaction</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>ID Transaction:</strong></td>
                                <td><?= $transaction['id'] ?></td>
                            </tr>
                            <tr>
                                <td><strong>Type:</strong></td>
                                <td>
                                    <?php
                                    $typeLabels = [
                                        'PAYMENT' => 'Paiement',
                                        'REFUND' => 'Remboursement',
                                        'DEPOSIT' => 'Dépôt',
                                        'WITHDRAWAL' => 'Retrait'
                                    ];
                                    ?>
                                    <span class="badge bg-primary">
                                        <?= $typeLabels[$transaction['transaction_type']] ?? $transaction['transaction_type'] ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Montant:</strong></td>
                                <td>
                                    <span class="h5 text-success">
                                        <?= number_format($transaction['amount'], 0, ',', ' ') ?> FCFA
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Méthode de Paiement:</strong></td>
                                <td>
                                    <?php
                                    $methodLabels = [
                                        'CASH' => 'Espèces',
                                        'CARD' => 'Carte bancaire',
                                        'MOBILE_MONEY' => 'Mobile Money',
                                        'BANK_TRANSFER' => 'Virement bancaire',
                                        'CHECK' => 'Chèque'
                                    ];
                                    ?>
                                    <?= $methodLabels[$transaction['payment_method']] ?? $transaction['payment_method'] ?>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Statut:</strong></td>
                                <td>
                                    <?php
                                    $statusColors = [
                                        'PENDING' => 'warning',
                                        'COMPLETED' => 'success',
                                        'CANCELLED' => 'danger'
                                    ];
                                    $statusLabels = [
                                        'PENDING' => 'En attente',
                                        'COMPLETED' => 'Terminé',
                                        'CANCELLED' => 'Annulé'
                                    ];
                                    ?>
                                    <span class="badge bg-<?= $statusColors[$transaction['status']] ?? 'secondary' ?>">
                                        <?= $statusLabels[$transaction['status']] ?? $transaction['status'] ?>
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Date Transaction:</strong></td>
                                <td><?= date('d/m/Y à H:i', strtotime($transaction['transaction_date'])) ?></td>
                            </tr>
                            <?php if (!empty($transaction['reference'])): ?>
                            <tr>
                                <td><strong>Référence:</strong></td>
                                <td><?= htmlspecialchars($transaction['reference']) ?></td>
                            </tr>
                            <?php endif; ?>
                            <?php if (!empty($transaction['service_type'])): ?>
                            <tr>
                                <td><strong>Service Lié:</strong></td>
                                <td>
                                    <?php
                                    $serviceLabels = [
                                        'consultation' => 'Consultation',
                                        'laboratory' => 'Laboratoire',
                                        'radiology' => 'Radiologie',
                                        'pharmacy' => 'Pharmacie',
                                        'hospitalization' => 'Hospitalisation',
                                        'surgery' => 'Chirurgie'
                                    ];
                                    ?>
                                    <span class="badge bg-info">
                                        <?= $serviceLabels[$transaction['service_type']] ?? ucfirst($transaction['service_type']) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endif; ?>
                            <tr>
                                <td><strong>Créé le:</strong></td>
                                <td><?= date('d/m/Y à H:i', strtotime($transaction['created_at'])) ?></td>
                            </tr>
                            <?php if ($transaction['updated_at'] !== $transaction['created_at']): ?>
                            <tr>
                                <td><strong>Modifié le:</strong></td>
                                <td><?= date('d/m/Y à H:i', strtotime($transaction['updated_at'])) ?></td>
                            </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>

                <?php if (!empty($transaction['description'])): ?>
                <div class="row mt-3">
                    <div class="col-12">
                        <h6>Description</h6>
                        <div class="alert alert-light">
                            <?= nl2br(htmlspecialchars($transaction['description'])) ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Informations du patient -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">Informations du Patient</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <?php if (!empty($patient['photoPath'])): ?>
                            <img src="<?= $patient['photoPath'] ?>" alt="Photo patient" class="img-fluid rounded">
                        <?php else: ?>
                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 120px;">
                                <i class="fas fa-user fa-3x text-muted"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-9">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Nom complet:</strong></td>
                                <td><?= htmlspecialchars($patient['firstName'] . ' ' . $patient['lastName']) ?></td>
                            </tr>
                            <tr>
                                <td><strong>ID Patient:</strong></td>
                                <td><?= $patient['uniqueId'] ?></td>
                            </tr>
                            <tr>
                                <td><strong>Téléphone:</strong></td>
                                <td><?= htmlspecialchars($patient['phone'] ?? 'N/A') ?></td>
                            </tr>
                            <tr>
                                <td><strong>Email:</strong></td>
                                <td><?= htmlspecialchars($patient['email'] ?? 'N/A') ?></td>
                            </tr>
                        </table>
                        <div class="mt-2">
                            <a href="/patients/view/<?= $patient['id'] ?>" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye me-1"></i>
                                Voir le dossier patient
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Actions rapides -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Actions Rapides</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <?php if ($transaction['status'] === 'PENDING'): ?>
                        <button type="button" class="btn btn-success" onclick="completeTransaction()">
                            <i class="fas fa-check me-2"></i>
                            Marquer comme Terminé
                        </button>
                        <button type="button" class="btn btn-danger" onclick="cancelTransaction()">
                            <i class="fas fa-times me-2"></i>
                            Annuler la Transaction
                        </button>
                    <?php endif; ?>
                    
                    <?php if ($transaction['status'] === 'COMPLETED' && $transaction['transaction_type'] === 'PAYMENT'): ?>
                        <button type="button" class="btn btn-warning" onclick="createRefund()">
                            <i class="fas fa-undo me-2"></i>
                            Créer un Remboursement
                        </button>
                    <?php endif; ?>
                    
                    <button type="button" class="btn btn-outline-primary" onclick="duplicateTransaction()">
                        <i class="fas fa-copy me-2"></i>
                        Dupliquer
                    </button>
                    
                    <button type="button" class="btn btn-outline-secondary" onclick="sendReceipt()">
                        <i class="fas fa-envelope me-2"></i>
                        Envoyer Reçu
                    </button>
                </div>
            </div>
        </div>

        <!-- Historique des transactions du patient -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">Historique du Patient</h6>
            </div>
            <div class="card-body">
                <?php if (!empty($patientTransactions)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach (array_slice($patientTransactions, 0, 5) as $trans): ?>
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1">
                                            <?= number_format($trans['amount'], 0, ',', ' ') ?> FCFA
                                        </h6>
                                        <p class="mb-1 small">
                                            <?= $typeLabels[$trans['transaction_type']] ?? $trans['transaction_type'] ?>
                                        </p>
                                        <small class="text-muted">
                                            <?= date('d/m/Y', strtotime($trans['transaction_date'])) ?>
                                        </small>
                                    </div>
                                    <span class="badge bg-<?= $statusColors[$trans['status']] ?? 'secondary' ?>">
                                        <?= $statusLabels[$trans['status']] ?? $trans['status'] ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <?php if (count($patientTransactions) > 5): ?>
                        <div class="text-center mt-3">
                            <a href="/cash?patient_id=<?= $patient['id'] ?>" class="btn btn-sm btn-outline-primary">
                                Voir tout l'historique
                            </a>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="text-muted text-center">Aucune autre transaction trouvée</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">Statistiques Patient</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <h5 class="text-primary"><?= count($patientTransactions) ?></h5>
                            <small class="text-muted">Transactions</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <h5 class="text-success">
                            <?= number_format(array_sum(array_column($patientTransactions, 'amount')), 0, ',', ' ') ?>
                        </h5>
                        <small class="text-muted">Total FCFA</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function printTransaction() {
    window.print();
}

function completeTransaction() {
    if (confirm('Êtes-vous sûr de vouloir marquer cette transaction comme terminée ?')) {
        fetch(`/api/cash/complete/<?= $transaction['id'] ?>`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erreur lors de la mise à jour');
            }
        });
    }
}

function cancelTransaction() {
    if (confirm('Êtes-vous sûr de vouloir annuler cette transaction ?')) {
        fetch(`/api/cash/cancel/<?= $transaction['id'] ?>`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erreur lors de l\'annulation');
            }
        });
    }
}

function createRefund() {
    window.location.href = `/cash/create?refund_for=<?= $transaction['id'] ?>`;
}

function duplicateTransaction() {
    window.location.href = `/cash/create?duplicate=<?= $transaction['id'] ?>`;
}

function sendReceipt() {
    if (confirm('Envoyer le reçu par email au patient ?')) {
        fetch(`/api/cash/send-receipt/<?= $transaction['id'] ?>`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Reçu envoyé avec succès');
            } else {
                alert('Erreur lors de l\'envoi du reçu');
            }
        });
    }
}
</script>

<style>
@media print {
    .btn, .card-header, .navbar, .sidebar {
        display: none !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    .card-body {
        padding: 0 !important;
    }
}
</style>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>

