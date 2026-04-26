<?php
// api/config.php
$host = 'localhost';
$dbname = 'resume_maker';
$username = 'root';
$password = ''; // Default XAMPP/WAMP password is empty

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db_connected = true;
} catch(PDOException $e) {
    $db_connected = false;
    $db_error = $e->getMessage();
    // Do not die(), allowing the UI to render in 'Demo Mode'
    $pdo = null; 
}
?>
