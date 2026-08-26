<?php
/**
 * Central configuration + database bootstrap for Halal Food Finder.
 *
 * Credentials are NEVER hard-coded here. They resolve in this order:
 *   1. Environment variables      (DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT)
 *   2. config/config.local.php    (git-ignored — copy config.local.example.php)
 *   3. Safe local XAMPP defaults  (127.0.0.1 / root / no password / halal_food)
 *
 * On first run the app auto-creates the database + tables and seeds a demo
 * admin and sample restaurants, so it works straight after unzip on XAMPP.
 */

/* ------------------------------------------------------------------ *
 * 1. Resolve configuration
 * ------------------------------------------------------------------ */
$defaults = [
    'db_host'  => '127.0.0.1',
    'db_user'  => 'root',
    'db_pass'  => '',
    'db_name'  => 'halal_food',
    'db_port'  => 3306,
    'base_url' => null,   // null => auto-detect from the request
    'debug'    => null,   // null => auto (on for localhost, off elsewhere)
];

$local     = [];
$localFile = __DIR__ . '/config.local.php';
if (is_file($localFile)) {
    $loaded = require $localFile;
    if (is_array($loaded)) {
        $local = $loaded;
    }
}

$env = [];
foreach ([
    'db_host'  => 'DB_HOST',
    'db_user'  => 'DB_USER',
    'db_pass'  => 'DB_PASS',
    'db_name'  => 'DB_NAME',
    'db_port'  => 'DB_PORT',
    'base_url' => 'APP_BASE_URL',
    'debug'    => 'APP_DEBUG',
] as $key => $envName) {
    $val = getenv($envName);
    if ($val !== false && $val !== '') {
        $env[$key] = $val;
    }
}

$cfg = array_merge($defaults, $local, $env);

define('DB_HOST', $cfg['db_host']);
define('DB_USER', $cfg['db_user']);
define('DB_PASS', $cfg['db_pass']);
define('DB_NAME', $cfg['db_name']);
define('DB_PORT', (int) $cfg['db_port']);

/* ------------------------------------------------------------------ *
 * 2. Base URL (auto-detected so it works in any sub-folder)
 * ------------------------------------------------------------------ */
if (!defined('BASE_URL')) {
    if (!empty($cfg['base_url'])) {
        define('BASE_URL', rtrim($cfg['base_url'], '/') . '/');
    } else {
        $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
        define('BASE_URL', ($dir === '/' || $dir === '.' || $dir === '') ? '/' : rtrim($dir, '/') . '/');
    }
}

/* ------------------------------------------------------------------ *
 * 3. Error reporting (verbose locally, silent + logged in production)
 * ------------------------------------------------------------------ */
$host    = $_SERVER['SERVER_NAME'] ?? ($_SERVER['HTTP_HOST'] ?? '');
$isLocal = in_array($host, ['localhost', '127.0.0.1', '::1'], true)
        || (bool) preg_match('/\.(test|local|localhost)$/i', (string) $host);

$debug = $cfg['debug'] === null ? $isLocal : filter_var($cfg['debug'], FILTER_VALIDATE_BOOLEAN);

error_reporting(E_ALL);
ini_set('display_errors', $debug ? '1' : '0');
ini_set('log_errors', '1');
define('APP_DEBUG', (bool) $debug);

/* ------------------------------------------------------------------ *
 * 4. Database connection (singleton) + auto-installer
 * ------------------------------------------------------------------ */
