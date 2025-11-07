<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Perpustakaan;
use App\Models\Buku;

class PerpustakaanSeeder extends Seeder
{
    public function run()
    {
        Perpustakaan::factory()
            ->count(5)
            ->has(
                Buku::factory()->count(5),
                'bukus'
            )
            ->create();
    }
}
