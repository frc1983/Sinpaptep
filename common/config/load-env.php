<?php
/**
 * Loads key=value pairs from the project-root .env into the process environment.
 * Existing getenv() values (Apache SetEnv, system env) are not overwritten.
 */
if (!function_exists('app_env')) {
    /**
     * Lê variável de ambiente sem depender só de getenv() (não é thread-safe
     * e pode voltar vazio em requisições concorrentes).
     */
    function app_env(string $name, $default = '')
    {
        if (isset($GLOBALS['__APP_ENV'][$name])) {
            return $GLOBALS['__APP_ENV'][$name];
        }
        if (isset($_SERVER[$name]) && $_SERVER[$name] !== '') {
            return $_SERVER[$name];
        }
        if (isset($_ENV[$name]) && $_ENV[$name] !== '') {
            return $_ENV[$name];
        }
        $v = getenv($name);
        return ($v === false || $v === '') ? $default : $v;
    }
}

$GLOBALS['__APP_ENV'] = $GLOBALS['__APP_ENV'] ?? [];

$envFile = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . '.env';
if (!is_readable($envFile)) {
    return;
}

$lines = file($envFile, FILE_IGNORE_NEW_LINES);
if ($lines === false) {
    return;
}

foreach ($lines as $line) {
    $line = trim($line);
    if ($line === '' || strpos($line, '#') === 0) {
        continue;
    }
    $eqPos = strpos($line, '=');
    if ($eqPos === false) {
        continue;
    }
    $name = trim(substr($line, 0, $eqPos));
    $value = trim(substr($line, $eqPos + 1));
    if ($name === '') {
        continue;
    }
    $length = strlen($value);
    if ($length >= 2) {
        $quote = $value[0];
        if (($quote === '"' || $quote === "'") && $value[$length - 1] === $quote) {
            $value = substr($value, 1, -1);
        }
    }
    // Valor real do servidor (SetEnv) tem prioridade sobre o .env
    if (isset($_SERVER[$name]) && $_SERVER[$name] !== '') {
        continue;
    }
    $GLOBALS['__APP_ENV'][$name] = $value;
    $_ENV[$name] = $value;
    $_SERVER[$name] = $value;
    if (getenv($name) === false) {
        putenv($name . '=' . $value);
    }
}