function getDB(): mysqli
{
    static $conn = null;
    if ($conn instanceof mysqli) {
        return $conn;
    }

    mysqli_report(MYSQLI_REPORT_OFF); // we handle errors ourselves

    $conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

    // Database missing (common on a brand-new local XAMPP) → try to create it.
    if ($conn->connect_errno === 1049) {
        $bootstrap = @new mysqli(DB_HOST, DB_USER, DB_PASS, '', DB_PORT);
        if (!$bootstrap->connect_errno) {
            $name = str_replace('`', '', DB_NAME);
            $bootstrap->query("CREATE DATABASE IF NOT EXISTS `{$name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $bootstrap->close();
            $conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
        }
    }

    if ($conn->connect_errno) {
        error_log('Halal Food Finder DB connection failed: ' . $conn->connect_error);
        http_response_code(503);
        die('A database error occurred. Please make sure MySQL is running, then try again.');
    }

    $conn->set_charset('utf8mb4');
    install_schema($conn);

    return $conn;
}

/**
 * Idempotent installer / migrator. Runs once per request; cheap when the
 * schema is already present.
 */
function install_schema(mysqli $conn): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;

    $usersExists = ($res = @$conn->query("SHOW TABLES LIKE 'users'")) && $res->num_rows > 0;
    if ($res instanceof mysqli_result) {
        $res->free();
    }

    // Fresh install: build everything and seed demo data.
    if (!$usersExists) {
        create_tables($conn);
        seed_demo_data($conn);
        return;
    }

    // Existing install: make sure newer columns are present (safe migration).
    if (!column_exists($conn, 'restaurants', 'cuisine')) {
        @$conn->query("ALTER TABLE restaurants ADD COLUMN cuisine VARCHAR(80) DEFAULT NULL AFTER country");
    }
}

