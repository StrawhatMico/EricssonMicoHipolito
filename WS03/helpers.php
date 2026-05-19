<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function basePath($path = '')

{
    return __DIR__ . '/' . $path;
}

function loadView($name, $data = [])
{
    extract($data);
    require basePath("APP/Views/{$name}.view.php");
}

function loadPartial($name)
{
    $partialPath = basePath("APP/Views/Partials/{$name}.php");

    if (file_exists($partialPath)) {
        require $partialPath;
    } else {
        echo "Partial '{$name}' not found.";
    }
}

function inspect($value)
{
    echo '<pre>';
    var_dump($value);
    echo '</pre>';
}

function formatSalary($salary)
{
    return '$' . number_format(floatval($salary));
}

function inspectAndDie($value)
{
    echo '<pre>';
    die(var_dump($value));
    echo '<pre>';
}

function sanitize($dirty)
{
    return filter_var(trim($dirty), FILTER_SANITIZE_SPECIAL_CHARS);
}

function redirect($url)
{
    header("Location: {$url}");
}
