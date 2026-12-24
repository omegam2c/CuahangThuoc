<?php
require 'config/database.php';
$db = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME, DB_USER, DB_PASS);
$stmt = $db->query('SELECT * FROM conversations');
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
