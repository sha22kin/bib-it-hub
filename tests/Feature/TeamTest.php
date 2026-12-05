<?php

namespace Tests\Feature;

use App\Models\TeamMember;
use App\Models\User;
use Database\Seeders\TeamMemberSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TeamTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(TeamMemberSeeder::class);
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->is_admin = true;
        $user->save();

        return $user;
    }

    public function test_team_page_lists_active_members(): void
    {
        TeamMember::where('slug', 'trevor-philips')->update(['is_active' => false]);

        $this->get('/team')->assertOk()
            ->assertSee('Cohnor Delaney')
            ->assertSee(route('team.show', 'alexa-montes'), false)
            ->assertDontSee('Trevor Philips');
    }

    public function test_about_page_shows_only_leaders(): void
    {
        $this->get('/about')->assertOk()
            ->assertSee('Alexa Montes')
            ->assertDontSee('Cohnor Delaney');

        TeamMember::query()->update(['is_leader' => false]);
        $this->get('/about')->assertOk()->assertDontSee('Our Leaders');
    }

    public function test_details_page_shows_member(): void
    {
        $this->get('/team/ravi-ganatra')->assertOk()
            ->assertSee('About Ravi Ganatra')
            ->assertSee('User Research');
    }

    public function test_hidden_or_unknown_member_is_404_and_old_link_redirects(): void
    {
        TeamMember::where('slug', 'ravi-ganatra')->update(['is_active' => false]);

        $this->get('/team/ravi-ganatra')->assertNotFound();
        $this->get('/team/nobody')->assertNotFound();
        $this->get('/team-details')->assertRedirect('/team/alexa-montes');
    }

    public function test_social_links_are_made_safe(): void
    {
        TeamMember::where('slug', 'alexa-montes')->update(['facebook' => 'javascript:alert(1)', 'twitter' => null]);

        $this->get('/team')->assertDontSee('href="javascript:', false)
            ->assertSee('href="https://javascript:alert(1)"', false);
    }

    public function test_admin_can_add_edit_and_delete_a_member(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());

        $this->get('/admin/team')->assertOk()->assertSee('Alexa Montes');
        $this->get('/admin/team/create')->assertOk();

        $this->post('/admin/team', [
            'name' => 'Rahim Uddin',
            'position' => 'Laravel Developer',
            'skills' => 'PHP, Laravel , ',
            'points' => ['Builds APIs', ''],
            'about' => 'Loves clean code.',
            'linkedin' => 'linkedin.com/in/rahim',
            'is_active' => '1',
            'is_leader' => '1',
            'photo' => UploadedFile::fake()->image('me.png'),
        ])->assertRedirect('/admin/team');

        $member = TeamMember::where('slug', 'rahim-uddin')->firstOrFail();
        $this->assertSame(['PHP', 'Laravel'], $member->skills);
        $this->assertSame(['Builds APIs'], $member->points);
        Storage::disk('public')->assertExists($member->photo);

        $this->get('/about')->assertSee('Rahim Uddin');
        $this->get('/team/rahim-uddin')->assertOk()->assertSee('Loves clean code.')->assertSee('https://linkedin.com/in/rahim');

        $this->get("/admin/team/{$member->id}/edit")->assertOk();
        $this->put("/admin/team/{$member->id}", [
            'name' => 'Rahim Uddin', 'slug' => 'rahim-uddin', 'position' => 'Lead', 'is_active' => '0',
        ])->assertRedirect('/admin/team');
        $this->assertFalse($member->fresh()->is_active);
        $this->assertFalse($member->fresh()->is_leader);
        $this->get('/team/rahim-uddin')->assertNotFound();

        $photo = $member->photo;
        $this->delete("/admin/team/{$member->id}")->assertRedirect('/admin/team');
        $this->assertModelMissing($member);
        Storage::disk('public')->assertMissing($photo);
    }

    public function test_template_photos_are_never_deleted(): void
    {
        $this->actingAs($this->admin());
        $member = TeamMember::where('slug', 'alexa-montes')->first();

        $this->delete("/admin/team/{$member->id}");
        $this->assertFileExists(public_path('assets/img/team/team-4-1.png'));
    }

    public function test_non_admin_cannot_manage_team(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/team')->assertForbidden();
    }
}
