<?php
/**
 * public/index.php  -  Front controller (the single entry point).
 *
 * Every request goes through this file. It does 4 simple things:
 *   1. Start the session and a small autoloader (so classes load automatically)
 *   2. Define a few helper functions used by controllers and views
 *   3. Read the current URL and find which controller method to run (routing)
 *   4. Run that controller method
 *
 * Run locally with:  php -S localhost:8000 -t public public/index.php
 */

declare(strict_types=1);

// Show errors while developing (turn off on a real production server).
error_reporting(E_ALL);
ini_set('display_errors', '1');

session_start();

// -----------------------------------------------------------------------------
// Paths
// -----------------------------------------------------------------------------
define('ROOT_PATH', dirname(__DIR__));          // the pharmafefo/ folder
define('SRC_PATH', ROOT_PATH . '/src');
define('TEMPLATES_PATH', ROOT_PATH . '/templates');

// Load a simple ".env" file (if it exists) so DB settings can live there.
// Each line looks like KEY=value. Lines starting with # are comments.
$envFile = ROOT_PATH . '/.env';
if (is_file($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$name, $value] = explode('=', $line, 2);
        putenv(trim($name) . '=' . trim($value));
    }
}

// Load the database configuration (defines the global Database class).
require ROOT_PATH . '/config/database.php';

// -----------------------------------------------------------------------------
// Tiny autoloader: maps the "App\" namespace to the src/ folder.
// Example:  App\Repository\UserRepository  ->  src/Repository/UserRepository.php
// -----------------------------------------------------------------------------
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (str_starts_with($class, $prefix)) {
        $relative = substr($class, strlen($prefix));          // Repository\UserRepository
        $file = SRC_PATH . '/' . str_replace('\\', '/', $relative) . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
});

// =============================================================================
//  HELPER FUNCTIONS (small reusable tools for controllers and views)
// =============================================================================

/**
 * Render a view inside the main layout (header + content + footer).
 * $template is a path like "products/index" (without .php).
 */
function view(string $template, array $data = []): void
{
    // Make every key of $data available as a variable inside the view.
    extract($data);

    require TEMPLATES_PATH . '/layout/header.php';
    require TEMPLATES_PATH . '/' . $template . '.php';
    require TEMPLATES_PATH . '/layout/footer.php';
}

/**
 * Render the login view WITHOUT the sidebar layout.
 */
function viewPlain(string $template, array $data = []): void
{
    extract($data);
    require TEMPLATES_PATH . '/' . $template . '.php';
}

/**
 * Send the user to another page and stop.
 */
function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

/**
 * Escape text before printing it in HTML (prevents broken pages / XSS).
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Return the logged-in user info stored in the session (or null).
 */
function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

/**
 * Stop the page if nobody is logged in (protects every page).
 */
function requireLogin(): void
{
    if (currentUser() === null) {
        redirect('/login');
    }
}

/**
 * Stop the page if the user role is not allowed.
 * ADMIN is always allowed (it is the super user).
 */
function requireRole(array $allowedRoles): void
{
    requireLogin();
    $role = currentUser()['role'];
    if ($role !== 'ADMIN' && !in_array($role, $allowedRoles, true)) {
        http_response_code(403);
        view('errors/forbidden');
        exit;
    }
}

/** Save a one-time flash message (shown on the next page). */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

