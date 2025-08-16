<x-app-layout>
    @section('page-title', 'Create Member Profile')

    @section('content')
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Create Member Profile</h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Fill out the form below to create your member profile.</p>
            </div>

            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
                <form action="{{ route('members.store') }}" method="POST" enctype="multipart/form-data" class="divide-y divide-gray-200 dark:divide-gray-700">
                    @csrf
                    
                    <!-- Profile Photo -->
                    <div class="p-6">
                        <div x-data="{ photoPreview: null }" class="grid grid-cols-1 gap-y-6 sm:grid-cols-6 sm:gap-x-6">
                            <div class="sm:col-span-6">
                                <label for="photo" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Profile Photo
                                </label>
                                <div class="mt-2 flex items-center">
                                    <div class="h-32 w-32 rounded-full overflow-hidden bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                                        <template x-if="photoPreview">
                                            <img x-bind:src="photoPreview" alt="Profile photo preview" class="h-32 w-32 rounded-full object-cover">
                                        </template>
                                        <template x-if="!photoPreview">
                                            <svg class="h-24 w-24 text-gray-300 dark:text-gray-600" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                                            </svg>
                                        </template>
                                    </div>
                                    <div class="ml-5">
                                        <div class="relative cursor-pointer bg-white dark:bg-gray-700 py-2 px-3 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm leading-4 font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600 focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                            <input 
                                                type="file" 
                                                name="photo" 
                                                id="photo" 
                                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                                accept="image/*"
                                                @change="photoPreview = URL.createObjectURL($event.target.files[0])"
                                            >
                                            <span>Upload</span>
                                        </div>
                                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">JPG, PNG, GIF up to 2MB</p>
                                    </div>
                                </div>
                                @error('photo')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Personal Information -->
                    <div class="p-6 space-y-6">
                        <div>
                            <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100">Personal Information</h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Use a permanent address where you can receive mail.</p>
                        </div>

                        <div class="grid grid-cols-1 gap-y-6 sm:grid-cols-6 sm:gap-x-6">
                            <div class="sm:col-span-3">
                                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Full name<span class="text-red-500">*</span>
                                </label>
                                <div class="mt-1">
                                    <input type="text" name="name" id="name" value="{{ old('name') }}" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md" required>
                                </div>
                                @error('name')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-3">
                                <label for="date_of_birth" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Date of birth<span class="text-red-500">*</span>
                                </label>
                                <div class="mt-1">
                                    <input type="date" name="date_of_birth" id="date_of_birth" value="{{ old('date_of_birth') }}" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md" required>
                                </div>
                                @error('date_of_birth')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-3">
                                <label for="mobile" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Mobile number<span class="text-red-500">*</span>
                                </label>
                                <div class="mt-1">
                                    <input type="tel" name="mobile" id="mobile" value="{{ old('mobile') }}" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md" required>
                                </div>
                                @error('mobile')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-3">
                                <label for="aadhar" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Aadhar Number
                                </label>
                                <div class="mt-1">
                                    <input type="text" name="aadhar" id="aadhar" value="{{ old('aadhar') }}" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md">
                                </div>
                                @error('aadhar')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-6">
                                <label for="interests" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Interests/Hobbies
                                </label>
                                <div class="mt-1">
                                    <input type="text" name="interests" id="interests" value="{{ old('interests') }}" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md">
                                </div>
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Separate multiple interests with commas</p>
                                @error('interests')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-6">
                                <label for="bio" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Bio/About
                                </label>
                                <div class="mt-1">
                                    <textarea id="bio" name="bio" rows="3" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md">{{ old('bio') }}</textarea>
                                </div>
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Brief description about yourself</p>
                                @error('bio')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <input type="hidden" name="status" value="active">
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 flex flex-col-reverse sm:flex-row sm:justify-end sm:space-x-3">
                        <a href="{{ route('members.index') }}" class="mt-3 sm:mt-0 w-full sm:w-auto inline-flex justify-center items-center px-4 py-2 border border-gray-300 dark:border-gray-600 shadow-sm text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Cancel
                        </a>
                        <button type="submit" class="w-full sm:w-auto inline-flex justify-center items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Create Member Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endsection

    @section('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            // Any additional Alpine.js component initialization
        });
    </script>
    @endsection
</x-app-layout>
