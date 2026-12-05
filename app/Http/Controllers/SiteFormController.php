<?php

namespace App\Http\Controllers;

use App\Models\BlogComment;
use App\Models\ContactMessage;
use App\Models\JobApplication;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SiteFormController extends Controller
{
    public function contact(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('contact', [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'inquiry' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::create($data);

        return $this->done('contact', 'Thank you! Your request has been sent. We will contact you within 24h.');
    }

    public function newsletter(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('newsletter', [
            'email' => ['required', 'email', 'max:255'],
        ]);

        NewsletterSubscriber::firstOrCreate(['email' => strtolower($data['email'])]);

        return $this->done('newsletter', 'Thank you for subscribing!');
    }

    public function career(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('career', [
            'position' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:255'],
            'linkedin' => ['required', 'string', 'max:255'],
            'website' => ['required', 'string', 'max:255'],
            'experience' => ['nullable', 'string', 'max:50'],
            'expected_salary' => ['required', 'string', 'max:100'],
            'note' => ['required', 'string', 'max:5000'],
            'cv' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ]);

        $data['work_authorized'] = $request->boolean('work_authorized');
        $data['needs_sponsorship'] = $request->boolean('needs_sponsorship');
        $data['cv_path'] = $request->file('cv')?->store('cvs');
        unset($data['cv']);

        JobApplication::create($data);

        return $this->done('career', 'Thank you! Your application has been submitted.');
    }

    public function comment(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('comment', [
            'post' => ['required', 'string', 'max:160', 'exists:blog_posts,slug'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'website' => ['nullable', 'string', 'max:255'],
            'comment' => ['required', 'string', 'max:5000'],
            'agree' => ['accepted'],
        ]);

        unset($data['agree']);
        BlogComment::create($data);

        return $this->done('comment', 'Thank you! Your comment has been received.');
    }

    private function done(string $form, string $message): RedirectResponse
    {
        return redirect()->to(url()->previous().'#'.$form.'-status')->with('status_'.$form, $message);
    }
}
