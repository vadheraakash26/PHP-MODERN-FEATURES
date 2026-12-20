<?php
require_once "db.php";
require_once "status.php";
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["title"]) && isset($_POST["submit"])) {
    $title = $_POST["title"];
    $sql = "INSERT INTO tasks(title,status) VALUES(?,?)";
    $result = $conn->prepare($sql);
    $result->execute([$title, status::pending->value]);
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["start"])) {
    $sql = "UPDATE tasks SET status=? WHERE id=?";
    $result = $conn->prepare($sql);
    $result->execute([status::doing->value, $_POST["id"]]);
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["done"])) {
    $sql = "UPDATE tasks SET status=? WHERE id=?";
    $result = $conn->prepare($sql);
    $result->execute([status::done->value, $_POST["id"]]);
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete"])) {
    $sql = "DELETE FROM tasks WHERE id=?";
    $result = $conn->prepare($sql);
    $result->execute([$_POST["id"]]);
}

$tasks = $conn->query("SELECT * FROM tasks ORDER BY id DESC")->fetchAll();
$filter = $_GET["filter"] ?? "all";
if ($filter !== "all") {
    $tasks = array_values(array_filter($tasks, fn(array $t): bool => $t["status"] == $filter));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To Do app</title>
</head>

<body>
    <form action="" method="post">
        <input type="text" name="title" required><br><br>
        <input type="submit" value="submit" name="submit"><br><br>


    </form>
    <ul>
        <?php foreach ($tasks as $t) : ?>
            <li><?= htmlspecialchars($t["title"]) ?>
                (<?= status::from($t["status"])->label() ?>)
                <form action="" method="POST">
                    <input type="hidden" name="id" value="<?= $t["id"] ?>"><br><br>
                    <?PHP if ($t["status"] !== status::done->value): ?>
                        <input type="submit" value="start" name="start"><br><br>
                        <input type="submit" value="done" name="done"><br><br>

                    <?PHP endif ?>
                    <input type="submit" value="delete" name="delete"><br><br>
                </form>
            </li>
        <?PHP endforeach; ?>
        <a href="?filter=all">all</a>
        <a href="?filter=pending">pending</a>
        <a href="?filter=doing">doing</a>
        <a href="?filter=done">done</a>
    </ul>
</body>

</html>