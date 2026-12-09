<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateRegistrationStatusRequest;
use App\Models\Course;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegistrantController extends Controller
{
    public function index(Request $request): View
    {
        $registrations = Registration::with('course')
            ->when($request->q, fn ($query, $term) => $query->where(
                fn ($w) => $w->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%")
            ))
            ->when($request->course, fn ($query, $courseId) => $query->where('course_id', $courseId))
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.registrations.index', [
            'registrations' => $registrations,
            'courses' => Course::orderBy('title')->get(['id', 'title']),
        ]);
    }

    public function update(UpdateRegistrationStatusRequest $request, Registration $registration): RedirectResponse
    {
        $registration->update(['status' => $request->validated('status')]);

        return back()->with('success', "Status {$registration->name} diubah menjadi {$registration->status->label()}.");
    }
}