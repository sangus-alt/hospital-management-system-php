<?php
$title = 'Créer un Widget Personnalisé';
$pageTitle = 'Créer un Widget Personnalisé';
$currentModule = 'dashboard';

ob_start();
?>

<div class="row">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Accueil</a></li>
                <li class="breadcrumb-item"><a href="/dashboard/edit">Configuration</a></li>
                <li class="breadcrumb-item active">Nouveau Widget</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-plus-square me-2"></i>
                    Créer un widget personnalisé
                </h5>
            </div>
            <div class="card-body">
                <form id="createWidgetForm">
                    <div class="row g-3">
                        <!-- Informations de base -->
                        <div class="col-12">
                            <h6 class="text-primary border-bottom pb-2 mb-3">
                                <i class="fas fa-info-circle me-2"></i>
                                Informations de base
                            </h6>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="title" class="form-label">Titre du widget *</label>
                            <input type="text" class="form-control" id="title" name="title" required
                                   placeholder="Ex: Mes statistiques personnelles">
                            <div class="invalid-feedback">
                                Veuillez saisir un titre pour le widget.
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="widgetType" class="form-label">Type de widget *</label>
                            <select class="form-select" id="widgetType" name="widgetType" required>
                                <option value="">Sélectionner un type...</option>
                                <option value="chart">Graphique</option>
                                <option value="counter">Compteur</option>
                                <option value="list">Liste</option>
                                <option value="table">Tableau</option>
                                <option value="text">Texte/HTML</option>
                                <option value="calendar">Calendrier</option>
                                <option value="progress">Barre de progression</option>
                            </select>
                            <div class="invalid-feedback">
                                Veuillez sélectionner un type de widget.
                            </div>
                        </div>
                        
                        <!-- Configuration d'affichage -->
                        <div class="col-12 mt-4">
                            <h6 class="text-primary border-bottom pb-2 mb-3">
                                <i class="fas fa-palette me-2"></i>
                                Configuration d'affichage
                            </h6>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="size" class="form-label">Taille</label>
                            <select class="form-select" id="size" name="size">
                                <option value="small">Petit (1/4)</option>
                                <option value="medium" selected>Moyen (1/2)</option>
                                <option value="large">Grand (3/4)</option>
                                <option value="full">Pleine largeur</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="position" class="form-label">Position</label>
                            <input type="number" class="form-control" id="position" name="position" 
                                   min="0" max="100" value="0" 
                                   placeholder="Ordre d'affichage">
                        </div>
                        
                        <div class="col-md-4">
                            <label for="active" class="form-label">Statut</label>
                            <select class="form-select" id="active" name="active">
                                <option value="1" selected>Actif</option>
                                <option value="0">Inactif</option>
                            </select>
                        </div>
                        
                        <!-- Configuration spécifique -->
                        <div class="col-12 mt-4">
                            <h6 class="text-primary border-bottom pb-2 mb-3">
                                <i class="fas fa-cogs me-2"></i>
                                Configuration spécifique
                            </h6>
                        </div>
                        
                        <!-- Configuration pour graphique -->
                        <div id="chart-config" class="widget-config" style="display: none;">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="chart_type" class="form-label">Type de graphique</label>
                                    <select class="form-select" id="chart_type" name="config[chart_type]">
                                        <option value="line">Ligne</option>
                                        <option value="bar">Barres</option>
                                        <option value="pie">Camembert</option>
                                        <option value="doughnut">Anneau</option>
                                        <option value="area">Aire</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="data_source" class="form-label">Source de données</label>
                                    <select class="form-select" id="data_source" name="config[data_source]">
                                        <option value="patients">Patients</option>
                                        <option value="consultations">Consultations</option>
                                        <option value="revenue">Revenus</option>
                                        <option value="queue">File d'attente</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="chart_period" class="form-label">Période</label>
                                    <select class="form-select" id="chart_period" name="config[period]">
                                        <option value="today">Aujourd'hui</option>
                                        <option value="week" selected>Cette semaine</option>
                                        <option value="month">Ce mois</option>
                                        <option value="year">Cette année</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Configuration pour compteur -->
                        <div id="counter-config" class="widget-config" style="display: none;">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="counter_source" class="form-label">Source de données</label>
                                    <select class="form-select" id="counter_source" name="config[source]">
                                        <option value="patients_today">Patients aujourd'hui</option>
                                        <option value="consultations_today">Consultations aujourd'hui</option>
                                        <option value="revenue_today">Revenus aujourd'hui</option>
                                        <option value="queue_waiting">En attente</option>
                                        <option value="total_patients">Total patients</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="counter_icon" class="form-label">Icône</label>
                                    <input type="text" class="form-control" id="counter_icon" name="config[icon]" 
                                           placeholder="fas fa-users" value="fas fa-chart-line">
                                </div>
                                <div class="col-md-6">
                                    <label for="counter_color" class="form-label">Couleur</label>
                                    <select class="form-select" id="counter_color" name="config[color]">
                                        <option value="primary">Bleu</option>
                                        <option value="success">Vert</option>
                                        <option value="warning">Orange</option>
                                        <option value="danger">Rouge</option>
                                        <option value="info">Cyan</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Configuration pour liste -->
                        <div id="list-config" class="widget-config" style="display: none;">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="list_source" class="form-label">Source de données</label>
                                    <select class="form-select" id="list_source" name="config[source]">
                                        <option value="recent_patients">Patients récents</option>
                                        <option value="today_appointments">RDV aujourd'hui</option>
                                        <option value="pending_results">Résultats en attente</option>
                                        <option value="overdue_payments">Paiements en retard</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="list_limit" class="form-label">Nombre d'éléments</label>
                                    <input type="number" class="form-control" id="list_limit" name="config[limit]" 
                                           min="1" max="20" value="5">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Configuration pour texte -->
                        <div id="text-config" class="widget-config" style="display: none;">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="text_content" class="form-label">Contenu HTML</label>
                                    <textarea class="form-control" id="text_content" name="config[content]" rows="6"
                                              placeholder="Saisissez votre contenu HTML..."></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Paramètres avancés -->
                        <div class="col-12 mt-4">
                            <h6 class="text-primary border-bottom pb-2 mb-3">
                                <i class="fas fa-sliders-h me-2"></i>
                                Paramètres avancés
                            </h6>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="refresh_rate" class="form-label">Taux de rafraîchissement</label>
                            <select class="form-select" id="refresh_rate" name="config[refresh_rate]">
                                <option value="0">Manuel</option>
                                <option value="30">30 secondes</option>
                                <option value="60" selected>1 minute</option>
                                <option value="300">5 minutes</option>
                                <option value="600">10 minutes</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" id="show_header" name="config[show_header]" checked>
                                <label class="form-check-label" for="show_header">
                                    Afficher l'en-tête
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="/dashboard/edit" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>
                                    Retour
                                </a>
                                <div>
                                    <button type="button" class="btn btn-outline-info me-2" onclick="previewWidget()">
                                        <i class="fas fa-eye me-2"></i>
                                        Aperçu
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>
                                        Créer le widget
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
    const form = document.getElementById('createWidgetForm');
    const widgetTypeSelect = document.getElementById('widgetType');
    
    // Gestion du changement de type de widget
    widgetTypeSelect.addEventListener('change', function() {
        showWidgetConfig(this.value);
    });
    
    // Gestion du formulaire
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validation côté client
        if (!form.checkValidity()) {
            e.stopPropagation();
            form.classList.add('was-validated');
            return;
        }
        
        createWidget();
    });
});

