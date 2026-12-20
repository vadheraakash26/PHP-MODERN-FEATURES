<?php

declare(strict_types=1);
function findusername(int $id): ?string
{
    $user = [1 => "Aakash", 2 => "riya"];
    return $user[$id] ?? NULL;
}
var_dump(findusername(1));
var_dump(findusername(9));
