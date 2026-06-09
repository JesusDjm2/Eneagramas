<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-semibold">Crear nuevo Evento</h2>
                        <a href="{{ route('eventos.index') }}" class="btn btn-sm btn-danger">
                            Volver
                        </a>
                    </div>

                    @if ($errors->any())
                        <div class="bg-red-100 text-red-800 p-4 rounded">
                            <strong>Ups, algo salió mal:</strong>
                            <ul class="mt-2 list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('eventos.store') }}" method="POST" enctype="multipart/form-data"
                        class="space-y-6">
                        @csrf
                        <div>
                            <label for="nombre" class="block font-medium">Nombre</label>
                            <input type="text" name="nombre" id="nombre" required
                                class="w-full mt-1 rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:text-white" />
                        </div>

                        <div>
                            <label for="descripcion" class="block font-medium">Descripción</label>
                            <textarea name="descripcion" id="descripcion" rows="4" required
                                class="w-full mt-1 rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:text-white"></textarea>
                        </div>

                        <div>
                            <label for="ubicacion" class="block font-medium">Ubicación</label>
                            <input type="text" name="ubicacion" id="ubicacion" required
                                class="w-full mt-1 rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:text-white" />
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="fecha" class="block font-medium">Fecha</label>
                                <input type="date" name="fecha" id="fecha" required
                                    class="w-full mt-1 rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:text-white" />
                            </div>

                            <div>
                                <label for="hora" class="block font-medium">Hora</label>
                                <input type="time" name="hora" id="hora" required
                                    class="w-full mt-1 rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:text-white" />
                            </div>
                        </div>

                        <div>
                            <label class="block font-medium mb-1">¿Publicar este evento?</label>
                            <div class="flex items-center gap-4">
                                <label class="inline-flex items-center">
                                    <input type="checkbox" name="publicar" value="Si" id="checkbox-publicar"
                                        class="text-green-600 focus:ring-green-500"
                                        onchange="uncheckOther('checkbox-publicar')">
                                    <span class="ml-2">Publicar</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="checkbox" name="publicar" value="No" id="checkbox-no-publicar"
                                        class="text-red-600 focus:ring-red-500"
                                        onchange="uncheckOther('checkbox-no-publicar')">
                                    <span class="ml-2">No publicar</span>
                                </label>
                            </div>
                        </div>

                        <script>
                            function uncheckOther(clickedId) {
                                const ids = ['checkbox-publicar', 'checkbox-no-publicar'];
                                ids.forEach(id => {
                                    if (id !== clickedId) {
                                        document.getElementById(id).checked = false;
                                    }
                                });
                            }
                        </script>


                        <div class="pt-4">
                            <button type="submit" class="btn btn-sm btn-primary">
                                Guardar Evento
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
