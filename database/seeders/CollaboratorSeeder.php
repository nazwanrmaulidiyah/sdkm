<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Collaborator;

class CollaboratorSeeder extends Seeder
{
    public function run()
    {
        Collaborator::factory()->count(12)->create();
    }
}
