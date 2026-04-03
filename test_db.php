<?php
/**
 * Database Diagnostic Script (V3 - MySQL 8.0 on port 3306)
 */
echo "<h2>MySQL 8.0 Connection Diagnostics</h2>";
echo "<p>Your system has <b>MySQL Server 8.0</b> installed (standalone, not XAMPP)</p>";

$configs = [
    ['host' => '127.0.0.1', 'port' => '3306', 'user' => 'root', 'pass' => ''],
    ['host' => '127.0.0.1', 'port' => '3306', 'user' => 'root', 'pass' => 'root'],
    ['host' => '127.0.0.1', 'port' => '3306', 'user' => 'root', 'pass' => 'password'],
    ['host' => '127.0.0.1', 'port' => '3306', 'user' => 'root', 'pass' => '1234'],
    ['host' => '127.0.0.1', 'port' => '3306', 'user' => 'root', 'pass' => '12345'],
    ['host' => '127.0.0.1', 'port' => '3306', 'user' => 'root', 'pass' => '123456'],
    ['host' => '127.0.0.1', 'port' => '3306', 'user' => 'root', 'pass' => 'admin'],
    ['host' => '127.0.0.1', 'port' => '3306', 'user' => 'root', 'pass' => 'mysql'],
    ['host' => '127.0.0.1', 'port' => '3306', 'user' => 'root', 'pass' => 'Root@123'],
];

$connected = false;
foreach ($configs as $config) {
    try {
        $h = $config['host'];
        $port = $config['port'];
        $u = $config['user'];
        $p = $config['pass'];
        
        echo "Testing Password: <b>" . ($p ? $p : "(blank)") . "</b> → ";
        
        $pdo = new PDO("mysql:host=$h;port=$port", $u, $p);
        echo "<span style='color: green; font-size: 1.2em;'>✅ SUCCESS!</span><br>";
        echo "<br><b style='color: lime;'>🎉 USE THIS PASSWORD IN config.php:</b> <code style='background:#333;padding:4px 8px;color:yellow;'>$p</code><br>";
        $connected = true;
        break; 
        
    } catch (PDOException $e) {
        echo "<span style='color: red;'>❌</span><br>";
    }
}

if (!$connected) {
    echo "<br><hr><br>";
    echo "<b style='color: orange;'>⚠️ None of the common passwords worked.</b><br><br>";
    echo "You set a custom password when installing MySQL 8.0.<br>";
    echo "Please enter your MySQL root password by editing <code>config.php</code> → <code>\$pass = 'YOUR_PASSWORD';</code><br><br>";
    echo "<b>Forgot your password?</b> Try checking MySQL Workbench if it's installed, or reset the password via MySQL docs.";
}
?>
