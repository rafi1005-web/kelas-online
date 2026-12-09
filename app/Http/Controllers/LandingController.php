<?php

namespace App\Http\Controllers;

use App\Enums\CourseStatus;
use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(Request $request): View
    {
        $courses = Course::published()
            ->with('category')
            ->search($request->q)
            ->when($request->kategori, fn ($query, $slug) => $query->whereHas(
                'category',
                fn ($category) => $category->where('slug', $slug)
            ))
            ->latest()
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString()
            ->fragment('kelas');

        return view('landing.home', [
            'courses' => $courses,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function show(Course $course): View
    {
        abort_unless($course->status === CourseStatus::Published, 404);

        $course->load('category');

        return view('landing.show', compact('course'));
    }
}