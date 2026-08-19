<?php

namespace Tests\Unit;

use App\Models\User;
use PHPUnit\Framework\TestCase;

class RoleAccessTest extends TestCase
{
    public function test_user_role_attribute_checks(): void
    {
        $admin = new User(['role' => 'admin']);
        $staff = new User(['role' => 'staff']);

        $this->assertEquals('admin', $admin->role);
        $this->assertEquals('staff', $staff->role);
    }
}
