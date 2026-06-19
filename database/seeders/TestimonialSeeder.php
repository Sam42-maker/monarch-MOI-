<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Testimonial; // Make sure this is here!

class TestimonialSeeder extends Seeder
{
    public function run()
    {
        $testimonials = [
            [
                'name' => 'Reza Pratama',
                'position' => 'Product Manager, BCA (Alumni)',
                'quote' => 'The digital banking track perfectly prepared me for my role. The combination of business acumen and technical skills taught here is exactly what the modern tech industry needs.',
            ],
            [
                'name' => 'Nicholas Kenny',
                'position' => 'Active Student (Software Engineering)',
                'quote' => 'As an international student, I felt incredibly welcomed. The hands-on IoT projects and supportive lecturers make learning complex concepts like system architecture much easier.',
            ],
            [
                'name' => 'Ibu Ratna Dewi',
                'position' => 'Parent of Batch 2024 Student',
                'quote' => 'Seeing my son develop from just playing games to actually coding his own automated applications and winning IT competitions makes me so proud of his choice to study here.',
            ],
            [
                'name' => 'Michael Chen',
                'position' => 'UI/UX Designer, Shopee (Alumni)',
                'quote' => 'The Creative Tech Guild gave me the portfolio I needed. We didn\'t just learn theory; we built 3D models and real interfaces. The transition from university to the real world was seamless.',
            ],
            [
                'name' => 'Dimas Anggara',
                'position' => 'HR Director, TechNusa Solutions',
                'quote' => 'We always look forward to hiring graduates from this faculty. They don\'t just know how to write code; they deeply understand how technology solves real business problems.',
            ]
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create($testimonial);
        }
    }
}