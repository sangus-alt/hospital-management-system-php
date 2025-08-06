<?php
$title = 'Gestion de la Facturation';
$pageTitle = 'Gestion de la Facturation';
$currentModule = 'facturation';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Gestion de la Facturation</h4>
                <small class="text-muted">Gérez les factures et les paiements</small>
            </div>
            <div>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createInvoiceModal">
                    <i class="fas fa-plus me-2"></i>
                    Nouvelle Facture
                </button>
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
                        <h4 class="mb-0"><?= number_format($stats['pending_amount'] ?? 0, 0, ',', ' ') ?></h4>
                        <small>FCFA en attente</small>
                    </div>
                    <i class="fas fa-hourglass-half fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= number_format($stats['paid_amount'] ?? 0, 0, ',', ' ') ?></h4>
                        <small>FCFA payés</small>
                    </div>
                    <i class="fas fa-check-circle fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['overdue_count'] ?? 0 ?></h4>
                        <small>Factures en retard</small>
                    </div>
                    <i class="fas fa-exclamation-triangle fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $stats['total_invoices'] ?? 0 ?></h4>
                        <small>Total factures</small>
                    </div>
                    <i class="fas fa-file-invoice-dollar fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filtres et recherche -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label for="search" class="form-label">Rechercher</label>
                <input type="text" class="form-control" id="search" name="search" 
                       placeholder="N° facture, patient..." value="<?= $_GET['search'] ?? '' ?>">
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Statut</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Tous</option>
                    <option value="PENDING" <?= ($_GET['status'] ?? '') === 'PENDING' ? 'selected' : '' ?>>En attente</option>
                    <option value="PAID" <?= ($_GET['status'] ?? '') === 'PAID' ? 'selected' : '' ?>>Payée</option>
                    <option value="PARTIAL" <?= ($_GET['status'] ?? '') === 'PARTIAL' ? 'selected' : '' ?>>Partiellement payée</option>
                    <option value="OVERDUE" <?= ($_GET['status'] ?? '') === 'OVERDUE' ? 'selected' : '' ?>>En retard</option>
                    <option value="CANCELLED" <?= ($_GET['status'] ?? '') === 'CANCELLED' ? 'selected' : '' ?>>Annulée</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="date_from" class="form-label">Du</label>
                <input type="date" class="form-control" id="date_from" name="date_from" 
                       value="<?= $_GET['date_from'] ?? '' ?>">
            </div>
            <div class="col-md-2">
                <label for="date_to" class="form-label">Au</label>
                <input type="date" class="form-control" id="date_to" name="date_to" 
                       value="<?= $_GET['date_to'] ?? '' ?>">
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

