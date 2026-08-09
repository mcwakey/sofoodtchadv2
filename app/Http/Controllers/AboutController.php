<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\ProcessStep;
use App\Models\Product;
use App\Models\ProductSize;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(): View
    {
        $page = Page::with('sections')->where('slug', 'about')->published()->first();

        return view('pages.about', [
            'page' => $page,
            'history' => $page?->sections->firstWhere('section_type', 'history'),
            'processSteps' => ProcessStep::active()->ordered()->get(),
            'stats' => [
                Product::active()->distinct()->count('type'),
                ProductSize::query()->whereHas('product', fn ($query) => $query->active())->distinct()->count('name'),
                ProcessStep::active()->count(),
            ],
        ]);
    }
}
