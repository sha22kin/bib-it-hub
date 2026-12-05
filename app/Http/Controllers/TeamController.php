<?php

namespace App\Http\Controllers;

use App\Models\JobOpening;
use App\Models\TeamMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function about(): View
    {
        return view('pages.about', [
            'leaders' => TeamMember::active()->where('is_leader', true)->ordered()->get(),
            'jobs' => JobOpening::active()->ordered()->get(),
        ]);
    }

    public function index(): View
    {
        return view('pages.team', ['members' => TeamMember::active()->ordered()->get()]);
    }

    public function show(TeamMember $member): View
    {
        abort_unless($member->is_active, 404);

        return view('pages.team-details', ['member' => $member]);
    }

    /** Old template link (/team-details): open the first member. */
    public function first(): RedirectResponse
    {
        $member = TeamMember::active()->ordered()->first();

        return $member ? redirect()->route('team.show', $member) : redirect()->route('team');
    }
}