function showWidgetConfig(type) {
    // Masquer toutes les configurations
    document.querySelectorAll('.widget-config').forEach(config => {
        config.style.display = 'none';
    });
    
    // Afficher la configuration correspondante
    const configDiv = document.getElementById(type + '-config');
    if (configDiv) {
        configDiv.style.display = 'block';
    }
}

function createWidget() {
    const formData = new FormData(document.getElementById('createWidgetForm'));
    
    // Construire l'objet widget
    const widget = {
        title: formData.get('title'),
        widgetType: formData.get('widgetType'),
        size: formData.get('size'),
        position: parseInt(formData.get('position')),
        active: parseInt(formData.get('active')),
        config: {}
    };
    
    // Ajouter la configuration spécifique
    for (let [key, value] of formData.entries()) {
        if (key.startsWith('config[')) {
            const configKey = key.replace('config[', '').replace(']', '');
            widget.config[configKey] = value;
        }
    }
    
    // Ajouter l'ID utilisateur (à récupérer depuis la session)
    widget.userId = 1; // TODO: récupérer l'ID utilisateur connecté
    
    fetch('/api/dashboard/widgets', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(widget)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Erreur réseau');
        }
        return response.json();
    })
    .then(result => {
        if (result.success || result.id) {
            // Afficher un message de succès
            const alert = document.createElement('div');
            alert.className = 'alert alert-success alert-dismissible fade show';
            alert.innerHTML = `
                <i class="fas fa-check-circle me-2"></i>
                Widget créé avec succès !
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.querySelector('.card-body').insertBefore(alert, document.getElementById('createWidgetForm'));
            
            // Redirection après 2 secondes
            setTimeout(() => {
                window.location.href = '/dashboard';
            }, 2000);
        } else {
            throw new Error(result.message || 'Erreur lors de la création');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        
        // Afficher un message d'erreur
        const alert = document.createElement('div');
        alert.className = 'alert alert-danger alert-dismissible fade show';
        alert.innerHTML = `
            <i class="fas fa-exclamation-circle me-2"></i>
            Erreur lors de la création : ${error.message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.querySelector('.card-body').insertBefore(alert, document.getElementById('createWidgetForm'));
    });
}

function previewWidget() {
    const formData = new FormData(document.getElementById('createWidgetForm'));
    
    // Construire l'objet widget pour l'aperçu
    const widget = {
        title: formData.get('title'),
        widgetType: formData.get('widgetType'),
        size: formData.get('size'),
        config: {}
    };
    
    // Ajouter la configuration spécifique
    for (let [key, value] of formData.entries()) {
        if (key.startsWith('config[')) {
            const configKey = key.replace('config[', '').replace(']', '');
            widget.config[configKey] = value;
        }
    }
    
    // Ouvrir l'aperçu dans une nouvelle fenêtre
    const previewUrl = `/dashboard/widget-preview?widget=${encodeURIComponent(JSON.stringify(widget))}`;
    window.open(previewUrl, '_blank', 'width=800,height=600');
}
</script>
<?php
$scripts = ob_get_clean();

include __DIR__ . '/../layouts/main.php';
?>

