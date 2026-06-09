<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                <h4 class="text-center">Bienvenido {{ Auth::user()->name }} a tu panel de administración.</h4>
                <a href="{{ route('eventos.index') }}" class="btn btn-primary btn-sm mt-3">
                    Ir a eventos
                </a>
                <a href="{{ route('usuarios.index') }}" class="btn btn-primary btn-sm mt-3">
                    Ir a Usuarios
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
