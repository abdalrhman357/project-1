<?php

namespace Database\Seeders;

use App\Models\Table;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TableSeeder extends Seeder
{

    public function run(): void
    {
        for ($i = 0; $i < 30; $i++)
            Table::create();
    }
}
