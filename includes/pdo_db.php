<?php
$host = "localhost";
$db = "ems"; // PostgreSQL database name
$user = "postgres"; // PostgreSQL username
$pass = "your_password"; // PostgreSQL password


try {
$conn = new PDO(
"pgsql:host=$host;dbname=$db",
$user,
$pass,
[
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]
);


// echo "✅ Connected to PostgreSQL using PDO";


} catch (PDOException $e) {
die("❌ Database Connection Failed: " . $e->getMessage());
}
?>