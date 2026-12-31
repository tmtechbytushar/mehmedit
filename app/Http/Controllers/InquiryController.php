<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\InquiryRequest;
use App\Models\Inquiry;
use App\Models\Service;
use App\Notifications\InquiryReceived;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class InquiryController extends Controller
{
    public function create(Request $request): View
    {
        $services = Service::query()->active()->get(['id', 'slug', 'name']);

        return view('pages.contact', [
            'services' => $services,
            'selected' => $services->firstWhere('slug', $request->query('service'))?->id,
        ]);
    }

    public function store(InquiryRequest $request): RedirectResponse
    {
        // Bots get the same answer as people, so they learn nothing.
        if (! $request->looksAutomated()) {
            $inquiry = Inquiry::create([...$request->validated(), 'user_id' => $request->user()?->id]);

            if ($email = setting('email')) {
                Notification::route('mail', $email)->notify(new InquiryReceived($inquiry));
            }
        }

        return redirect()->to(lroute('contact').'#form')->with('status', __('site.contact.sent'));
    }
}
