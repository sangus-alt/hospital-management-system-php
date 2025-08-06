<?php
$title = 'Modifier Transaction - Caisse';
$pageTitle = 'Modifier Transaction - Caisse';
$currentModule = 'cash';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Modifier la Transaction #<?= $transaction['id'] ?></h4>
                <small class="text-muted">Référence: <?= $transaction['reference'] ?? 'N/A' ?></small>
            </div>
            <div>
                <a href="/cash" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>
                    Retour à la Caisse
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Informations de la Transaction</h6>
            </div>
            <div class="card-body">
                <form id="cashTransactionForm" method="POST" action="/cash/update/<?= $transaction['id'] ?>">
                    <input type="hidden" name="_method" value="PUT">
                    
                    <div class="row">
                        <!-- Informations du patient (lecture seule) -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Patient</label>
                            <div class="alert alert-info">
                                <strong><?= htmlspecialchars($transaction['patient_name']) ?></strong><br>
                                <small>ID: <?= $transaction['patient_id'] ?></small>
                            </div>
                            <input type="hidden" name="patient_id" value="<?= $transaction['patient_id'] ?>">
                        </div>

                        <!-- Type de transaction -->
                        <div class="col-md-6 mb-3">
                            <label for="transaction_type" class="form-label">Type de Transaction <span class="text-danger">*</span></label>
                            <select class="form-select" id="transaction_type" name="transaction_type" required>
                                <option value="">Sélectionner...</option>
                                <option value="PAYMENT" <?= $transaction['transaction_type'] === 'PAYMENT' ? 'selected' : '' ?>>Paiement</option>
                                <option value="REFUND" <?= $transaction['transaction_type'] === 'REFUND' ? 'selected' : '' ?>>Remboursement</option>
                                <option value="DEPOSIT" <?= $transaction['transaction_type'] === 'DEPOSIT' ? 'selected' : '' ?>>Dépôt</option>
                                <option value="WITHDRAWAL" <?= $transaction['transaction_type'] === 'WITHDRAWAL' ? 'selected' : '' ?>>Retrait</option>
                            </select>
                        </div>

                        <!-- Montant -->
                        <div class="col-md-6 mb-3">
                            <label for="amount" class="form-label">Montant (FCFA) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="amount" name="amount" 
                                   min="0" step="0.01" value="<?= $transaction['amount'] ?>" required>
                        </div>

                        <!-- Méthode de paiement -->
                        <div class="col-md-6 mb-3">
                            <label for="payment_method" class="form-label">Méthode de Paiement <span class="text-danger">*</span></label>
                            <select class="form-select" id="payment_method" name="payment_method" required>
                                <option value="">Sélectionner...</option>
                                <option value="CASH" <?= $transaction['payment_method'] === 'CASH' ? 'selected' : '' ?>>Espèces</option>
                                <option value="CARD" <?= $transaction['payment_method'] === 'CARD' ? 'selected' : '' ?>>Carte bancaire</option>
                                <option value="MOBILE_MONEY" <?= $transaction['payment_method'] === 'MOBILE_MONEY' ? 'selected' : '' ?>>Mobile Money</option>
                                <option value="BANK_TRANSFER" <?= $transaction['payment_method'] === 'BANK_TRANSFER' ? 'selected' : '' ?>>Virement bancaire</option>
                                <option value="CHECK" <?= $transaction['payment_method'] === 'CHECK' ? 'selected' : '' ?>>Chèque</option>
                            </select>
                        </div>

                        <!-- Référence -->
                        <div class="col-md-6 mb-3">
                            <label for="reference" class="form-label">Référence</label>
                            <input type="text" class="form-control" id="reference" name="reference" 
                                   value="<?= htmlspecialchars($transaction['reference'] ?? '') ?>"
                                   placeholder="N° de transaction, chèque, etc.">
                        </div>

                        <!-- Service lié -->
                        <div class="col-md-6 mb-3">
                            <label for="service_type" class="form-label">Service Lié</label>
                            <select class="form-select" id="service_type" name="service_type">
                                <option value="">Aucun</option>
                                <option value="consultation" <?= $transaction['service_type'] === 'consultation' ? 'selected' : '' ?>>Consultation</option>
                                <option value="laboratory" <?= $transaction['service_type'] === 'laboratory' ? 'selected' : '' ?>>Laboratoire</option>
                                <option value="radiology" <?= $transaction['service_type'] === 'radiology' ? 'selected' : '' ?>>Radiologie</option>
                                <option value="pharmacy" <?= $transaction['service_type'] === 'pharmacy' ? 'selected' : '' ?>>Pharmacie</option>
                                <option value="hospitalization" <?= $transaction['service_type'] === 'hospitalization' ? 'selected' : '' ?>>Hospitalisation</option>
                                <option value="surgery" <?= $transaction['service_type'] === 'surgery' ? 'selected' : '' ?>>Chirurgie</option>
                            </select>
                        </div>

                        <!-- Description -->
                        <div class="col-12 mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3" 
                                      placeholder="Description de la transaction..."><?= htmlspecialchars($transaction['description'] ?? '') ?></textarea>
                        </div>

                        <!-- Statut -->
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Statut</label>
                            <select class="form-select" id="status" name="status">
                                <option value="PENDING" <?= $transaction['status'] === 'PENDING' ? 'selected' : '' ?>>En attente</option>
                                <option value="COMPLETED" <?= $transaction['status'] === 'COMPLETED' ? 'selected' : '' ?>>Terminé</option>
                                <option value="CANCELLED" <?= $transaction['status'] === 'CANCELLED' ? 'selected' : '' ?>>Annulé</option>
                            </select>
                        </div>

                        <!-- Date de transaction -->
                        <div class="col-md-6 mb-3">
                            <label for="transaction_date" class="form-label">Date de Transaction</label>
                            <input type="datetime-local" class="form-control" id="transaction_date" 
                                   name="transaction_date" value="<?= date('Y-m-d\TH:i', strtotime($transaction['transaction_date'])) ?>">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="/cash" class="btn btn-secondary">Annuler</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Mettre à Jour
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Historique des modifications -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Historique des Modifications</h6>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker bg-primary"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Transaction créée</h6>
                            <p class="timeline-text">
                                <?= date('d/m/Y à H:i', strtotime($transaction['created_at'])) ?>
                            </p>
                        </div>
                    </div>
                    
                    <?php if ($transaction['updated_at'] !== $transaction['created_at']): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker bg-warning"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Dernière modification</h6>
                            <p class="timeline-text">
                                <?= date('d/m/Y à H:i', strtotime($transaction['updated_at'])) ?>
                            </p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Informations supplémentaires -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">Informations Supplémentaires</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-12 mb-2">
                        <strong>ID Transaction:</strong> <?= $transaction['id'] ?>
                    </div>
                    <div class="col-12 mb-2">
                        <strong>Créé par:</strong> <?= htmlspecialchars($transaction['created_by'] ?? 'Système') ?>
                    </div>
                    <?php if (!empty($transaction['notes'])): ?>
                    <div class="col-12 mb-2">
                        <strong>Notes:</strong><br>
                        <small class="text-muted"><?= htmlspecialchars($transaction['notes']) ?></small>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mise à jour du résumé en temps réel
    const form = document.getElementById('cashTransactionForm');
    const inputs = form.querySelectorAll('input, select, textarea');
    
    inputs.forEach(input => {
        input.addEventListener('change', updateSummary);
        input.addEventListener('input', updateSummary);
    });

    function updateSummary() {
        // Logique de mise à jour du résumé si nécessaire
    }

    // Validation du formulaire
    form.addEventListener('submit', function(e) {
        const amount = document.getElementById('amount').value;
        const transactionType = document.getElementById('transaction_type').value;
        const paymentMethod = document.getElementById('payment_method').value;

        if (!amount || !transactionType || !paymentMethod) {
            e.preventDefault();
            alert('Veuillez remplir tous les champs obligatoires.');
            return false;
        }

        if (parseFloat(amount) <= 0) {
            e.preventDefault();
            alert('Le montant doit être supérieur à zéro.');
            return false;
        }
    });
});
</script>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -35px;
    top: 5px;
    width: 10px;
    height: 10px;
    border-radius: 50%;
}

.timeline-item:not(:last-child)::before {
    content: '';
    position: absolute;
    left: -31px;
    top: 15px;
    width: 2px;
    height: calc(100% + 5px);
    background-color: #dee2e6;
}

.timeline-title {
    font-size: 0.9rem;
    margin-bottom: 5px;
}

.timeline-text {
    font-size: 0.8rem;
    color: #6c757d;
    margin-bottom: 0;
}
</style>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>

