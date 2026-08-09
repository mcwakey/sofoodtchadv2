<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('contact.index');
    }

    public function submit(ContactRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['privacy_consent', 'website', 'form_started_at']);
        $message = ContactMessage::create($data);

        try {
            Mail::to(setting('contact_email', 'contact@sofoodtchad.td'))
                ->send(new ContactMessageReceived($message));
        } catch (\Throwable $exception) {
            Log::error('Contact notification failed', ['message_id' => $message->id, 'exception' => $exception->getMessage()]);

            return back()->with('warning', __('site.contact.failure'));
        }

        return redirect()->route('contact.index')->with('success', __('site.contact.success'));
    }
}
