@extends('layouts.app')

@section('content')
<h2 class="font-semibold text-xl text-gray-800 leading-tight mb-6">
    {{ __('Create Announcement') }}
</h2>

<div class="max-w-4xl mx-auto">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-4 sm:p-6">
                    <form method="POST" action="{{ route('announcements.store') }}" x-data="{ status: 'draft' }">
                        @csrf

                        <div class="space-y-6">
                            <!-- Title -->
                            <div>
                                <x-input-label for="title" :value="__('Title')" />
                                <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" 
                                            :value="old('title')" required autofocus />
                                <x-input-error class="mt-2" :messages="$errors->get('title')" />
                            </div>

                            <!-- Type -->
                            <div>
                                <x-input-label for="type" :value="__('Type')" />
                                <select id="type" name="type" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="general" {{ old('type') === 'general' ? 'selected' : '' }}>General</option>
                                    <option value="urgent" {{ old('type') === 'urgent' ? 'selected' : '' }}>Urgent</option>
                                    <option value="event" {{ old('type') === 'event' ? 'selected' : '' }}>Event</option>
                                    <option value="fee_reminder" {{ old('type') === 'fee_reminder' ? 'selected' : '' }}>Fee Reminder</option>
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('type')" />
                            </div>

                            <!-- Content -->
                            <div>
                                <x-input-label for="content" :value="__('Content')" />
                                <textarea id="content" name="content" rows="8" 
                                        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                        required>{{ old('content') }}</textarea>
                                <x-input-error class="mt-2" :messages="$errors->get('content')" />
                            </div>

                            <!-- Status -->
                            <div>
                                <x-input-label for="status" :value="__('Status')" />
                                <select id="status" name="status" x-model="status"
                                        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="draft">Save as Draft</option>
                                    <option value="published">Publish Now</option>
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('status')" />
                                <p class="mt-1 text-sm text-gray-600" x-show="status === 'published'">
                                    Publishing will send email notifications to all active members.
                                </p>
                            </div>

                            <!-- Actions -->
                            <div class="flex flex-col sm:flex-row items-center justify-end space-y-2 sm:space-y-0 sm:space-x-4">
                                <a href="{{ route('announcements.index') }}" 
                                   class="w-full sm:w-auto inline-flex justify-center items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 focus:bg-gray-400 active:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Cancel
                                </a>
                                <x-primary-button class="w-full sm:w-auto justify-center">
                                    <span x-text="status === 'published' ? 'Publish Announcement' : 'Save Draft'"></span>
                                </x-primary-button>
                            </div>
                        </div>
                    </form>
        </div>
    </div>
</div>
@endsection