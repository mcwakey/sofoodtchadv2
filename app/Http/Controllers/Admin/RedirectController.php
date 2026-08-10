<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Redirect;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class RedirectController extends Controller
{
    public function index()
    {
        return view('admin.redirects.index', ['redirects' => Redirect::latest()->paginate(30)]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateRedirect($request);
        Redirect::create($validated + ['created_by' => $request->user()->id, 'updated_by' => $request->user()->id]);
        return back()->with('success', 'Redirect created.');
    }

    public function update(Request $request, Redirect $redirect)
    {
        $validated = $this->validateRedirect($request, $redirect);
        $redirect->update($validated + ['updated_by' => $request->user()->id]);
        return back()->with('success', 'Redirect updated.');
    }

    public function destroy(Redirect $redirect)
    {
        $redirect->delete();
        return back()->with('success', 'Redirect archived.');
    }

    private function validateRedirect(Request $request, ?Redirect $redirect = null): array
    {
        $validated = $request->validate([
            'from_path' => 'required|string|max:500',
            'to_path' => ['required', 'string', 'max:2048', 'regex:/^(?:\/[A-Za-z0-9_\-\/?=&.%#]*|https:\/\/[^\s]+)$/'],
            'status_code' => 'required|in:301,302',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['from_path'] = Redirect::normalizePath($validated['from_path']);
        $validated['is_active'] = $request->boolean('is_active');
        if (Redirect::normalizePath($validated['to_path']) === $validated['from_path']) {
            throw ValidationException::withMessages(['to_path' => 'A redirect cannot point to itself.']);
        }
        $loop = Redirect::active()->where('from_path', Redirect::normalizePath($validated['to_path']))->when($redirect, fn ($query) => $query->whereKeyNot($redirect->id))->first();
        if ($loop && Redirect::normalizePath($loop->to_path) === $validated['from_path']) {
            throw ValidationException::withMessages(['to_path' => 'This would create a redirect loop.']);
        }
        return $validated;
    }
}
