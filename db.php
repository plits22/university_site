<?php

$host = "localhost"; $db = "university_site"; $user = "root"; $pass = "";
try {
    
 $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
} catch (PDOException $e) { die("Error: " . $e->getMessage()); }

?>