<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class BBMSSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'=>'Admin User',
            'email'=>'admin@bbms.com',
            'phone'=>'9800000000',
            'password'=>Hash::make('password'),
            'role'=>'admin'
        ]);

        User::create([
            'name'=>'Normal User',
            'email'=>'user@bbms.com',
            'phone'=>'9811111111',
            'password'=>Hash::make('password'),
            'role'=>'user'
        ]);
    }
}