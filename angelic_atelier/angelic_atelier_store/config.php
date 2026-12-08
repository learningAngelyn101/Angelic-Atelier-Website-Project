<?php
declare(strict_types=1);

/*
 * Angelic Atelier database connection.
 * Update these values to match your local MySQL setup.
 */
$host = 'localhost';
$db   = 'angelic_atelier';
$user = 'root';
$pass = ''; // XAMPP default is usually blank.
$charset = 'utf8mb4';

$dsn = "mysql:host={$host};dbname={$db};charset={$charset}";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    exit(
        '<h1>Database connection failed</h1>' .
        '<p>Check that MySQL is running, the angelic_atelier database is imported, ' .
        'and the credentials in <code>config.php</code> are correct.</p>'
    );
}
