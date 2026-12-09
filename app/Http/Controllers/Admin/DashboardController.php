<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Registration;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'courseCount' => Course::count(),
            'registrationCount' => Registration::count(),
            'latestRegistrations' => Registration::with('course')->latest()->take(5)->get(),
        ]);
    }
}