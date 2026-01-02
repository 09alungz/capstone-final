<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InventoryController extends Controller
{
    /**
     * Display inventory list
     */
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('status')) {
            if ($request->status === 'low') {
                $query->lowStock();
            } elseif ($request->status === 'critical') {
                $query->criticalStock();
            }
        }

        $products = $query->orderBy('stock')->paginate(15);

        $stats = [
            'total_products' => Product::count(),
            'low_stock_count' => Product::lowStock()->count(),
            'critical_stock_count' => Product::criticalStock()->count(),
        ];

        return view('inventory.index', compact('products', 'stats'));
    }

    /**
     * Update stock
     */
    public function updateStock(Request $request, Product $product)
    {
        $validated = $request->validate([
            'stock' => 'required|integer|min:0',
            'action' => 'required|in:set,add,subtract',
        ]);

        $newStock = $product->stock;

        switch ($validated['action']) {
            case 'set':
                $newStock = $validated['stock'];
                break;
            case 'add':
                $newStock = $product->stock + $validated['stock'];
                break;
            case 'subtract':
                $newStock = max(0, $product->stock - $validated['stock']);
                break;
        }

        $product->update([
            'stock' => $newStock,
            'last_restock' => now(),
        ]);

        return redirect()->back()->with('success', 'Stok berhasil diperbarui!');
    }

    /**
     * Export inventory to PDF
     */
    public function exportPdf()
    {
        $products = Product::orderBy('name')->get();
        $stats = [
            'total_products' => Product::count(),
            'low_stock_count' => Product::lowStock()->count(),
            'critical_stock_count' => Product::criticalStock()->count(),
        ];

        $pdf = Pdf::loadView('inventory.pdf', compact('products', 'stats'));
        
        return $pdf->download('Inventory_TokoAmira_' . date('Y-m-d') . '.pdf');
    }
}
