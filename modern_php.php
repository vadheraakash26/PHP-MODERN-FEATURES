<?php

declare(strict_types=1);
enum status: string
{
    case Pending = "Pending";
    case doing = "doing";
    case done = "done";
}
echo status::done->value . "\n";

$s = status::from("doing");
var_dump($s);

var_dump(status::tryFrom("dne"));

try {
    status::from("dne");
} catch (ValueError $e) {
    echo "error: " . $e->getMessage();
}

function label(status $status):string
{
    return match($status){
        status::Pending=>"pending",
        status::doing=>"doing",
        status::done=>"done",
    };
}
echo label(status::doing)."\n";

function isopen(status $status):bool
{
    return match($status){
        status::Pending, status::doing=>true,
        status::done=>false,
    };
}
var_dump(isopen(status::doing));

