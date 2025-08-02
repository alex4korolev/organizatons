<?php

namespace Database\Seeders;

use App\Models\Activity;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $foodActivity = Activity::factory()->create(['name' => 'Еда']);
        Activity::factory()->create(['name' => 'Мясная продукция', 'parent_id' => $foodActivity->id]);
        Activity::factory()->create(['name' => 'Молочная продукция', 'parent_id' => $foodActivity->id]);
    }
}
