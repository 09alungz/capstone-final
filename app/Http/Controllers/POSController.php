<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class POSController extends Controller
{
    /**
     * Display POS interface
     */
    public function index(Request $request)
    {
        $query = Product::where('stock', '>', 0);

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $products = $query->orderBy('name')->get();
        $categories = Product::distinct()->pluck('category');
        
        $todaySales = Transaction::today()->completed()->sum('total');

        return view('pos.index', compact('products', 'categories', 'todaySales'));
    }

    /**
     * Process transaction
     */
    public function processTransaction(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'payment_method' => 'required|in:tunai,transfer,ewallet',
            'customer_name' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            // Calculate totals
            $subtotal = 0;
            $itemsData = [];

            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                
                // Check stock availability
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Stok {$product->name} tidak mencukupi. Tersedia: {$product->stock}");
                }

                $itemSubtotal = $product->price * $item['quantity'];
                $subtotal += $itemSubtotal;

                $itemsData[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'subtotal' => $itemSubtotal,
                ];
            }

            // Calculate tax (PPN 11%)
            $tax = $subtotal * 0.11;
            $total = $subtotal + $tax;

            // Create transaction
            $transaction = Transaction::create([
                'transaction_date' => now()->toDateString(),
                'transaction_time' => now()->toTimeString(),
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'payment_method' => $validated['payment_method'],
                'status' => 'selesai',
                'customer_name' => $validated['customer_name'] ?? null,
                'user_id' => auth()->id(),
            ]);

            // Create transaction items and update stock
            foreach ($itemsData as $itemData) {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $itemData['product']->id,
                    'product_name' => $itemData['product']->name,
                    'price' => $itemData['product']->price,
                    'quantity' => $itemData['quantity'],
                    'subtotal' => $itemData['subtotal'],
                ]);

                // Update product stock
                $itemData['product']->decrement('stock', $itemData['quantity']);

                // Check for low stock notification
                if ($itemData['product']->fresh()->isCriticalStock()) {
                    Notification::create([
                        'type' => 'alert',
                        'title' => 'Stok Kritis!',
                        'message' => "{$itemData['product']->name} stok tinggal {$itemData['product']->fresh()->stock}. Segera lakukan restock.",
                    ]);
                } elseif ($itemData['product']->fresh()->isLowStock()) {
                    Notification::create([
                        'type' => 'warning',
                        'title' => 'Stok Rendah',
                        'message' => "{$itemData['product']->name} stok di bawah minimum.",
                    ]);
                }
            }

            // Create success notification
            Notification::create([
                'type' => 'success',
                'title' => 'Transaksi Berhasil',
                'message' => "Penjualan {$transaction->invoice_number} sebesar Rp " . number_format($total, 0, ',', '.') . " berhasil diproses.",
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil!',
                'transaction' => $transaction->load('items'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Get transaction receipt
     */
    public function receipt(Transaction $transaction)
    {
        $transaction->load('items');
        return view('pos.receipt', compact('transaction'));
    }
}
