<?php
declare(strict_types=1);

session_start();
date_default_timezone_set('America/Fortaleza');

$config = require dirname(__DIR__) . '/config/database.php';

function db(): PDO
{
    static $pdo;
    global $config;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    if ($config['driver'] === 'mysql') {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            $config['mysql_host'],
            $config['mysql_port'],
            $config['mysql_database']
        );
        $pdo = new PDO($dsn, $config['mysql_username'], $config['mysql_password']);
    } else {
        $directory = dirname($config['sqlite_path']);
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new RuntimeException('Não foi possível criar o diretório do banco de dados.');
        }
        $pdo = new PDO('sqlite:' . $config['sqlite_path']);
        $pdo->exec('PRAGMA foreign_keys = ON');
    }

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    return $pdo;
}

function initialize_database(): void
{
    static $initialized = false;
    global $config;
    if ($initialized) {
        return;
    }
    $schema = dirname(__DIR__) . '/database/' . ($config['driver'] === 'mysql' ? 'schema.mysql.sql' : 'schema.sql');
    $sql = file_get_contents($schema);
    if ($sql === false) {
        throw new RuntimeException('Não foi possível ler o esquema do banco de dados.');
    }
    foreach (preg_split('/;\s*(?:\r?\n|$)/', $sql) as $statement) {
        if (trim($statement) !== '') {
            db()->exec($statement);
        }
    }
    $initialized = true;
}

initialize_database();
require_once __DIR__ . '/helpers.php';
