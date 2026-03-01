<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'name' => 'Suhaib',
            'email' => 'sis.22.18a@gmail.com',
            'password' => bcrypt('12345'),
            'type' => 'manager',
        ]);

         User::create([
            'name' => 'abod',
            'email' => 'abod@gmail.com',
            'password' => bcrypt('abod'),
            'type' => 'employee',
        ]);
        //  User::create([
        //     'name' => 'rami',
        //     'email' => 'rami@gmail.com',
        //     'password' => bcrypt('rami'),
        //     'type' => 'employee',
        // ]);
    }
}
