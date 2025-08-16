@extends('layouts.app')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-2 sm:space-y-0 mb-6">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Financial Reports') }}
    </h2>
    @can('financial-access')
        <a href="{{ route('financial-reports.create') }}" 
           class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            New Report
        </a>
    @endcan
</div>

<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-4 sm:p-6 text-gray-900">
                    @if($reports->count() > 0)
                        <div class="grid gap-4 md:gap-6">
                            @foreach($reports as $report)
                                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow duration-200">
                                    <div class="flex flex-col lg:flex-row lg:items-center justify-between space-y-4 lg:space-y-0">
                                        <div class="flex-1">
                                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                                <h3 class="text-lg font-semibold text-gray-900">
                                                    {{ $report->title }}
                                                </h3>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                    {{ $report->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                                    {{ ucfirst($report->status) }}
                                                </span>
                                            </div>
                                            <div class="flex flex-wrap items-center gap-2 text-sm text-gray-600 mb-3">
                                                <span>{{ DateTime::createFromFormat('!m', $report->month)->format('F') }} {{ $report->year }}</span>
                                                <span>•</span>
                                                <span>By {{ $report->creator->name }}</span>
                                                @if($report->creator->getPrimaryRole())
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-{{ $report->creator->getRoleBadgeColor() }}-100 text-{{ $report->creator->getRoleBadgeColor() }}-800">
                                                        {{ ucfirst($report->creator->getPrimaryRole()->name) }}
                                                    </span>
                                                @endif
                                            </div>
                                            
                                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                                                <div class="bg-green-50 p-3 rounded-lg">
                                                    <p class="text-green-600 font-medium">Total Income</p>
                                                    <p class="text-lg font-semibold text-green-800">₹{{ number_format($report->total_income, 2) }}</p>
                                                </div>
                                                <div class="bg-red-50 p-3 rounded-lg">
                                                    <p class="text-red-600 font-medium">Total Expenses</p>
                                                    <p class="text-lg font-semibold text-red-800">₹{{ number_format($report->total_expenses, 2) }}</p>
                                                </div>
                                                <div class="bg-blue-50 p-3 rounded-lg">
                                                    <p class="text-blue-600 font-medium">Net Balance</p>
                                                    <p class="text-lg font-semibold {{ $report->net_balance >= 0 ? 'text-blue-800' : 'text-red-800' }}">
                                                        ₹{{ number_format($report->net_balance, 2) }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center space-y-2 sm:space-y-0 sm:space-x-2">
                                            <a href="{{ route('financial-reports.show', $report) }}" 
                                               class="inline-flex justify-center items-center px-3 py-2 text-sm font-medium text-blue-600 bg-blue-50 rounded-md hover:bg-blue-100">
                                                View Details
                                            </a>
                                            @can('financial-access')
                                                <a href="{{ route('financial-reports.edit', $report) }}" 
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
                            {{ $reports->links() }}
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No financial reports</h3>
                            <p class="mt-1 text-sm text-gray-500">Get started by creating a new financial report.</p>
                        </div>
                    @endif
    </div>
</div>
@endsection