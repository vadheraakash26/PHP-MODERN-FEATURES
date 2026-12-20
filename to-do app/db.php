<?PHP
$h = "localhost";
$u = "root";
$p = "";
$db = "todo_app";
try {
    $conn = new PDO("mysql:host=$h;dbname=$db", $u, $p);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $sql = "CREATE TABLE IF NOT EXISTS tasks(
    id int AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    status VARCHAR(100) NOT NULL DEFAULT 'pending',
    CREATED_AT timestamp DEFAULT CURRENT_TIMESTAMP )   
    ";
    $conn->query($sql);
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
