<?php
/**
 * Hospital Management System - Developer Dashboard
 * 
 * This file provides a dashboard for developers to monitor the system
 * and check the status of various components.
 */

// Define the application base path
define('BASE_PATH', dirname(__DIR__));

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load database configuration
$config = require BASE_PATH . '/config/database.php';

// Check directories and permissions
$directories = [
    'app' => BASE_PATH . '/app',
    'config' => BASE_PATH . '/config',
    'public' => BASE_PATH . '/public',
    'storage' => BASE_PATH . '/storage',
    'storage/logs' => BASE_PATH . '/storage/logs',
    'storage/uploads' => BASE_PATH . '/storage/uploads',
];

$directoryStatus = [];
foreach ($directories as $name => $path) {
    $directoryStatus[$name] = [
        'exists' => file_exists($path),
        'writable' => is_writable($path),
        'path' => $path,
    ];
}

// Check PHP extensions
$requiredExtensions = [
    'pdo',
    'pdo_pgsql',
    'json',
    'mbstring',
];

$extensionStatus = [];
foreach ($requiredExtensions as $extension) {
    $extensionStatus[$extension] = extension_loaded($extension);
}

// Check database connection
$dbConnectionStatus = [
    'success' => false,
    'message' => '',
];

try {
    $dsn = "pgsql:host={$config['connections']['pgsql']['host']};port={$config['connections']['pgsql']['port']}";
    $pdo = new PDO(
        $dsn,
        $config['connections']['pgsql']['username'],
        $config['connections']['pgsql']['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    
    // Check if database exists
    $stmt = $pdo->query("SELECT 1 FROM pg_database WHERE datname = '{$config['connections']['pgsql']['database']}'");
    $databaseExists = $stmt->fetch(PDO::FETCH_COLUMN);
    
    if ($databaseExists) {
        $dbConnectionStatus['success'] = true;
        $dbConnectionStatus['message'] = 'Database connection successful';
        
        // Connect to the specific database
        $dsn = "pgsql:host={$config['connections']['pgsql']['host']};port={$config['connections']['pgsql']['port']};dbname={$config['connections']['pgsql']['database']}";
        $dbConnection = new PDO(
            $dsn,
            $config['connections']['pgsql']['username'],
            $config['connections']['pgsql']['password'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        
        // Check if tables exist
        $stmt = $dbConnection->query("SELECT table_name FROM information_schema.tables WHERE table_schema = 'public'");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    } else {
        $dbConnectionStatus['message'] = "Database '{$config['connections']['pgsql']['database']}' does not exist";
    }
} catch (PDOException $e) {
    $dbConnectionStatus['message'] = 'Database connection error: ' . $e->getMessage();
}

// Get PHP info
$phpVersion = phpversion();
$serverInfo = $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown';
$documentRoot = $_SERVER['DOCUMENT_ROOT'];
$requestUri = $_SERVER['REQUEST_URI'];

// Get file count by type
function countFilesByType($directory, $extensions) {
    $counts = [];
    
    foreach ($extensions as $ext) {
        $counts[$ext] = 0;
    }
    
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));
    foreach ($it as $file) {
        if ($file->isFile()) {
            $extension = strtolower(pathinfo($file->getFilename(), PATHINFO_EXTENSION));
            if (isset($counts[$extension])) {
                $counts[$extension]++;
            }
        }
    }
    
    return $counts;
}

$fileExtensions = ['php', 'sql', 'js', 'css', 'html'];
$fileCounts = countFilesByType(BASE_PATH, $fileExtensions);
$totalFiles = array_sum($fileCounts);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HospitalMS - Developer Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        .header {
            background-color: #343a40;
            color: white;
            padding: 20px 0;
            margin-bottom: 30px;
        }
        .card {
            margin-bottom: 20px;
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        .table-hover tbody tr:hover {
            background-color: rgba(13, 110, 253, 0.05);
        }
        .status-badge {
            width: 100px;
            text-align: center;
        }
        .refresh-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 100;
        }
    </style>
</head>
<body>
    <div class="header text-center">
        <h1><i class="bi bi-hospital"></i> Hospital Management System</h1>
        <p class="lead">Developer Dashboard</p>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-light">
                        <h5><i class="bi bi-info-circle"></i> System Information</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover">
                            <tbody>
                                <tr>
                                    <th>PHP Version</th>
                                    <td><?php echo $phpVersion; ?></td>
                                </tr>
                                <tr>
                                    <th>Server</th>
                                    <td><?php echo $serverInfo; ?></td>
                                </tr>
                                <tr>
                                    <th>Document Root</th>
                                    <td><?php echo $documentRoot; ?></td>
                                </tr>
                                <tr>
                                    <th>Request URI</th>
                                    <td><?php echo $requestUri; ?></td>
                                </tr>
                                <tr>
                                    <th>Total Files</th>
                                    <td><?php echo $totalFiles; ?></td>
                                </tr>
                                <tr>
                                    <th>Files by Type</th>
                                    <td>
                                        <?php foreach ($fileCounts as $ext => $count): ?>
                                            <span class="badge bg-secondary me-1"><?php echo $ext; ?>: <?php echo $count; ?></span>
                                        <?php endforeach; ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header bg-light">
                        <h5><i class="bi bi-puzzle"></i> PHP Extensions</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Extension</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($extensionStatus as $extension => $loaded): ?>
                                <tr>
                                    <td><?php echo $extension; ?></td>
                                    <td>
                                        <?php if ($loaded): ?>
                                            <span class="badge bg-success status-badge">Loaded</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger status-badge">Not Loaded</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-light">
                        <h5><i class="bi bi-folder"></i> Directory Status</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Directory</th>
                                    <th>Status</th>
                                    <th>Writable</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($directoryStatus as $name => $status): ?>
                                <tr>
                                    <td><?php echo $name; ?></td>
                                    <td>
                                        <?php if ($status['exists']): ?>
                                            <span class="badge bg-success status-badge">Exists</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger status-badge">Missing</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($status['writable']): ?>
                                            <span class="badge bg-success status-badge">Writable</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning status-badge">Not Writable</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header bg-light">
                        <h5><i class="bi bi-database"></i> Database Status</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <?php if ($dbConnectionStatus['success']): ?>
                                <div class="alert alert-success">
                                    <i class="bi bi-check-circle"></i> 
                                    <?php echo $dbConnectionStatus['message']; ?>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-danger">
                                    <i class="bi bi-exclamation-triangle"></i> 
                                    <?php echo $dbConnectionStatus['message']; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <?php if ($dbConnectionStatus['success'] && !empty($tables)): ?>
                        <h6>Database Tables</h6>
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Table Name</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tables as $table): ?>
                                <tr>
                                    <td><?php echo $table; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <h6>Database Configuration</h6>
                            <table class="table table-sm">
                                <tbody>
                                    <tr>
                                        <th>Host</th>
                                        <td><?php echo $config['connections']['pgsql']['host']; ?></td>
                                    </tr>
                                    <tr>
                                        <th>Port</th>
                                        <td><?php echo $config['connections']['pgsql']['port']; ?></td>
                                    </tr>
                                    <tr>
                                        <th>Database</th>
                                        <td><?php echo $config['connections']['pgsql']['database']; ?></td>
                                    </tr>
                                    <tr>
                                        <th>Username</th>
                                        <td><?php echo $config['connections']['pgsql']['username']; ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5><i class="bi bi-link"></i> Quick Links</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <a href="index.php" class="btn btn-outline-primary mb-2 w-100">
                            <i class="bi bi-house"></i> Main Application
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="dev.php" class="btn btn-outline-secondary mb-2 w-100">
                            <i class="bi bi-arrow-clockwise"></i> Refresh Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <button class="btn btn-primary btn-lg rounded-circle refresh-btn" onclick="window.location.reload()">
        <i class="bi bi-arrow-clockwise"></i>
    </button>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>