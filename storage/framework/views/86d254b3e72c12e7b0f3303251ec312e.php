

<?php $__env->startSection('title', 'Kasir / POS'); ?>
<?php $__env->startSection('page-title', 'Kasir / POS'); ?>

<?php $__env->startSection('content'); ?>
<div x-data="posApp()" class="flex h-[calc(100vh-120px)] gap-6">
    <!-- Products Section -->
    <div class="flex-1 flex flex-col">
        <!-- Header -->
        <div class="mb-6">
            <div class="flex items-center justify-between mb-4">
                <div class="relative flex-1 max-w-md">
                    <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                    <input type="text" x-model="searchQuery" placeholder="Cari produk..." 
                           class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div class="text-right ml-4">
                    <p class="text-gray-500 text-sm">Total Penjualan Hari Ini</p>
                    <p class="text-primary text-xl font-semibold">Rp <?php echo e(number_format($todaySales, 0, ',', '.')); ?></p>
                </div>
            </div>
            
            <!-- Category Filter -->
            <div class="flex gap-2 overflow-x-auto pb-2">
                <button @click="selectedCategory = ''" 
                        :class="selectedCategory === '' ? 'bg-primary text-white' : 'bg-white text-gray-700 border border-gray-200'"
                        class="px-4 py-2 rounded-lg whitespace-nowrap transition-colors">
                    Semua
                </button>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button @click="selectedCategory = '<?php echo e($category); ?>'" 
                            :class="selectedCategory === '<?php echo e($category); ?>' ? 'bg-primary text-white' : 'bg-white text-gray-700 border border-gray-200'"
                            class="px-4 py-2 rounded-lg whitespace-nowrap transition-colors">
                        <?php echo e($category); ?>

                    </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        
        <!-- Products Grid -->
        <div class="flex-1 overflow-auto">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button @click="addToCart(<?php echo e(json_encode([
                        'id' => $product->id,
                        'sku' => $product->sku,
                        'name' => $product->name,
                        'price' => $product->price,
                        'stock' => $product->stock,
                        'category' => $product->category,
                        'image' => $product->image ? Storage::url($product->image) : null,
                    ])); ?>)"
                            x-show="(selectedCategory === '' || selectedCategory === '<?php echo e($product->category); ?>') && 
                                    ('<?php echo e(strtolower($product->name)); ?>'.includes(searchQuery.toLowerCase()) || 
                                     '<?php echo e(strtolower($product->sku)); ?>'.includes(searchQuery.toLowerCase()))"
                            class="bg-white border border-gray-200 rounded-xl p-4 text-left hover:border-primary hover:shadow-md transition-all">
                        <div class="bg-gray-100 aspect-square rounded-lg flex items-center justify-center mb-3 overflow-hidden">
                            <?php if($product->image): ?>
                                <img src="<?php echo e(Storage::url($product->image)); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <i data-lucide="package" class="w-10 h-10 text-gray-400"></i>
                            <?php endif; ?>
                        </div>
                        <p class="text-xs text-gray-500 mb-1"><?php echo e($product->sku); ?></p>
                        <h3 class="text-sm font-medium text-gray-900 line-clamp-2 min-h-[2.5rem]"><?php echo e($product->name); ?></h3>
                        <div class="mt-2 flex items-center justify-between">
                            <span class="text-primary font-semibold">Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></span>
                            <span class="text-xs text-gray-500">Stok: <?php echo e($product->stock); ?></span>
                        </div>
                    </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
    
    <!-- Cart Section -->
    <div class="w-96 bg-white border border-gray-200 rounded-2xl flex flex-col">
        <div class="p-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900">Keranjang</h2>
                <button @click="clearCart()" x-show="cart.length > 0" class="text-red-500 text-sm hover:text-red-700">
                    Hapus Semua
                </button>
            </div>
        </div>
        
        <!-- Cart Items -->
        <div class="flex-1 overflow-auto p-4 space-y-3">
            <template x-if="cart.length === 0">
                <div class="h-full flex flex-col items-center justify-center text-gray-400">
                    <i data-lucide="shopping-cart" class="w-16 h-16 mb-4 opacity-50"></i>
                    <p>Keranjang kosong</p>
                </div>
            </template>
            
            <template x-for="(item, index) in cart" :key="item.id">
                <div class="bg-gray-50 rounded-xl p-3">
                    <div class="flex items-start justify-between mb-2">
                        <div class="flex-1 min-w-0 mr-2">
                            <p class="text-sm font-medium text-gray-900 truncate" x-text="item.name"></p>
                            <p class="text-xs text-gray-500" x-text="'Rp ' + item.price.toLocaleString('id-ID')"></p>
                        </div>
                        <button @click="removeFromCart(index)" class="text-red-500 hover:text-red-700">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <button @click="updateQuantity(index, -1)" class="w-7 h-7 bg-white border border-gray-200 rounded flex items-center justify-center hover:bg-gray-100">
                                <i data-lucide="minus" class="w-4 h-4"></i>
                            </button>
                            <span class="w-8 text-center text-sm font-medium" x-text="item.quantity"></span>
                            <button @click="updateQuantity(index, 1)" class="w-7 h-7 bg-white border border-gray-200 rounded flex items-center justify-center hover:bg-gray-100">
                                <i data-lucide="plus" class="w-4 h-4"></i>
                            </button>
                        </div>
                        <span class="text-sm font-semibold text-primary" x-text="'Rp ' + (item.price * item.quantity).toLocaleString('id-ID')"></span>
                    </div>
                </div>
            </template>
        </div>
        
        <!-- Cart Summary -->
        <div class="p-4 border-t border-gray-200 space-y-3">
            <div class="flex items-center justify-between text-sm">
                <span class="text-gray-500">Subtotal</span>
                <span class="font-medium" x-text="'Rp ' + subtotal.toLocaleString('id-ID')"></span>
            </div>
            <div class="flex items-center justify-between text-sm">
                <span class="text-gray-500">PPN (11%)</span>
                <span class="font-medium" x-text="'Rp ' + tax.toLocaleString('id-ID')"></span>
            </div>
            <div class="flex items-center justify-between text-lg font-bold border-t border-gray-200 pt-3">
                <span>Total</span>
                <span class="text-primary" x-text="'Rp ' + total.toLocaleString('id-ID')"></span>
            </div>
            
            <!-- Payment Method -->
            <div class="space-y-2">
                <p class="text-sm font-medium text-gray-700">Metode Pembayaran</p>
                <div class="grid grid-cols-3 gap-2">
                    <button @click="paymentMethod = 'tunai'" 
                            :class="paymentMethod === 'tunai' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-700'"
                            class="py-2 rounded-lg text-sm transition-colors">Tunai</button>
                    <button @click="paymentMethod = 'transfer'" 
                            :class="paymentMethod === 'transfer' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-700'"
                            class="py-2 rounded-lg text-sm transition-colors">Transfer</button>
                    <button @click="paymentMethod = 'ewallet'" 
                            :class="paymentMethod === 'ewallet' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-700'"
                            class="py-2 rounded-lg text-sm transition-colors">E-Wallet</button>
                </div>
            </div>
            
            <button @click="processPayment()" 
                    :disabled="cart.length === 0 || processing"
                    :class="cart.length === 0 ? 'bg-gray-300 cursor-not-allowed' : 'bg-primary hover:bg-primary-hover'"
                    class="w-full text-white py-3 rounded-lg font-medium transition-colors flex items-center justify-center gap-2">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
                <span x-text="processing ? 'Memproses...' : 'Proses Pembayaran'"></span>
            </button>
        </div>
    </div>
    
    <!-- Success Modal -->
    <div x-show="showSuccess" x-transition class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4 text-center">
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i data-lucide="check-circle" class="w-10 h-10 text-green-600"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Pembayaran Berhasil!</h3>
            <p class="text-gray-500 mb-4" x-text="'Invoice: ' + lastInvoice"></p>
            <p class="text-2xl font-bold text-primary mb-6" x-text="'Rp ' + lastTotal.toLocaleString('id-ID')"></p>
            <button @click="showSuccess = false; location.reload()" class="bg-primary text-white px-8 py-3 rounded-lg hover:bg-primary-hover transition-colors">
                Transaksi Baru
            </button>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function posApp() {
    return {
        searchQuery: '',
        selectedCategory: '',
        cart: [],
        paymentMethod: 'tunai',
        processing: false,
        showSuccess: false,
        lastInvoice: '',
        lastTotal: 0,
        
        get subtotal() {
            return this.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        },
        
        get tax() {
            return Math.round(this.subtotal * 0.11);
        },
        
        get total() {
            return this.subtotal + this.tax;
        },
        
        addToCart(product) {
            const existing = this.cart.find(item => item.id === product.id);
            if (existing) {
                if (existing.quantity < product.stock) {
                    existing.quantity++;
                }
            } else {
                this.cart.push({...product, quantity: 1});
            }
            lucide.createIcons();
        },
        
        updateQuantity(index, change) {
            const item = this.cart[index];
            const newQty = item.quantity + change;
            if (newQty > 0 && newQty <= item.stock) {
                item.quantity = newQty;
            } else if (newQty <= 0) {
                this.removeFromCart(index);
            }
        },
        
        removeFromCart(index) {
            this.cart.splice(index, 1);
        },
        
        clearCart() {
            this.cart = [];
        },
        
        async processPayment() {
            if (this.cart.length === 0 || this.processing) return;
            
            this.processing = true;
            
            try {
                const response = await fetch('<?php echo e(route('pos.transaction')); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                    },
                    body: JSON.stringify({
                        items: this.cart.map(item => ({
                            product_id: item.id,
                            quantity: item.quantity
                        })),
                        payment_method: this.paymentMethod
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.lastInvoice = data.transaction.invoice_number;
                    this.lastTotal = data.transaction.total;
                    this.showSuccess = true;
                    this.cart = [];
                } else {
                    alert(data.message || 'Terjadi kesalahan');
                }
            } catch (error) {
                alert('Terjadi kesalahan: ' + error.message);
            } finally {
                this.processing = false;
            }
        }
    }
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\andre\Downloads\laravel-pos\resources\views/pos/index.blade.php ENDPATH**/ ?>