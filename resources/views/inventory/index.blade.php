@extends('layouts.app')

@section('title', 'Manajemen Inventory')
@section('page-title', 'Manajemen Inventory')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <p class="text-gray-500">Kelola dan pantau stok barang di toko</p>
        <a href="{{ route('inventory.export-pdf') }}" class="bg-primary text-white px-4 py-2 rounded-lg flex items-center gap-2 hover:bg-primary-hover transition-colors">
            <i data-lucide="download" class="w-5 h-5"></i>
            Export PDF
        </a>
    </div>
    
    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white border border-gray-200 rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="package" class="w-6 h-6 text-blue-600"></i>
                </div>
            </div>
            <p class="text-sm text-gray-500 mb-1">Total Produk</p>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_products'] }}</p>
        </div>
        
        <div class="bg-white border border-gray-200 rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="alert-triangle" class="w-6 h-6 text-yellow-600"></i>
                </div>
            </div>
            <p class="text-sm text-gray-500 mb-1">Stok Rendah</p>
            <p class="text-2xl font-bold text-yellow-600">{{ $stats['low_stock_count'] }}</p>
        </div>
        
        <div class="bg-white border border-gray-200 rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="x-circle" class="w-6 h-6 text-red-600"></i>
                </div>
            </div>
            <p class="text-sm text-gray-500 mb-1">Stok Kritis</p>
            <p class="text-2xl font-bold text-red-600">{{ $stats['critical_stock_count'] }}</p>
        </div>
    </div>
    
    <!-- Filters -->
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form action="{{ route('inventory.index') }}" method="GET" class="flex flex-wrap items-center gap-4">
            <div class="flex-1 min-w-[200px]">
                <div class="relative">
                    <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk atau SKU..." 
                           class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
            </div>
            
            <select name="status" class="px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                <option value="">Semua Status</option>
                <option value="low" {{ request('status') == 'low' ? 'selected' : '' }}>Stok Rendah</option>
                <option value="critical" {{ request('status') == 'critical' ? 'selected' : '' }}>Stok Kritis</option>
            </select>
            
            <button type="submit" class="bg-gray-100 text-gray-700 px-4 py-2.5 rounded-lg hover:bg-gray-200 transition-colors">
                Filter
            </button>
        </form>
    </div>
    
    <!-- Inventory Table -->
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">SKU</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">Nama Produk</th>
                        <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">Kategori</th>
                        <th class="px-6 py-4 text-center text-sm font-medium text-gray-500">Stok</th>
                        <th class="px-6 py-4 text-center text-sm font-medium text-gray-500">Min. Stok</th>
                        <th class="px-6 py-4 text-center text-sm font-medium text-gray-500">Status</th>
                        <th class="px-6 py-4 text-center text-sm font-medium text-gray-500">Last Restock</th>
                        <th class="px-6 py-4 text-center text-sm font-medium text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($products as $product)
                        <tr class="hover:bg-gray-50" x-data="{ editing: false, newStock: {{ $product->stock }} }">
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $product->sku }}</td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $product->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $product->category }}</td>
                            <td class="px-6 py-4 text-center">
                                <template x-if="!editing">
                                    <span class="text-sm font-medium {{ $product->isCriticalStock() ? 'text-red-600' : ($product->isLowStock() ? 'text-yellow-600' : 'text-gray-900') }}">
                                        {{ $product->stock }}
                                    </span>
                                </template>
                                <template x-if="editing">
                                    <input type="number" x-model="newStock" min="0" 
                                           class="w-20 px-2 py-1 text-center border border-gray-200 rounded focus:outline-none focus:ring-2 focus:ring-primary">
                                </template>
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-500">{{ $product->min_stock }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium rounded-full 
                                    {{ $product->isCriticalStock() ? 'bg-red-100 text-red-800' : ($product->isLowStock() ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                    {{ $product->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-500">
                                {{ $product->last_restock ? $product->last_restock->format('d M Y') : '-' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <template x-if="!editing">
                                    <button @click="editing = true" class="text-primary hover:text-primary-hover">
                                        <i data-lucide="edit-2" class="w-4 h-4"></i>
                                    </button>
                                </template>
                                <template x-if="editing">
                                    <div class="flex items-center justify-center gap-2">
                                        <form action="{{ route('inventory.update-stock', $product) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="action" value="set">
                                            <input type="hidden" name="stock" :value="newStock">
                                            <button type="submit" class="text-green-600 hover:text-green-700">
                                                <i data-lucide="check" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                        <button @click="editing = false; newStock = {{ $product->stock }}" class="text-red-600 hover:text-red-700">
                                            <i data-lucide="x" class="w-4 h-4"></i>
                                        </button>
                                    </div>
                                </template>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                <i data-lucide="package-x" class="w-12 h-12 mx-auto mb-3 opacity-50"></i>
                                <p>Tidak ada data inventory</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Pagination -->
    <div class="flex justify-center">
        {{ $products->withQueryString()->links() }}
    </div>
</div>
@endsection
