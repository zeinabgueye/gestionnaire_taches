{{-- Onglets + messages, inclus en haut de chaque page du catalogue --}}
<div class="flex gap-2 mb-6">
    <a href="{{ route('categories.index') }}"
       class="px-4 py-2 rounded-xl text-sm font-medium transition
              {{ request()->routeIs('categories.*') ? 'bg-indigo-600 text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">
        🗂️ Catégories
    </a>
    <a href="{{ route('products.index') }}"
       class="px-4 py-2 rounded-xl text-sm font-medium transition
              {{ request()->routeIs('products.*') ? 'bg-indigo-600 text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">
        📦 Produits
    </a>
</div>

@if (session('success'))
    <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-4 rounded-xl bg-red-50 border border-red-200 text-red-700 px-4 py-3">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 rounded-xl bg-red-50 border border-red-200 text-red-700 px-4 py-3">
        <ul class="list-disc list-inside text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
