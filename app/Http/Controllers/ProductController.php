<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    /**
     * Display a listing of products
     */
    public function index(Request $request)
    {
        $query = Product::query();

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by stock status
        if ($request->filled('stock_status')) {
            if ($request->stock_status === 'low') {
                $query->lowStock();
            } elseif ($request->stock_status === 'critical') {
                $query->criticalStock();
            }
        }

        $products = $query->orderBy('name')->paginate(12);
        $categories = Product::distinct()->pluck('category');

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * Show the form for creating a new product
     */
    public function create()
    {
        $categories = Product::distinct()->pluck('category');
        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created product
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku' => 'required|string|max:50|unique:products',
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'cost' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'nullable|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $validated['last_restock'] = now();

        $product = Product::create($validated);

        // Create notification
        Notification::create([
            'type' => 'success',
            'title' => 'Produk Ditambahkan',
            'message' => "{$product->name} berhasil ditambahkan ke katalog.",
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Display the specified product
     */
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified product
     */
    public function edit(Product $product)
    {
        $categories = Product::distinct()->pluck('category');
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified product
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'sku' => 'required|string|max:50|unique:products,sku,' . $product->id,
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'cost' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'nullable|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        // Check if stock changed for restock date
        if ($validated['stock'] !== $product->stock) {
            $validated['last_restock'] = now();
        }

        if ($request->hasFile('image')) {
            // Delete old image
            if ($product->image) {
                \Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Remove the specified product
     */
    public function destroy(Product $product)
    {
        $productName = $product->name;
        $productSku = $product->sku;
        
        $product->delete();

        // Create notification
        Notification::create([
            'type' => 'info',
            'title' => 'Produk Dihapus',
            'message' => "Produk {$productName} (SKU: {$productSku}) telah dihapus dari sistem.",
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }

    /**
     * Update stock only
     */
    public function updateStock(Request $request, Product $product)
    {
        $validated = $request->validate([
            'stock' => 'required|integer|min:0',
        ]);

        $product->update([
            'stock' => $validated['stock'],
            'last_restock' => now(),
        ]);

        // Check and create notification for low stock
        if ($product->isCriticalStock()) {
            Notification::create([
                'type' => 'alert',
                'title' => 'Stok Kritis!',
                'message' => "{$product->name} stok tinggal {$product->stock}. Segera lakukan restock.",
            ]);
        } elseif ($product->isLowStock()) {
            Notification::create([
                'type' => 'warning',
                'title' => 'Stok Rendah',
                'message' => "{$product->name} stok di bawah minimum ({$product->stock}/{$product->min_stock}).",
            ]);
        }

        return redirect()->back()->with('success', 'Stok berhasil diperbarui!');
    }
}
