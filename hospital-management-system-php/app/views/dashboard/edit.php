<?php
$title = 'Personnaliser le Tableau de Bord';
$pageTitle = 'Personnaliser le Tableau de Bord';
$currentModule = 'dashboard';

ob_start();
?>

<div class="row">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Accueil</a></li>
                <li class="breadcrumb-item active">Personnaliser</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-lg-10 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-cogs me-2"></i>
                    Configuration du tableau de bord
                </h5>
            </div>
            <div class="card-body">
                <form id="dashboardConfigForm">
                    <div class="row g-4">
                        <!-- Widgets disponibles -->
                        <div class="col-12">
                            <h6 class="text-primary border-bottom pb-2 mb-3">
                                <i class="fas fa-th-large me-2"></i>
                                Widgets disponibles
                            </h6>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card border">
                                <div class="card-body">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="widget_stats" name="widgets[]" value="stats" checked>
                                        <label class="form-check-label" for="widget_stats">
                                            <strong>Statistiques générales</strong>
                                        </label>
                                    </div>
                                    <small class="text-muted">Affiche les statistiques du jour (patients, consultations, revenus)</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card border">
                                <div class="card-body">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="widget_recent_patients" name="widgets[]" value="recent_patients" checked>
                                        <label class="form-check-label" for="widget_recent_patients">
                                            <strong>Patients récents</strong>
                                        </label>
                                    </div>
                                    <small class="text-muted">Liste des derniers patients enregistrés</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card border">
                                <div class="card-body">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="widget_appointments" name="widgets[]" value="appointments" checked>
                                        <label class="form-check-label" for="widget_appointments">
                                            <strong>Rendez-vous du jour</strong>
                                        </label>
                                    </div>
                                    <small class="text-muted">Planning des consultations d'aujourd'hui</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card border">
                                <div class="card-body">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="widget_queue" name="widgets[]" value="queue">
                                        <label class="form-check-label" for="widget_queue">
                                            <strong>File d'attente</strong>
                                        </label>
                                    </div>
                                    <small class="text-muted">État actuel de la file d'attente</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card border">
                                <div class="card-body">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="widget_revenue_chart" name="widgets[]" value="revenue_chart">
                                        <label class="form-check-label" for="widget_revenue_chart">
                                            <strong>Graphique des revenus</strong>
                                        </label>
                                    </div>
                                    <small class="text-muted">Évolution des revenus sur 7 jours</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card border">
                                <div class="card-body">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="widget_alerts" name="widgets[]" value="alerts">
                                        <label class="form-check-label" for="widget_alerts">
                                            <strong>Alertes système</strong>
                                        </label>
                                    </div>
                                    <small class="text-muted">Notifications et alertes importantes</small>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Configuration d'affichage -->
                        <div class="col-12 mt-4">
                            <h6 class="text-primary border-bottom pb-2 mb-3">
                                <i class="fas fa-palette me-2"></i>
                                Configuration d'affichage
                            </h6>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="refresh_interval" class="form-label">Intervalle de rafraîchissement</label>
                            <select class="form-select" id="refresh_interval" name="refresh_interval">
                                <option value="30">30 secondes</option>
                                <option value="60" selected>1 minute</option>
                                <option value="300">5 minutes</option>
                                <option value="600">10 minutes</option>
                                <option value="0">Manuel</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="layout" class="form-label">Disposition</label>
                            <select class="form-select" id="layout" name="layout">
                                <option value="grid" selected>Grille</option>
                                <option value="list">Liste</option>
                                <option value="compact">Compact</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="theme" class="form-label">Thème</label>
                            <select class="form-select" id="theme" name="theme">
                                <option value="light" selected>Clair</option>
                                <option value="dark">Sombre</option>
                                <option value="auto">Automatique</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="widget_size" class="form-label">Taille des widgets</label>
                            <select class="form-select" id="widget_size" name="widget_size">
                                <option value="small">Petit</option>
                                <option value="medium" selected>Moyen</option>
                                <option value="large">Grand</option>
                            </select>
                        </div>
                        
                        <!-- Notifications -->
                        <div class="col-12 mt-4">
                            <h6 class="text-primary border-bottom pb-2 mb-3">
                                <i class="fas fa-bell me-2"></i>
                                Notifications
                            </h6>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="notify_new_patients" name="notifications[]" value="new_patients" checked>
                                <label class="form-check-label" for="notify_new_patients">
                                    Nouveaux patients
                                </label>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="notify_appointments" name="notifications[]" value="appointments" checked>
                                <label class="form-check-label" for="notify_appointments">
                                    Rendez-vous à venir
                                </label>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="notify_queue" name="notifications[]" value="queue">
                                <label class="form-check-label" for="notify_queue">
                                    File d'attente longue
                                </label>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="notify_system" name="notifications[]" value="system">
                                <label class="form-check-label" for="notify_system">
                                    Alertes système
                                </label>
                            </div>
                        </div>
                        
                        <!-- Raccourcis -->
                        <div class="col-12 mt-4">
                            <h6 class="text-primary border-bottom pb-2 mb-3">
                                <i class="fas fa-rocket me-2"></i>
                                Raccourcis rapides
                            </h6>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="shortcut_new_patient" name="shortcuts[]" value="new_patient" checked>
                                <label class="form-check-label" for="shortcut_new_patient">
                                    Nouveau patient
                                </label>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="shortcut_new_consultation" name="shortcuts[]" value="new_consultation" checked>
                                <label class="form-check-label" for="shortcut_new_consultation">
                                    Nouvelle consultation
                                </label>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="shortcut_queue_ticket" name="shortcuts[]" value="queue_ticket">
                                <label class="form-check-label" for="shortcut_queue_ticket">
                                    Nouveau ticket
                                </label>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="shortcut_reports" name="shortcuts[]" value="reports">
                                <label class="form-check-label" for="shortcut_reports">
                                    Rapports
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="/dashboard" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>
                                    Retour
                                </a>
                                <div>
                                    <button type="button" class="btn btn-outline-secondary me-2" onclick="resetToDefault()">
                                        <i class="fas fa-undo me-2"></i>
                                        Réinitialiser
                                    </button>
                                    <button type="button" class="btn btn-outline-info me-2" onclick="previewChanges()">
                                        <i class="fas fa-eye me-2"></i>
                                        Aperçu
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>
                                        Enregistrer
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
    const form = document.getElementById('dashboardConfigForm');
    
    // Charger la configuration actuelle
    loadCurrentConfig();
    
    // Gestion du formulaire
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        saveDashboardConfig();
    });
});

