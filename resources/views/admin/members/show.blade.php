<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Member Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <a href="{{ route('admin.members.pending') }}" class="text-blue-600 hover:text-blue-800">
                            &larr; Back to Pending Members
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-medium mb-4">Member Information</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Name:</label>
                                    <p class="mt-1">{{ $member->name }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Email:</label>
                                    <p class="mt-1">{{ $member->user->email }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Mobile:</label>
                                    <p class="mt-1">{{ $member->mobile }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Aadhar:</label>
                                    <p class="mt-1">{{ $member->aadhar }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Date of Birth:</label>
                                    <p class="mt-1">{{ \Carbon\Carbon::parse($member->date_of_birth)->format('d M Y') }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Registered On:</label>
                                    <p class="mt-1">{{ $member->created_at->format('d M Y') }}</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            @if ($member->photo)
                                <div class="mb-6">
                                    <h3 class="text-lg font-medium mb-4">Photo</h3>
                                    <img src="{{ Storage::url($member->photo) }}" alt="Member Photo" class="max-w-xs rounded-lg shadow-md">
                                </div>
                            @endif
                            
                            <div class="mb-6">
                                <h3 class="text-lg font-medium mb-4">Additional Information</h3>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Interests:</label>
                                        <p class="mt-1">{{ $member->interests ?? 'None provided' }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Bio:</label>
                                        <p class="mt-1">{{ $member->bio ?? 'None provided' }}</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-8 flex space-x-4">
                                <form action="{{ route('admin.members.approve', $member) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded">
                                        Approve Membership
                                    </button>
                                </form>
                                <form action="{{ route('admin.members.reject', $member) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded">
                                        Reject Membership
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
