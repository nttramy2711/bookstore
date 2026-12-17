<?php
require_once __DIR__ . '/config/database.php';

$phpVersion = PHP_VERSION;
$dbStatus = 'Connected successfully';

try {
    $statement = $pdo->query('SELECT VERSION() AS mysql_version');
    $database = $statement->fetch();
    $mysqlVersion = $database['mysql_version'];
} catch (PDOException $e) {
    $dbStatus = 'Query failed';
    $mysqlVersion = 'Unavailable';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bookstore - Environment Check</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f6fa; margin: 0; padding: 40px 16px; color: #263238; }
        main { max-width: 680px; margin: 0 auto; background: #fff; padding: 28px; border-radius: 12px; box-shadow: 0 4px 18px rgba(0,0,0,.07); }
        h1 { margin-top: 0; color: #2457a7; }
        .status { padding: 12px 14px; margin: 12px 0; background: #edf8f0; border-left: 4px solid #27964b; border-radius: 5px; }
        code { background: #f0f2f5; padding: 2px 6px; border-radius: 4px; }
        small { color: #607080; }
    </style>
</head>
<body>
<main>
    <h1>BOOKSTORE</h1>
    <p>PHP and MySQL Docker environment check</p>
    <div class="status">PHP version: <strong><?php echo htmlspecialchars($phpVersion, ENT_QUOTES, 'UTF-8'); ?></strong></div>
    <div class="status">MySQL version: <strong><?php echo htmlspecialchars($mysqlVersion, ENT_QUOTES, 'UTF-8'); ?></strong></div>
    <div class="status">Database status: <strong><?php echo htmlspecialchars($dbStatus, ENT_QUOTES, 'UTF-8'); ?></strong></div>
    <p><small>Web server: Nginx | PHP runtime: PHP-FPM</small></p>
</main>
</body>
</html>
