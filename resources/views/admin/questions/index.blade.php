<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <x-breadcrumbs :items="[
                ['label' => 'Admin'],
                ['label' => 'Categories', 'url' => route('admin.categories.index')],
                ['label' => $category->name],
                ['label' => 'Questions'],
            ]" />
            <a href="{{ route('admin.categories.questions.create', $category) }}"
               class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-xs font-semibold uppercase tracking-widest rounded-md hover:bg-indigo-700">
                + New Question
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('status'))
                <div class="mb-4 rounded-md bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Question</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Difficulty</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Answers</th>
                                <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($questions as $question)
                                <tr>
                                    <td class="px-4 py-4 text-sm text-gray-900">{{ $question->question_text }}</td>
                                    <td class="px-4 py-4 text-sm">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                            @if($question->difficulty === 'easy') bg-green-100 text-green-800
                                            @elseif($question->difficulty === 'medium') bg-yellow-100 text-yellow-800
                                            @else bg-red-100 text-red-800 @endif">
                                            {{ ucfirst($question->difficulty) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-700">{{ $question->answers_count }}</td>
                                    <td class="px-4 py-4 text-right text-sm space-x-2 whitespace-nowrap">
                                        <a href="{{ route('admin.questions.edit', $question) }}" class="text-gray-700 hover:text-gray-900">Edit</a>
                                        <form action="{{ route('admin.questions.destroy', $question) }}"
                                              method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Delete this question?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-sm text-gray-500">
                                        No questions in this category yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4">
                    {{ $questions->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
