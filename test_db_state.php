<?php
require 'config/database.php';
$db = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME, DB_USER, DB_PASS);
$stmt1 = $db->query('SELECT * FROM consultation_requests ORDER BY id DESC LIMIT 5');
$reqs = $stmt1->fetchAll(PDO::FETCH_ASSOC);

$stmt2 = $db->query('SELECT * FROM doctor_status');
$docs = $stmt2->fetchAll(PDO::FETCH_ASSOC);

echo "Requests:\n";
print_r($reqs);
echo "\nDoctors:\n";
print_r($docs);
