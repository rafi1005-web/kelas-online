<?php

namespace App\Http\Controllers;

use App\Enums\CourseStatus;
use App\Http\Requests\RegistrationRequest;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;

class RegistrationController extends Controller
{
    public function store(RegistrationRequest $request, Course $course): RedirectResponse
    {
        abort_unless($course->status === CourseStatus::Published, 404);

        $course->registrations()->create($request->validated());

        return redirect(route('courses.show', $course).'#daftar')
            ->with('success', 'Pendaftaran berhasil! Kami akan menghubungi Anda untuk konfirmasi.');
    }
}