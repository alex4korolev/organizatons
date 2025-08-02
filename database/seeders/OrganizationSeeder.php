<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Building;
use App\Models\Organization;
use App\Models\OrganizationPhone;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $foodActivity = Activity::factory()->create(['name' => 'Еда']);
        $meatActivity = Activity::factory()->create(['name' => 'Мясная продукция', 'parent_id' => $foodActivity->id]);
        $milkActivity = Activity::factory()->create(['name' => 'Молочная продукция', 'parent_id' => $foodActivity->id]);
        $building1 = Building::factory()->count(1)->create();

        $organization1 = Organization::factory()
                ->hasAttached([$meatActivity, $milkActivity])
                ->create(['name' => fake()->company, 'building_id' => $building1[0]->id]);

        OrganizationPhone::factory()->create(['organization_id' => $organization1->id, 'phone' => fake()->phoneNumber]);
    }
}
