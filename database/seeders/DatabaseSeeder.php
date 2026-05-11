<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\FoodSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

   
    public function run(): void
    {
       
      User::create([
       'name' => 'Admin',
       'email' => 'admin@test.com',
       'password' => bcrypt('123456'),
       'role' => 'admin',
     ]);
        $this->call(FoodSeeder::class);
    }
}