function create_tables(mysqli $conn): void
{
    $conn->query("
        CREATE TABLE IF NOT EXISTS users (
            id         INT AUTO_INCREMENT PRIMARY KEY,
            name       VARCHAR(120) NOT NULL,
            email      VARCHAR(190) NOT NULL UNIQUE,
            password   VARCHAR(255) NOT NULL,
            country    VARCHAR(100) DEFAULT NULL,
            role       ENUM('user','admin') NOT NULL DEFAULT 'user',
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $conn->query("
        CREATE TABLE IF NOT EXISTS restaurants (
            id          INT AUTO_INCREMENT PRIMARY KEY,
            user_id     INT NOT NULL,
            name        VARCHAR(160) NOT NULL,
            address     VARCHAR(255) NOT NULL,
            city        VARCHAR(100) NOT NULL,
            country     VARCHAR(100) NOT NULL,
            cuisine     VARCHAR(80)  DEFAULT NULL,
            phone       VARCHAR(40)  DEFAULT NULL,
            description TEXT         DEFAULT NULL,
            image       VARCHAR(255) DEFAULT NULL,
            status      ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
            created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_status (status),
            INDEX idx_country (country),
            CONSTRAINT fk_rest_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
}

function column_exists(mysqli $conn, string $table, string $column): bool
{
    $table  = $conn->real_escape_string($table);
    $column = $conn->real_escape_string($column);
    $res    = @$conn->query("SHOW COLUMNS FROM `{$table}` LIKE '{$column}'");
    $exists = $res instanceof mysqli_result && $res->num_rows > 0;
    if ($res instanceof mysqli_result) {
        $res->free();
    }
    return $exists;
}

/**
 * Seed a demo admin + a handful of approved restaurants (and one pending one)
 * so a freshly-unzipped copy looks alive immediately. Only runs on a truly
 * empty install, so it never touches real data.
 */
function seed_demo_data(mysqli $conn): void
{
    // --- Demo admin (change the password after first login!) ---
    $adminPass = password_hash('Admin@12345', PASSWORD_BCRYPT);
    $stmt = $conn->prepare(
        "INSERT INTO users (name, email, password, country, role)
         VALUES ('Administrator', 'admin@halalfinder.com', ?, 'Global', 'admin')"
    );
    $stmt->bind_param('s', $adminPass);
    $stmt->execute();
    $adminId = $conn->insert_id;
    $stmt->close();

    // --- A demo member who "submitted" the listings ---
    $memberPass = password_hash('Member@123', PASSWORD_BCRYPT);
    $stmt = $conn->prepare(
        "INSERT INTO users (name, email, password, country, role)
         VALUES ('Aisha Rahman', 'member@halalfinder.com', ?, 'United Kingdom', 'user')"
    );
    $stmt->bind_param('s', $memberPass);
    $stmt->execute();
    $memberId = $conn->insert_id;
    $stmt->close();

    // --- Sample restaurants (mapped to the bundled upload images) ---
    $samples = [
        ['Al-Noor Kitchen',        '42 Edgware Road',        'London',        'United Kingdom',         'Middle Eastern', '+44 20 7946 0111', 'Classic Levantine grills, fresh mezze and charcoal shawarma in the heart of London.',            'rest_69ea4796c0a2a.png', 'approved'],
        ["Sultan's Grill",         'Istiklal Caddesi 128',   'Istanbul',      'Türkiye',                'Turkish',        '+90 212 555 0142', 'Authentic Ottoman-style kebabs, pide and baklava served all day.',                               'rest_69ea48a74b312.png', 'approved'],
        ['Bismillah Biryani House','Road 27, Banani',        'Dhaka',         'Bangladesh',             'Bengali',        '+880 1711 000222', 'Slow-cooked kacchi biryani, beef tehari and traditional Bengali sweets.',                        'rest_69ea49ebadbf3.png', 'approved'],
        ['Marrakech Flavors',      'Boulevard Zerktouni 55', 'Casablanca',    'Morocco',                'Moroccan',       '+212 522 000333', 'Fragrant tagines, couscous royale and mint tea in a warm riad setting.',                         'rest_69ea50507593f.png', 'approved'],
        ['Zaitoon Mediterranean',  'Jumeirah Beach Road',    'Dubai',         'United Arab Emirates',   'Mediterranean',  '+971 4 000 4444',  'Wood-fired flatbreads, fresh seafood and Mediterranean sharing plates.',                         'rest_69ea50c6e973e.png', 'approved'],
        ['Halal House NYC',        '230 W 34th Street',      'New York',      'United States',          'American',       '+1 212 555 0199',  'Smash burgers, buffalo wings and loaded fries — 100% halal comfort food.',                       'rest_69ea512d3ad3b.png', 'approved'],
        ['Karachi Spice',          'Tariq Road, PECHS',      'Karachi',       'Pakistan',               'Pakistani',      '+92 21 3400 0555', 'Sizzling seekh kebabs, nihari and hand-pulled naan straight from the tandoor.',                  'rest_69ea51a096ca6.png', 'approved'],
        ['Nusantara Halal',        'Jalan Alor 18',          'Kuala Lumpur',  'Malaysia',               'Malay',          '+60 3 2000 0666',  'Nasi lemak, rendang and satay bursting with Southeast Asian spice.',                             'rest_69ea526f0e995.jpg', 'approved'],
        ['Cairo Bites',            'Zamalek, 26th July St',  'Cairo',         'Egypt',                  'Egyptian',       '+20 2 3555 0777',  'Koshari, ful medames and grilled kofta — hearty Egyptian street food.',                          'rest_69ea54396d246.png', 'approved'],
        ['Anatolia Kebab',         'Sonnenallee 74',         'Berlin',        'Germany',                'Turkish',        '+49 30 5550 0888', 'Berlin\'s favourite döner, freshly baked lahmacun and homemade ayran.',                          'rest_69ea5576c397b.jpg', 'pending'],
    ];

    $stmt = $conn->prepare(
        "INSERT INTO restaurants
            (user_id, name, address, city, country, cuisine, phone, description, image, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    foreach ($samples as $i => $s) {
        // Spread ownership: first few by admin, the rest by the demo member.
        $owner = $i % 3 === 0 ? $adminId : $memberId;
        $stmt->bind_param(
            'isssssssss',
            $owner, $s[0], $s[1], $s[2], $s[3], $s[4], $s[5], $s[6], $s[7], $s[8]
        );
        $stmt->execute();
    }
    $stmt->close();
}
