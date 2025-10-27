<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RestaurantUserSeeder extends Seeder
{
    public function run()
    {
        $restaurants = [
            'Spice Villa', 'Gujarati Thali House', 'Kathiyawadi Rasoi', 'Swaad Dining',
            'Rasoi Junction', 'Thali Ghar', 'Taste of Gujarat', 'Surti Farsan House',
            'Annapurna Bhojanalay', 'Manek Chowk Dine', 'Rajwadi Rasoi', 'Gopi Dining Hall',
            'Swadisht Thali', 'Purohit Bhojanalay', 'Saffron Spice', 'Shree Rasoi',
            'Kathiyawadi Junction', 'Havmor Dining', 'Rangoli Rasoi', 'Rajwada Thali',
            'Toran Dining', 'Puranpoli House', 'Green Leaf Rasoi', 'Mandap Restaurant',
            'Santushti Dining', 'Navrang Rasoi', 'Swaadisht Bhojan', 'Ruchi Dining Hall',
            'Rajbhog Thali', 'Swagat Restaurant'
        ];

        $data = [];
        foreach ($restaurants as $index => $name) {
            $data[] = [
                'name' => $name,
                'email' => strtolower(str_replace(' ', '', $name)) . $index . '@example.com',
                'password' => Hash::make('Password123'),
                'type' => 'restaurant',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        User::insert($data);
    }
}