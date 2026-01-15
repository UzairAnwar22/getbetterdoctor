<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\Company;
use App\Enums\RolesEnum;
use App\Models\Category;
use App\Models\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Artisan;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {

        // User::factory(10)->create();

        // Iterate over each role defined in the RolesEnum
        foreach (RolesEnum::getValues() as $roleValue) {
            // Insert the role into the database
            Role::create([
                'key' => RolesEnum::fromValue($roleValue)->key,
                'name' => RolesEnum::fromValue($roleValue)->description,
            ]);
        }

        // Create admin user for the admin company
        $adminUser = [
            'role_id' => RolesEnum::admin,
            'first_name' => fake()->firstName,
            'last_name' => fake()->lastName,
            'email' => 'admin@example.com', // Customize as needed
            'email_verified_at' => now(),
            'password' => '12345678',
            'avatar' => fake()->imageUrl(200, 200),
        ];

        $createdAdminUser = User::create($adminUser);

        $this->call([
            MedicationsTableSeeder::class
        ]);

        Artisan::call('passport:install');
    }
}
