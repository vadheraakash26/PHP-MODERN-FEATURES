<?php
$h = "localhost";
$u = "root";
$p = "";
$db = "learnphp";
try {
    $conn = new PDO("mysql:dbname=$db;host=$h", $u, $p);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $sql = "CREATE TABLE IF NOT EXISTS student(ID INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(150)
    )";
    $conn->exec($sql);
    $sql1 = "INSERT INTO student(name,email) VALUES(:name,:email)";
    $stmt = $conn->prepare($sql1);
    $stmt->execute([
        ":name" => "Aakash",
        ":email" => "aakash@gmail.com"
    ]);
    $sql2 = "SELECT * FROM student WHERE ID=:ID";
    $stmt = $conn->prepare($sql2);
    $stmt->execute([":ID" => 13]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    print_r($row);
} catch (Exception $e) {
    error_log($e->getMessage(), 3, "error.log");
}
