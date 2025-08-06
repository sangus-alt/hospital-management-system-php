// Hospital Management System - Main JavaScript File

// Global variables
let currentModule = 'dashboard';
let isLoading = false;

// Initialize the application
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
    setupEventListeners();
    loadDashboard();
});

// Initialize application
function initializeApp() {
    console.log('Hospital Management System initialized');
    
    // Set up CSRF token for all AJAX requests
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (csrfToken) {
        window.csrfToken = csrfToken.getAttribute('content');
    }
    
    // Setup axios defaults if available
    if (typeof axios !== 'undefined') {
        axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
        if (window.csrfToken) {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = window.csrfToken;
        }
    }
}

// Setup event listeners
function setupEventListeners() {
    // Navigation links
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const module = this.getAttribute('data-module');
            if (module) {
                loadModule(module);
            }
        });
    });
    
    // Modal close buttons
    document.querySelectorAll('.close, .modal-close').forEach(button => {
        button.addEventListener('click', function() {
            closeModal();
        });
    });
    
    // Click outside modal to close
    window.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal')) {
            closeModal();
        }
    });
    
    // Form submissions
    document.addEventListener('submit', function(e) {
        if (e.target.classList.contains('ajax-form')) {
            e.preventDefault();
            handleFormSubmission(e.target);
        }
    });
}

// Load dashboard
function loadDashboard() {
    showLoading();
    
    fetch('/api/dashboard')
        .then(response => response.json())
        .then(data => {
            updateDashboardStats(data);
            hideLoading();
        })
        .catch(error => {
            console.error('Error loading dashboard:', error);
            showAlert('Erreur lors du chargement du tableau de bord', 'danger');
            hideLoading();
        });
}

// Update dashboard statistics
function updateDashboardStats(data) {
    const stats = {
        'total-patients': data.totalPatients || 0,
        'today-consultations': data.todayConsultations || 0,
        'pending-tests': data.pendingTests || 0,
        'available-beds': data.availableBeds || 0
    };
    
    Object.keys(stats).forEach(key => {
        const element = document.getElementById(key);
        if (element) {
            element.textContent = stats[key];
        }
    });
}

// Load module
function loadModule(moduleName) {
    if (isLoading) return;
    
    showLoading();
    currentModule = moduleName;
    
    // Update active navigation
    document.querySelectorAll('.nav-link').forEach(link => {
        link.classList.remove('active');
    });
    document.querySelector(`[data-module="${moduleName}"]`)?.classList.add('active');
    
    // Load module content
    fetch(`/api/${moduleName}`)
        .then(response => response.text())
        .then(html => {
            document.getElementById('main-content').innerHTML = html;
            initializeModuleScripts(moduleName);
            hideLoading();
        })
        .catch(error => {
            console.error(`Error loading module ${moduleName}:`, error);
            showAlert(`Erreur lors du chargement du module ${moduleName}`, 'danger');
            hideLoading();
        });
}

// Initialize module-specific scripts
function initializeModuleScripts(moduleName) {
    switch(moduleName) {
        case 'patients':
            initializePatientsModule();
            break;
        case 'consultations':
            initializeConsultationsModule();
            break;
        case 'lims':
            initializeLimsModule();
            break;
        case 'queue':
            initializeQueueModule();
            break;
        case 'facturation':
            initializeFacturationModule();
            break;
        default:
            console.log(`No specific initialization for module: ${moduleName}`);
    }
}

// Patients module initialization
function initializePatientsModule() {
    console.log('Initializing patients module');
    
    // Patient search
    const searchInput = document.getElementById('patient-search');
    if (searchInput) {
        searchInput.addEventListener('input', debounce(searchPatients, 300));
    }
    
    // Add patient button
    const addPatientBtn = document.getElementById('add-patient-btn');
    if (addPatientBtn) {
        addPatientBtn.addEventListener('click', () => showPatientModal());
    }
}

// Consultations module initialization
function initializeConsultationsModule() {
    console.log('Initializing consultations module');
    
    // Date picker for consultations
    const datePicker = document.getElementById('consultation-date');
    if (datePicker) {
        datePicker.addEventListener('change', loadConsultationsByDate);
    }
}

// LIMS module initialization
function initializeLimsModule() {
    console.log('Initializing LIMS module');
    
    // Test result forms
    document.querySelectorAll('.test-result-form').forEach(form => {
        form.addEventListener('submit', handleTestResultSubmission);
    });
}

// Queue module initialization
function initializeQueueModule() {
    console.log('Initializing queue module');
    
    // Auto-refresh queue every 30 seconds
    setInterval(refreshQueue, 30000);
}

// Facturation module initialization
function initializeFacturationModule() {
    console.log('Initializing facturation module');
    
    // Invoice generation
    const generateInvoiceBtn = document.getElementById('generate-invoice-btn');
    if (generateInvoiceBtn) {
        generateInvoiceBtn.addEventListener('click', generateInvoice);
    }
}

