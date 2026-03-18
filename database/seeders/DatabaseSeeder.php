<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\PropertySeeder;
use Database\Seeders\RoomSeeder;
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
        // User pehle se exist kare to dobara create na kare
        \App\Models\User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Admin',
                'password' =>  Hash::make('admin123'),
                'role'     => Role::ADMIN->value,
            ]
        );

        

        $this->call([
            PropertySeeder::class,
            RoomSeeder::class,
        ]);
    }
}