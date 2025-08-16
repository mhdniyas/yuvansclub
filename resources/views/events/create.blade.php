@extends('layouts.app')

@section('content')
<h2 class="font-semibold text-xl text-gray-800 leading-tight mb-6">
    {{ __('Create Event') }}
</h2>

<div class="max-w-4xl mx-auto">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-4 sm:p-6">
                    <form method="POST" action="{{ route('events.store') }}">
                        @csrf
                        <div class="space-y-6">
                            <div>
                                <x-input-label for="title" :value="__('Title')" />
                                <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" 
                                            :value="old('title')" required />
                                <x-input-error class="mt-2" :messages="$errors->get('title')" />
                            </div>

                            <div>
                                <x-input-label for="description" :value="__('Description')" />
                                <textarea id="description" name="description" rows="4" 
                                        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                        required>{{ old('description') }}</textarea>
                                <x-input-error class="mt-2" :messages="$errors->get('description')" />
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <x-input-label for="start_date" :value="__('Start Date & Time')" />
                                    <x-text-input id="start_date" name="start_date" type="datetime-local" class="mt-1 block w-full" 
                                                :value="old('start_date')" required />
                                    <x-input-error class="mt-2" :messages="$errors->get('start_date')" />
                                </div>

                                <div>
                                    <x-input-label for="end_date" :value="__('End Date & Time')" />
                                    <x-text-input id="end_date" name="end_date" type="datetime-local" class="mt-1 block w-full" 
                                                :value="old('end_date')" required />
                                    <x-input-error class="mt-2" :messages="$errors->get('end_date')" />
                                </div>
                            </div>

                            <div>
                                <x-input-label for="location" :value="__('Location')" />
                                <x-text-input id="location" name="location" type="text" class="mt-1 block w-full" 
                                            :value="old('location')" />
                                <x-input-error class="mt-2" :messages="$errors->get('location')" />
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <x-input-label for="fee" :value="__('Fee (₹)')" />
                                    <x-text-input id="fee" name="fee" type="number" step="0.01" min="0" class="mt-1 block w-full" 
                                                :value="old('fee')" />
                                    <x-input-error class="mt-2" :messages="$errors->get('fee')" />
                                </div>

                                <div>
                                    <x-input-label for="max_participants" :value="__('Max Participants')" />
                                    <x-text-input id="max_participants" name="max_participants" type="number" min="1" class="mt-1 block w-full" 
                                                :value="old('max_participants')" />
                                    <x-input-error class="mt-2" :messages="$errors->get('max_participants')" />
                                </div>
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
                                <a href="{{ route('events.index') }}" 
                                   class="w-full sm:w-auto inline-flex justify-center items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 focus:bg-gray-400 active:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Cancel
                                </a>
                                <x-primary-button class="w-full sm:w-auto justify-center">
                                    Create Event
                                </x-primary-button>
                            </div>
                        </div>
                    </form>
        </div>
    </div>
</div>
@endsection