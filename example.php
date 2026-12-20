<?php
function example(int|float $a): ?string
{
    $s = ($a * 2);
    return $s;
}
echo example(12.4556);
