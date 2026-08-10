<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    /**
     * Display a listing of contact messages.
     */
    public function index(Request $request)
    {
        $query = ContactMessage::query();

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'read') {
                $query->read();
            } elseif ($request->status === 'unread') {
                $query->unread();
            } else {
                $query->where('status', $request->status);
            }
        }

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $messages = $query->latest()->paginate(15);
        $unreadCount = ContactMessage::unread()->count();

        return view('admin.messages.index', compact('messages', 'unreadCount'));
    }

    /**
     * Display the specified message.
     */
    public function show(ContactMessage $message)
    {
        // Mark as read when viewing
        $message->markAsRead();

        $users = User::where('is_active', true)->orderBy('name')->get();
        return view('admin.messages.show', compact('message', 'users'));
    }

    public function update(Request $request, ContactMessage $message)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,read,in_progress,resolved,archived',
            'internal_note' => 'nullable|string|max:5000',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $validated['is_read'] = $validated['status'] !== 'new';
        $validated['read_at'] = $validated['is_read'] ? ($message->read_at ?: now()) : null;
        $validated['archived_at'] = $validated['status'] === 'archived' ? now() : null;
        $message->update($validated);

        return back()->with('success', 'Enquiry workflow updated.');
    }

    /**
     * Toggle read status.
     */
    public function toggleRead(ContactMessage $message)
    {
        if ($message->is_read) {
            $message->markAsUnread();
            $status = 'unread';
        } else {
            $message->markAsRead();
            $status = 'read';
        }

        return redirect()->back()->with('success', "Message marked as {$status}.");
    }

    /**
     * Remove the specified message.
     */
    public function destroy(ContactMessage $message)
    {
        $message->update(['status' => 'archived', 'archived_at' => now(), 'is_read' => true, 'read_at' => $message->read_at ?: now()]);

        return redirect()
            ->route('admin.messages.index')
            ->with('success', 'Message archived.');
    }
}
