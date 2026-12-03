<?php
// Credenciales: variables de entorno (Render) o, en tu PC, el archivo config.local.php (no se sube a GitHub).
$cfg = file_exists(__DIR__ . '/config.local.php') ? (require __DIR__ . '/config.local.php') : [];
$get = fn($k, $d = '') => getenv($k) !== false ? getenv($k) : ($cfg[$k] ?? $d);

$host = $get('DB_HOST');
$port = $get('DB_PORT', '4000');
$db   = $get('DB_NAME', 'test');
$user = $get('DB_USER');
$pass = $get('DB_PASS');

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";

$sslCaAttr     = defined('Pdo\\Mysql::ATTR_SSL_CA') ? Pdo\Mysql::ATTR_SSL_CA : PDO::MYSQL_ATTR_SSL_CA;
$sslVerifyAttr = defined('Pdo\\Mysql::ATTR_SSL_VERIFY_SERVER_CERT') ? Pdo\Mysql::ATTR_SSL_VERIFY_SERVER_CERT : PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT;

// En Linux (Render) usamos los certificados del sistema y verificamos el servidor; en tu PC se mantiene como antes.
$ca = null;
foreach (['/etc/ssl/certs/ca-certificates.crt', '/etc/pki/tls/certs/ca-bundle.crt'] as $f) {
    if (is_file($f)) { $ca = $f; break; }
}
$verify = $ca !== null && $get('DB_SSL_VERIFY', '1') !== '0';

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
    $sslCaAttr                   => $ca ?? true,
    $sslVerifyAttr               => $verify,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    error_log('Error de conexión a la BD: ' . $e->getMessage()); // el detalle queda en los logs, no en pantalla
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'No se pudo conectar con la base de datos.']);
    exit;
}
