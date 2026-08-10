<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ContactMessage;
use App\Models\DistributorRequest;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $latestContentAt = collect([
            Product::max('updated_at'), Post::max('updated_at'), Partner::max('updated_at'),
        ])->filter()->max();

        return view('admin.dashboard', [
            'user' => $user,
            'roles' => $user->roles->pluck('name'),
            'stats' => [
                'products_published' => Product::where('status', 'published')->count(),
                'products_draft' => Product::where('status', 'draft')->count(),
                'articles_published' => Post::published()->count(),
                'articles_draft' => Post::where('status', 'draft')->count(),
                'partners_active' => Partner::active()->count(),
                'contact_new' => ContactMessage::where('status', 'new')->count(),
                'distributor_new' => DistributorRequest::whereIn('status', ['new', 'pending'])->count(),
            ],
            'recentActivity' => $user->hasPermission('activity.view') ? ActivityLog::with('actor')->latest()->limit(8)->get() : collect(),
            'recentEnquiries' => $user->hasPermission('enquiries.manage') ? ContactMessage::latest()->limit(4)->get() : collect(),
            'latestContentAt' => $latestContentAt,
        ]);
    }
}
