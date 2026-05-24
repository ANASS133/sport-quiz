<x-app-layout>
    <x-slot name="header">
        <x-breadcrumbs :items="[
            ['label' => 'Admin', 'url' => route('admin.dashboard')],
            ['label' => 'Categories', 'url' => route('admin.categories.index')],
            ['label' => $category->name],
            ['label' => 'Questions', 'url' => route('admin.categories.questions.index', $category)],
            ['label' => 'New'],
        ]" />
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.categories.questions.store', $category) }}" method="POST">
                    @csrf
                    @include('admin.questions._form')

                    <div class="mt-6 flex items-center justify-end space-x-3">
                        <a href="{{ route('admin.categories.questions.index', $category) }}" class="text-sm text-gray-600 hover:text-gray-900">Cancel</a>
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-xs font-semibold uppercase tracking-widest rounded-md hover:bg-indigo-700">
                            Create
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
