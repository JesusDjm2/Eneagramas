<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-semibold">Lista de eventos</h2>
                        <small class="text-primary text-sm">Registros: {{ $eventos->count() }}</small>
                        <a href="{{ route('eventos.create') }}" class="btn btn-sm btn-primary">
                            Crear nuevo evento
                        </a>
                    </div>

                    <!-- Tabla de eventos -->
                    <div class="overflow-x-auto">
                        <table class="table table-bordered table-hover">
                            <thead class="table-dark">
                                <tr class="bg-gray-100 dark:bg-gray-700 text-left text-sm uppercase tracking-wider">
                                    <th class="px-4 py-3 border-b dark:border-gray-600">Nombre</th>
                                    <th class="px-4 py-3 border-b dark:border-gray-600">Descripción</th>
                                    <th class="px-4 py-3 border-b dark:border-gray-600">Hora</th>
                                    <th class="px-4 py-3 border-b dark:border-gray-600">Fecha</th>
                                    <th class="px-4 py-3 border-b dark:border-gray-600">Publicado</th>
                                    <th class="px-4 py-3 border-b dark:border-gray-600">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($eventos as $evento)
                                    <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-4 py-3">{{ $evento->nombre }}</td>
                                        <td class="px-4 py-3">{{ $evento->descripcion }}</td>
                                        <td class="px-4 py-3">{{ \Carbon\Carbon::parse($evento->hora)->format('H:i') }}
                                        </td>
                                        <td class="px-4 py-3">
                                            {{ \Carbon\Carbon::parse($evento->fecha)->format('d/m/Y') }}</td>
                                        <td class="px-4 py-3">{{ $evento->publicar }}</td>

                                        <td class="px-4 py-3 flex">
                                            <a href="{{ route('eventos.edit', $evento->id) }}"
                                                class="btn btn-sm btn-warning" style="margin-right: 6px">Editar</a>

                                            <form action="{{ route('eventos.destroy', $evento->id) }}" method="POST"
                                                onsubmit="return confirm('¿Estás seguro de eliminar este evento?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-3 text-center text-gray-500">
                                            No hay eventos registrados.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
