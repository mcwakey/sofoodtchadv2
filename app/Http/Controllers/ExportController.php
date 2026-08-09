<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use App\Models\ProcessStep;
use App\Models\Product;
use App\Models\ProductSize;
use Illuminate\View\View;

class ExportController extends Controller
{
    public function index(): View
    {
        $products = Product::with(['images', 'sizes'])->active()->ordered()->get();
        $processSteps = ProcessStep::active()->ordered()->get();
        $partners = Partner::active()->ordered()->get();

        return view('pages.export', [
            'products' => $products,
            'processSteps' => $processSteps,
            'featuredPartners' => $partners->where('is_featured', true)->take(3),
            'stats' => [
                $products->pluck('type')->unique()->count(),
                ProductSize::query()->whereHas('product', fn ($query) => $query->active())->distinct()->count('name'),
                $processSteps->count(),
                'N’Djamena',
            ],
        ]);
    }
}
