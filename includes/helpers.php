<?php

function redirect($url)
{
    header("Location: $url");
    exit;
}

function abort($message, $code = 400)
{
    http_response_code($code);
    die($message);
}

function sanitize_int($val)
{
    return filter_var($val, FILTER_VALIDATE_INT);
}
