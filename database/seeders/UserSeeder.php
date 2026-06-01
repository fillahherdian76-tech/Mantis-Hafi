<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\role;
use App\Models\User;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $adminRole = role::where('name','admin')->first();
       $userRole = role::where('name','user')->first();

       //admin
       User::create([
        'role_id'       =>$adminRole->id,
        'first_name'    =>'Admin',
        'last_name'     =>'adminRole',
        'company'      => 'My App',
        'email'        =>'admin@gmail.com',
        'password'     => hash::make('123456')
       ]);

       //user
       user::create([
        'role_id'       =>$userRole->id,
        'first_name'    =>'User',
        'last_name'     =>'Biasa',
        'company'      => 'My App',
        'email'        =>'user@gmail.com',
        'password'     => hash::make('123456')
       ]);



    }
}
