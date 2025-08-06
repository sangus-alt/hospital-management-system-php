<?php
$title = 'Facture #' . ($invoice['invoice_number'] ?? $invoice['id'] ?? 'N/A');
$pageTitle = 'Détail Facture';
$currentModule = 'facturation';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Facture #<?= htmlspecialchars($invoice['invoice_number'] ?? $invoice['id'] ?? 'N/A') ?></h4>
                <small class="text-muted">Détails de la facture</small>
            </div>
            <div>
                <a href="/facturation" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour à la liste
                </a>
                <button type="button" class="btn btn-primary" onclick="printInvoice()">
                    <i class="fas fa-print me-2"></i>Imprimer
                </button>
                <button type="button" class="btn btn-success" onclick="downloadPDF()">
                    <i class="fas fa-download me-2"></i>PDF
                </button>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-file-invoice me-2"></i>
                    Détails de la Facture
                </h5>
                <span class="badge bg-<?= getStatusColor($invoice['payment_status'] ?? 'PENDING') ?> fs-6">
                    <?= getStatusText($invoice['payment_status'] ?? 'PENDING') ?>
                </span>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted">Informations Patient</h6>
                        <p class="mb-1"><strong><?= htmlspecialchars(($patient['first_name'] ?? '') . ' ' . ($patient['last_name'] ?? '')) ?></strong></p>
                        <p class="mb-1">ID: <?= htmlspecialchars($patient['unique_id'] ?? $patient['id'] ?? 'N/A') ?></p>
                        <p class="mb-1">Tél: <?= htmlspecialchars($patient['phone'] ?? 'N/A') ?></p>
                        <p class="mb-0">Email: <?= htmlspecialchars($patient['email'] ?? 'N/A') ?></p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Informations Facture</h6>
                        <p class="mb-1"><strong>Date:</strong> <?= date('d/m/Y', strtotime($invoice['invoice_date'] ?? 'now')) ?></p>
                        <p class="mb-1"><strong>Échéance:</strong> <?= date('d/m/Y', strtotime($invoice['due_date'] ?? 'now')) ?></p>
                        <p class="mb-1"><strong>Créée le:</strong> <?= date('d/m/Y H:i', strtotime($invoice['created_at'] ?? 'now')) ?></p>
                        <?php if (!empty($invoice['description'])): ?>
                            <p class="mb-0"><strong>Description:</strong> <?= htmlspecialchars($invoice['description']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <h6 class="text-muted mb-3">Articles de la Facture</h6>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Article</th>
                                <th class="text-center">Quantité</th>
                                <th class="text-end">Prix Unitaire</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($invoiceItems)): ?>
                                <?php foreach ($invoiceItems as $item): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($item['name'] ?? 'Article') ?></td>
                                        <td class="text-center"><?= $item['quantity'] ?? 1 ?></td>
                                        <td class="text-end"><?= number_format($item['unit_price'] ?? 0, 2) ?> XAF</td>
                                        <td class="text-end"><?= number_format($item['total_price'] ?? 0, 2) ?> XAF</td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Aucun article dans cette facture</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6 offset-md-6">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Sous-total:</span>
                            <span><?= number_format($invoice['total_amount'] ?? 0, 2) ?> XAF</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Taxe:</span>
                            <span><?= number_format($invoice['tax_amount'] ?? 0, 2) ?> XAF</span>
                        </div>
                        <?php if (!empty($invoice['insurance_amount']) && $invoice['insurance_amount'] > 0): ?>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Montant Assurance:</span>
                                <span class="text-success"><?= number_format($invoice['insurance_amount'], 2) ?> XAF</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <strong>Montant Patient:</strong>
                                <strong class="text-primary"><?= number_format($invoice['patient_amount'] ?? 0, 2) ?> XAF</strong>
                            </div>
                        <?php endif; ?>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <h4>Total:</h4>
                            <h4 class="text-primary"><?= number_format($invoice['total_amount'] ?? 0, 2) ?> XAF</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Actions -->
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0">Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <?php if (($invoice['payment_status'] ?? 'PENDING') === 'PENDING'): ?>
                        <button class="btn btn-success" onclick="markAsPaid(<?= $invoice['id'] ?? 0 ?>)">
                            <i class="fas fa-check me-2"></i>Marquer comme Payée
                        </button>
                        <button class="btn btn-warning" onclick="markAsPartial(<?= $invoice['id'] ?? 0 ?>)">
                            <i class="fas fa-clock me-2"></i>Paiement Partiel
                        </button>
                    <?php endif; ?>
                    
                    <button class="btn btn-outline-primary" onclick="editInvoice(<?= $invoice['id'] ?? 0 ?>)">
                        <i class="fas fa-edit me-2"></i>Modifier
                    </button>
                    <button class="btn btn-outline-info" onclick="duplicateInvoice(<?= $invoice['id'] ?? 0 ?>)">
                        <i class="fas fa-copy me-2"></i>Dupliquer
                    </button>
                    <button class="btn btn-outline-danger" onclick="cancelInvoice(<?= $invoice['id'] ?? 0 ?>)">
                        <i class="fas fa-times me-2"></i>Annuler
                    </button>
                </div>
            </div>
        </div>

        <!-- Informations Assurance -->
        <?php if (!empty($patientInsurance)): ?>
            <div class="card mb-3">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-shield-alt me-2"></i>
                        Assurance Patient
                    </h6>
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong><?= htmlspecialchars($patientInsurance['insurance_name'] ?? 'N/A') ?></strong></p>
                    <p class="mb-1">Police: <?= htmlspecialchars($patientInsurance['policy_number'] ?? 'N/A') ?></p>
                    <p class="mb-1">Couverture: <?= $patientInsurance['coverage_percentage'] ?? 0 ?>%</p>
                    <p class="mb-0">
                        <span class="badge bg-<?= (strtotime($patientInsurance['valid_until'] ?? 'now') > time()) ? 'success' : 'danger' ?>">
                            <?= (strtotime($patientInsurance['valid_until'] ?? 'now') > time()) ? 'Active' : 'Expirée' ?>
                        </span>
                    </p>
                </div>
            </div>
        <?php endif; ?>

        <!-- Historique des Paiements -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-history me-2"></i>
                    Historique des Paiements
                </h6>
            </div>
            <div class="card-body">
                <?php if (!empty($paymentHistory)): ?>
                    <?php foreach ($paymentHistory as $payment): ?>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <small class="text-muted"><?= date('d/m/Y', strtotime($payment['payment_date'])) ?></small>
                                <br>
                                <span class="badge bg-success"><?= htmlspecialchars($payment['payment_method'] ?? 'Espèces') ?></span>
                            </div>
                            <strong><?= number_format($payment['amount'] ?? 0, 2) ?> XAF</strong>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted mb-0">Aucun paiement enregistré</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Paiement Partiel -->
