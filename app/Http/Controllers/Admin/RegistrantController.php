<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateRegistrationStatusRequest;
use App\Models\Course;
use App\Models\Registration;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RegistrantController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.registrations.index', [
            'registrations' => $this->filteredQuery($request)->paginate(10)->withQueryString(),
            'courses' => Course::orderBy('title')->get(['id', 'title']),
        ]);
    }

    public function update(UpdateRegistrationStatusRequest $request, Registration $registration): RedirectResponse
    {
        $registration->update(['status' => $request->validated('status')]);

        return back()->with('success', "Status {$registration->name} diubah menjadi {$registration->status->label()}.");
    }

    public function export(Request $request): StreamedResponse
    {
        $registrations = $this->filteredQuery($request)->get();
        $filename = 'pendaftar-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($registrations) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8

            fputcsv($out, ['Nama', 'Email', 'Telepon', 'Kelas', 'Status', 'Tanggal Daftar'], ',', '"', '');

            foreach ($registrations as $registration) {
                fputcsv($out, [
                    $this->safe($registration->name),
                    $this->safe($registration->email),
                    $registration->phone,
                    $registration->course->title,
                    $registration->status->label(),
                    $registration->created_at->format('Y-m-d H:i'),
                ], ',', '"', '');
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filteredQuery(Request $request): Builder
    {
        return Registration::with('course')
            ->when($request->q, fn ($query, $term) => $query->where(
                fn ($w) => $w->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%")
            ))
            ->when($request->course, fn ($query, $courseId) => $query->where('course_id', $courseId))
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->orderByDesc('id');
    }

    // Mencegah CSV injection: nilai yang diawali karakter rumus diberi tanda petik.
    private function safe(string $value): string
    {
        return preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
    }
}