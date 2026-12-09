<?php

namespace Database\Seeders;

use App\Enums\CourseStatus;
use App\Models\Category;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect(['Web Development', 'Data Science', 'UI/UX Design', 'Cloud Computing'])
            ->map(fn ($name) => Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
            ]));

        $titles = [
            'Dasar Laravel untuk Pemula', 'Membangun REST API dengan Laravel',
            'Pengantar Python untuk Data', 'Visualisasi Data dengan Pandas',
            'Dasar UI/UX Design', 'Prototyping dengan Figma',
            'Docker untuk Developer', 'Deploy Aplikasi ke Cloud',
            'HTML dan CSS Modern', 'JavaScript Dasar',
            'SQL untuk Analisis Data', 'Git dan GitHub Workflow',
        ];

        $instructors = ['Budi Santoso', 'Siti Aminah', 'Andi Pratama'];

        foreach ($titles as $i => $title) {
            Course::create([
                'category_id' => $categories[$i % $categories->count()]->id,
                'title' => $title,
                'slug' => Str::slug($title),
                'description' => "Kelas {$title} membahas konsep dasar hingga praktik langsung, cocok untuk pemula.",
                'instructor' => $instructors[$i % 3],
                'price' => $i % 3 === 0 ? 0 : 150000 + ($i * 25000),
                'status' => $i < 10 ? CourseStatus::Published : CourseStatus::Draft,
            ]);
        }
    }
}
