<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">🗂️ Catégories</h2>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-pink-50 py-10">
        <div class="max-w-4xl mx-auto px-4">
            @include('partials.catalogue-top')

            <div class="flex justify-between items-center mb-4">
                <p class="text-gray-500">{{ $categories->count() }} catégorie(s)</p>
                <a href="{{ route('categories.create') }}"
                   class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-5 py-2 rounded-xl transition">
                    + Nouvelle catégorie
                </a>
            </div>

            <div class="space-y-3">
                @forelse ($categories as $category)
                    <div class="flex items-center justify-between bg-white rounded-2xl shadow-sm border border-gray-100 px-5 py-4 hover:shadow-md transition">
                        <div>
                            <p class="font-semibold text-gray-800">{{ $category->nom }}</p>
                            <p class="text-sm text-gray-500">{{ $category->description ?: 'Pas de description' }}</p>
                            <span class="inline-block mt-1 text-xs bg-indigo-50 text-indigo-600 rounded-full px-2 py-0.5">
                                {{ $category->products_count }} produit(s)
                            </span>
                        </div>
                        <div class="flex items-center gap-3">
                            <a href="{{ route('categories.edit', $category) }}" class="text-indigo-600 hover:underline">Modifier</a>
                            <form method="POST" action="{{ route('categories.destroy', $category) }}"
                                  onsubmit="return confirm('Supprimer cette catégorie ?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline">Supprimer</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center bg-white rounded-2xl border border-dashed border-gray-300 py-12">
                        <p class="text-4xl mb-2">🗂️</p>
                        <p class="text-gray-500">Aucune catégorie pour le moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
