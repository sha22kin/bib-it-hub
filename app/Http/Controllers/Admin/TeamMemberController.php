<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TeamMemberController extends Controller
{
    public function index(): View
    {
        return view('admin.team.index', ['members' => TeamMember::ordered()->get()]);
    }

    public function create(): View
    {
        return view('admin.team.form', [
            'member' => new TeamMember(['is_active' => true, 'sort_order' => (TeamMember::max('sort_order') ?? 0) + 1]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $member = TeamMember::create($this->validated($request));

        return redirect()->route('admin.team.index')->with('ok', "“{$member->name}” added.");
    }

    public function edit(TeamMember $team): View
    {
        return view('admin.team.form', ['member' => $team]);
    }

    public function update(Request $request, TeamMember $team): RedirectResponse
    {
        $team->update($this->validated($request, $team));

        return redirect()->route('admin.team.index')->with('ok', "“{$team->name}” saved.");
    }

    public function destroy(TeamMember $team): RedirectResponse
    {
        TeamMember::deleteFile($team->photo);
        TeamMember::deleteFile($team->detail_photo);
        $team->delete();

        return redirect()->route('admin.team.index')->with('ok', 'Member deleted.');
    }

    private function validated(Request $request, ?TeamMember $member = null): array
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('name'))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:120', Rule::unique('team_members', 'slug')->ignore($member)],
            'position' => ['required', 'string', 'max:100'],
            'photo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'detail_photo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096'],
            'role' => ['nullable', 'string', 'max:100'],
            'experience' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', 'max:100'],
            'skills' => ['nullable', 'string', 'max:500'],
            'about' => ['nullable', 'string', 'max:5000'],
            'points' => ['nullable', 'array'],
            'points.*' => ['nullable', 'string', 'max:500'],
            'about_more' => ['nullable', 'string', 'max:5000'],
            'email' => ['nullable', 'email', 'max:150'],
            'facebook' => ['nullable', 'string', 'max:255'],
            'instagram' => ['nullable', 'string', 'max:255'],
            'twitter' => ['nullable', 'string', 'max:255'],
            'linkedin' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['skills'] = array_values(array_filter(array_map('trim', explode(',', $data['skills'] ?? ''))));
        $data['points'] = array_values(array_filter($data['points'] ?? [], 'filled'));
        $data['is_active'] = $request->boolean('is_active');
        $data['is_leader'] = $request->boolean('is_leader');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        foreach (['photo', 'detail_photo'] as $field) {
            unset($data[$field]);
            if ($request->hasFile($field)) {
                TeamMember::deleteFile($member?->$field);
                $data[$field] = $request->file($field)->store('team', 'public');
            } elseif ($request->boolean("remove_$field") && $member?->$field) {
                TeamMember::deleteFile($member->$field);
                $data[$field] = null;
            }
        }

        return $data;
    }
}
