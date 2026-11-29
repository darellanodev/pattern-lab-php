<?php

namespace Tests\Architectural\DataMapper\UserManager;

use App\Architectural\DataMapper\UserManager\User;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase {
    public function testStaffEmailAddsStaffPrefix():void {
        $user = new User('Ana', 'ana@miempresa.com');

        $this->assertSame('[STAFF]Ana', $user->getDisplayName());
    }

    public function testExternalEmailReturnsPlainName():void {
        $user = new User('Luis', 'luis@gmail.com');

        $this->assertSame('Luis', $user->getDisplayName());
    }
}
