<?php
$title = 'Gestion de Caisse';
$pageTitle = 'Gestion de Caisse';
$currentModule = 'cash';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Gestion de Caisse</h4>
                <small class="text-muted">Gérez les transactions en espèces et les encaissements</small>
            </div>
            <div>
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#newTransactionModal">
                    <i class="fas fa-plus me-2"></i>
                    Nouvelle Transaction
                </button>
                <button type="button" class="btn btn-primary" onclick="closeCashRegister()">
                    <i class="fas fa-cash-register me-2"></i>
                    Fermer la Caisse
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Résumé de la caisse du jour -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= number_format($dailySummary['total_payments'] ?? 0, 0, ',', ' ') ?></h4>
                        <small>FCFA Encaissés</small>
                    </div>
                    <i class="fas fa-arrow-down fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= number_format($dailySummary['total_refunds'] ?? 0, 0, ',', ' ') ?></h4>
                        <small>FCFA Remboursés</small>
                    </div>
                    <i class="fas fa-arrow-up fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= number_format($dailySummary['net_amount'] ?? 0, 0, ',', ' ') ?></h4>
                        <small>FCFA Net</small>
                    </div>
                    <i class="fas fa-calculator fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $dailySummary['total_transactions'] ?? 0 ?></h4>
                        <small>Transactions</small>
                    </div>
                    <i class="fas fa-receipt fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Onglets de navigation -->
<ul class="nav nav-tabs mb-4" id="cashTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="transactions-tab" data-bs-toggle="tab" data-bs-target="#transactions" type="button" role="tab">
            <i class="fas fa-list me-2"></i>Transactions du Jour
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="payments-tab" data-bs-toggle="tab" data-bs-target="#payments" type="button" role="tab">
            <i class="fas fa-money-bill-wave me-2"></i>Paiements
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="reports-tab" data-bs-toggle="tab" data-bs-target="#reports" type="button" role="tab">
            <i class="fas fa-chart-bar me-2"></i>Rapports
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="reconciliation-tab" data-bs-toggle="tab" data-bs-target="#reconciliation" type="button" role="tab">
            <i class="fas fa-balance-scale me-2"></i>Rapprochement
        </button>
    </li>
</ul>

