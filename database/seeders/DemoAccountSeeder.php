<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Models\Admin;

class DemoAccountSeeder extends Seeder
{
    public function run(): void
    {
    
        $userData = [
            'name' => 'Demo Pegawai IT',
            'email' => 'demouser@sanditel.id',
            'password' => Hash::make('Demo12345!'),
        ];

        if (Schema::hasColumn('users', 'username')) {
            $userData['username'] = 'demouser';
        }
        if (Schema::hasColumn('users', 'role')) {
            $userData['role'] = 'user';
        }

        $lookupUser = Schema::hasColumn('users', 'username')
            ? ['username' => 'demouser']
            : ['email' => 'demouser@sanditel.id'];

        User::updateOrCreate($lookupUser, $userData);

       
        if (class_exists(Admin::class) && Schema::hasTable('admins')) {
            $adminData = [
                'name' => 'Demo Admin SDM',
                'email' => 'demoadmin@sanditel.id',
                'password' => Hash::make('Admin12345!'),
            ];

            if (Schema::hasColumn('admins', 'username')) {
                $adminData['username'] = 'demoadmin';
            }

            $lookupAdmin = Schema::hasColumn('admins', 'username')
                ? ['username' => 'demoadmin']
                : ['email' => 'demoadmin@sanditel.id'];

            Admin::updateOrCreate($lookupAdmin, $adminData);
        }
    }
}