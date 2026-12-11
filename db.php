<?php
$host = "localhost";
$dbname = "school_db";
$username = "root";
$password = "";

// الطريقة الحديثة 
// $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);

// الطريقة الكائنية 
$conn = new mysqli($host, $username, $password, $dbname);
$conn->set_charset("utf8mb4");



