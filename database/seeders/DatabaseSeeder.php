<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        User::updateOrCreate(['email' => 'admin@crm.com'], [
            'name' => 'Super Admin',
            'username' => 'admin',
            'password' => Hash::make('password'),
            'user_uid' => 'CRM-ADMIN',
            'user_type' => 'ADMIN',
        ]);

        // Sales
        User::updateOrCreate(['email' => 'sales@crm.com'], [
            'name' => 'Sales Lead',
            'username' => 'sales',
            'password' => Hash::make('password'),
            'user_uid' => 'CRM-SALES',
            'user_type' => 'SALES',
        ]);

        // Designer
        User::updateOrCreate(['email' => 'designer@crm.com'], [
            'name' => 'Senior Designer',
            'username' => 'designer',
            'password' => Hash::make('password'),
            'user_uid' => 'CRM-DESIGN',
            'user_type' => 'DESIGNER',
        ]);

        // Accounts
        User::updateOrCreate(['email' => 'accounts@crm.com'], [
            'name' => 'Accounts Manager',
            'username' => 'accounts',
            'password' => Hash::make('password'),
            'user_uid' => 'CRM-ACC',
            'user_type' => 'ACCOUNTS',
        ]);

        // Operations
        User::updateOrCreate(['email' => 'ops@crm.com'], [
            'name' => 'Ops Manager',
            'username' => 'ops',
            'password' => Hash::make('password'),
            'user_uid' => 'CRM-OPS',
            'user_type' => 'OPERATIONS',
        ]);
    }
}
