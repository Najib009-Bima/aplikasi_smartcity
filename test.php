<?php
try {
    $conn = new PDO('mysql:host=localhost;dbname=smartcity_db', 'root', '');
    echo "MySQL is running and connected to smartcity_db!";
} catch (Exception $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
