@extends('layouts.app')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-2 sm:space-y-0 mb-6">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Events') }}
    </h2>
    @can('admin-access')
        <a href="{{ route('events.create') }}" 
           class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            New Event
        </a>
    @endcan
</div>

<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-4 sm:p-6 text-gray-900">
                    @if($events->count() > 0)
                        <div class="space-y-4">
                            @foreach($events as $event)
                                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow duration-200">
                                    <div class="flex flex-col lg:flex-row lg:items-start justify-between space-y-4 lg:space-y-0">
                                        <div class="flex-1">
                                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                                <h3 class="text-lg font-semibold text-gray-900">
                                                    {{ $event->title }}
                                                </h3>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                    {{ $event->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                                    {{ ucfirst($event->status) }}
                                                </span>
                                            </div>
                                            
                                            <p class="text-gray-700 mb-3">{{ Str::limit($event->description, 150) }}</p>
                                            
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm text-gray-600">
                                                <div>
                                                    <strong>Start:</strong> {{ $event->start_date->format('M d, Y h:i A') }}
                                                </div>
                                                <div>
                                                    <strong>End:</strong> {{ $event->end_date->format('M d, Y h:i A') }}
                                                </div>
                                                @if($event->location)
                                                    <div>
                                                        <strong>Location:</strong> {{ $event->location }}
                                                    </div>
                                                @endif
                                                @if($event->fee)
                                                    <div>
                                                        <strong>Fee:</strong> ₹{{ number_format($event->fee, 2) }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center space-y-2 sm:space-y-0 sm:space-x-2">
                                            <a href="{{ route('events.show', $event) }}" 
                                               class="inline-flex justify-center items-center px-3 py-2 text-sm font-medium text-blue-600 bg-blue-50 rounded-md hover:bg-blue-100">
                                                View Details
                                            </a>
                                            @can('admin-access')
                                                <a href="{{ route('events.edit', $event) }}" 
                                                   class="inline-flex justify-center items-center px-3 py-2 text-sm font-medium text-indigo-600 bg-indigo-50 rounded-md hover:bg-indigo-100">
                                                    Edit
                                                </a>
                                            @endcan
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6">
                            {{ $events->links() }}
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h8a2 2 0 012 2v4m0 0V7a2 2 0 01-2 2H10a2 2 0 01-2-2V7m0 0v11a2 2 0 002 2h8a2 2 0 002-2V7"/>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No events</h3>
                            <p class="mt-1 text-sm text-gray-500">Get started by creating a new event.</p>
                        </div>
                    @endif
    </div>
</div>
@endsection