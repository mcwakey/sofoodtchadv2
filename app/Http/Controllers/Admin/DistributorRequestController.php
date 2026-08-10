<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DistributorRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DistributorRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = DistributorRequest::latest();

        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(fn ($q) => $q->where('company_name', 'like', "%{$search}%")
                ->orWhere('contact_name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"));
        }

        $requests = $query->paginate(20);
        $pendingCount = DistributorRequest::whereIn('status', ['new', 'pending'])->count();

        return view('admin.distributor-requests.index', compact('requests', 'pendingCount'));
    }

    public function show(DistributorRequest $distributorRequest)
    {
        $users = User::where('is_active', true)->orderBy('name')->get();
        return view('admin.distributor-requests.show', compact('distributorRequest', 'users'));
    }

    public function update(Request $request, DistributorRequest $distributorRequest)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,read,in_progress,resolved,archived,reviewed,approved,rejected',
            'admin_notes' => 'nullable|string|max:5000',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $validated['reviewed_at'] = now();
        $validated['archived_at'] = $validated['status'] === 'archived' ? now() : null;
        $distributorRequest->update($validated);

        return redirect()->route('admin.distributor-requests.index')
            ->with('success', 'Request updated successfully.');
    }

    public function destroy(DistributorRequest $distributorRequest)
    {
        $distributorRequest->update(['status' => 'archived', 'archived_at' => now()]);

        return redirect()->route('admin.distributor-requests.index')
            ->with('success', 'Request archived.');
    }

    public function export(Request $request): StreamedResponse
    {
        $fileName = 'sofood-distributor-enquiries-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($request) {
            $output = fopen('php://output', 'wb');
            fputcsv($output, ['Submitted', 'Company', 'Contact', 'Email', 'Phone', 'City', 'Country', 'Status', 'Language', 'Message']);
            DistributorRequest::query()
                ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
                ->latest()->chunk(250, function ($rows) use ($output) {
                    foreach ($rows as $row) {
                        fputcsv($output, [$row->created_at?->toIso8601String(), $row->company_name, $row->contact_name, $row->email, $row->phone, $row->city, $row->country, $row->status, $row->locale, $row->message]);
                    }
                });
            fclose($output);
        }, $fileName, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
