@extends('layouts.app')

@section('content')
<h2 class="font-semibold text-xl text-gray-800 leading-tight mb-6">
    {{ __('Compose Mail') }}
</h2>

<div class="max-w-4xl mx-auto">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-4 sm:p-6">
                    <form method="POST" action="{{ route('mails.send') }}" x-data="{ selectAll: false }">
                        @csrf

                        <div class="space-y-6">
                            <!-- Recipients -->
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <x-input-label for="recipients" :value="__('Recipients')" />
                                    <label class="flex items-center">
                                        <input type="checkbox" x-model="selectAll" @change="toggleAll()" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                        <span class="ml-2 text-sm text-gray-600">Select All</span>
                                    </label>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 max-h-60 overflow-y-auto border border-gray-300 rounded-md p-3">
                                    @foreach($users as $user)
                                        <label class="flex items-center space-x-2 p-2 hover:bg-gray-50 rounded">
                                            <input type="checkbox" name="recipients[]" value="{{ $user->id }}" 
                                                   class="recipient-checkbox rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                            <div class="flex-1 min-w-0">
                                                <div class="text-sm font-medium text-gray-900 truncate">{{ $user->name }}</div>
                                                @if($user->getPrimaryRole())
                                                    <div class="text-xs text-gray-500">{{ ucfirst($user->getPrimaryRole()->name) }}</div>
                                                @endif
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                                <x-input-error class="mt-2" :messages="$errors->get('recipients')" />
                            </div>

                            <!-- Subject -->
                            <div>
                                <x-input-label for="subject" :value="__('Subject')" />
                                <x-text-input id="subject" name="subject" type="text" class="mt-1 block w-full" 
                                            :value="old('subject')" required />
                                <x-input-error class="mt-2" :messages="$errors->get('subject')" />
                            </div>

                            <!-- Message -->
                            <div>
                                <x-input-label for="message" :value="__('Message')" />
                                <textarea id="message" name="message" rows="8" 
                                        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                        required>{{ old('message') }}</textarea>
                                <x-input-error class="mt-2" :messages="$errors->get('message')" />
                            </div>

                            <!-- Actions -->
                            <div class="flex flex-col sm:flex-row items-center justify-end space-y-2 sm:space-y-0 sm:space-x-4">
                                <a href="{{ route('mails.index') }}" 
                                   class="w-full sm:w-auto inline-flex justify-center items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 focus:bg-gray-400 active:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Cancel
                                </a>
                                <x-primary-button class="w-full sm:w-auto justify-center">
                                    Send Mail
                                </x-primary-button>
                            </div>
                        </div>
                    </form>
        </div>
    </div>
</div>

<script>
    function toggleAll() {
        const checkboxes = document.querySelectorAll('.recipient-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.selectAll;
        });
    }
</script>
@endsection