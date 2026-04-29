
<?php
// includes/db_connect.php
// PDO bilan MySQL ulanish

$host = '127.0.0.1';
$db   = 'e_apteka';      // sizning DB nomingiz
$user = 'root';          // Laragon default root
$pass = '';              // Laragon default parolsiz, agar parol bo'lsa qo'ying
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // ishlab chiqishda aniq xatoni ko'rsatish qulay, production da kamaytiring
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
