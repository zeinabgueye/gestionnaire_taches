<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">🗂️ Modifier la catégorie</h2>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-pink-50 py-10">
        <div class="max-w-xl mx-auto px-4">
            @include('partials.catalogue-top')

            <form method="POST" action="{{ route('categories.update', $category) }}"
                  class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4">
                @csrf @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                    <input type="text" name="nom" value="{{ old('nom', $category->nom) }}" required
                           class="w-full border-gray-300 rounded-xl">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea name="description" rows="3"
                              class="w-full border-gray-300 rounded-xl">{{ old('description', $category->description) }}</textarea>
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('categories.index') }}" class="px-4 py-2 text-gray-500">Annuler</a>
                    <button class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-6 py-2 rounded-xl">
                        Mettre à jour
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
