<x-app-layout>
    <x-slot name="header">
        <x-breadcrumbs :items="[
            ['label' => 'Admin', 'url' => route('admin.dashboard')],
            ['label' => 'Quiz Results'],
        ]" />
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('admin._nav')

            <div class="grid gap-4 md:grid-cols-4">
                @foreach ([
                    'Attempts' => number_format($stats['total']),
                    'Average Score' => $stats['average_score'].'%',
                    'Best Score' => $stats['best_score'].'%',
                    'Average Time' => $stats['average_time'] > 0 ? gmdate($stats['average_time'] >= 3600 ? 'H:i:s' : 'i:s', $stats['average_time']) : 'N/A',
                ] as $label => $value)
                    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                        <p class="text-sm font-medium text-gray-500">{{ $label }}</p>
                        <p class="mt-2 text-2xl font-semibold text-gray-900">{{ $value }}</p>
                    </div>
                @endforeach
            </div>

            <form method="GET" action="{{ route('admin.results.index') }}" class="my-6 rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                <div class="grid gap-4 lg:grid-cols-4">
                    <div>
                        <label for="user_id" class="block text-sm font-medium text-gray-700">User</label>
                        <select id="user_id" name="user_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All users</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" @selected((string) ($filters['user_id'] ?? '') === (string) $user->id)>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700">Category</label>
                        <select id="category_id" name="category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) ($filters['category_id'] ?? '') === (string) $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="date_from" class="block text-sm font-medium text-gray-700">From</label>
                        <input id="date_from" name="date_from" type="date" value="{{ $filters['date_from'] ?? '' }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="date_to" class="block text-sm font-medium text-gray-700">To</label>
                        <input id="date_to" name="date_to" type="date" value="{{ $filters['date_to'] ?? '' }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-3">
                    <x-primary-button>Filter</x-primary-button>
                    <a href="{{ route('admin.results.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Reset</a>
                </div>
            </form>

            <div class="grid gap-6 xl:grid-cols-3">
                <section class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm xl:col-span-2">
                    <div class="border-b border-gray-100 px-6 py-4">
                        <h2 class="text-lg font-semibold text-gray-900">All Results</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">User</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Category</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Score</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Time</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Completed</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @forelse ($results as $result)
                                    <tr>
                                        <td class="px-4 py-4 text-sm">
                                            @if ($result->user)
                                                <a href="{{ route('admin.users.show', $result->user) }}" class="font-medium text-gray-900 hover:text-indigo-700">
                                                    {{ $result->user->name }}
                                                </a>
                                                <p class="text-xs text-gray-500">{{ $result->user->email }}</p>
                                            @else
                                                <span class="text-gray-500">Deleted user</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-4 text-sm text-gray-700">{{ $result->category?->name ?? 'Mixed Quiz' }}</td>
                                        <td class="px-4 py-4 text-sm text-gray-700">{{ $result->correct_answers }} / {{ $result->total_questions }} ({{ (int) round($result->score_percentage) }}%)</td>
                                        <td class="px-4 py-4 text-sm text-gray-700">
                                            {{ $result->time_taken_seconds === null ? 'N/A' : gmdate($result->time_taken_seconds >= 3600 ? 'H:i:s' : 'i:s', $result->time_taken_seconds) }}
                                        </td>
                                        <td class="px-4 py-4 text-sm text-gray-700">{{ $result->completed_at?->format('M j, Y g:i A') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500">No results match these filters.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="p-4">
                        {{ $results->links() }}
                    </div>
                </section>

                <section class="rounded-lg border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-100 px-6 py-4">
                        <h2 class="text-lg font-semibold text-gray-900">Leaderboard</h2>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @forelse ($leaderboard as $index => $leader)
                            <div class="flex items-center justify-between px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-sm font-semibold text-gray-700">{{ $index + 1 }}</span>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $leader->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $leader->filtered_quiz_results_count }} attempts</p>
                                    </div>
                                </div>
                                <span class="text-sm font-semibold text-gray-900">{{ (int) round($leader->filtered_average_score) }}%</span>
                            </div>
                        @empty
                            <div class="px-6 py-10 text-center text-sm text-gray-500">No leaderboard data yet.</div>
                        @endforelse
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