/** Get and clear all flash messages. */
function getFlash(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

/** Create / get the CSRF token used to protect forms. */
function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

/** Print a hidden CSRF input for forms. */
function csrfField(): string
{
    return '<input type="hidden" name="csrf" value="' . csrfToken() . '">';
}

/** Check the CSRF token of a POST form. Stops the request if it is wrong. */
function verifyCsrf(): void
{
    $sent = $_POST['csrf'] ?? '';
    if (!hash_equals(csrfToken(), $sent)) {
        http_response_code(419);
        die('Invalid CSRF token. Please go back and try again.');
    }
}

/**
 * Work out the alert color for a given expiry date.
 * Rules:
 *   EXPIRED : date already passed
 *   RED     : 30 days or less left
 *   ORANGE  : 90 days or less left
 *   GREEN   : more than 90 days (typically several months) left
 *
 * Returns an array: level, label, badge (Bootstrap class) and days left.
 */
function alertLevel(string $expiryDate): array
{
    $today = new DateTime('today');
    $expiry = new DateTime($expiryDate);
    $days = (int) $today->diff($expiry)->format('%r%a'); // %r keeps the sign

    if ($days < 0) {
        return ['level' => 'EXPIRED', 'label' => 'Expire', 'badge' => 'bg-dark', 'days' => $days];
    }
    if ($days <= 30) {
        return ['level' => 'RED', 'label' => 'Critique', 'badge' => 'bg-danger', 'days' => $days];
    }
    if ($days <= 90) {
        return ['level' => 'ORANGE', 'label' => 'Bientot', 'badge' => 'bg-warning text-dark', 'days' => $days];
    }
    return ['level' => 'GREEN', 'label' => 'Bon', 'badge' => 'bg-success', 'days' => $days];
}

/** Print a ready-to-use Bootstrap badge for an expiry date. */
function alertBadge(string $expiryDate): string
{
    $a = alertLevel($expiryDate);
    return '<span class="badge ' . $a['badge'] . '">' . e($a['label']) . '</span>';
}

// =============================================================================
//  ROUTING
// =============================================================================

// If the built-in PHP server is asked for a real file (css, js, images),
// let it serve that file directly instead of running the router.
if (php_sapi_name() === 'cli-server') {
    $requested = ROOT_PATH . '/public' . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($requested)) {
        return false;
    }
}

// The current HTTP method (GET / POST) and path (without query string).
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = rtrim($path, '/');          // "/products/" -> "/products"
if ($path === '') {
    $path = '/';
}

// The routing table: "METHOD path" => [ControllerClass, method]
use App\Controller\AuthController;
use App\Controller\DashboardController;
use App\Controller\ProductController;
use App\Controller\StockController;
use App\Controller\AlertController;
use App\Controller\UserController;

$routes = [
    // Home / dashboard
    'GET /'                     => [DashboardController::class, 'index'],
    'GET /dashboard'            => [DashboardController::class, 'index'],

    // Authentication
    'GET /login'                => [AuthController::class, 'showLogin'],
    'POST /login'               => [AuthController::class, 'login'],
    'GET /logout'               => [AuthController::class, 'logout'],

    // Products
    'GET /products'             => [ProductController::class, 'index'],
    'GET /products/create'      => [ProductController::class, 'create'],
    'POST /products/store'      => [ProductController::class, 'store'],
    'GET /products/edit'        => [ProductController::class, 'edit'],
    'POST /products/update'     => [ProductController::class, 'update'],
    'POST /products/delete'     => [ProductController::class, 'delete'],

    // Stock (batches + entries + exits + movements)
    'GET /stock'                => [StockController::class, 'index'],
    'GET /stock/batch/create'   => [StockController::class, 'createBatch'],
    'POST /stock/batch/store'   => [StockController::class, 'storeBatch'],
    'GET /stock/entry'          => [StockController::class, 'entryForm'],
    'POST /stock/entry/store'   => [StockController::class, 'storeEntry'],
    'GET /stock/exit'           => [StockController::class, 'exitForm'],
    'POST /stock/exit/store'    => [StockController::class, 'storeExit'],
    'GET /stock/movements'      => [StockController::class, 'movements'],

    // Alerts (and pharmacien actions: critical filter, returns, inventory)
    'GET /alerts'               => [AlertController::class, 'index'],
    'GET /alerts/critical'      => [AlertController::class, 'critical'],
    'GET /alerts/returns'       => [AlertController::class, 'returns'],
    'POST /alerts/return'       => [AlertController::class, 'storeReturn'],

    // Loss reports (admin) - handled by the dashboard controller
    'GET /reports/loss'         => [DashboardController::class, 'lossReports'],
    'POST /reports/loss/store'  => [DashboardController::class, 'storeLoss'],

    // Users (admin only)
    'GET /users'                => [UserController::class, 'index'],
    'GET /users/create'         => [UserController::class, 'create'],
    'POST /users/store'         => [UserController::class, 'store'],
    'GET /users/edit'           => [UserController::class, 'edit'],
    'POST /users/update'        => [UserController::class, 'update'],
    'POST /users/delete'        => [UserController::class, 'delete'],
];

$key = $method . ' ' . $path;

if (isset($routes[$key])) {
    [$controllerClass, $action] = $routes[$key];
    $controller = new $controllerClass();
    $controller->$action();
} else {
    http_response_code(404);
    // Only show the styled 404 if the user is logged in, else go to login.
    if (currentUser() === null) {
        redirect('/login');
    }
    view('errors/not_found');
}
