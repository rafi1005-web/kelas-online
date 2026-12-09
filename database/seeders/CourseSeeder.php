<?php

namespace Database\Seeders;

use App\Enums\CourseStatus;
use App\Enums\RegistrationStatus;
use App\Models\Category;
use App\Models\Course;
use App\Models\Registration;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect(['Web Development', 'Data Science', 'UI/UX Design', 'Cloud Computing'])
            ->mapWithKeys(fn ($name) => [
                $name => Category::create(['name' => $name, 'slug' => Str::slug($name)]),
            ]);

        // [judul, kategori, instruktur, harga, status]
        $courses = [
            ['Dasar Laravel untuk Pemula', 'Web Development', 'Budi Santoso', 0, CourseStatus::Published],
            ['Membangun REST API dengan Laravel', 'Web Development', 'Budi Santoso', 250000, CourseStatus::Published],
            ['HTML dan CSS Modern', 'Web Development', 'Siti Aminah', 150000, CourseStatus::Published],
            ['JavaScript Dasar', 'Web Development', 'Siti Aminah', 175000, CourseStatus::Published],
            ['Pengantar Python untuk Data', 'Data Science', 'Andi Pratama', 0, CourseStatus::Published],
            ['Visualisasi Data dengan Pandas', 'Data Science', 'Andi Pratama', 275000, CourseStatus::Published],
            ['Dasar UI/UX Design', 'UI/UX Design', 'Siti Aminah', 0, CourseStatus::Published],
            ['Prototyping dengan Figma', 'UI/UX Design', 'Siti Aminah', 225000, CourseStatus::Published],
            ['Docker untuk Developer', 'Cloud Computing', 'Budi Santoso', 300000, CourseStatus::Published],
            ['Deploy Aplikasi ke Cloud', 'Cloud Computing', 'Andi Pratama', 350000, CourseStatus::Published],
            ['SQL untuk Analisis Data', 'Data Science', 'Andi Pratama', 200000, CourseStatus::Draft],
            ['Git dan GitHub Workflow', 'Web Development', 'Budi Santoso', 0, CourseStatus::Draft],
        ];

        foreach ($courses as [$title, $category, $instructor, $price, $status]) {
            Course::create([
                'category_id' => $categories[$category]->id,
                'title' => $title,
                'slug' => Str::slug($title),
                'description' => "Kelas {$title} membahas konsep dasar hingga praktik langsung, cocok untuk pemula yang ingin langsung mempraktikkan materi.\n\nMateri disampaikan oleh {$instructor} dengan studi kasus nyata dan latihan di setiap pertemuan.",
                'instructor' => $instructor,
                'price' => $price,
                'status' => $status,
            ]);
        }

        // Contoh pendaftar
        $samples = [
            ['Rina Wulandari', 'rina@example.com', '081234567801', RegistrationStatus::Accepted],
            ['Dimas Saputra', 'dimas@example.com', '081234567802', RegistrationStatus::Pending],
            ['Putri Maharani', 'putri@example.com', '081234567803', RegistrationStatus::Rejected],
        ];

        $firstCourses = Course::published()->orderBy('id')->take(3)->get();

        foreach ($samples as $i => [$name, $email, $phone, $status]) {
            Registration::create([
                'course_id' => $firstCourses[$i]->id,
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'status' => $status,
            ]);
        }
    }
}