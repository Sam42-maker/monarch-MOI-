<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Paper;

class PaperSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Paper::create([
            'name' => 'Sample Paper 1',
            'author' => 'John Doe',
            'description' => 'This is a sample description for the first paper. It discusses various topics in information technology.'
        ]);

        Paper::create([
            'name' => 'Sample Paper 2',
            'author' => 'Jane Smith',
            'description' => 'Another sample paper with detailed content about research in computer science.'
        ]);
    }
}
