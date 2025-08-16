@extends('layouts.app')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-2 sm:space-y-0 mb-6">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Announcements') }}
    </h2>
    @can('admin-access')
        <a href="{{ route('announcements.create') }}" 
           class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            New Announcement
        </a>
    @endcan
</div>

<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-4 sm:p-6 text-gray-900">
                    @if($announcements->count() > 0)
                        <div class="space-y-4">
                            @foreach($announcements as $announcement)
                                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow duration-200"
                                     x-data="{ expanded: false }">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between space-y-2 sm:space-y-0">
                                        <div class="flex-1">
                                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                                <h3 class="text-lg font-semibold text-gray-900">
                                                    {{ $announcement->title }}
                                                </h3>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                    @if($announcement->type === 'urgent') bg-red-100 text-red-800
                                                    @elseif($announcement->type === 'event') bg-blue-100 text-blue-800
                                                    @elseif($announcement->type === 'fee_reminder') bg-yellow-100 text-yellow-800
                                                    @else bg-gray-100 text-gray-800 @endif">
                                                    {{ ucfirst(str_replace('_', ' ', $announcement->type)) }}
                                                </span>
                                                @if($announcement->status === 'draft')
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                        Draft
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="flex flex-wrap items-center gap-2 text-sm text-gray-600 mb-2">
                                                <span>By {{ $announcement->creator->name }}</span>
                                                @if($announcement->creator->getPrimaryRole())
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-{{ $announcement->creator->getRoleBadgeColor() }}-100 text-{{ $announcement->creator->getRoleBadgeColor() }}-800">
                                                        {{ ucfirst($announcement->creator->getPrimaryRole()->name) }}
                                                    </span>
                                                @endif
                                                <span>•</span>
                                                <span>{{ $announcement->published_at ? $announcement->published_at->format('M d, Y') : 'Not published' }}</span>
                                            </div>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <button @click="expanded = !expanded" 
                                                    class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                                <span x-text="expanded ? 'Show Less' : 'Read More'"></span>
                                            </button>
                                            @can('admin-access')
                                                <a href="{{ route('announcements.edit', $announcement) }}" 
                                                   class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</a>
                                            @endcan
                                        </div>
                                    </div>
                                    
                                    <div x-show="expanded" x-collapse class="mt-4">
                                        <div class="prose prose-sm max-w-none text-gray-700">
                                            {!! nl2br(e($announcement->content)) !!}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6">
                            {{ $announcements->links() }}
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10m0 0V6a2 2 0 00-2-2H9a2 2 0 00-2 2v2m0 0v10a2 2 0 002 2h10a2 2 0 002-2V8M9 12h6"/>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No announcements</h3>
                            <p class="mt-1 text-sm text-gray-500">Get started by creating a new announcement.</p>
                        </div>
                    @endif
    </div>
</div>
@endsection