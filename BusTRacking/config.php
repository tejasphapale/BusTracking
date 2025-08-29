<?php
$host = "localhost";
$port = "5432";
$db   = "buses";
$user = "postgres";
$pass = "";

try {
    $conn = new PDO("pgsql:host=$host;port=$port;dbname=$db", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connected successfully!";
} catch (PDOException $e) {

    die("DB Connection failed: " . $e->getMessage());
}
?>

