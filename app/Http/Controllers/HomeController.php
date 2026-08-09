<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use App\Models\Post;
use App\Models\ProcessStep;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'products' => Product::with(['images', 'sizes'])->active()->ordered()->limit(6)->get(),
            'processSteps' => ProcessStep::active()->ordered()->limit(4)->get(),
            'partners' => Partner::active()->ordered()->limit(4)->get(),
            'posts' => Post::with('author')->published()->latest('published_at')->limit(3)->get(),
        ]);
    }
}
