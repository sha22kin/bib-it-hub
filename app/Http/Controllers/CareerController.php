<?php

namespace App\Http\Controllers;

use App\Models\JobOpening;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CareerController extends Controller
{
    public function index(): View
    {
        return view('pages.career', ['jobs' => JobOpening::active()->ordered()->get()]);
    }

    public function show(JobOpening $job): View
    {
        abort_unless($job->is_active, 404);

        return view('pages.career-details', [
            'job' => $job,
            'jobs' => JobOpening::active()->ordered()->whereKeyNot($job->id)->get(),
        ]);
    }

    /** Old template link (/career-details): open the first job. */
    public function first(): RedirectResponse
    {
        $job = JobOpening::active()->ordered()->first();

        return $job ? redirect()->route('career.show', $job) : redirect()->route('career');
    }
}
