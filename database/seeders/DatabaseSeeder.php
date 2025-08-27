<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Créer ou mettre à jour un utilisateur admin de test
        User::updateOrCreate(
            ['email' => 'admin@test.com'],
            [
                'name' => 'Admin Test',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Créer ou mettre à jour un utilisateur super admin de test
        User::updateOrCreate(
            ['email' => 'superadmin@test.com'],
            [
                'name' => 'Super Admin Test',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
            ]
        );

        // Créer des catégories de test
        Category::updateOrCreate(['name' => 'Vêtements']);
        Category::updateOrCreate(['name' => 'Chaussures']);
        Category::updateOrCreate(['name' => 'Accessoires']);

        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
