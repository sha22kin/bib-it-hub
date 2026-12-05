<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogComment;
use App\Models\ContactMessage;
use App\Models\JobApplication;
use App\Models\NewsletterSubscriber;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            ['value' => ContactMessage::whereNull('read_at')->count(), 'label' => 'New messages', 'icon' => 'fa-envelope', 'tone' => 'blue'],
            ['value' => JobApplication::whereNull('read_at')->count(), 'label' => 'New applications', 'icon' => 'fa-file-user', 'tone' => 'green'],
            ['value' => BlogComment::where('approved', false)->count(), 'label' => 'Pending comments', 'icon' => 'fa-comments', 'tone' => 'orange'],
            ['value' => NewsletterSubscriber::count(), 'label' => 'Subscribers', 'icon' => 'fa-paper-plane', 'tone' => 'cyan'],
        ];

        return view('admin.dashboard', [
            'stats' => $stats,
            'chart' => $this->chart(),
        ]);
    }

    /** Daily totals for the last 7 days: form submissions and new users. */
    private function chart(): array
    {
        $days = collect(range(6, 0))->map(fn ($i) => Carbon::today()->subDays($i));
        $from = $days->first();

        $count = function (string $model) use ($from) {
            return $model::where('created_at', '>=', $from)->get(['created_at'])
                ->countBy(fn ($row) => $row->created_at->toDateString());
        };

        $forms = collect([ContactMessage::class, JobApplication::class, NewsletterSubscriber::class, BlogComment::class])
            ->map($count);
        $users = $count(User::class);

        return [
            'labels' => $days->map(fn ($d) => $d->format('D'))->all(),
            'series' => [
                ['name' => 'Submissions', 'color' => '#2563eb', 'values' => $days->map(fn ($d) => $forms->sum(fn ($c) => $c->get($d->toDateString(), 0)))->all()],
                ['name' => 'New users', 'color' => '#059669', 'values' => $days->map(fn ($d) => $users->get($d->toDateString(), 0))->all()],
            ],
        ];
    }
}
