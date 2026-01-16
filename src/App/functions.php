<?php

declare(strict_types=1);

function dd(mixed $value)
{

    echo "<pre style='background-color: black; color: orange; padding: 10px;'>";
    print_r($value);
    echo "</pre>";
    die;
}

function e(mixed $value): string
{
    return htmlspecialchars((string)$value);
}
