<?php

namespace App\Http\Middleware;

use App\Models\Redirect;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class ApplyManagedRedirects
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethod('GET') || $request->is('admin*') || ! Schema::hasTable('redirects')) {
            return $next($request);
        }

        $path = Redirect::normalizePath('/'.$request->path());
        $redirect = Redirect::active()->where('from_path', $path)->first();

        if (! $redirect) {
            return $next($request);
        }

        return redirect()->to($redirect->to_path, $redirect->status_code);
    }
}
