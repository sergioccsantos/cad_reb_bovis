<?php
$envFile = dirname(__DIR__) . '/.env';
$environment = [];
if (is_file($envFile)) {
    $environment = parse_ini_file($envFile, false, INI_SCANNER_RAW);
    if ($environment === false) {
        throw new RuntimeException('Não foi possível ler o arquivo .env.');
    }
}

$env = static function (string $name, ?string $default = null) use ($environment): ?string {
    $systemValue = getenv($name);
    if ($systemValue !== false) {
        return $systemValue;
    }
    return array_key_exists($name, $environment) ? (string)$environment[$name] : $default;
};

$driver = $env('DB_DRIVER');
if ($driver === null || $driver === '') {
    $driver = $env('DB_HOST') ? 'mysql' : 'sqlite';
}

return [
    'driver' => $driver,
    'sqlite_path' => dirname(__DIR__) . '/database/fazenda.sqlite',
    'mysql_host' => $env('DB_HOST', '127.0.0.1'),
    'mysql_port' => $env('DB_PORT', '3306'),
    'mysql_database' => $env('DB_NAME', 'fazenda_mare_mansa'),
    'mysql_username' => $env('DB_USER', 'root'),
    'mysql_password' => $env('DB_PASS', $env('DB_PASSWORD', '')),
    'app_url' => $env('APP_URL', ''),
    'app_env' => $env('APP_ENV', 'local'),
];
