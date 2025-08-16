<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pending Membership Approvals') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if (session('success'))
                        <div class="mb-4 px-4 py-2 bg-green-100 border border-green-200 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($pendingMembers->isEmpty())
                        <p>No pending membership applications.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="py-2 px-4 border-b text-left">Name</th>
                                        <th class="py-2 px-4 border-b text-left">Email</th>
                                        <th class="py-2 px-4 border-b text-left">Mobile</th>
                                        <th class="py-2 px-4 border-b text-left">Registered On</th>
                                        <th class="py-2 px-4 border-b text-left">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pendingMembers as $member)
                                        <tr>
                                            <td class="py-2 px-4 border-b">{{ $member->name }}</td>
                                            <td class="py-2 px-4 border-b">{{ $member->user->email }}</td>
                                            <td class="py-2 px-4 border-b">{{ $member->mobile }}</td>
                                            <td class="py-2 px-4 border-b">{{ $member->created_at->format('d M Y') }}</td>
                                            <td class="py-2 px-4 border-b">
                                                <a href="{{ route('admin.members.show', $member) }}" class="text-blue-600 hover:text-blue-800 mr-2">
                                                    View
                                                </a>
                                                <form action="{{ route('admin.members.approve', $member) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="text-green-600 hover:text-green-800 mr-2">
                                                        Approve
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.members.reject', $member) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="text-red-600 hover:text-red-800">
                                                        Reject
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4">
                            {{ $pendingMembers->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
