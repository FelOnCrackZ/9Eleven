<?php
/**
 * config.php
 * Conexión a la base de datos + helpers de sesión/autenticación.
 * Este archivo se incluye al inicio de TODAS las páginas del sistema.
 */

session_start();

// ----------------------------------------------------
// Conexión a la base de datos (XAMPP - MySQL/MariaDB)
// ----------------------------------------------------
$archivoConfiguracion = __DIR__ . '/config.local.php';
$configLocal = is_file($archivoConfiguracion)
    ? require $archivoConfiguracion
    : require __DIR__ . '/config.local.example.php';

define('DB_HOST', $configLocal['db_host'] ?? '127.0.0.1');
define('DB_NAME', $configLocal['db_name'] ?? 'db_9eleven');
define('DB_USER', $configLocal['db_user'] ?? 'root');
define('DB_PASS', $configLocal['db_pass'] ?? '');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die("Error de conexión a la base de datos: " . htmlspecialchars($e->getMessage()));
}

// ----------------------------------------------------
// Helpers de autenticación
// ----------------------------------------------------

/**
 * Devuelve true si hay un administrador con sesión activa.
 */
function estaLogueado(): bool
{
    return isset($_SESSION['admin_id']);
}

/**
 * Obliga a que exista sesión activa; si no, redirige al login.
 * Se llama al inicio de toda página protegida (dashboard, productos, etc).
 */
function requerirLogin(): void
{
    if (!estaLogueado()) {
        header('Location: index.php');
        exit;
    }
}

/**
 * Escapa texto para salida segura en HTML.
 */
function h(?string $valor): string
{
    return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Formatea un número como pesos colombianos. Ej: 1200 -> $1.200
 */
function formatoPesos($valor): string
{
    return '$' . number_format((float)$valor, 0, ',', '.');
}

// ----------------------------------------------------
// Protección CSRF (token por sesión)
// ----------------------------------------------------

/**
 * Genera un token CSRF seguro y lo almacena en la sesión.
 */
function generarTokenCsrf(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Valida el token CSRF recibido mediante POST.
 */
function validarTokenCsrf(): bool
{
    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], (string) $_POST['csrf_token']);
}

/**
 * Devuelve el token CSRF actual.
 * Se conserva por compatibilidad con el código existente.
 */
function csrfToken(): string
{
    return generarTokenCsrf();
}

/**
 * Genera el campo oculto para formularios.
 */
function csrfCampo(): string
{
    return '<input type="hidden" name="csrf_token" value="' . h(generarTokenCsrf()) . '">';
}

/**
 * Valida el token CSRF.
 * Se conserva por compatibilidad con el código existente.
 */
function csrfValido(): bool
{
    return validarTokenCsrf();
}
