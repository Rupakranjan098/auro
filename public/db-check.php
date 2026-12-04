<?php
/**
 * Standalone Database Connection Tester for Live Server
 * Access via: https://craftbycode.website/db-check.php
 * (Delete this file after debugging for security)
 */

header('Content-Type: text/html; charset=utf-8');

// Try loading .env if available
$envFile = __DIR__ . '/../.env';
$env = [];
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) continue;
        if (strpos($line, '=') !== false) {
            list($key, $val) = explode('=', $line, 2);
            $key = trim($key);
            $val = trim($val, " \t\n\r\0\x0B\"'");
            $env[$key] = $val;
        }
    }
}

$host = $env['DB_HOST'] ?? 'localhost';
$port = $env['DB_PORT'] ?? '3306';
$database = $env['DB_DATABASE'] ?? '';
$username = $env['DB_USERNAME'] ?? '';
$password = $env['DB_PASSWORD'] ?? '';

// Override via GET parameters if user wants to test credentials in browser
if (isset($_GET['user'])) $username = $_GET['user'];
if (isset($_GET['pass'])) $password = $_GET['pass'];
if (isset($_GET['db']))   $database = $_GET['db'];
if (isset($_GET['host'])) $host     = $_GET['host'];

?>
<!DOCTYPE html>
<html>
<head>
    <title>Database Connection Diagnostic | AURA</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #041411; color: #e5edea; padding: 30px; }
        .box { max-width: 650px; margin: 0 auto; background: #07241e; border: 1px solid #d4af37; border-radius: 12px; padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        h2 { color: #d4af37; margin-top: 0; }
        .success { background: #064e3b; border: 1px solid #10b981; color: #a7f3d0; padding: 15px; border-radius: 8px; margin: 15px 0; }
        .error { background: #7f1d1d; border: 1px solid #ef4444; color: #fecaca; padding: 15px; border-radius: 8px; margin: 15px 0; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th, td { text-align: left; padding: 8px 12px; border-bottom: 1px solid #0e3d33; font-size: 13px; }
        th { color: #d4af37; }
        code { background: #031511; padding: 2px 6px; border-radius: 4px; color: #fbbf24; font-family: monospace; }
        .tip { background: #0e3d33; padding: 12px; border-radius: 8px; font-size: 12px; line-height: 1.5; color: #cbd5e1; }
    </style>
</head>
<body>
<div class="box">
    <h2>Database Connection Diagnostic</h2>
    
    <table>
        <tr><th>Setting</th><th>Value in .env</th></tr>
        <tr><td>DB_HOST</td><td><code><?= htmlspecialchars($host) ?></code></td></tr>
        <tr><td>DB_PORT</td><td><code><?= htmlspecialchars($port) ?></code></td></tr>
        <tr><td>DB_DATABASE</td><td><code><?= htmlspecialchars($database) ?></code></td></tr>
        <tr><td>DB_USERNAME</td><td><code><?= htmlspecialchars($username) ?></code></td></tr>
        <tr><td>DB_PASSWORD</td><td><code><?= $password ? '•••••••• (' . strlen($password) . ' chars)' : '<EMPTY>' ?></code></td></tr>
    </table>

    <?php
    echo "<h3>Connection Test:</h3>";
    
    // Test 1: Try localhost
    try {
        $dsn = "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";
        $pdo = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 5
        ]);
        
        echo "<div class='success'>";
        echo "<strong>SUCCESS! Connected to MySQL database successfully!</strong><br>";
        
        $stmt = $pdo->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        echo "Found <strong>" . count($tables) . " tables</strong> in database <code>" . htmlspecialchars($database) . "</code>.";
        echo "</div>";
        
    } catch (PDOException $e) {
        echo "<div class='error'>";
        echo "<strong>FAILED: " . htmlspecialchars($e->getMessage()) . "</strong><br><br>";
        
        if (strpos($e->getMessage(), '1045') !== false) {
            echo "<strong>Root Cause (Error 1045 - Access Denied):</strong><br>";
            echo "1. User <code>" . htmlspecialchars($username) . "</code> is NOT added to database <code>" . htmlspecialchars($database) . "</code> in cPanel with ALL PRIVILEGES.<br>";
            echo "2. Or the password in <code>.env</code> does not match the user's password in cPanel MySQL.<br>";
            echo "3. Or the username was truncated by cPanel (e.g. check cPanel to see if username is shorter).";
        }
        echo "</div>";
        
        // Also test if 127.0.0.1 works when localhost failed
        if ($host === 'localhost') {
            try {
                $altDsn = "mysql:host=127.0.0.1;port={$port};dbname={$database};charset=utf8mb4";
                $altPdo = new PDO($altDsn, $username, $password, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_TIMEOUT => 5
                ]);
                echo "<div class='success'><strong>TIP:</strong> Connecting via <code>127.0.0.1</code> WORKED! Change <code>DB_HOST=127.0.0.1</code> in your <code>.env</code>.</div>";
            } catch (Exception $altEx) {
                // Ignore
            }
        }
    }
    ?>

    <div class="tip">
        <strong>How to fix in cPanel:</strong><br>
        1. Open cPanel &rarr; <strong>MySQL® Databases</strong>.<br>
        2. Look at <strong>Current Users</strong>: Verify exact username.<br>
        3. Scroll to <strong>Add User to Database</strong>: Select User + Database &rarr; Click <strong>Add</strong> &rarr; Check <strong>ALL PRIVILEGES</strong> &rarr; Click <strong>Make Changes</strong>.<br>
        4. Click <strong>Change Password</strong> for that user and paste it into <code>.env</code>.<br>
        5. In <code>.env</code>, change <code>SESSION_DRIVER=file</code> temporarily.
    </div>
</div>
</body>
</html>

