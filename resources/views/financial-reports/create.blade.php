@extends('layouts.app')

@section('content')
<h2 class="font-semibold text-xl text-gray-800 leading-tight mb-6">
    {{ __('Create Financial Report') }}
</h2>

<div class="max-w-4xl mx-auto">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-4 sm:p-6">
            <form method="POST" action="{{ route('financial-reports.store') }}">
                @csrf
                <div class="space-y-6">
                    <div>
                        <x-input-label for="title" :value="__('Title')" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" 
                                    :value="old('title')" required />
                        <x-input-error class="mt-2" :messages="$errors->get('title')" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="month" :value="__('Month')" />
                            <select id="month" name="month" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                @for($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}" {{ old('month') == $i ? 'selected' : '' }}>
                                        {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                                    </option>
                                @endfor
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('month')" />
                        </div>

                        <div>
                            <x-input-label for="year" :value="__('Year')" />
                            <select id="year" name="year" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                @for($i = now()->year; $i >= 2020; $i--)
                                    <option value="{{ $i }}" {{ old('year') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                @endfor
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('year')" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="total_income" :value="__('Total Income (₹)')" />
                            <x-text-input id="total_income" name="total_income" type="number" step="0.01" min="0" class="mt-1 block w-full" 
                                        :value="old('total_income')" required />
                            <x-input-error class="mt-2" :messages="$errors->get('total_income')" />
                        </div>

                        <div>
                            <x-input-label for="total_expenses" :value="__('Total Expenses (₹)')" />
                            <x-text-input id="total_expenses" name="total_expenses" type="number" step="0.01" min="0" class="mt-1 block w-full" 
                                        :value="old('total_expenses')" required />
                            <x-input-error class="mt-2" :messages="$errors->get('total_expenses')" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="notes" :value="__('Notes')" />
                        <textarea id="notes" name="notes" rows="4" 
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('notes') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                    </div>

                    <div>
                        <x-input-label for="status" :value="__('Status')" />
                        <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Save as Draft</option>
                            <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Publish Now</option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('status')" />
                    </div>

                    <div class="flex flex-col sm:flex-row items-center justify-end space-y-2 sm:space-y-0 sm:space-x-4">
                        <a href="{{ route('financial-reports.index') }}" 
                           class="w-full sm:w-auto inline-flex justify-center items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 focus:bg-gray-400 active:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Cancel
                        </a>
                        <x-primary-button class="w-full sm:w-auto justify-center">
                            Create Report
                        </x-primary-button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection