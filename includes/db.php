<?php
// ─────────────────────────────────────────────────────────────
//  PrintPro — Central Database Configuration
//  Loads credentials from includes/config.php (gitignored) or
//  environment variables, falling back to local XAMPP defaults.
// ─────────────────────────────────────────────────────────────

$configFile = __DIR__ . '/config.php';
$config = file_exists($configFile) ? require $configFile : [];

$host = $config['host'] ?? (getenv('DB_HOST') ?: 'localhost');
$db   = $config['db']   ?? (getenv('DB_NAME') ?: 'printpro');
$user = $config['user'] ?? (getenv('DB_USER') ?: 'root');
$pass = $config['pass'] ?? (getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    error_log('PrintPro DB connection error: ' . $e->getMessage());
    http_response_code(500);
    // Fail gracefully with a JSON error for API calls
    if (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], '/api/') !== false) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Database connection failed. Please try again later.']);
    } else {
        echo 'Service temporarily unavailable. Please try again later.';
    }
    exit;
}

// Register shutdown function to ensure connection is always closed
register_shutdown_function(function() use (&$pdo) {
    if ($pdo !== null) {
        $pdo = null;
    }
});
?>