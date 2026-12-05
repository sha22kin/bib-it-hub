<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('pages.service', ['services' => Service::active()->ordered()->get()]);
    }

    public function show(Service $service): View
    {
        abort_unless($service->is_active, 404);

        return view('pages.service-details', [
            'service' => $service,
            'services' => Service::active()->ordered()->get(['id', 'slug', 'category']),
        ]);
    }

    /** Old template link (/service-details): open the first service. */
    public function first(): RedirectResponse
    {
        $service = Service::active()->ordered()->first();

        return $service ? redirect()->route('service.show', $service) : redirect()->route('service');
    }
}
