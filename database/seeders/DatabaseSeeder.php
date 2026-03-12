<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder{
    /**
     * Seed the application's database.
     */
    public function run(): void{
        // \App\Models\User::factory(10)->create();

        \App\Models\User::factory()->create([
            'name' => 'admin',
            'email' => 'nookco@admin.com',
            'password' => 'Nookco@123',
        ]);

        $this->call([
            insert_data_in_tbl_states::class,
            SiteSettingSeeder::class,
        ]);


    }
}