<div class="modal fade" id="partialPaymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-money-bill-wave me-2"></i>
                    Paiement Partiel
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="partialPaymentForm">
                <input type="hidden" name="invoice_id" value="<?= $invoice['id'] ?? 0 ?>">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="payment_amount" class="form-label">Montant du Paiement *</label>
                            <input type="number" class="form-control" id="payment_amount" name="payment_amount" min="0" step="0.01" required>
                            <small class="text-muted">Montant restant: <?= number_format(($invoice['patient_amount'] ?? $invoice['total_amount']) ?? 0, 2) ?> XAF</small>
                        </div>
                        <div class="col-12">
                            <label for="payment_method" class="form-label">Méthode de Paiement *</label>
                            <select class="form-select" id="payment_method" name="payment_method" required>
                                <option value="CASH">Espèces</option>
                                <option value="CARD">Carte</option>
                                <option value="TRANSFER">Virement</option>
                                <option value="MOBILE">Mobile Money</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="payment_notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="payment_notes" name="payment_notes" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-2"></i>Enregistrer Paiement
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();

// Fonctions helper
function getStatusColor($status) {
    switch ($status) {
        case 'PAID': return 'success';
        case 'PARTIAL': return 'warning';
        case 'CANCELLED': return 'danger';
        default: return 'secondary';
    }
}

function getStatusText($status) {
    switch ($status) {
        case 'PAID': return 'Payée';
        case 'PARTIAL': return 'Partielle';
        case 'CANCELLED': return 'Annulée';
        default: return 'En attente';
    }
}

ob_start();
?>
<script>
function markAsPaid(invoiceId) {
    if (confirm('Marquer cette facture comme entièrement payée ?')) {
        updateInvoiceStatus(invoiceId, 'PAID');
    }
}

function markAsPartial(invoiceId) {
    const modal = new bootstrap.Modal(document.getElementById('partialPaymentModal'));
    modal.show();
}

function cancelInvoice(invoiceId) {
    if (confirm('Êtes-vous sûr de vouloir annuler cette facture ?')) {
        updateInvoiceStatus(invoiceId, 'CANCELLED');
    }
}

function updateInvoiceStatus(invoiceId, status) {
    fetch(`/facturation/update-status/${invoiceId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ status: status })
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

function editInvoice(invoiceId) {
    window.location.href = `/facturation/edit/${invoiceId}`;
}

function duplicateInvoice(invoiceId) {
    if (confirm('Créer une nouvelle facture basée sur celle-ci ?')) {
        window.location.href = `/facturation/duplicate/${invoiceId}`;
    }
}

function printInvoice() {
    window.print();
}

function downloadPDF() {
    window.open(`/facturation/pdf/<?= $invoice['id'] ?? 0 ?>`, '_blank');
}

// Gestion du formulaire de paiement partiel
document.getElementById('partialPaymentForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    fetch('/facturation/add-payment', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            alert('Paiement enregistré avec succès!');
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

<style>
@media print {
    .btn, .card-header, .modal, .no-print {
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
$scripts = ob_get_clean();

include __DIR__ . '/../layouts/main.php';
?>

