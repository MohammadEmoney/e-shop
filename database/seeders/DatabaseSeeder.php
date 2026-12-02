<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            RolesAndPermissionsSeeder::class,
            CategorySeeder::class,
            OptionSeeder::class,
            ProductSeeder::class,
            ProductVariantSeeder::class,
            SettingsSeeder::class,
        ]);
    }
}
