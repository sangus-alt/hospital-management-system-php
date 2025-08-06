<?php
$title = 'Nouvelle Transaction - Caisse';
$pageTitle = 'Nouvelle Transaction - Caisse';
$currentModule = 'cash';

ob_start();
?>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Nouvelle Transaction de Caisse</h4>
                <small class="text-muted">Enregistrer un paiement ou une transaction</small>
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
                <form id="cashTransactionForm" method="POST" action="/cash/store">
                    <div class="row">
                        <!-- Sélection du patient -->
                        <div class="col-md-6 mb-3">
                            <label for="patient_id" class="form-label">Patient <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="patient_search" 
                                       placeholder="Rechercher un patient..." autocomplete="off">
                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#patientSearchModal">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                            <input type="hidden" id="patient_id" name="patient_id" required>
                            <div id="patient_info" class="mt-2" style="display: none;">
                                <div class="alert alert-info">
                                    <strong id="selected_patient_name"></strong><br>
                                    <small>ID: <span id="selected_patient_id"></span></small>
                                </div>
                            </div>
                        </div>

                        <!-- Type de transaction -->
                        <div class="col-md-6 mb-3">
                            <label for="transaction_type" class="form-label">Type de Transaction <span class="text-danger">*</span></label>
                            <select class="form-select" id="transaction_type" name="transaction_type" required>
                                <option value="">Sélectionner...</option>
                                <option value="PAYMENT">Paiement</option>
                                <option value="REFUND">Remboursement</option>
                                <option value="DEPOSIT">Dépôt</option>
                                <option value="WITHDRAWAL">Retrait</option>
                            </select>
                        </div>

                        <!-- Montant -->
                        <div class="col-md-6 mb-3">
                            <label for="amount" class="form-label">Montant (FCFA) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="amount" name="amount" 
                                   min="0" step="0.01" required>
                        </div>

                        <!-- Méthode de paiement -->
                        <div class="col-md-6 mb-3">
                            <label for="payment_method" class="form-label">Méthode de Paiement <span class="text-danger">*</span></label>
                            <select class="form-select" id="payment_method" name="payment_method" required>
                                <option value="">Sélectionner...</option>
                                <option value="CASH">Espèces</option>
                                <option value="CARD">Carte bancaire</option>
                                <option value="MOBILE_MONEY">Mobile Money</option>
                                <option value="BANK_TRANSFER">Virement bancaire</option>
                                <option value="CHECK">Chèque</option>
                            </select>
                        </div>

                        <!-- Référence -->
                        <div class="col-md-6 mb-3">
                            <label for="reference" class="form-label">Référence</label>
                            <input type="text" class="form-control" id="reference" name="reference" 
                                   placeholder="N° de transaction, chèque, etc.">
                        </div>

                        <!-- Service lié -->
                        <div class="col-md-6 mb-3">
                            <label for="service_type" class="form-label">Service Lié</label>
                            <select class="form-select" id="service_type" name="service_type">
                                <option value="">Aucun</option>
                                <option value="consultation">Consultation</option>
                                <option value="laboratory">Laboratoire</option>
                                <option value="radiology">Radiologie</option>
                                <option value="pharmacy">Pharmacie</option>
                                <option value="hospitalization">Hospitalisation</option>
                                <option value="surgery">Chirurgie</option>
                            </select>
                        </div>

                        <!-- Description -->
                        <div class="col-12 mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3" 
                                      placeholder="Description de la transaction..."></textarea>
                        </div>

                        <!-- Statut -->
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Statut</label>
                            <select class="form-select" id="status" name="status">
                                <option value="PENDING">En attente</option>
                                <option value="COMPLETED" selected>Terminé</option>
                                <option value="CANCELLED">Annulé</option>
                            </select>
                        </div>

                        <!-- Date de transaction -->
                        <div class="col-md-6 mb-3">
                            <label for="transaction_date" class="form-label">Date de Transaction</label>
                            <input type="datetime-local" class="form-control" id="transaction_date" 
                                   name="transaction_date" value="<?= date('Y-m-d\TH:i') ?>">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="/cash" class="btn btn-secondary">Annuler</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Enregistrer la Transaction
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Résumé de la transaction -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Résumé</h6>
            </div>
            <div class="card-body">
                <div id="transaction_summary">
                    <p class="text-muted">Remplissez les informations pour voir le résumé</p>
                </div>
            </div>
        </div>

        <!-- Historique récent du patient -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">Historique Récent</h6>
            </div>
            <div class="card-body">
                <div id="patient_history">
                    <p class="text-muted">Sélectionnez un patient pour voir son historique</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de recherche de patient -->
<div class="modal fade" id="patientSearchModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Rechercher un Patient</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <input type="text" class="form-control" id="modal_patient_search" 
                           placeholder="Nom, prénom, ID patient...">
                </div>
                <div id="patient_search_results">
                    <!-- Résultats de recherche -->
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-complétion pour la recherche de patient
    const patientSearch = document.getElementById('patient_search');
    const patientId = document.getElementById('patient_id');
    const patientInfo = document.getElementById('patient_info');
    
    patientSearch.addEventListener('input', function() {
        const query = this.value;
        if (query.length >= 2) {
            searchPatients(query);
        }
    });

    // Mise à jour du résumé en temps réel
    const form = document.getElementById('cashTransactionForm');
    const inputs = form.querySelectorAll('input, select, textarea');
    
    inputs.forEach(input => {
        input.addEventListener('change', updateSummary);
        input.addEventListener('input', updateSummary);
    });

    function searchPatients(query) {
        fetch(`/api/patients/search?q=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(data => {
                // Afficher les résultats de recherche
                displayPatientResults(data);
            })
            .catch(error => {
                console.error('Erreur lors de la recherche:', error);
            });
    }

    function displayPatientResults(patients) {
        // Logique d'affichage des résultats
    }

    function updateSummary() {
        const formData = new FormData(form);
        const summary = document.getElementById('transaction_summary');
        
        const amount = formData.get('amount');
        const type = formData.get('transaction_type');
        const method = formData.get('payment_method');
        
        if (amount && type && method) {
            summary.innerHTML = `
                <div class="alert alert-info">
                    <h6>Transaction</h6>
                    <p><strong>Type:</strong> ${type}</p>
                    <p><strong>Montant:</strong> ${parseFloat(amount).toLocaleString()} FCFA</p>
                    <p><strong>Méthode:</strong> ${method}</p>
                </div>
            `;
        }
    }
});
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>

