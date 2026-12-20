<?php
enum status: string
{
    case pending = "pending";
    case doing = "doing";
    case done = "done";
}
$task = [
    ["title" => "reading php", "status" => status::pending],
    ["title" => "enum php", "status" => status::pending],
    ["title" => "to php", "status" => status::doing],
    ["title" => "match php", "status" => status::done],
];
$done = array_filter($task, fn(array $t): bool => $t["status"] == status::done);
foreach ($done as $t) {
    echo $t["title"] . "\n";
}
