<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use App\Models\ProductSize;
use App\Services\MediaUploadService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of products.
     */
    public function index(Request $request): View
    {
        $query = Product::with('category', 'images');

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $products = $query->ordered()->paginate(15);
        $categories = Category::ordered()->get();
        $types = Product::getTypes();

        return view('admin.products.index', compact('products', 'categories', 'types'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create(): View
    {
        $categories = Category::active()->ordered()->get();
        $types = Product::getTypes();
        return view('admin.products.create', compact('categories', 'types'));
    }

    /**
     * Store a newly created product.
     */
    public function store(StoreProductRequest $request, MediaUploadService $uploads): RedirectResponse
    {
        $validated = $request->validated();
        $this->authorizePublish($request, $validated['status']);

        // Generate slug from French name
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']['fr']);
        }

        // Build translations for translatable fields
        $name = [];
        $description = [];
        $shortDescription = [];

        foreach (['fr', 'en', 'ar'] as $locale) {
            if (!empty($validated['name'][$locale])) {
                $name[$locale] = $validated['name'][$locale];
            }
            if (!empty($validated['description'][$locale])) {
                $description[$locale] = $validated['description'][$locale];
            }
            if (!empty($validated['short_description'][$locale])) {
                $shortDescription[$locale] = $validated['short_description'][$locale];
            }
        }

        $product = Product::create([
            'category_id' => $validated['category_id'] ?? null,
            'name' => $name,
            'slug' => $validated['slug'],
            'description' => $description ?: null,
            'short_description' => $shortDescription ?: null,
            'type' => $validated['type'],
            'price' => $validated['price'] ?? null,
            'sale_price' => $validated['sale_price'] ?? null,
            'sku' => $validated['sku'] ?? null,
            'stock_quantity' => $validated['stock_quantity'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_featured' => $validated['is_featured'] ?? false,
            'is_active' => $validated['is_active'] ?? true,
            'status' => $validated['status'],
            'meta_title' => array_filter($validated['meta_title'] ?? []),
            'meta_description' => array_filter($validated['meta_description'] ?? []),
            'og_image' => $validated['og_image'] ?? null,
            'focal_x' => $validated['focal_x'] ?? 50,
            'focal_y' => $validated['focal_y'] ?? 50,
        ]);

        if ($request->hasFile('image')) {
            $medium = $uploads->store($request->file('image'), 'products');
            $product->images()->create([
                'image_path' => '/storage/'.$medium->path,
                'alt_text' => $name['fr'] ?? null,
                'is_primary' => true,
                'sort_order' => 0,
            ]);
        }

        return redirect()->route('admin.products.edit', $product)
            ->with('success', 'Product created. Now add images.');
    }

    /**
     * Display the specified product.
     */
    public function show(Product $product): View
    {
        $product->load(['category', 'images', 'sizes']);
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product): View
    {
        $product->load(['images', 'sizes']);
        $categories = Category::active()->ordered()->get();
        $types = Product::getTypes();
        return view('admin.products.edit', compact('product', 'categories', 'types'));
    }

    /**
     * Update the specified product.
     */
    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $validated = $request->validated();
        $this->authorizePublish($request, $validated['status']);

        $product->update([
            'category_id' => $validated['category_id'] ?? null,
            'slug' => $validated['slug'],
            'type' => $validated['type'],
            'price' => $validated['price'] ?? null,
            'sale_price' => $validated['sale_price'] ?? null,
            'sku' => $validated['sku'] ?? null,
            'stock_quantity' => $validated['stock_quantity'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_featured' => $validated['is_featured'] ?? false,
            'is_active' => $validated['is_active'] ?? true,
            'status' => $validated['status'],
            'og_image' => $validated['og_image'] ?? null,
            'focal_x' => $validated['focal_x'] ?? 50,
            'focal_y' => $validated['focal_y'] ?? 50,
        ]);

        // Set translations
        foreach (['fr', 'en', 'ar'] as $locale) {
            $product->setTranslation('name', $locale, $validated['name'][$locale] ?? null);
            $product->setTranslation('description', $locale, $validated['description'][$locale] ?? null);
            $product->setTranslation('short_description', $locale, $validated['short_description'][$locale] ?? null);
            $product->setTranslation('meta_title', $locale, $validated['meta_title'][$locale] ?? null);
            $product->setTranslation('meta_description', $locale, $validated['meta_description'][$locale] ?? null);
        }
        $product->save();

        return redirect()->route('admin.products.edit', $product)
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified product.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }

    /**
     * Add image to product.
     */
    public function addImage(Request $request, Product $product, MediaUploadService $uploads): RedirectResponse
    {
        $validated = $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:8192',
            'alt_text' => 'nullable|string|max:255',
            'is_primary' => 'boolean',
        ]);

        $medium = $uploads->store($request->file('image'), 'products');
        $validated['image_path'] = '/storage/'.$medium->path;

        $validated['product_id'] = $product->id;
        $validated['is_primary'] = $request->has('is_primary');
        $validated['sort_order'] = $product->images()->max('sort_order') + 1;

        unset($validated['image']); // Remove file from validated array
        $image = ProductImage::create($validated);

        // If marked as primary, unset others
        if ($validated['is_primary']) {
            $image->setAsPrimary();
        }

        return redirect()->route('admin.products.edit', $product)
            ->with('success', 'Image uploaded successfully.');
    }

    /**
     * Delete image from product.
     */
    public function deleteImage(Product $product, ProductImage $image): RedirectResponse
    {
        $image->delete();

        return redirect()->route('admin.products.edit', $product)
            ->with('success', 'Image removed from this product. The original remains in the media library.');
    }

    /**
     * Add size to product.
     */
    public function addSize(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'value' => 'nullable|string|max:255',
            'price_adjustment' => 'nullable|numeric',
            'is_default' => 'boolean',
        ]);

        $validated['product_id'] = $product->id;
        $validated['is_default'] = $request->has('is_default');
        $validated['sort_order'] = $product->sizes()->max('sort_order') + 1;

        $size = ProductSize::create($validated);

        if ($validated['is_default']) {
            $size->setAsDefault();
        }

        return redirect()->route('admin.products.edit', $product)
            ->with('success', 'Size added successfully.');
    }

    /**
     * Delete size from product.
     */
    public function deleteSize(Product $product, ProductSize $size): RedirectResponse
    {
        $size->delete();

        return redirect()->route('admin.products.edit', $product)
            ->with('success', 'Size deleted successfully.');
    }

    private function authorizePublish(Request $request, string $status): void
    {
        if ($status === 'published') {
            abort_unless($request->user()->hasPermission('content.publish'), 403, 'Publishing permission is required.');
        }
    }
}
