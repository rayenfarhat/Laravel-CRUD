<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder 
{ 
    /** 
     * Seed the application's database. 
     * 
     * @return void 
     */ 
    public function run() 
    { 
         \App\Models\fournisseurs::factory(20)->create(); 
        \App\Models\Client::factory(20)->create(); 
        // \App\Models\User::factory(10)->create(); 
 
        // \App\Models\User::factory()->create([ 
        //     'name' => 'Test User', 
        //     'email' => 'test@example.com', 
        // ]); 
    } 
}
