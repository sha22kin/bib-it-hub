<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $applications = JobApplication::query()
            ->when($request->q, fn ($q, $s) => $q->where(fn ($q) => $q->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%")->orWhere('position', 'like', "%$s%")))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.applications.index', compact('applications'));
    }

    public function show(JobApplication $application): View
    {
        if (! $application->read_at) {
            $application->forceFill(['read_at' => now()])->save();
        }

        return view('admin.applications.show', compact('application'));
    }

    public function cv(JobApplication $application): StreamedResponse
    {
        abort_unless($application->cv_path && Storage::exists($application->cv_path), 404);

        $ext = pathinfo($application->cv_path, PATHINFO_EXTENSION);

        return Storage::download($application->cv_path, str($application->name)->slug().'-cv.'.$ext);
    }

    public function destroy(JobApplication $application): RedirectResponse
    {
        if ($application->cv_path) {
            Storage::delete($application->cv_path);
        }
        $application->delete();

        return redirect()->route('admin.applications.index')->with('ok', 'Application deleted.');
    }
}