<!-- Liste des factures -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>N° Facture</th>
                        <th>Patient</th>
                        <th>Date</th>
                        <th>Montant Total</th>
                        <th>Montant Patient</th>
                        <th>Assurance</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($invoices)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="fas fa-file-invoice-dollar fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Aucune facture trouvée</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($invoices as $invoice): ?>
                            <tr>
                                <td>
                                    <strong><?= $invoice['invoice_number'] ?></strong>
                                    <br><small class="text-muted">ID: <?= $invoice['id'] ?></small>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($invoice['patient_name']) ?></strong>
                                    <br><small class="text-muted">ID: <?= $invoice['patient_id'] ?></small>
                                </td>
                                <td>
                                    <strong><?= date('d/m/Y', strtotime($invoice['invoice_date'])) ?></strong>
                                    <br><small class="text-muted">Échéance: <?= date('d/m/Y', strtotime($invoice['due_date'])) ?></small>
                                </td>
                                <td>
                                    <strong class="text-primary"><?= number_format($invoice['total_amount'], 0, ',', ' ') ?> FCFA</strong>
                                </td>
                                <td>
                                    <strong><?= number_format($invoice['patient_amount'], 0, ',', ' ') ?> FCFA</strong>
                                </td>
                                <td>
                                    <?php if ($invoice['insurance_amount'] > 0): ?>
                                        <strong class="text-info"><?= number_format($invoice['insurance_amount'], 0, ',', ' ') ?> FCFA</strong>
                                        <br><small class="text-muted"><?= htmlspecialchars($invoice['insurance_name'] ?? 'Assurance') ?></small>
                                    <?php else: ?>
                                        <span class="text-muted">Aucune</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $statusColors = [
                                        'PENDING' => 'warning',
                                        'PAID' => 'success',
                                        'PARTIAL' => 'info',
                                        'OVERDUE' => 'danger',
                                        'CANCELLED' => 'secondary'
                                    ];
                                    $statusLabels = [
                                        'PENDING' => 'En attente',
                                        'PAID' => 'Payée',
                                        'PARTIAL' => 'Partielle',
                                        'OVERDUE' => 'En retard',
                                        'CANCELLED' => 'Annulée'
                                    ];
                                    ?>
                                    <span class="badge bg-<?= $statusColors[$invoice['payment_status']] ?? 'secondary' ?>">
                                        <?= $statusLabels[$invoice['payment_status']] ?? $invoice['payment_status'] ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-primary" 
                                                onclick="viewInvoice(<?= $invoice['id'] ?>)"
                                                title="Voir les détails">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <?php if ($invoice['payment_status'] !== 'PAID'): ?>
                                            <button type="button" class="btn btn-outline-success" 
                                                    onclick="recordPayment(<?= $invoice['id'] ?>)"
                                                    title="Enregistrer paiement">
                                                <i class="fas fa-money-bill-wave"></i>
                                            </button>
                                        <?php endif; ?>
                                        <button type="button" class="btn btn-outline-info" 
                                                onclick="printInvoice(<?= $invoice['id'] ?>)"
                                                title="Imprimer">
                                            <i class="fas fa-print"></i>
                                        </button>
                                        <?php if ($invoice['payment_status'] === 'PENDING'): ?>
                                            <button type="button" class="btn btn-outline-warning" 
                                                    onclick="editInvoice(<?= $invoice['id'] ?>)"
                                                    title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        <?php endif; ?>
                                        <button type="button" class="btn btn-outline-secondary" 
                                                onclick="sendInvoice(<?= $invoice['id'] ?>)"
                                                title="Envoyer par email">
                                            <i class="fas fa-envelope"></i>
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

<!-- Modal Création Facture -->
<div class="modal fade" id="createInvoiceModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-file-invoice-dollar me-2"></i>
                    Nouvelle Facture
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="createInvoiceForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <!-- Informations de base -->
                        <div class="col-md-6">
                            <label for="patient_id" class="form-label">Patient *</label>
                            <select class="form-select" id="patient_id" name="patient_id" required>
                                <option value="">Sélectionner un patient...</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="invoice_date" class="form-label">Date de facture *</label>
                            <input type="date" class="form-control" id="invoice_date" name="invoice_date" required>
                        </div>
                        <div class="col-md-6">
                            <label for="due_date" class="form-label">Date d'échéance</label>
                            <input type="date" class="form-control" id="due_date" name="due_date">
                        </div>
                        <div class="col-md-6">
                            <label for="consultation_id" class="form-label">Consultation liée</label>
                            <select class="form-select" id="consultation_id" name="consultation_id">
                                <option value="">Aucune consultation spécifique</option>
                            </select>
                        </div>
                        
                        <!-- Assurance -->
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="has_insurance" name="has_insurance">
                                <label class="form-check-label" for="has_insurance">
                                    Le patient a une assurance
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6" id="insurance_section" style="display: none;">
                            <label for="insurance_id" class="form-label">Assurance</label>
                            <select class="form-select" id="insurance_id" name="insurance_id">
                                <option value="">Sélectionner une assurance...</option>
                            </select>
                        </div>
                        <div class="col-md-6" id="coverage_section" style="display: none;">
                            <label for="coverage_rate" class="form-label">Taux de couverture (%)</label>
                            <input type="number" class="form-control" id="coverage_rate" name="coverage_rate" 
                                   min="0" max="100" step="0.01">
                        </div>
                        
                        <!-- Articles de la facture -->
                        <div class="col-12">
                            <hr>
                            <h6>Articles de la facture</h6>
                            <div class="table-responsive">
                                <table class="table table-sm" id="invoiceItemsTable">
                                    <thead>
                                        <tr>
                                            <th>Description</th>
                                            <th>Quantité</th>
                                            <th>Prix unitaire</th>
                                            <th>Total</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <input type="text" class="form-control form-control-sm" 
                                                       name="items[0][description]" placeholder="Description de l'article" required>
                                            </td>
                                            <td>
                                                <input type="number" class="form-control form-control-sm quantity-input" 
                                                       name="items[0][quantity]" min="1" value="1" required>
                                            </td>
                                            <td>
                                                <input type="number" class="form-control form-control-sm price-input" 
                                                       name="items[0][unit_price]" min="0" step="0.01" required>
                                            </td>
                                            <td>
                                                <span class="total-price">0</span> FCFA
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeInvoiceItem(this)">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                            <td><strong><span id="invoiceTotal">0</span> FCFA</strong></td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addInvoiceItem()">
                                <i class="fas fa-plus me-1"></i>
                                Ajouter un article
                            </button>
                        </div>
                        
                        <!-- Notes -->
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
                        <i class="fas fa-save me-2"></i>
                        Créer la Facture
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Enregistrer Paiement -->
<div class="modal fade" id="recordPaymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-money-bill-wave me-2"></i>
                    Enregistrer un Paiement
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="recordPaymentForm">
                <input type="hidden" id="payment_invoice_id" name="invoice_id">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="alert alert-info">
                                <strong>Facture:</strong> <span id="payment_invoice_number"></span><br>
                                <strong>Montant dû:</strong> <span id="payment_amount_due"></span> FCFA
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="payment_amount" class="form-label">Montant payé *</label>
                            <input type="number" class="form-control" id="payment_amount" name="amount" 
                                   min="0" step="0.01" required>
                        </div>
                        <div class="col-md-6">
                            <label for="payment_method" class="form-label">Méthode de paiement *</label>
                            <select class="form-select" id="payment_method" name="payment_method" required>
                                <option value="">Sélectionner...</option>
                                <option value="CASH">Espèces</option>
                                <option value="CARD">Carte bancaire</option>
                                <option value="TRANSFER">Virement</option>
                                <option value="CHECK">Chèque</option>
                                <option value="MOBILE">Mobile Money</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="payment_reference" class="form-label">Référence de paiement</label>
                            <input type="text" class="form-control" id="payment_reference" name="reference" 
                                   placeholder="N° de transaction, chèque, etc.">
                        </div>
                        <div class="col-12">
                            <label for="payment_notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="payment_notes" name="notes" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check me-2"></i>
                        Enregistrer le Paiement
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
let itemCounter = 1;

