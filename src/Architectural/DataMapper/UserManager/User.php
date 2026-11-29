<?php

namespace App\Architectural\DataMapper\UserManager;

class User {
    public function __construct(
        private string $name,
        private string $email
    )
    {
    }

    public function getName() {
        return $this->name;
    }

    public function getEmail() {
        return $this->email;
    }


    public function getDisplayName() {
        if (str_ends_with($this->email, '@miempresa.com')) {
            return '[STAFF]' . $this->name;
        }
        return $this->name;
    }

}
