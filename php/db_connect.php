<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Configuración de base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'tienda_virtual');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('DB_DEBUG', true); // Cambia a false en producción

$dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    ensure_database_schema($pdo);
} catch (PDOException $e) {
    if (DB_DEBUG) {
        echo '<div style="font-family: Arial, sans-serif; padding: 20px; background: #fee2e2; color: #991b1b; border-radius: 12px; margin: 20px;">';
        echo '<h2>Error de conexión con la base de datos</h2>';
        echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
        echo '</div>';
    }
    $pdo = null;
}

function is_logged_in(): bool
{
    return isset($_SESSION['user']) && !empty($_SESSION['user']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function require_role(string $roleRequired): void
{
    require_login();
    if (!isset($_SESSION['user']['role']) || strtoupper($_SESSION['user']['role']) !== strtoupper($roleRequired)) {
        header('Location: dashboard.php');
        exit;
    }
}

function is_admin(): bool
{
    return is_logged_in() && strtoupper($_SESSION['user']['role'] ?? '') === 'ADMIN';
}

function db_has_column(PDO $pdo, string $table, string $column): bool
{
    try {
        $stmt = $pdo->prepare('SHOW COLUMNS FROM ' . $table . ' LIKE ?');
        $stmt->execute([$column]);
        return (bool)$stmt->fetch();
    } catch (Exception $e) {
        return false;
    }
}

function db_table_exists(PDO $pdo, string $table): bool
{
    try {
        $stmt = $pdo->prepare('SHOW TABLES LIKE ?');
        $stmt->execute([$table]);
        return (bool)$stmt->fetch();
    } catch (Exception $e) {
        return false;
    }
}

function db_maybe_add_column(PDO $pdo, string $table, string $column, string $definition): void
{
    if (!db_has_column($pdo, $table, $column)) {
        $pdo->exec(sprintf('ALTER TABLE `%s` ADD COLUMN `%s` %s', $table, $column, $definition));
    }
}

function ensure_database_schema(PDO $pdo): void
{
    if (!db_table_exists($pdo, 'INVENTARIO')) {
        $pdo->exec(
            'CREATE TABLE IF NOT EXISTS `INVENTARIO` (
                `ID_INVENTARIO` INT AUTO_INCREMENT PRIMARY KEY,
                `ID_PRODUCTO` INT NOT NULL,
                `TALLA` VARCHAR(50) DEFAULT NULL,
                `CANTIDAD` INT DEFAULT NULL,
                `ULTIMA_ACTUALIZACION` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (`ID_PRODUCTO`) REFERENCES `PRODUCTOS`(`ID_PRODUCTO`) ON DELETE CASCADE ON UPDATE CASCADE
            ) ENGINE=InnoDB'
        );
    } else {
        db_maybe_add_column($pdo, 'INVENTARIO', 'TALLA', 'VARCHAR(50) DEFAULT NULL');
        db_maybe_add_column($pdo, 'INVENTARIO', 'CANTIDAD', 'INT DEFAULT NULL');
    }

    if (db_table_exists($pdo, 'PRODUCTOS')) {
        db_maybe_add_column($pdo, 'PRODUCTOS', 'COLOR_CODIGO', 'VARCHAR(20) DEFAULT NULL');
    }
}

function is_client(): bool
{
    return is_logged_in() && strtoupper($_SESSION['user']['role'] ?? '') === 'CLIENTE';
}
