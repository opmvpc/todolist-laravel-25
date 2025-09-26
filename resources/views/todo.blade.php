<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Liste des tâches') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden  sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="text-2xl">Ajouter une tâche</h2>
                    <form action="{{ route("todo.store") }}" method="POST" class="flex gap-4 items-center">
                        @csrf
                        <input class="flex-grow" type="text" name="name" value="{{old("name")}}">
                        <div>
                            <button class="border shadow-blue-950 rounded-md shadow-md bg-blue-200 text-blue-800 py-1 px-4">Enregistrer</button>
                        </div>
                    </form>
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>
            </div>
        </div>
    </div>

    <div class="pb-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900  divide-y">
                    @forelse ($todos as $todo)
                        <div class="flex gap-4 py-2">
                            <form action="{{route("todo.toggle", $todo->id)}}" method="POST">
                                @csrf
                                <input class="cursor-pointer" onchange="submit()" type="checkbox" name="" id="" @checked($todo->is_done)>
                            </form>
                            <div class="flex-grow">
                                {{ $todo->name }}
                            </div>
                            <div>
                                <form action="{{route("todo.delete",$todo)}}" method="POST">
                                    @csrf
                                    @method("DELETE")
                                    <button>🗑️</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div>
                            Bah faut créer des tâches feignasse !!!
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
