<?php

// declare(strict_types=1);

// function doubleIT(int|float $a): ?string
// {
//     $s = ($a * 2);
//     return (string) $s;
// }
// $double = fn(int $a): int => $a * 2;

// echo doubleIT(12) . "\n";
// echo $double(12) . "\n";
// $numbers = [1, 2, 3, 4, 5, 6, 7];
// $even = array_values(array_filter($numbers, fn(int $n): bool => $n % 2 === 0));
// print_r($even);
// $result = array_map(fn(int $a): int|string => $a * 2, $numbers);
// print_r($result);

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
$pending = array_filter($task, fn(array $a): bool => $a["status"] === status::pending);
$titles = array_map(fn(array $a): int|string => $a["title"], $pending);
print_r($pending);

$titles = array_column($task, "title");
print_r($titles);
 usort($task,fn(array $a,array $b): int|string =>strcmp( $a["title"],$b["title"]));
print_r(array_column($task,"title"));
