<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        // Default Admin, User, Delivery
        DB::table('users')->insert([
            [
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('password'),
                'type' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Neha',
                'email' => 'neha@example.com',
                'password' => Hash::make('password'),
                'type' => 'user',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Delivery Boy',
                'email' => 'delivery@example.com',
                'password' => Hash::make('password'),
                'type' => 'delivery',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Multiple Restaurant Owners
        $restaurants = [
    // Big brands
    ['Domino’s Pizza', 'dominos@example.com'],
    ['KFC Owner', 'kfc@example.com'],
    ['Burger King Owner', 'burgerking@example.com'],
    ['Subway Owner', 'subway@example.com'],
    ['Starbucks Owner', 'starbucks@example.com'],
    ['McDonald’s Owner', 'mcdonalds@example.com'],
    ['Pizza Hut Owner', 'pizzahut@example.com'],
    ['Taco Bell Owner', 'tacobell@example.com'],
    ['Dunkin Donuts Owner', 'dunkin@example.com'],
    ['Papa Johns Owner', 'papajohns@example.com'],
    ['Chili’s Owner', 'chilis@example.com'],
    ['Chipotle Owner', 'chipotle@example.com'],
    ['Panda Express Owner', 'pandaexpress@example.com'],
    ['Olive Garden Owner', 'olivegarden@example.com'],
    ['Shake Shack Owner', 'shakeshack@example.com'],

    // Custom / Local styled restaurants
    ['Spice Garden', 'spicegarden@example.com'],
    ['Royal Biryani House', 'royalbiryani@example.com'],
    ['Green Leaf Veg Restaurant', 'greenleaf@example.com'],
    ['Tandoor Tales', 'tandoortales@example.com'],
    ['Bombay Chaat Corner', 'bombaychaat@example.com'],
    ['Curry Junction', 'curryjunction@example.com'],
    ['Punjab Tandoor', 'punjabtandoor@example.com'],
    ['Southern Masala Dosa', 'southernmasala@example.com'],
    ['Thali Express', 'thaliexpress@example.com'],
    ['Urban Café', 'urbancafe@example.com'],
    ['Sunrise Bakery & Café', 'sunrisebakery@example.com'],
    ['Golden Dragon Chinese', 'goldendragon@example.com'],
    ['Italiano Pizza & Pasta', 'italiano@example.com'],
    ['Flavors of Rajasthan', 'flavorsrajasthan@example.com'],
    ['Coastal Curry House', 'coastalcurry@example.com'],
];


        foreach ($restaurants as $rest) {
            DB::table('users')->insert([
                'name' => $rest[0],
                'email' => $rest[1],
                'password' => Hash::make('password'),
                'type' => 'restaurant',
                'created_at' => now(),
                'updated_at' => now(),
                'remember_token' => Str::random(10),
            ]);
        }
    }
}
