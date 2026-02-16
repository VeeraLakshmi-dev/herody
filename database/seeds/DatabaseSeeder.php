<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run():void
    {
        App\Models\Gig::factory(5)->create();
        // $this->call(UsersTableSeeder::class);
    }
}
