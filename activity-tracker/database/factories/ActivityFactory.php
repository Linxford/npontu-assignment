<?php
// database/factories/ActivityFactory.php

namespace Database\Factories;

use App\Models\Activity;
use App\Models\ActivityType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ActivityFactory extends Factory
{
    protected $model = Activity::class;

    public function definition(): array
    {
        return [
            'activity_type_id' => ActivityType::factory(),
            'activity_date' => $this->faker->date(),
            'status' => $this->faker->randomElement(['pending', 'done']),
            'remarks' => $this->faker->sentence(),
            'created_by' => User::factory(),
        ];
    }
}