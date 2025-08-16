@extends('layouts.app')

@section('content')
<h2 class="font-semibold text-xl text-gray-800 leading-tight mb-6">
    {{ __('Notifications') }}
</h2>

<div class="max-w-4xl mx-auto">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-4 sm:p-6 text-gray-900">
                    @if($notifications->count() > 0)
                        <div class="space-y-3" x-data="{ markingAsRead: {} }">
                            @foreach($notifications as $notification)
                                <div class="border border-gray-200 rounded-lg p-4 {{ $notification->read_at ? 'bg-gray-50' : 'bg-blue-50' }} hover:shadow-md transition-shadow duration-200">
                                    <div class="flex flex-col sm:flex-row sm:items-start justify-between space-y-3 sm:space-y-0">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-2 mb-2">
                                                <h3 class="text-lg font-semibold text-gray-900">
                                                    {{ $notification->title }}
                                                </h3>
                                                @if(!$notification->read_at)
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                        New
                                                    </span>
                                                @endif
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    {{ ucfirst(str_replace('_', ' ', $notification->type)) }}
                                                </span>
                                            </div>
                                            
                                            <p class="text-gray-700 mb-2">{{ $notification->message }}</p>
                                            
                                            @if($notification->data)
                                                <div class="text-sm text-gray-600 bg-gray-100 p-2 rounded">
                                                    @if($notification->type === 'fee_due' && isset($notification->data['pending_amount']))
                                                        <strong>Pending Amount:</strong> ₹{{ number_format($notification->data['pending_amount'], 2) }}<br>
                                                        <strong>Pending Fees:</strong> {{ $notification->data['pending_count'] }} month(s)
                                                    @endif
                                                </div>
                                            @endif
                                            
                                            <p class="text-xs text-gray-500 mt-2">
                                                {{ $notification->created_at->diffForHumans() }}
                                                @if($notification->read_at)
                                                    • Read {{ $notification->read_at->diffForHumans() }}
                                                @endif
                                            </p>
                                        </div>
                                        
                                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center space-y-2 sm:space-y-0 sm:space-x-2">
                                            @if(!$notification->read_at)
                                                <button @click="markAsRead('{{ $notification->uuid }}')"
                                                        :disabled="markingAsRead['{{ $notification->uuid }}']"
                                                        class="inline-flex justify-center items-center px-3 py-2 text-sm font-medium text-blue-600 bg-blue-100 rounded-md hover:bg-blue-200 disabled:opacity-50">
                                                    <span x-show="!markingAsRead['{{ $notification->uuid }}']">Mark as Read</span>
                                                    <span x-show="markingAsRead['{{ $notification->uuid }}']" class="flex items-center">
                                                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                        </svg>
                                                        Reading...
                                                    </span>
                                                </button>
                                            @endif
                                            
                                            <form method="POST" action="{{ route('notifications.destroy', $notification) }}" 
                                                  onsubmit="return confirm('Are you sure you want to delete this notification?')"
                                                  class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="inline-flex justify-center items-center px-3 py-2 text-sm font-medium text-red-600 bg-red-50 rounded-md hover:bg-red-100">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6">
                            {{ $notifications->links() }}
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM9 7H4l5-5v5zm6 10V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2h6a2 2 0 002-2z"/>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No notifications</h3>
                            <p class="mt-1 text-sm text-gray-500">You're all caught up! No new notifications.</p>
                        </div>
                    @endif
        </div>
    </div>
</div>

<script>
    function markAsRead(notificationUuid) {
        this.markingAsRead[notificationUuid] = true;
        
        fetch(`/notifications/${notificationUuid}/read`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error marking notification as read');
        })
        .finally(() => {
            this.markingAsRead[notificationUuid] = false;
        });
    }
</script>
@endsection