<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">📦 Nouveau produit</h2>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-pink-50 py-10">
        <div class="max-w-xl mx-auto px-4">
            @include('partials.catalogue-top')

            @if ($categories->isEmpty())
                <div class="bg-white rounded-2xl border border-dashed border-gray-300 p-8 text-center">
                    <p class="text-gray-500 mb-3">Il faut d'abord créer une catégorie.</p>
                    <a href="{{ route('categories.create') }}" class="text-indigo-600 hover:underline">Créer une catégorie</a>
                </div>
            @else
                {{-- enctype obligatoire pour envoyer un fichier --}}
                <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data"
                      class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                        <input type="text" name="nom" value="{{ old('nom') }}" required
                               class="w-full border-gray-300 rounded-xl">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie</label>
                        <select name="category_id" required class="w-full border-gray-300 rounded-xl">
                            <option value="">-- Choisir --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                    {{ $category->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" rows="3"
                                  class="w-full border-gray-300 rounded-xl">{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Photo (jpg, png, webp, 2 Mo max)</label>
                        <input type="file" name="photo" accept="image/*"
                               class="w-full text-sm text-gray-600">
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('products.index') }}" class="px-4 py-2 text-gray-500">Annuler</a>
                        <button class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-6 py-2 rounded-xl">
                            Enregistrer
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
