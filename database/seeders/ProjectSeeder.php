<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Project; // <-- CRITICAL: This tells the seeder how to talk to your database!

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // This clears out the old test data so you don't get duplicates!
        Project::truncate();

        $projects = [
            // Row 1
            [
                'title' => 'AgriSense IoT System',
                'description' => 'An automated plant care and monitoring system leveraging IoT sensors, built for the annual IT Innovation Competition.',
                'category' => 'IoT Development'
            ],
            [
                'title' => 'The NE Pathfinder',
                'description' => 'A highly detailed, textured 3D explorer-class spaceship model developed using Autodesk Maya and Substance Painter.',
                'category' => '3D Design'
            ],
            [
                'title' => '"Rai-Ba" 3D Character',
                'description' => 'A fully rigged, Pokémon-inspired original character designed for the final semester 3D fundamentals exam.',
                'category' => '3D Design'
            ],
            
            // Row 2
            [
                'title' => 'Event E-Flyer Portfolio',
                'description' => 'A collection of professional graphic design assets and promotional materials created for university and community events.',
                'category' => 'Graphic Design'
            ],
            [
                'title' => 'National IT Hackathon 1st Place',
                'description' => 'Our student team secured the top prize by developing a blockchain-based voting prototype over a 48-hour coding sprint.',
                'category' => 'Achievement'
            ],
            [
                'title' => 'Smart Campus App',
                'description' => 'A mobile application designed to help students track campus shuttle buses in real-time and reserve study rooms.',
                'category' => 'Mobile Dev'
            ],

            // Row 3
            [
                'title' => 'FinTech Dashboard UI',
                'description' => 'A comprehensive UI/UX case study and high-fidelity prototype for a modern personal finance management dashboard.',
                'category' => 'UI/UX Design'
            ],
            [
                'title' => 'CyberDojo Security Audit',
                'description' => 'A semester-long research project analyzing vulnerabilities in legacy e-commerce platforms using penetration testing tools.',
                'category' => 'Cybersecurity'
            ],
            [
                'title' => 'Retail AI Chatbot',
                'description' => 'An automated customer service bot built with Python and Natural Language Processing to handle common e-commerce queries.',
                'category' => 'Machine Learning'
            ],

            // Row 4
            [
                'title' => 'Supply Chain Tracker',
                'description' => 'A web-based dashboard utilizing smart contracts to track the ethical sourcing of coffee beans from Indonesian farmers.',
                'category' => 'Web Development'
            ],
            [
                'title' => 'Best UI/UX Award 2025',
                'description' => 'Awarded by the Creative Tech Guild for designing the most accessible and visually stunning mobile interface of the year.',
                'category' => 'Achievement'
            ],
            [
                'title' => 'AR Museum Tour',
                'description' => 'An Augmented Reality mobile prototype that brings historical artifacts to life when visitors point their cameras at exhibits.',
                'category' => 'Augmented Reality'
            ]
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}