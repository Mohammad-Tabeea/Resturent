<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        $user2 = User::find(2);
        if ($user2) {
            $user2->syncRoles(['chef']);
        }

        $user3 = User::find(3);
        if ($user3) {
            $user3->syncRoles(['admin']);
        }

        $user4 = User::find(4);
        if ($user4) {
            $user4->syncRoles(['delivery']);
        }
        $user5 = User::find(5);
        if ($user5) {
            $user5->syncRoles(['accountant']);
        }
    }
}