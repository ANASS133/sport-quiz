<x-app-layout>
    <x-slot name="header">
        <x-breadcrumbs :items="[
            ['label' => 'Admin', 'url' => route('admin.dashboard')],
            ['label' => 'Users'],
        ]" />
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('admin._nav')

            @if (session('status'))
                <div class="mb-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <form method="GET" action="{{ route('admin.users.index') }}" class="mb-6 rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                <div class="grid gap-4 md:grid-cols-4">
                    <div class="md:col-span-2">
                        <label for="search" class="block text-sm font-medium text-gray-700">Search</label>
                        <input id="search" name="search" type="search" value="{{ $filters['search'] ?? '' }}"
                               placeholder="Name or email"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
                        <select id="role" name="role" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Any role</option>
                            <option value="admin" @selected(($filters['role'] ?? '') === 'admin')>Admin</option>
                            <option value="user" @selected(($filters['role'] ?? '') === 'user')>User</option>
                        </select>
                    </div>
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                        <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Any status</option>
                            <option value="active" @selected(($filters['status'] ?? '') === 'active')>Active</option>
                            <option value="blocked" @selected(($filters['status'] ?? '') === 'blocked')>Blocked</option>
                        </select>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-3">
                    <x-primary-button>Filter</x-primary-button>
                    <a href="{{ route('admin.users.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Reset</a>
                </div>
            </form>

            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">User</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Role</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Quizzes</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Avg Score</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Joined</th>
                                <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($users as $user)
                                <tr>
                                    <td class="px-4 py-4 text-sm">
                                        <a href="{{ route('admin.users.show', $user) }}" class="font-medium text-gray-900 hover:text-indigo-700">
                                            {{ $user->name }}
                                        </a>
                                        <p class="text-xs text-gray-500">{{ $user->email }}</p>
                                        @if ($user->is_blocked)
                                            <span class="mt-1 inline-flex rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-700">Blocked</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 text-sm">
                                        <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium {{ $user->is_admin ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-700' }}">
                                            {{ $user->is_admin ? 'Admin' : 'User' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-700">{{ $user->quiz_results_count }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-700">
                                        {{ $user->quiz_results_avg_score_percentage === null ? 'N/A' : (int) round($user->quiz_results_avg_score_percentage).'%' }}
                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-700">{{ $user->created_at->format('M j, Y') }}</td>
                                    <td class="px-4 py-4 text-right text-sm">
                                        <div class="flex flex-wrap justify-end gap-2">
                                            @if ($user->is_admin)
                                                <form method="POST" action="{{ route('admin.users.demote', $user) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button class="text-gray-700 hover:text-gray-900" type="submit">Demote</button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('admin.users.promote', $user) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button class="text-indigo-600 hover:text-indigo-800" type="submit">Promote</button>
                                                </form>
                                            @endif

                                            @if ($user->is_blocked)
                                                <form method="POST" action="{{ route('admin.users.unblock', $user) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button class="text-green-700 hover:text-green-900" type="submit">Unblock</button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('admin.users.block', $user) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button class="text-yellow-700 hover:text-yellow-900" type="submit">Block</button>
                                                </form>
                                            @endif

                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this user and their quiz history?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-red-600 hover:text-red-800" type="submit">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">No users found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
