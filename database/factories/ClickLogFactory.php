<?php

namespace Database\Factories;

use App\Models\ClickLog;
use App\Models\Link;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClickLogFactory extends Factory
{
    protected $model = ClickLog::class;

    public function definition(): array
    {
        return [
            'link_id' => Link::factory(),
            'ip_address' => fake()->ipv4(),
        ];
    }
}
