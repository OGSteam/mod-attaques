<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../attack_include.php';

final class AdminPermissionTest extends TestCase
{
    public function testAdminCoadminAndManagerHaveAccess(): void
    {
        global $user_data;
        foreach (['admin', 'coadmin', 'management_user'] as $role) {
            $user_data = ['admin' => 0, 'coadmin' => 0, 'management_user' => 0];
            $user_data[$role] = 1;
            self::assertSame(1, IsUserAdmin());
        }
    }

    public function testRegularUserHasNoAccess(): void
    {
        global $user_data;
        $user_data = ['admin' => 0, 'coadmin' => 0, 'management_user' => 0];
        self::assertSame(0, IsUserAdmin());
    }
}