function loadCurrentConfig() {
    fetch('/api/dashboard/config', {
        method: 'GET',
        headers: {
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(config => {
        if (config) {
            // Appliquer la configuration chargée
            applyConfig(config);
        }
    })
    .catch(error => {
        console.error('Erreur lors du chargement de la configuration:', error);
    });
}

function applyConfig(config) {
    // Widgets
    if (config.widgets) {
        config.widgets.forEach(widget => {
            const checkbox = document.querySelector(`input[value="${widget}"]`);
            if (checkbox) checkbox.checked = true;
        });
    }
    
    // Autres paramètres
    if (config.refresh_interval) {
        document.getElementById('refresh_interval').value = config.refresh_interval;
    }
    if (config.layout) {
        document.getElementById('layout').value = config.layout;
    }
    if (config.theme) {
        document.getElementById('theme').value = config.theme;
    }
    if (config.widget_size) {
        document.getElementById('widget_size').value = config.widget_size;
    }
    
    // Notifications
    if (config.notifications) {
        config.notifications.forEach(notification => {
            const checkbox = document.querySelector(`input[name="notifications[]"][value="${notification}"]`);
            if (checkbox) checkbox.checked = true;
        });
    }
    
    // Raccourcis
    if (config.shortcuts) {
        config.shortcuts.forEach(shortcut => {
            const checkbox = document.querySelector(`input[name="shortcuts[]"][value="${shortcut}"]`);
            if (checkbox) checkbox.checked = true;
        });
    }
}

function saveDashboardConfig() {
    const formData = new FormData(document.getElementById('dashboardConfigForm'));
    
    // Construire l'objet de configuration
    const config = {
        widgets: formData.getAll('widgets[]'),
        notifications: formData.getAll('notifications[]'),
        shortcuts: formData.getAll('shortcuts[]'),
        refresh_interval: parseInt(formData.get('refresh_interval')),
        layout: formData.get('layout'),
        theme: formData.get('theme'),
        widget_size: formData.get('widget_size')
    };
    
    fetch('/api/dashboard/config', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(config)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Erreur réseau');
        }
        return response.json();
    })
    .then(result => {
        if (result.success) {
            // Afficher un message de succès
            const alert = document.createElement('div');
            alert.className = 'alert alert-success alert-dismissible fade show';
            alert.innerHTML = `
                <i class="fas fa-check-circle me-2"></i>
                Configuration sauvegardée avec succès !
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.querySelector('.card-body').insertBefore(alert, document.getElementById('dashboardConfigForm'));
            
            // Redirection après 2 secondes
            setTimeout(() => {
                window.location.href = '/dashboard';
            }, 2000);
        } else {
            throw new Error(result.message || 'Erreur lors de la sauvegarde');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        
        // Afficher un message d'erreur
        const alert = document.createElement('div');
        alert.className = 'alert alert-danger alert-dismissible fade show';
        alert.innerHTML = `
            <i class="fas fa-exclamation-circle me-2"></i>
            Erreur lors de la sauvegarde : ${error.message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.querySelector('.card-body').insertBefore(alert, document.getElementById('dashboardConfigForm'));
    });
}

function resetToDefault() {
    if (confirm('Êtes-vous sûr de vouloir réinitialiser la configuration par défaut ?')) {
        // Réinitialiser tous les champs
        document.getElementById('dashboardConfigForm').reset();
        
        // Cocher les widgets par défaut
        document.getElementById('widget_stats').checked = true;
        document.getElementById('widget_recent_patients').checked = true;
        document.getElementById('widget_appointments').checked = true;
        
        // Cocher les notifications par défaut
        document.getElementById('notify_new_patients').checked = true;
        document.getElementById('notify_appointments').checked = true;
        
        // Cocher les raccourcis par défaut
        document.getElementById('shortcut_new_patient').checked = true;
        document.getElementById('shortcut_new_consultation').checked = true;
    }
}

function previewChanges() {
    // Ouvrir un aperçu dans un nouvel onglet
    const config = {
        widgets: Array.from(document.querySelectorAll('input[name="widgets[]"]:checked')).map(cb => cb.value),
        layout: document.getElementById('layout').value,
        theme: document.getElementById('theme').value,
        widget_size: document.getElementById('widget_size').value
    };
    
    const previewUrl = `/dashboard/preview?config=${encodeURIComponent(JSON.stringify(config))}`;
    window.open(previewUrl, '_blank');
}
</script>
<?php
$scripts = ob_get_clean();

include __DIR__ . '/../layouts/main.php';
?>

