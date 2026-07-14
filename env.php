<?php
/**
 * env.php
 * Simple helper to load variables from a .env file.
 */

function env($key, $default = null) {
    // Load .env file if it exists
    $path = __DIR__ . '/.env';
    if (file_exists($path)) {
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) continue; // Skip comments
            list($name, $value) = explode('=', $line, 2);
            $_ENV[trim($name)] = trim($value);
        }
    }

    return $_ENV[$key] ?? $default;
}
?>