// Fonctions principales
function viewInvoice(id) {
    window.location.href = `/facturation/view/${id}`;
}

function editInvoice(id) {
    window.location.href = `/facturation/edit/${id}`;
}

function printInvoice(id) {
    window.open(`/facturation/print/${id}`, '_blank');
}

function sendInvoice(id) {
    if (confirm('Envoyer cette facture par email au patient ?')) {
        fetch(`/facturation/send-email/${id}`, {
            method: 'POST'
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                alert('Facture envoyée avec succès');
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

function recordPayment(invoiceId) {
    // Charger les détails de la facture
    fetch(`/facturation/api/invoice/${invoiceId}`)
    .then(response => response.json())
    .then(invoice => {
        document.getElementById('payment_invoice_id').value = invoice.id;
        document.getElementById('payment_invoice_number').textContent = invoice.invoice_number;
        document.getElementById('payment_amount_due').textContent = new Intl.NumberFormat('fr-FR').format(invoice.patient_amount);
        document.getElementById('payment_amount').value = invoice.patient_amount;
        
        const modal = new bootstrap.Modal(document.getElementById('recordPaymentModal'));
        modal.show();
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors du chargement des détails de la facture');
    });
}

// Gestion des articles de facture
function addInvoiceItem() {
    const tbody = document.querySelector('#invoiceItemsTable tbody');
    const newRow = document.createElement('tr');
    newRow.innerHTML = `
        <td>
            <input type="text" class="form-control form-control-sm" 
                   name="items[${itemCounter}][description]" placeholder="Description de l'article" required>
        </td>
        <td>
            <input type="number" class="form-control form-control-sm quantity-input" 
                   name="items[${itemCounter}][quantity]" min="1" value="1" required>
        </td>
        <td>
            <input type="number" class="form-control form-control-sm price-input" 
                   name="items[${itemCounter}][unit_price]" min="0" step="0.01" required>
        </td>
        <td>
            <span class="total-price">0</span> FCFA
        </td>
        <td>
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeInvoiceItem(this)">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    `;
    tbody.appendChild(newRow);
    itemCounter++;
    
    // Ajouter les event listeners pour les nouveaux champs
    addItemEventListeners(newRow);
}

function removeInvoiceItem(button) {
    const row = button.closest('tr');
    row.remove();
    calculateInvoiceTotal();
}

function addItemEventListeners(row) {
    const quantityInput = row.querySelector('.quantity-input');
    const priceInput = row.querySelector('.price-input');
    
    quantityInput.addEventListener('input', calculateItemTotal);
    priceInput.addEventListener('input', calculateItemTotal);
}

function calculateItemTotal(event) {
    const row = event.target.closest('tr');
    const quantity = parseFloat(row.querySelector('.quantity-input').value) || 0;
    const price = parseFloat(row.querySelector('.price-input').value) || 0;
    const total = quantity * price;
    
    row.querySelector('.total-price').textContent = new Intl.NumberFormat('fr-FR').format(total);
    calculateInvoiceTotal();
}

function calculateInvoiceTotal() {
    let total = 0;
    document.querySelectorAll('.total-price').forEach(span => {
        const value = parseFloat(span.textContent.replace(/[^\d.-]/g, '')) || 0;
        total += value;
    });
    
    document.getElementById('invoiceTotal').textContent = new Intl.NumberFormat('fr-FR').format(total);
}

// Chargement des données
document.addEventListener('DOMContentLoaded', function() {
    loadPatients();
    loadInsurances();
    loadConsultations();
    
    // Définir la date par défaut à aujourd'hui
    document.getElementById('invoice_date').value = new Date().toISOString().split('T')[0];
    
    // Définir la date d'échéance à 30 jours
    const dueDate = new Date();
    dueDate.setDate(dueDate.getDate() + 30);
    document.getElementById('due_date').value = dueDate.toISOString().split('T')[0];
    
    // Ajouter les event listeners pour le premier article
    addItemEventListeners(document.querySelector('#invoiceItemsTable tbody tr'));
    
    // Gestion de la checkbox assurance
    document.getElementById('has_insurance').addEventListener('change', function() {
        const insuranceSection = document.getElementById('insurance_section');
        const coverageSection = document.getElementById('coverage_section');
        
        if (this.checked) {
            insuranceSection.style.display = 'block';
            coverageSection.style.display = 'block';
        } else {
            insuranceSection.style.display = 'none';
            coverageSection.style.display = 'none';
            document.getElementById('insurance_id').value = '';
            document.getElementById('coverage_rate').value = '';
        }
    });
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

function loadInsurances() {
    fetch('/assurance/api/list')
    .then(response => response.json())
    .then(insurances => {
        const select = document.getElementById('insurance_id');
        select.innerHTML = '<option value="">Sélectionner une assurance...</option>';
        
        insurances.forEach(insurance => {
            const option = document.createElement('option');
            option.value = insurance.id;
            option.textContent = insurance.name;
            option.dataset.coverageRate = insurance.coverage_rate;
            select.appendChild(option);
        });
    })
    .catch(error => {
        console.error('Erreur lors du chargement des assurances:', error);
    });
}

function loadConsultations() {
    fetch('/consultations/api/recent')
    .then(response => response.json())
    .then(consultations => {
        const select = document.getElementById('consultation_id');
        select.innerHTML = '<option value="">Aucune consultation spécifique</option>';
        
        consultations.forEach(consultation => {
            const option = document.createElement('option');
            option.value = consultation.id;
            option.textContent = `${consultation.patient_name} - ${consultation.consultation_date}`;
            select.appendChild(option);
        });
    })
    .catch(error => {
        console.error('Erreur lors du chargement des consultations:', error);
    });
}

// Auto-remplir le taux de couverture quand une assurance est sélectionnée
document.getElementById('insurance_id').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const coverageRate = selectedOption.dataset.coverageRate;
    
    if (coverageRate) {
        document.getElementById('coverage_rate').value = coverageRate;
    }
});

// Gestion des formulaires
document.getElementById('createInvoiceForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    // Traiter les articles
    const items = [];
    const itemInputs = document.querySelectorAll('#invoiceItemsTable tbody tr');
    
    itemInputs.forEach((row, index) => {
        const description = row.querySelector('input[name*="[description]"]').value;
        const quantity = row.querySelector('input[name*="[quantity]"]').value;
        const unitPrice = row.querySelector('input[name*="[unit_price]"]').value;
        
        if (description && quantity && unitPrice) {
            items.push({
                description: description,
                quantity: parseInt(quantity),
                unit_price: parseFloat(unitPrice)
            });
        }
    });
    
    data.items = items;
    data.has_insurance = document.getElementById('has_insurance').checked;
    
    if (items.length === 0) {
        alert('Veuillez ajouter au moins un article à la facture');
        return;
    }
    
    fetch('/facturation/create', {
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

document.getElementById('recordPaymentForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    fetch('/facturation/record-payment', {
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

