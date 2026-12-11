<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        DB::table('activity_logs')->truncate();
        DB::table('return_logs')->truncate();
        DB::table('loans')->truncate();
        DB::table('items')->truncate();
        DB::table('categories')->truncate();
        DB::table('users')->truncate();

        Schema::enableForeignKeyConstraints();

        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            ItemSeeder::class,
            LoanSeeder::class,
            ReturnLogSeeder::class,
            ActivityLogSeeder::class,
        ]);
    }
}
