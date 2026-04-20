<?php
$conn = new PDO("mysql:host=127.0.0.1;port=3306;dbname=ems3", "root", "MYSQLKHUSHI");
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>