<x-app-layout>
    <x-slot name="header">
        <x-breadcrumbs :items="[
            ['label' => 'Admin'],
            ['label' => 'Dashboard'],
        ]" />
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('admin._nav')

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
                @foreach ([
                    'Users' => number_format($stats['users']),
                    'Categories' => number_format($stats['categories']),
                    'Questions' => number_format($stats['questions']),
                    'Quizzes Taken' => number_format($stats['quiz_results']),
                    'Average Score' => $stats['average_score'].'%',
                ] as $label => $value)
                    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                        <p class="text-sm font-medium text-gray-500">{{ $label }}</p>
                        <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $value }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-8 grid gap-6 xl:grid-cols-3">
                <section class="rounded-lg border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-100 px-6 py-4">
                        <h2 class="text-lg font-semibold text-gray-900">Popular Categories</h2>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @forelse ($popularCategories as $category)
                            <div class="flex items-center justify-between px-6 py-4">
                                <span class="text-sm font-medium text-gray-900">{{ $category->name }}</span>
                                <span class="text-sm text-gray-500">{{ $category->quiz_results_count }} attempts</span>
                            </div>
                        @empty
                            <div class="px-6 py-10 text-center text-sm text-gray-500">No quiz attempts yet.</div>
                        @endforelse
                    </div>
                </section>
            </div>

            <section class="mt-8 rounded-lg border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900">Latest Quiz Results</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">User</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Category</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Score</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Completed</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($recentResults as $result)
                                <tr>
                                    <td class="px-4 py-4 text-sm font-medium text-gray-900">{{ $result->user?->name ?? 'Deleted user' }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-700">{{ $result->category?->name ?? 'Mixed Quiz' }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-700">{{ (int) round($result->score_percentage) }}%</td>
                                    <td class="px-4 py-4 text-sm text-gray-700">{{ $result->completed_at?->format('M j, Y g:i A') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-sm text-gray-500">No results yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
