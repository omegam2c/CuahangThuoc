<?php
require 'config/database.php';
$db = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME, DB_USER, DB_PASS);
$db->exec("UPDATE doctor_status SET is_available = 1");
$db->exec("DELETE FROM consultation_requests WHERE status = 'pending' AND current_doctor_id IS NULL");
echo "Reset successful";
