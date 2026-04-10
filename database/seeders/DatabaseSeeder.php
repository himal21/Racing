<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\RacingCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Categories First
        $categories = [
            ['category_name' => 'Car Racing', 'description' => 'Four-wheels circuit racing.', 'rules' => 'FIA rules apply.'],
            ['category_name' => 'Bike Racing', 'description' => 'Two-wheels MotoGP style circuit.', 'rules' => 'FIM rules apply.'],
            ['category_name' => 'Drag Racing', 'description' => 'Straight line quarter-mile racing.', 'rules' => 'NHRA rules apply.'],
            ['category_name' => 'Rally Racing', 'description' => 'Off-road multi-stage racing.', 'rules' => 'WRC rules apply.'],
        ];

        foreach ($categories as $cat) {
            RacingCategory::create(array_merge($cat, ['status' => 1]));
        }

        // 2. Seed Admin User
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@racing.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'mobile' => '9998887776',
            'gender' => 'Male',
            'email_verified_at' => Carbon::now(),
        ]);

        // 3. Seed Normal Racer User
        User::create([
            'name' => 'John Racer',
            'email' => 'racer1@racing.com',
            'password' => Hash::make('password'),
            'role' => 'racer',
            'mobile' => '1112223334',
            'gender' => 'Male',
            'preferred_racing_category_id' => 1, // Prefers Car Racing
            'email_verified_at' => Carbon::now(),
        ]);
        
        // Output confirmation
        $this->command->info('Database seeded successfully with test credentials and categories!');
    }
}
