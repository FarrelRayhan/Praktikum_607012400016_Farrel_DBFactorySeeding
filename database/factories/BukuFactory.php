<?php
namespace Database\Factories;

use App\Models\Perpustakaan;
use Illuminate\Database\Eloquent\Factories\Factory;

class BukuFactory extends Factory
{
    public function definition()
    {
        return [
            'perpustakaan_id' => Perpustakaan::factory(),
            'judul' => fake()->sentence(3),
            'penulis' => fake()->name(),
            'tahun' => fake()->year(),
        ];
    }
}
