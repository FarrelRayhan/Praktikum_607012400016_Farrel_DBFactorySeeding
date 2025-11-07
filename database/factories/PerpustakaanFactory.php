<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PerpustakaanFactory extends Factory
{
    public function definition()
    {
        return [
            'nama' => 'Perpustakaan ' . fake()->unique()->word(),
            'alamat' => fake()->address(),
        ];
    }
}
