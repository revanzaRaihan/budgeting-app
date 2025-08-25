<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionsTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('transactions')->insert([
            [
                'user_id' => 1,
                'category_id' => 1,
                'amount' => 50000,
                'description' => 'Lunch',
                'date' => now(),
            ],
            [
                'user_id' => 1,
                'category_id' => 2,
                'amount' => 20000,
                'description' => 'Bus Ticket',
                'date' => now(),
            ],
            [
                'user_id' => 1,
                'category_id' => 4,
                'amount' => 5000000,
                'description' => 'Monthly Salary',
                'date' => now(),
            ],
        ]);
    }
}
