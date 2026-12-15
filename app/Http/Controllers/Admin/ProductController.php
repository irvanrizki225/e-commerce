<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'q' => $request->string('q')->trim()->toString(),
            'kategori' => $request->string('kategori')->toString(),
            'status' => $request->string('status')->toString(),
        ];

        return view('admin.products.index', [
            'products' => Product::with('category')
                ->search($filters['q'] ?: null)
                ->inCategory($filters['kategori'] ?: null)
                ->when($filters['status'] === 'aktif', fn ($q) => $q->where('is_active', true))
                ->when($filters['status'] === 'nonaktif', fn ($q) => $q->where('is_active', false))
                ->when($filters['status'] === 'stok-menipis', fn ($q) => $q->where('stock', '<=', 10))
                ->latest()
                ->paginate(10)
                ->withQueryString(),
            'categories' => Category::orderBy('sort_order')->get(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'product' => new Product(['is_active' => true, 'stock' => 0, 'rating' => 5]),
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $product = Product::create($this->payload($request));

        return redirect()->route('admin.products.index')
            ->with('success', "Produk {$product->name} berhasil ditambahkan.");
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'product' => $product,
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($this->payload($request, $product));

        return redirect()->route('admin.products.index')
            ->with('success', "Produk {$product->name} berhasil diperbarui.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->deleteUploadedImage($product->image);
        $name = $product->name;
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', "Produk {$name} berhasil dihapus.");
    }

    public function toggleActive(Product $product): RedirectResponse
    {
        $product->update(['is_active' => ! $product->is_active]);

        return back()->with('success', $product->is_active
            ? "{$product->name} kini tampil di toko."
            : "{$product->name} disembunyikan dari toko.");
    }

    /**
     * Normalisasi data form: slug & SKU otomatis, spesifikasi dari teks,
     * dan unggahan gambar ke storage publik.
     */
    private function payload(ProductRequest $request, ?Product $product = null): array
    {
        $data = $request->safe()->except(['image', 'specs_text']);

        $data['slug'] = $this->uniqueSlug(($data['slug'] ?? null) ?: $data['name'], $product?->id);
        $data['sku'] = ($data['sku'] ?? null) ?: 'BK-'.Str::upper(Str::random(6));
        $data['old_price'] = $data['old_price'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');
        $data['specs'] = $this->parseSpecs($request->string('specs_text')->toString());

        if ($request->hasFile('image')) {
            $this->deleteUploadedImage($product?->image);
            $data['image'] = 'storage/'.$request->file('image')->store('products', 'public');
        } elseif (! $product) {
            $data['image'] = 'images/products/semen-portland-komposit-40-kg.jpg';
        }

        return $data;
    }

    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'produk';
        $slug = $base;
        $suffix = 2;

        while (Product::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }

    /** Teks "Kunci: Nilai" per baris menjadi array spesifikasi. */
    private function parseSpecs(string $text): array
    {
        $specs = [];

        foreach (preg_split('/\r\n|\r|\n/', $text) as $line) {
            if (! str_contains($line, ':')) {
                continue;
            }
            [$key, $value] = array_map('trim', explode(':', $line, 2));
            if ($key !== '' && $value !== '') {
                $specs[$key] = $value;
            }
        }

        return $specs;
    }

    private function deleteUploadedImage(?string $image): void
    {
        // Hanya hapus gambar hasil unggahan admin, bukan gambar bawaan template.
        if ($image && str_starts_with($image, 'storage/')) {
            Storage::disk('public')->delete(Str::after($image, 'storage/'));
        }
    }
}
