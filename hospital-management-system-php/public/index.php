<?php
/**
 * Hospital Management System - Main Entry Point
 * 
 * This file serves as the main entry point for the Hospital Management System.
 * It handles routing and bootstraps the application.
 */

// Define the application base path
define('BASE_PATH', dirname(__DIR__));

// Auto-load function for classes
spl_autoload_register(function ($class) {
    $file = BASE_PATH . '/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require $file;
        return true;
    }
    return false;
});

// Load configuration
$config = require BASE_PATH . '/config/database.php';

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Handle database connection
try {
    $dsn = "pgsql:host={$config['connections']['pgsql']['host']};port={$config['connections']['pgsql']['port']};dbname={$config['connections']['pgsql']['database']}";
    $pdo = new PDO(
        $dsn,
        $config['connections']['pgsql']['username'],
        $config['connections']['pgsql']['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    // Show database connection error
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode([
        'success' => false,
        'message' => 'Database connection error: ' . $e->getMessage()
    ]);
    exit;
}

// Simple routing based on the request path and method
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Parse the URL path
$path = parse_url($requestUri, PHP_URL_PATH);
$pathSegments = explode('/', trim($path, '/'));

// API Routing
if (count($pathSegments) > 0 && $pathSegments[0] === 'api') {
    // Set content type to JSON
    header('Content-Type: application/json');
    
    // Extract the resource and ID
    $resource = $pathSegments[1] ?? '';
    $id = $pathSegments[2] ?? null;
    $subResource = $pathSegments[3] ?? null;
    
    // Process the request based on the resource
    switch ($resource) {
        case 'patients':
            $controller = new App\Controllers\PatientController($pdo);
            handleResource($controller, $requestMethod, $id, $subResource);
            break;
            
        case 'consultations':
            $controller = new App\Controllers\ConsultationController($pdo);
            handleResource($controller, $requestMethod, $id, $subResource);
            break;
            
        case 'lims':
            $controller = new App\Controllers\LIMSController($pdo);
            handleResource($controller, $requestMethod, $id, $subResource);
            break;
            
        case 'assurance':
            $controller = new App\Controllers\AssuranceController($pdo);
            handleResource($controller, $requestMethod, $id, $subResource);
            break;
            
        case 'facturation':
            $controller = new App\Controllers\FacturationController($pdo);
            handleResource($controller, $requestMethod, $id, $subResource);
            break;
            
        case 'queue':
            $controller = new App\Controllers\QueueController($pdo);
            handleResource($controller, $requestMethod, $id, $subResource);
            break;
            
        default:
            // Resource not found
            header('HTTP/1.1 404 Not Found');
            echo json_encode([
                'success' => false,
                'message' => 'API endpoint not found'
            ]);
            break;
    }
} else {
    // Serve the HTML frontend
    include BASE_PATH . '/public/frontend.php';
}

/**
 * Handle RESTful resource requests
 * 
 * @param object $controller The controller object
 * @param string $method The HTTP method
 * @param string|null $id The resource ID
 * @param string|null $subResource The sub-resource name
 */
function handleResource($controller, $method, $id = null, $subResource = null) {
    // Get request data
    $requestData = json_decode(file_get_contents('php://input'), true) ?? [];
    
    try {
        switch ($method) {
            case 'GET':
                if ($id !== null) {
                    if ($subResource !== null) {
                        // Get sub-resource for a specific resource (e.g., /patients/1/consultations)
                        $methodName = 'get' . ucfirst($subResource) . 'By' . ucfirst(substr(get_class($controller), strrpos(get_class($controller), '\\') + 1, -10));
                        if (method_exists($controller, $methodName)) {
                            $result = $controller->$methodName($id);
                            echo json_encode([
                                'success' => true,
                                'data' => $result
                            ]);
                        } else {
                            header('HTTP/1.1 404 Not Found');
                            echo json_encode([
                                'success' => false,
                                'message' => 'Method not found: ' . $methodName
                            ]);
                        }
                    } else {
                        // Get a specific resource (e.g., /patients/1)
                        $methodName = 'get' . ucfirst(substr(get_class($controller), strrpos(get_class($controller), '\\') + 1, -10)) . 'ById';
                        if (method_exists($controller, $methodName)) {
                            $result = $controller->$methodName($id);
                            if ($result !== null) {
                                echo json_encode([
                                    'success' => true,
                                    'data' => $result
                                ]);
                            } else {
                                header('HTTP/1.1 404 Not Found');
                                echo json_encode([
                                    'success' => false,
                                    'message' => 'Resource not found'
                                ]);
                            }
                        } else {
                            header('HTTP/1.1 404 Not Found');
                            echo json_encode([
                                'success' => false,
                                'message' => 'Method not found: ' . $methodName
                            ]);
                        }
                    }
                } else {
                    // Get all resources (e.g., /patients)
                    $methodName = 'getAll' . ucfirst(substr(get_class($controller), strrpos(get_class($controller), '\\') + 1, -10)) . 's';
                    if (method_exists($controller, $methodName)) {
                        $result = $controller->$methodName();
                        echo json_encode([
                            'success' => true,
                            'data' => $result
                        ]);
                    } else {
                        header('HTTP/1.1 404 Not Found');
                        echo json_encode([
                            'success' => false,
                            'message' => 'Method not found: ' . $methodName
                        ]);
                    }
                }
                break;
                
            case 'POST':
                if ($id !== null && $subResource !== null) {
                    // Create a sub-resource for a specific resource (e.g., /patients/1/consultations)
                    $methodName = 'add' . ucfirst(substr($subResource, 0, -1));
                    if (method_exists($controller, $methodName)) {
                        $requestData[substr(get_class($controller), strrpos(get_class($controller), '\\') + 1, -10) . 'Id'] = $id;
                        $result = $controller->$methodName($requestData);
                        echo json_encode([
                            'success' => true,
                            'data' => $result
                        ]);
                    } else {
                        header('HTTP/1.1 404 Not Found');
                        echo json_encode([
                            'success' => false,
                            'message' => 'Method not found: ' . $methodName
                        ]);
                    }
                } else {
                    // Create a new resource (e.g., /patients)
                    $methodName = 'create' . ucfirst(substr(get_class($controller), strrpos(get_class($controller), '\\') + 1, -10));
                    if (method_exists($controller, $methodName)) {
                        $result = $controller->$methodName($requestData);
                        echo json_encode([
                            'success' => true,
                            'data' => $result
                        ]);
                    } else {
                        header('HTTP/1.1 404 Not Found');
                        echo json_encode([
                            'success' => false,
                            'message' => 'Method not found: ' . $methodName
                        ]);
                    }
                }
                break;
                
            case 'PUT':
                // Update a resource (e.g., /patients/1)
                if ($id !== null) {
                    $methodName = 'update' . ucfirst(substr(get_class($controller), strrpos(get_class($controller), '\\') + 1, -10));
                    if (method_exists($controller, $methodName)) {
                        $result = $controller->$methodName($id, $requestData);
                        if ($result !== null) {
                            echo json_encode([
                                'success' => true,
                                'data' => $result
                            ]);
                        } else {
                            header('HTTP/1.1 404 Not Found');
                            echo json_encode([
                                'success' => false,
                                'message' => 'Resource not found'
                            ]);
                        }
                    } else {
                        header('HTTP/1.1 404 Not Found');
                        echo json_encode([
                            'success' => false,
                            'message' => 'Method not found: ' . $methodName
                        ]);
                    }
                } else {
                    header('HTTP/1.1 400 Bad Request');
                    echo json_encode([
                        'success' => false,
                        'message' => 'Resource ID required for update'
                    ]);
                }
                break;
                
            case 'DELETE':
                // Delete a resource (e.g., /patients/1)
                if ($id !== null) {
                    $methodName = 'delete' . ucfirst(substr(get_class($controller), strrpos(get_class($controller), '\\') + 1, -10));
                    if (method_exists($controller, $methodName)) {
                        $result = $controller->$methodName($id);
                        echo json_encode([
                            'success' => $result
                        ]);
                    } else {
                        header('HTTP/1.1 404 Not Found');
                        echo json_encode([
                            'success' => false,
                            'message' => 'Method not found: ' . $methodName
                        ]);
                    }
                } else {
                    header('HTTP/1.1 400 Bad Request');
                    echo json_encode([
                        'success' => false,
                        'message' => 'Resource ID required for deletion'
                    ]);
                }
                break;
                
            default:
                header('HTTP/1.1 405 Method Not Allowed');
                echo json_encode([
                    'success' => false,
                    'message' => 'HTTP method not supported'
                ]);
                break;
        }
    } catch (Exception $e) {
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
}