<?php
return [
    // SQLite is zero-configuration. For MySQL, set DB_DRIVER=mysql and the DB_* variables.
    'driver' => getenv('DB_DRIVER') ?: 'sqlite',
    'sqlite_path' => dirname(__DIR__) . '/database/fazenda.sqlite',
    'mysql_host' => getenv('DB_HOST') ?: '127.0.0.1',
    'mysql_port' => getenv('DB_PORT') ?: '3306',
    'mysql_database' => getenv('DB_NAME') ?: 'fazenda_mare_mansa',
    'mysql_username' => getenv('DB_USER') ?: 'root',
    'mysql_password' => getenv('DB_PASSWORD') ?: '',
];
