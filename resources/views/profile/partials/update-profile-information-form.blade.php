<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <!-- User Details Display -->
    <div class="mt-6 bg-gradient-to-r from-gray-50 to-blue-50 dark:from-gray-700 dark:to-gray-600 rounded-xl p-4 border border-gray-200/50 dark:border-gray-600/50">
        <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Current Profile Details</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <span class="font-medium text-gray-600 dark:text-gray-400">Name:</span>
                <span class="ml-2 text-gray-900 dark:text-white">{{ $user->name }}</span>
            </div>
            <div>
                <span class="font-medium text-gray-600 dark:text-gray-400">Email:</span>
                <span class="ml-2 text-gray-900 dark:text-white">{{ $user->email }}</span>
            </div>
            @if($user->member)
                <div>
                    <span class="font-medium text-gray-600 dark:text-gray-400">Mobile:</span>
                    <span class="ml-2 text-gray-900 dark:text-white">{{ $user->member->mobile }}</span>
                </div>
                <div>
                    <span class="font-medium text-gray-600 dark:text-gray-400">Status:</span>
                    <span class="ml-2 px-2 py-1 text-xs font-bold rounded-full {{ $user->member->status === 'active' ? 'bg-gradient-to-r from-green-400 to-green-600 text-white' : 'bg-gradient-to-r from-yellow-400 to-orange-500 text-white' }}">{{ ucfirst($user->member->status) }}</span>
                </div>
                @if($user->member->date_of_birth)
                <div>
                    <span class="font-medium text-gray-600 dark:text-gray-400">Date of Birth:</span>
                    <span class="ml-2 text-gray-900 dark:text-white">{{ date('d M, Y', strtotime($user->member->date_of_birth)) }}</span>
                </div>
                @endif
                @if($user->member->address)
                <div class="sm:col-span-2">
                    <span class="font-medium text-gray-600 dark:text-gray-400">Address:</span>
                    <span class="ml-2 text-gray-900 dark:text-white">{{ $user->member->address }}</span>
                </div>
                @endif
            @else
                <div class="sm:col-span-2">
                    <span class="text-yellow-600 dark:text-yellow-400 text-sm">No member profile found. <a href="{{ route('members.create') }}" class="underline hover:text-yellow-700 dark:hover:text-yellow-300">Create member profile</a></span>
                </div>
            @endif
        </div>
    </div>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800 dark:text-gray-200">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600 dark:text-green-400">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        @if($user->member)
        <!-- Member Details -->
        <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
            <h3 class="text-md font-semibold text-gray-900 dark:text-white mb-4">Member Information</h3>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="mobile" value="Mobile Number" />
                    <x-text-input id="mobile" name="mobile" type="tel" class="mt-1 block w-full" :value="old('mobile', $user->member->mobile)" />
                    <x-input-error class="mt-2" :messages="$errors->get('mobile')" />
                </div>
                
                <div>
                    <x-input-label for="date_of_birth" value="Date of Birth" />
                    <x-text-input id="date_of_birth" name="date_of_birth" type="date" class="mt-1 block w-full" :value="old('date_of_birth', $user->member->date_of_birth)" />
                    <x-input-error class="mt-2" :messages="$errors->get('date_of_birth')" />
                </div>
            </div>
            
            <div class="mt-4">
                <x-input-label for="address" value="Address" />
                <textarea id="address" name="address" rows="3" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('address', $user->member->address) }}</textarea>
                <x-input-error class="mt-2" :messages="$errors->get('address')" />
            </div>
        </div>
        @endif

        <div class="flex items-center gap-4">
            <x-primary-button class="bg-gradient-to-r from-blue-500 to-blue-700 hover:from-blue-600 hover:to-blue-800 transform hover:scale-105 transition-all duration-300">{{ __('Save Changes') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-600 dark:text-green-400 font-semibold"
                >{{ __('Profile updated successfully!') }}</p>
            @endif
        </div>
    </form>
</section>
