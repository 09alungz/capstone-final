@extends('layouts.app')

@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
        <!-- Header -->
        <div class="bg-primary p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold">{{ $transaction->invoice_number }}</h2>
                    <p class="text-green-100">{{ $transaction->transaction_date->format('d F Y') }} - {{ $transaction->transaction_time }}</p>
                </div>
                <span class="inline-flex items-center px-3 py-1 text-sm font-medium rounded-full 
                    {{ $transaction->status === 'selesai' ? 'bg-white text-green-800' : ($transaction->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                    {{ $transaction->status_label }}
                </span>
            </div>
        </div>
        
        <!-- Items -->
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Item Pembelian</h3>
            <div class="space-y-3">
                @foreach($transaction->items as $item)
                    <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
                        <div>
                            <p class="font-medium text-gray-900">{{ $item->product_name }}</p>
                            <p class="text-sm text-gray-500">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                        </div>
                        <p class="font-semibold text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                    </div>
                @endforeach
            </div>
        </div>
        
        <!-- Summary -->
        <div class="p-6 bg-gray-50">
            <div class="space-y-2">
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-500">Subtotal</span>
                    <span class="text-gray-900">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-500">PPN (11%)</span>
                    <span class="text-gray-900">Rp {{ number_format($transaction->tax, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center justify-between text-lg font-bold border-t border-gray-200 pt-3 mt-3">
                    <span>Total</span>
                    <span class="text-primary">Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        
        <!-- Payment Info -->
        <div class="p-6 border-t border-gray-200">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Metode Pembayaran</p>
                    <p class="font-medium text-gray-900">{{ $transaction->payment_method_label }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">Nama Pelanggan</p>
                    <p class="font-medium text-gray-900">{{ $transaction->customer_name ?? 'Umum' }}</p>
                </div>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="p-6 border-t border-gray-200 flex items-center gap-4">
            <a href="{{ route('transactions.index') }}" class="text-gray-500 hover:text-gray-700">
                <i data-lucide="arrow-left" class="w-4 h-4 inline mr-1"></i>
                Kembali
            </a>
            @if($transaction->status === 'pending')
                <form action="{{ route('transactions.cancel', $transaction) }}" method="POST" 
                      onsubmit="return confirm('Yakin ingin membatalkan transaksi ini?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="text-red-600 hover:text-red-700">
                        <i data-lucide="x-circle" class="w-4 h-4 inline mr-1"></i>
                        Batalkan
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
