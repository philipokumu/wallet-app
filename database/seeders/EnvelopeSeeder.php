<?php

namespace Database\Seeders;

use App\Models\Envelope;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EnvelopeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $envelope1 = Envelope::factory()->create(['name' => 'Groceries']);
        $envelope2 = Envelope::factory()->create(['name' => 'Rent']);
        $envelope3 = Envelope::factory()->create(['name' => 'Entertainment']);
    }
}
