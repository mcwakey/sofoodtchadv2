<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $term = trim((string) $request->input('q'));
        $results = collect();
        if (mb_strlen($term) >= 2) {
            if ($request->user()->hasPermission('products.manage')) Product::where('name', 'like', "%{$term}%")->limit(8)->get()->each(fn ($item) => $results->push(['type' => 'Product', 'title' => $item->name, 'url' => route('admin.products.edit', $item)]));
            if ($request->user()->hasPermission('articles.manage')) Post::where('title', 'like', "%{$term}%")->limit(8)->get()->each(fn ($item) => $results->push(['type' => 'Article', 'title' => $item->title, 'url' => route('admin.posts.edit', $item)]));
            if ($request->user()->hasPermission('partners.manage')) Partner::where('name', 'like', "%{$term}%")->limit(8)->get()->each(fn ($item) => $results->push(['type' => 'Partner', 'title' => $item->name, 'url' => route('admin.partners.edit', $item)]));
            if ($request->user()->hasPermission('enquiries.manage')) ContactMessage::where(fn ($query) => $query->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%")->orWhere('subject', 'like', "%{$term}%"))->limit(8)->get()->each(fn ($item) => $results->push(['type' => 'Enquiry', 'title' => $item->name.' — '.$item->subject, 'url' => route('admin.messages.show', $item)]));
        }
        return view('admin.search.index', compact('term', 'results'));
    }
}
