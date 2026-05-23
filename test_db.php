<?php
try {
    $conn = new PDO('mysql:host=localhost;dbname=smartcity_db', 'root', '');
    $q = $conn->query('SHOW TABLES');
    $tables = $q->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables: " . implode(", ", $tables) . "\n";
    
    // Check if admins table has the admin user
    if(in_array('admins', $tables)) {
        $q = $conn->query("SELECT * FROM admins");
        print_r($q->fetchAll(PDO::FETCH_ASSOC));
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