// Search patients
function searchPatients() {
    const query = document.getElementById('patient-search').value;
    
    if (query.length < 2) {
        document.getElementById('patient-results').innerHTML = '';
        return;
    }
    
    fetch(`/api/patients/search?q=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(patients => {
            displayPatientResults(patients);
        })
        .catch(error => {
            console.error('Error searching patients:', error);
            showAlert('Erreur lors de la recherche de patients', 'danger');
        });
}

// Display patient search results
function displayPatientResults(patients) {
    const resultsContainer = document.getElementById('patient-results');
    
    if (patients.length === 0) {
        resultsContainer.innerHTML = '<p>Aucun patient trouvé</p>';
        return;
    }
    
    const html = patients.map(patient => `
        <div class="patient-result" data-patient-id="${patient.id}">
            <h4>${patient.nom} ${patient.prenom}</h4>
            <p>Date de naissance: ${formatDate(patient.date_naissance)}</p>
            <p>Téléphone: ${patient.telephone || 'Non renseigné'}</p>
            <button class="btn btn-primary" onclick="selectPatient(${patient.id})">
                Sélectionner
            </button>
        </div>
    `).join('');
    
    resultsContainer.innerHTML = html;
}

// Show patient modal
function showPatientModal(patientId = null) {
    const modal = document.getElementById('patient-modal');
    if (!modal) return;
    
    if (patientId) {
        // Load existing patient data
        loadPatientData(patientId);
    } else {
        // Clear form for new patient
        document.getElementById('patient-form').reset();
    }
    
    modal.style.display = 'block';
}

// Load patient data
function loadPatientData(patientId) {
    fetch(`/api/patients/${patientId}`)
        .then(response => response.json())
        .then(patient => {
            populatePatientForm(patient);
        })
        .catch(error => {
            console.error('Error loading patient data:', error);
            showAlert('Erreur lors du chargement des données du patient', 'danger');
        });
}

// Populate patient form
function populatePatientForm(patient) {
    const form = document.getElementById('patient-form');
    Object.keys(patient).forEach(key => {
        const input = form.querySelector(`[name="${key}"]`);
        if (input) {
            input.value = patient[key] || '';
        }
    });
}

// Handle form submission
function handleFormSubmission(form) {
    const formData = new FormData(form);
    const url = form.getAttribute('action') || form.dataset.action;
    const method = form.getAttribute('method') || 'POST';
    
    showLoading();
    
    fetch(url, {
        method: method,
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message || 'Opération réussie', 'success');
            closeModal();
            // Refresh current module
            loadModule(currentModule);
        } else {
            showAlert(data.message || 'Erreur lors de l\'opération', 'danger');
        }
        hideLoading();
    })
    .catch(error => {
        console.error('Error submitting form:', error);
        showAlert('Erreur lors de la soumission du formulaire', 'danger');
        hideLoading();
    });
}

// Refresh queue
function refreshQueue() {
    if (currentModule === 'queue') {
        fetch('/api/queue/refresh')
            .then(response => response.json())
            .then(data => {
                updateQueueDisplay(data);
            })
            .catch(error => {
                console.error('Error refreshing queue:', error);
            });
    }
}

// Update queue display
function updateQueueDisplay(queueData) {
    const queueContainer = document.getElementById('queue-container');
    if (!queueContainer) return;
    
    const html = queueData.map(item => `
        <div class="queue-item" data-queue-id="${item.id}">
            <div class="patient-info">
                <h4>${item.patient_nom} ${item.patient_prenom}</h4>
                <p>Service: ${item.service}</p>
                <p>Heure d'arrivée: ${formatTime(item.heure_arrivee)}</p>
            </div>
            <div class="queue-actions">
                <button class="btn btn-success" onclick="callPatient(${item.id})">
                    Appeler
                </button>
                <button class="btn btn-warning" onclick="postponePatient(${item.id})">
                    Reporter
                </button>
            </div>
        </div>
    `).join('');
    
    queueContainer.innerHTML = html;
}

// Call patient from queue
function callPatient(queueId) {
    fetch(`/api/queue/${queueId}/call`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Patient appelé avec succès', 'success');
            refreshQueue();
        } else {
            showAlert('Erreur lors de l\'appel du patient', 'danger');
        }
    })
    .catch(error => {
        console.error('Error calling patient:', error);
        showAlert('Erreur lors de l\'appel du patient', 'danger');
    });
}

// Show modal
function showModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = 'block';
    }
}

// Close modal
function closeModal() {
    document.querySelectorAll('.modal').forEach(modal => {
        modal.style.display = 'none';
    });
}

// Show loading spinner
function showLoading() {
    isLoading = true;
    const loadingElement = document.getElementById('loading');
    if (loadingElement) {
        loadingElement.style.display = 'block';
    }
}

// Hide loading spinner
function hideLoading() {
    isLoading = false;
    const loadingElement = document.getElementById('loading');
    if (loadingElement) {
        loadingElement.style.display = 'none';
    }
}

// Show alert
function showAlert(message, type = 'info') {
    const alertContainer = document.getElementById('alert-container');
    if (!alertContainer) {
        console.log(`Alert (${type}): ${message}`);
        return;
    }
    
    const alertElement = document.createElement('div');
    alertElement.className = `alert alert-${type}`;
    alertElement.innerHTML = `
        ${message}
        <button type="button" class="close" onclick="this.parentElement.remove()">
            &times;
        </button>
    `;
    
    alertContainer.appendChild(alertElement);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        if (alertElement.parentElement) {
            alertElement.remove();
        }
    }, 5000);
}

// Utility functions
function formatDate(dateString) {
    if (!dateString) return '';
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR');
}

function formatTime(timeString) {
    if (!timeString) return '';
    const time = new Date(timeString);
    return time.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
}

function formatDateTime(dateTimeString) {
    if (!dateTimeString) return '';
    const dateTime = new Date(dateTimeString);
    return dateTime.toLocaleString('fr-FR');
}

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Export functions for global access
window.HMS = {
    loadModule,
    showModal,
    closeModal,
    showAlert,
    showPatientModal,
    callPatient,
    refreshQueue,
    formatDate,
    formatTime,
    formatDateTime
};

