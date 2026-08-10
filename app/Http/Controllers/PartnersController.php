<?php

namespace App\Http\Controllers;

use App\Http\Requests\DistributorRequestForm;
use App\Mail\DistributorRequestReceived;
use App\Models\DistributorRequest;
use App\Models\Partner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class PartnersController extends Controller
{
    public function index(): View
    {
        $partners = Partner::active()->ordered()->get();

        return view('partners.index', ['partners' => $partners, 'featuredPartners' => $partners->where('is_featured', true)]);
    }

    public function showDistributorForm(): View
    {
        return view('partners.become-distributor');
    }

    public function submitDistributorRequest(DistributorRequestForm $request): RedirectResponse
    {
        $record = DistributorRequest::create($request->safe()->except(['website', 'form_started_at']) + [
            'status' => DistributorRequest::STATUS_NEW,
            'locale' => app()->getLocale(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        try {
            Mail::to(array_filter(array_map('trim', explode(',', setting('distributor_notification_emails', setting('contact_email', 'contact@sofoodtchad.td'))))))
                ->send(new DistributorRequestReceived($record));
        } catch (\Throwable $exception) {
            Log::error('Distributor notification failed', ['request_id' => $record->id, 'exception' => $exception->getMessage()]);

            return back()->with('warning', __('site.distributor.failure'));
        }

        return redirect()->route('partners.become-distributor')->with('success', __('site.distributor.success'));
    }
}