<div class="tab-content" id="cashTabContent">
    <!-- Onglet Transactions -->
    <div class="tab-pane fade show active" id="transactions" role="tabpanel">
        <!-- Filtres -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label for="search" class="form-label">Rechercher</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               placeholder="N° transaction, patient..." value="<?= $_GET['search'] ?? '' ?>">
                    </div>
                    <div class="col-md-2">
                        <label for="transaction_type" class="form-label">Type</label>
                        <select class="form-select" id="transaction_type" name="transaction_type">
                            <option value="">Tous</option>
                            <option value="PAYMENT" <?= ($_GET['transaction_type'] ?? '') === 'PAYMENT' ? 'selected' : '' ?>>Paiement</option>
                            <option value="REFUND" <?= ($_GET['transaction_type'] ?? '') === 'REFUND' ? 'selected' : '' ?>>Remboursement</option>
                            <option value="ADVANCE" <?= ($_GET['transaction_type'] ?? '') === 'ADVANCE' ? 'selected' : '' ?>>Avance</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="payment_method" class="form-label">Méthode</label>
                        <select class="form-select" id="payment_method" name="payment_method">
                            <option value="">Toutes</option>
                            <option value="CASH" <?= ($_GET['payment_method'] ?? '') === 'CASH' ? 'selected' : '' ?>>Espèces</option>
                            <option value="CARD" <?= ($_GET['payment_method'] ?? '') === 'CARD' ? 'selected' : '' ?>>Carte</option>
                            <option value="MOBILE" <?= ($_GET['payment_method'] ?? '') === 'MOBILE' ? 'selected' : '' ?>>Mobile Money</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="date_filter" class="form-label">Date</label>
                        <input type="date" class="form-control" id="date_filter" name="date_filter" 
                               value="<?= $_GET['date_filter'] ?? date('Y-m-d') ?>">
                    </div>
                    <div class="col-md-2">
                        <label for="amount_min" class="form-label">Montant min</label>
                        <input type="number" class="form-control" id="amount_min" name="amount_min" 
                               placeholder="0" value="<?= $_GET['amount_min'] ?? '' ?>">
                    </div>
                    <div class="col-md-1">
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

        <!-- Liste des transactions -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>N° Transaction</th>
                                <th>Date/Heure</th>
                                <th>Patient</th>
                                <th>Type</th>
                                <th>Méthode</th>
                                <th>Montant</th>
                                <th>Caissier</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($cashTransactions)): ?>
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <i class="fas fa-cash-register fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Aucune transaction trouvée</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($cashTransactions as $transaction): ?>
                                    <tr>
                                        <td>
                                            <strong class="text-primary"><?= $transaction['transaction_number'] ?? 'TXN-' . $transaction['id'] ?></strong>
                                            <br><small class="text-muted">ID: <?= $transaction['id'] ?></small>
                                        </td>
                                        <td>
                                            <strong><?= date('d/m/Y', strtotime($transaction['transaction_date'])) ?></strong>
                                            <br><small class="text-muted"><?= date('H:i:s', strtotime($transaction['transaction_date'])) ?></small>
                                        </td>
                                        <td>
                                            <?php if (!empty($transaction['patient_name'])): ?>
                                                <strong><?= htmlspecialchars($transaction['patient_name']) ?></strong>
                                                <br><small class="text-muted">ID: <?= $transaction['patient_id'] ?></small>
                                            <?php else: ?>
                                                <span class="text-muted">N/A</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php
                                            $typeColors = [
                                                'PAYMENT' => 'success',
                                                'REFUND' => 'danger',
                                                'ADVANCE' => 'info'
                                            ];
                                            $typeLabels = [
                                                'PAYMENT' => 'Paiement',
                                                'REFUND' => 'Remboursement',
                                                'ADVANCE' => 'Avance'
                                            ];
                                            ?>
                                            <span class="badge bg-<?= $typeColors[$transaction['transaction_type']] ?? 'secondary' ?>">
                                                <?= $typeLabels[$transaction['transaction_type']] ?? $transaction['transaction_type'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php
                                            $methodIcons = [
                                                'CASH' => 'fas fa-money-bill-wave',
                                                'CARD' => 'fas fa-credit-card',
                                                'MOBILE' => 'fas fa-mobile-alt',
                                                'TRANSFER' => 'fas fa-exchange-alt'
                                            ];
                                            $methodLabels = [
                                                'CASH' => 'Espèces',
                                                'CARD' => 'Carte',
                                                'MOBILE' => 'Mobile Money',
                                                'TRANSFER' => 'Virement'
                                            ];
                                            ?>
                                            <i class="<?= $methodIcons[$transaction['payment_method']] ?? 'fas fa-question' ?> me-1"></i>
                                            <?= $methodLabels[$transaction['payment_method']] ?? $transaction['payment_method'] ?>
                                            <?php if (!empty($transaction['reference'])): ?>
                                                <br><small class="text-muted">Réf: <?= htmlspecialchars($transaction['reference']) ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong class="text-<?= $transaction['transaction_type'] === 'PAYMENT' ? 'success' : 'danger' ?>">
                                                <?= $transaction['transaction_type'] === 'REFUND' ? '-' : '' ?><?= number_format($transaction['amount'], 0, ',', ' ') ?> FCFA
                                            </strong>
                                            <?php if (!empty($transaction['invoice_id'])): ?>
                                                <br><small class="text-muted">Facture: <?= $transaction['invoice_number'] ?? $transaction['invoice_id'] ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong><?= htmlspecialchars($transaction['cashier_name'] ?? 'N/A') ?></strong>
                                            <?php if (!empty($transaction['cashier_id'])): ?>
                                                <br><small class="text-muted">ID: <?= $transaction['cashier_id'] ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn btn-outline-primary" 
                                                        onclick="viewTransaction(<?= $transaction['id'] ?>)"
                                                        title="Voir les détails">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button type="button" class="btn btn-outline-info" 
                                                        onclick="printReceipt(<?= $transaction['id'] ?>)"
                                                        title="Imprimer reçu">
                                                    <i class="fas fa-print"></i>
                                                </button>
                                                <?php if ($transaction['transaction_type'] === 'PAYMENT' && $transaction['payment_method'] === 'CASH'): ?>
                                                    <button type="button" class="btn btn-outline-warning" 
                                                            onclick="refundTransaction(<?= $transaction['id'] ?>)"
                                                            title="Rembourser">
                                                        <i class="fas fa-undo"></i>
                                                    </button>
                                                <?php endif; ?>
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

    <!-- Onglet Paiements -->
    <div class="tab-pane fade" id="payments" role="tabpanel">
        <div class="card">
            <div class="card-body">
                <h5>Paiements en attente</h5>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Facture</th>
                                <th>Patient</th>
                                <th>Montant dû</th>
                                <th>Date d'échéance</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pendingPayments ?? [] as $payment): ?>
                                <tr>
                                    <td>
                                        <strong><?= $payment['invoice_number'] ?></strong>
                                        <br><small class="text-muted">ID: <?= $payment['invoice_id'] ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($payment['patient_name']) ?></td>
                                    <td>
                                        <strong class="text-danger"><?= number_format($payment['amount_due'], 0, ',', ' ') ?> FCFA</strong>
                                    </td>
                                    <td>
                                        <?= date('d/m/Y', strtotime($payment['due_date'])) ?>
                                        <?php if (strtotime($payment['due_date']) < time()): ?>
                                            <br><span class="badge bg-danger">En retard</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-success" onclick="processPayment(<?= $payment['invoice_id'] ?>)">
                                            <i class="fas fa-money-bill-wave me-1"></i>Encaisser
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Onglet Rapports -->
    <div class="tab-pane fade" id="reports" role="tabpanel">
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5>Rapport Journalier</h5>
                        <canvas id="dailyChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5>Méthodes de Paiement</h5>
                        <canvas id="paymentMethodChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Onglet Rapprochement -->
    <div class="tab-pane fade" id="reconciliation" role="tabpanel">
        <div class="card">
            <div class="card-body">
                <h5>Rapprochement de Caisse</h5>
                <form id="reconciliationForm" class="row g-3">
                    <div class="col-md-4">
                        <label for="expected_cash" class="form-label">Espèces attendues</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="expected_cash" name="expected_cash" 
                                   value="<?= $dailySummary['cash_expected'] ?? 0 ?>" readonly>
                            <span class="input-group-text">FCFA</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="actual_cash" class="form-label">Espèces comptées *</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="actual_cash" name="actual_cash" required>
                            <span class="input-group-text">FCFA</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="difference" class="form-label">Différence</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="difference" name="difference" readonly>
                            <span class="input-group-text">FCFA</span>
                        </div>
                    </div>
                    <div class="col-12">
                        <label for="reconciliation_notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="reconciliation_notes" name="reconciliation_notes" rows="3"></textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-check me-2"></i>
                            Valider le Rapprochement
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Nouvelle Transaction -->
<div class="modal fade" id="newTransactionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-plus me-2"></i>
                    Nouvelle Transaction
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="newTransactionForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="transaction_type" class="form-label">Type de transaction *</label>
                            <select class="form-select" id="transaction_type" name="transaction_type" required>
                                <option value="">Sélectionner...</option>
                                <option value="PAYMENT">Paiement</option>
                                <option value="REFUND">Remboursement</option>
                                <option value="ADVANCE">Avance</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="payment_method" class="form-label">Méthode de paiement *</label>
                            <select class="form-select" id="payment_method" name="payment_method" required>
                                <option value="">Sélectionner...</option>
                                <option value="CASH">Espèces</option>
                                <option value="CARD">Carte bancaire</option>
                                <option value="MOBILE">Mobile Money</option>
                                <option value="TRANSFER">Virement</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="amount" class="form-label">Montant *</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="amount" name="amount" 
                                       min="0" step="0.01" required>
                                <span class="input-group-text">FCFA</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="patient_id" class="form-label">Patient</label>
                            <select class="form-select" id="patient_id" name="patient_id">
                                <option value="">Sélectionner...</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="reference" class="form-label">Référence</label>
                            <input type="text" class="form-control" id="reference" name="reference" 
                                   placeholder="N° de transaction, chèque, etc.">
                        </div>
                        <div class="col-12">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">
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
// Fonctions principales
function viewTransaction(id) {
    window.location.href = `/cash/transaction/${id}`;
}

function printReceipt(id) {
    window.open(`/cash/receipt/${id}`, '_blank');
}

function refundTransaction(id) {
    if (confirm('Êtes-vous sûr de vouloir rembourser cette transaction ?')) {
        fetch(`/cash/refund/${id}`, {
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

function processPayment(invoiceId) {
    window.location.href = `/cash/payment?invoice_id=${invoiceId}`;
}

function closeCashRegister() {
    if (confirm('Fermer la caisse pour la journée ?')) {
        window.location.href = '/cash/close-register';
    }
}

// Calcul automatique de la différence
document.getElementById('actual_cash').addEventListener('input', function() {
    const expected = parseFloat(document.getElementById('expected_cash').value) || 0;
    const actual = parseFloat(this.value) || 0;
    const difference = actual - expected;
    
    document.getElementById('difference').value = difference;
    
    // Changer la couleur selon la différence
    const diffField = document.getElementById('difference');
    if (difference > 0) {
        diffField.className = 'form-control text-success';
    } else if (difference < 0) {
        diffField.className = 'form-control text-danger';
    } else {
        diffField.className = 'form-control';
    }
});

// Chargement des données
document.addEventListener('DOMContentLoaded', function() {
    loadPatients();
});

function loadPatients() {
    fetch('/patients/api/list')
    .then(response => response.json())
    .then(patients => {
        const select = document.getElementById('patient_id');
        select.innerHTML = '<option value="">Sélectionner...</option>';
        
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

// Gestion des formulaires
document.getElementById('newTransactionForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    fetch('/cash/transaction/create', {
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

document.getElementById('reconciliationForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    fetch('/cash/reconciliation', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            alert('Rapprochement validé avec succès');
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

