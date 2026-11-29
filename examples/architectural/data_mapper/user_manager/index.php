<?php

require_once __DIR__.'/../../../../vendor/autoload.php';

use App\Helpers\ExampleLayout;
use App\Architectural\DataMapper\UserManager\User;
use App\Architectural\DataMapper\UserManager\UserMapper;

$pdo = new \PDO('sqlite::memory:');
$pdo->exec('CREATE TABLE users (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, email TEXT)');

$user = new User('Ana', 'ana@miempresa.com');

$userMapper = new UserMapper($pdo);
$userMapper->save($user);

$output = [];
$output[] = '=== UserManager Demo ===';
$output[] = 'Usuario guardado correctamente en la base de datos';

ExampleLayout::render(
    'UserManager Example',
    'Data Mapper Pattern Demo',
    '',
    $output
);
