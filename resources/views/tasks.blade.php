<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            ✨ Mes tâches
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-pink-50 py-10">
        <div class="max-w-2xl mx-auto px-4">

            {{-- Salutation --}}
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-800">Bonjour {{ auth()->user()->name }} 👋</h1>
                <p class="text-gray-500 mt-1">
                    @if ($total === 0)
                        Commence par ajouter ta première tâche.
                    @elseif ($remaining === 0)
                        Bravo, tout est terminé ! 🎉
                    @else
                        Il te reste {{ $remaining }} tâche{{ $remaining > 1 ? 's' : '' }} à faire.
                    @endif
                </p>
            </div>

            {{-- Statistiques --}}
            <div class="grid grid-cols-3 gap-3 mb-6">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 text-center">
                    <p class="text-2xl font-bold text-indigo-600">{{ $total }}</p>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">Total</p>
                </div>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 text-center">
                    <p class="text-2xl font-bold text-amber-500">{{ $remaining }}</p>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">À faire</p>
                </div>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 text-center">
                    <p class="text-2xl font-bold text-emerald-500">{{ $done }}</p>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">Terminées</p>
                </div>
            </div>

            {{-- Barre de progression --}}
            <div class="mb-6">
                <div class="flex justify-between text-sm text-gray-500 mb-1">
                    <span>Progression</span>
                    <span>{{ $progress }}%</span>
                </div>
                <div class="h-3 bg-gray-200 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-indigo-500 to-pink-500 rounded-full transition-all"
                         style="width: {{ $progress }}%"></div>
                </div>
            </div>

            {{-- Formulaire d'ajout --}}
            <form method="POST" action="{{ route('tasks.store') }}"
                  class="flex gap-2 mb-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-2">
                @csrf
                <input type="text" name="title" value="{{ old('title') }}"
                       placeholder="Qu'est-ce que tu dois faire ?"
                       class="flex-1 border-0 focus:ring-0 rounded-xl px-4 py-3 text-gray-700" required>
                <button class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-6 py-3 rounded-xl transition">
                    Ajouter
                </button>
            </form>
            @error('title')
                <p class="text-red-500 text-sm mb-4 ml-2">{{ $message }}</p>
            @enderror

            {{-- Liste des tâches --}}
            <div class="mt-6 space-y-3">
                @forelse ($tasks as $task)
                    <div class="group flex items-center justify-between bg-white rounded-2xl shadow-sm border border-gray-100 px-4 py-3 hover:shadow-md transition">
                        <form method="POST" action="{{ route('tasks.toggle', $task) }}" class="flex-1">
                            @csrf @method('PATCH')
                            <button type="submit" class="flex items-center gap-3 text-left w-full">
                                <span class="flex items-center justify-center w-7 h-7 rounded-full border-2 text-sm
                                    {{ $task->done ? 'bg-emerald-500 border-emerald-500 text-white' : 'border-gray-300 text-transparent' }}">
                                    ✓
                                </span>
                                <span class="{{ $task->done ? 'line-through text-gray-400' : 'text-gray-700' }}">
                                    {{ $task->title }}
                                </span>
                            </button>
                        </form>

                        <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="text-gray-300 hover:text-red-500 transition text-lg px-2"
                                    title="Supprimer">🗑️</button>
                        </form>
                    </div>
                @empty
                    <div class="text-center bg-white rounded-2xl border border-dashed border-gray-300 py-12">
                        <p class="text-4xl mb-2">📝</p>
                        <p class="text-gray-500">Aucune tâche pour le moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
