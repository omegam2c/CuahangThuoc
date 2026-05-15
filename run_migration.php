<?php
require 'config/database.php';
$db = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME, DB_USER, DB_PASS);
$sql = file_get_contents('migrations/12.add_doctor_routing_tables.sql');
$db->exec($sql);
echo "Migration successful.";
