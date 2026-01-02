@extends('layouts.app')

@section('title', 'Notifikasi')
@section('page-title', 'Notifikasi')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <p class="text-gray-500">Kelola notifikasi sistem</p>
        @if(\App\Models\Notification::unread()->count() > 0)
            <form action="{{ route('notifications.mark-all-read') }}" method="POST">
                @csrf
                <button type="submit" class="text-primary hover:text-primary-hover text-sm font-medium">
                    Tandai Semua Dibaca
                </button>
            </form>
        @endif
    </div>
    
    <!-- Notifications List -->
    <div class="bg-white border border-gray-200 rounded-2xl divide-y divide-gray-100">
        @forelse($notifications as $notification)
            <div class="p-4 hover:bg-gray-50 {{ $notification->is_read ? 'opacity-60' : '' }}">
                <div class="flex items-start gap-4">
                    <!-- Icon -->
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0
                        {{ $notification->type === 'alert' ? 'bg-red-100' : '' }}
                        {{ $notification->type === 'warning' ? 'bg-yellow-100' : '' }}
                        {{ $notification->type === 'success' ? 'bg-green-100' : '' }}
                        {{ $notification->type === 'info' ? 'bg-blue-100' : '' }}">
                        @if($notification->type === 'alert')
                            <i data-lucide="alert-circle" class="w-5 h-5 text-red-600"></i>
                        @elseif($notification->type === 'warning')
                            <i data-lucide="alert-triangle" class="w-5 h-5 text-yellow-600"></i>
                        @elseif($notification->type === 'success')
                            <i data-lucide="check-circle" class="w-5 h-5 text-green-600"></i>
                        @else
                            <i data-lucide="info" class="w-5 h-5 text-blue-600"></i>
                        @endif
                    </div>
                    
                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1">
                            <h4 class="font-medium text-gray-900">{{ $notification->title }}</h4>
                            @if(!$notification->is_read)
                                <span class="w-2 h-2 bg-primary rounded-full"></span>
                            @endif
                        </div>
                        <p class="text-sm text-gray-500">{{ $notification->message }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ $notification->time_ago }}</p>
                    </div>
                    
                    <!-- Actions -->
                    <div class="flex items-center gap-2">
                        @if(!$notification->is_read)
                            <form action="{{ route('notifications.mark-read', $notification) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-gray-400 hover:text-gray-600" title="Tandai dibaca">
                                    <i data-lucide="check" class="w-4 h-4"></i>
                                </button>
                            </form>
                        @endif
                        <form action="{{ route('notifications.destroy', $notification) }}" method="POST" 
                              onsubmit="return confirm('Hapus notifikasi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-gray-400 hover:text-red-600" title="Hapus">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="p-12 text-center text-gray-500">
                <i data-lucide="bell-off" class="w-16 h-16 mx-auto mb-4 opacity-50"></i>
                <p class="text-lg font-medium">Tidak ada notifikasi</p>
                <p class="text-sm">Semua notifikasi akan muncul di sini</p>
            </div>
        @endforelse
    </div>
    
    <!-- Pagination -->
    <div class="flex justify-center">
        {{ $notifications->links() }}
    </div>
</div>
@endsection
