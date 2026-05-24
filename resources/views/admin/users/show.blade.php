<x-app-layout>
    <x-slot name="header">
        <x-breadcrumbs :items="[
            ['label' => 'Admin', 'url' => route('admin.dashboard')],
            ['label' => 'Users', 'url' => route('admin.users.index')],
            ['label' => $user->name],
        ]" />
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('admin._nav')

            <div class="mb-6 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold text-gray-900">{{ $user->name }}</h1>
                        <p class="mt-1 text-sm text-gray-500">{{ $user->email }}</p>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium {{ $user->is_admin ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-700' }}">
                                {{ $user->is_admin ? 'Admin' : 'User' }}
                            </span>
                            <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium {{ $user->is_blocked ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                {{ $user->is_blocked ? 'Blocked' : 'Active' }}
                            </span>
                        </div>
                    </div>
                    <p class="text-sm text-gray-500">Joined {{ $user->created_at->format('M j, Y') }}</p>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-4">
                @foreach ([
                    'Quizzes Taken' => $stats['total_quizzes'],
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

            <section class="mt-8 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900">Quiz History</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Category</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Score</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Questions</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Time</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Completed</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($results as $result)
                                <tr>
                                    <td class="px-4 py-4 text-sm font-medium text-gray-900">{{ $result->category?->name ?? 'Mixed Quiz' }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-700">{{ (int) round($result->score_percentage) }}%</td>
                                    <td class="px-4 py-4 text-sm text-gray-700">{{ $result->correct_answers }} / {{ $result->total_questions }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-700">
                                        {{ $result->time_taken_seconds === null ? 'N/A' : gmdate($result->time_taken_seconds >= 3600 ? 'H:i:s' : 'i:s', $result->time_taken_seconds) }}
                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-700">{{ $result->completed_at?->format('M j, Y g:i A') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500">No quiz history yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4">
                    {{ $results->links() }}
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
