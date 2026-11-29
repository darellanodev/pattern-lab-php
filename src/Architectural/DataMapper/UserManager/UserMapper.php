<?php

namespace App\Architectural\DataMapper\UserManager;

class UserMapper {
    public function __construct(private \PDO $pdo)
    {
    }

    public function save(User $user) {
        $stmt = $this->pdo->prepare('INSERT INTO users (name, email) VALUES (:name, :email)');
        $stmt->execute(['name' => $user->getName(), 'email' => $user->getEmail()]);
    }
}
