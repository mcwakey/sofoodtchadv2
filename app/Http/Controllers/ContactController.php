<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('contact.index', ['location' => Location::active()->primary()->first()]);
    }

    public function submit(ContactRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['privacy_consent', 'website', 'form_started_at']);
        $message = ContactMessage::create($data + [
            'status' => 'new',
            'locale' => app()->getLocale(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        try {
            Mail::to(array_filter(array_map('trim', explode(',', setting('contact_notification_emails', setting('contact_email', 'contact@sofoodtchad.td'))))))
                ->send(new ContactMessageReceived($message));
        } catch (\Throwable $exception) {
            Log::error('Contact notification failed', ['message_id' => $message->id, 'exception' => $exception->getMessage()]);

            return back()->with('warning', __('site.contact.failure'));
        }

        return redirect()->route('contact.index')->with('success', __('site.contact.success'));
    }
}
