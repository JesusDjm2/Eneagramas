<x-app-layout>
    <div class="container py-5">
        <div class="row bg-white">
            <div class="flex justify-between items-center mb-6 mt-4">
                <h2 class="text-xl font-semibold">Lista de Administradores </h2>
                <small class="text-sm text-primary">Registros: {{ $usuarios->count() }}</small>
                <a href="{{ route('register.user') }}" class="btn btn-sm btn-primary">
                    Crear nuevo usuario
                </a>
            </div>
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif
            @if ($usuarios->isEmpty())
                <div class="alert alert-info text-center">
                    No hay usuarios registrados aún.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Fecha de Registro</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($usuarios as $usuario)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $usuario->name }}</td>
                                    <td>{{ $usuario->email }}</td>
                                    <td>{{ $usuario->created_at->format('d M Y - H:i') }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('edit.user', $usuario->id) }}"
                                            class="btn btn-sm btn-warning me-2">
                                            <i class="fas fa-edit"></i> Editar
                                        </a>
                                        <form action="{{ route('destroy.user', $usuario->id) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('¿Estás seguro de eliminar este usuario?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash-alt"></i> Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
