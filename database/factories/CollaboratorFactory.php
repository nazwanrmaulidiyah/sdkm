<?php

namespace Database\Factories;

use App\Models\Collaborator;
use Illuminate\Database\Eloquent\Factories\Factory;

class CollaboratorFactory extends Factory
{
    protected $model = Collaborator::class;

    public function definition()
    {
        return [
            'name' => $this->faker->name(),
            'role' => 'Seniman Lokal Kota Malang',
            'city' => 'Malang',
            'photo' => 'https://i.pravatar.cc/300?img=' . $this->faker->numberBetween(1, 70),
            'followers' => $this->faker->numberBetween(50, 2000),
            'products' => $this->faker->numberBetween(1, 120),
            'bio' => $this->faker->sentence(10),
        ];
    }
}
