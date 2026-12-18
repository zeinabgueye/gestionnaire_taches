<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">📦 Produits</h2>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-pink-50 py-10">
        <div class="max-w-5xl mx-auto px-4">
            @include('partials.catalogue-top')

            <div class="flex justify-between items-center mb-4">
                <p class="text-gray-500">{{ $products->count() }} produit(s)</p>
                <div class="flex gap-2">
    <a href="{{ route('products.export') }}"
       class="bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 font-medium px-5 py-2 rounded-xl transition">
        ⬇️ Exporter en Excel
    </a>
    <a href="{{ route('products.create') }}"
       class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-5 py-2 rounded-xl transition">
        + Nouveau produit
    </a>
            </div>
            </div>

            @if ($products->isEmpty())
                <div class="text-center bg-white rounded-2xl border border-dashed border-gray-300 py-12">
                    <p class="text-4xl mb-2">📦</p>
                    <p class="text-gray-500">Aucun produit pour le moment.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($products as $product)
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">
                            @if ($product->photo_url)
                                <img src="{{ $product->photo_url }}" alt="{{ $product->nom }}"
                                     class="w-full h-44 object-cover">
                            @else
                                <div class="w-full h-44 bg-gray-100 flex items-center justify-center text-5xl">📦</div>
                            @endif

                            <div class="p-4">
                                <span class="inline-block text-xs bg-indigo-50 text-indigo-600 rounded-full px-2 py-0.5">
                                    {{ $product->category->nom }}
                                </span>
                                <p class="font-semibold text-gray-800 mt-2">{{ $product->nom }}</p>
                                <p class="text-sm text-gray-500 mt-1">
                                    {{ \Illuminate\Support\Str::limit($product->description, 80) ?: 'Pas de description' }}
                                </p>

                                <div class="flex items-center justify-between mt-4">
                                    <a href="{{ route('products.edit', $product) }}" class="text-indigo-600 hover:underline">Modifier</a>
                                    <form method="POST" action="{{ route('products.destroy', $product) }}"
                                          onsubmit="return confirm('Supprimer ce produit ?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:underline">Supprimer</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
