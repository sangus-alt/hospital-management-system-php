<?php
$title = 'Nouvelle Facture';
$pageTitle = 'Nouvelle Facture';
$currentModule = 'facturation';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Nouvelle Facture</h4>
                <small class="text-muted">Créer une nouvelle facture pour un patient</small>
            </div>
            <div>
                <a href="/facturation" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour à la liste
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-file-invoice me-2"></i>
                    Détails de la Facture
                </h5>
            </div>
            <div class="card-body">
                <form id="createInvoiceForm">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="patient_id" class="form-label">Patient *</label>
                            <select class="form-select" id="patient_id" name="patient_id" required>
                                <option value="">Sélectionner un patient...</option>
                                <?php foreach ($patients ?? [] as $patient): ?>
                                    <option value="<?= $patient['id'] ?>"><?= htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="invoice_date" class="form-label">Date de Facture *</label>
                            <input type="date" class="form-control" id="invoice_date" name="invoice_date" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label for="due_date" class="form-label">Date d'échéance *</label>
                            <input type="date" class="form-control" id="due_date" name="due_date" value="<?= date('Y-m-d', strtotime('+30 days')) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="2"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="payment_status" class="form-label">Statut de Paiement *</label>
                            <select class="form-select" id="payment_status" name="payment_status" required>
                                <option value="PENDING">En attente</option>
                                <option value="PAID">Payée</option>
                                <option value="PARTIAL">Partielle</option>
                                <option value="CANCELLED">Annulée</option>
                            </select>
                        </div>
                    </div>

                    <h5 class="mb-3">
                        <i class="fas fa-list-alt me-2"></i>
                        Articles de la Facture
                    </h5>
                    <div id="invoice_items_container">
                        <!-- Les articles seront ajoutés ici par JavaScript -->
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm mt-3" id="add_item_btn">
                        <i class="fas fa-plus me-2"></i>Ajouter un article
                    </button>

                    <div class="row mt-4">
                        <div class="col-md-6 offset-md-6">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Sous-total:</span>
                                <span id="subtotal_amount">0.00 XAF</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Taxe (0%):</span>
                                <span id="tax_amount">0.00 XAF</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Montant Assurance:</span>
                                <span id="insurance_amount">0.00 XAF</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <strong>Montant Patient:</strong>
                                <strong id="patient_amount">0.00 XAF</strong>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <h4>Total:</h4>
                                <h4 id="total_amount">0.00 XAF</h4>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-2"></i>Créer la Facture
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();

ob_start();
?>
<script>
let itemCounter = 0;

function addItem() {
    itemCounter++;
    const container = document.getElementById('invoice_items_container');
    const newItemHtml = `
        <div class="row g-3 mb-3 invoice-item" id="item_${itemCounter}">
            <div class="col-md-4">
                <label for="item_name_${itemCounter}" class="form-label">Article</label>
                <input type="text" class="form-control item-name" id="item_name_${itemCounter}" name="items[${itemCounter}][name]" required>
            </div>
            <div class="col-md-2">
                <label for="item_quantity_${itemCounter}" class="form-label">Quantité</label>
                <input type="number" class="form-control item-quantity" id="item_quantity_${itemCounter}" name="items[${itemCounter}][quantity]" min="1" value="1" required>
            </div>
            <div class="col-md-3">
                <label for="item_unit_price_${itemCounter}" class="form-label">Prix Unitaire</label>
                <input type="number" class="form-control item-unit-price" id="item_unit_price_${itemCounter}" name="items[${itemCounter}][unit_price]" min="0" step="0.01" value="0.00" required>
            </div>
            <div class="col-md-2">
                <label for="item_total_${itemCounter}" class="form-label">Total</label>
                <input type="text" class="form-control item-total" id="item_total_${itemCounter}" value="0.00" readonly>
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="button" class="btn btn-danger remove-item-btn" data-item-id="${itemCounter}">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', newItemHtml);
    attachItemListeners(itemCounter);
    calculateTotals();
}

function attachItemListeners(id) {
    const itemDiv = document.getElementById(`item_${id}`);
    itemDiv.querySelector('.item-quantity').addEventListener('input', calculateItemTotal);
    itemDiv.querySelector('.item-unit-price').addEventListener('input', calculateItemTotal);
    itemDiv.querySelector('.remove-item-btn').addEventListener('click', removeItem);
}

function calculateItemTotal(event) {
    const itemDiv = event.target.closest('.invoice-item');
    const quantity = parseFloat(itemDiv.querySelector('.item-quantity').value);
    const unitPrice = parseFloat(itemDiv.querySelector('.item-unit-price').value);
    const totalField = itemDiv.querySelector('.item-total');
    
    const total = (quantity * unitPrice).toFixed(2);
    totalField.value = total;
    calculateTotals();
}

function calculateTotals() {
    let subtotal = 0;
    document.querySelectorAll('.invoice-item').forEach(itemDiv => {
        const total = parseFloat(itemDiv.querySelector('.item-total').value);
        subtotal += total;
    });
    
    // Pour l'instant, pas de taxe ou d'assurance gérée ici côté client pour la création
    // Ces calculs seront faits côté serveur
    const tax = 0; // Placeholder
    const insuranceAmount = 0; // Placeholder
    const patientAmount = subtotal; // Placeholder
    const total = subtotal + tax;

    document.getElementById('subtotal_amount').textContent = subtotal.toFixed(2) + ' XAF';
    document.getElementById('tax_amount').textContent = tax.toFixed(2) + ' XAF';
    document.getElementById('insurance_amount').textContent = insuranceAmount.toFixed(2) + ' XAF';
    document.getElementById('patient_amount').textContent = patientAmount.toFixed(2) + ' XAF';
    document.getElementById('total_amount').textContent = total.toFixed(2) + ' XAF';
}

function removeItem(event) {
    const itemId = event.target.dataset.itemId;
    document.getElementById(`item_${itemId}`).remove();
    calculateTotals();
}

// Gestion du formulaire
document.getElementById('createInvoiceForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    // Collecter les articles de la facture
    const items = [];
    document.querySelectorAll('.invoice-item').forEach(itemDiv => {
        items.push({
            name: itemDiv.querySelector('.item-name').value,
            quantity: parseFloat(itemDiv.querySelector('.item-quantity').value),
            unit_price: parseFloat(itemDiv.querySelector('.item-unit-price').value)
        });
    });
    data.items = items;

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
            alert('Facture créée avec succès!');
            window.location.href = `/facturation/view/${result.invoice_id}`;
        } else {
            alert('Erreur lors de la création de la facture: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Une erreur est survenue lors de la création de la facture');
    });
});

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('add_item_btn').addEventListener('click', addItem);
    addItem(); // Ajouter un premier article par défaut
});
</script>
<?php
$scripts = ob_get_clean();

include __DIR__ . '/../layouts/main.php';
?>

