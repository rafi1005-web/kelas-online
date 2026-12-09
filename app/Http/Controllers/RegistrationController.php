<?php

namespace App\Http\Controllers;

use App\Enums\CourseStatus;
use App\Http\Requests\RegistrationRequest;
use App\Mail\RegistrationConfirmation;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Throwable;

class RegistrationController extends Controller
{
    public function store(RegistrationRequest $request, Course $course): RedirectResponse
    {
        abort_unless($course->status === CourseStatus::Published, 404);

        $registration = $course->registrations()->create($request->validated());

        // Kegagalan kirim email tidak boleh membatalkan pendaftaran.
        try {
            Mail::to($registration->email)->send(new RegistrationConfirmation($registration));
        } catch (Throwable $e) {
            report($e);
        }

        return redirect(route('courses.show', $course).'#daftar')
            ->with('success', 'Pendaftaran berhasil! Kami akan menghubungi Anda untuk konfirmasi.');
    }
}