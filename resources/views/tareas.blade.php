@extends('layout.esquema')

@section('contenido')



    <div class="profile-header">
        <div class="d-flex justify-content-end">
            <form method="POST" action="{{ route('logout') }}" class="">
                @csrf
                <button type="submit" class="btn btn-success bg-gradient m-3 shadow-lg">Cerrar Sesión</button>
            </form>
            <a href="{{ url('/dashboard') }}" class="btn btn-warning text-center">volver al inicio ⬅️</a>
        </div>
        <i class="bi bi-person-circle"></i>
        <h2 class="mt-2">{{ auth()->user()->name }}</h2>
        <p class="lead">{{ auth()->user()->email }}</p>
        <button type="button" class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#exampleModal">
            Ver Perfil
        </button>

        <div class="modal fade shadow-lg" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog shadow-lg">
                <div class="modal-content shadow-lg">
                    <div class="card profile-card shadow-lg">
                        <button type="button" class="btn btn-primary btn-sm edit-profile-button" data-bs-toggle="modal"
                            data-bs-target="#editProfileModal">
                            <i class="bi bi-pencil-square"></i> Editar
                        </button>
                        <div class="profile-header shadow-lg">
                            <i class="bi bi-person-circle"></i>
                            <h2 class="mt-2">{{ auth()->user()->name }}</h2>
                            <p class="lead">{{ auth()->user()->email }}</p>
                        </div>
                        <div class="card-body profile-body">
                            <div class="row">
                                <div class="col-md-6 info-group">
                                    <p class="info-label">Nombre</p>
                                    <p class="info-value">{{ auth()->user()->persona->nombre }}</p>
                                </div>
                                <div class="col-md-6 info-group">
                                    <p class="info-label">Apellido</p>
                                    <p class="info-value">{{ auth()->user()->persona->apellido }}</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 info-group">
                                    <p class="info-label">Email</p>
                                    <p class="info-value">{{ auth()->user()->email }}</p>
                                </div>
                                <div class="col-md-6 info-group">
                                    <p class="info-label">DNI</p>
                                    <p class="info-value">{{ auth()->user()->persona->dni }}</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 info-group">
                                    <p class="info-label">Teléfono</p>
                                    <p class="info-value">{{ auth()->user()->persona->telefono }}</p>
                                </div>
                                <div class="col-md-6 info-group">
                                    <p class="info-label">Dirección</p>
                                    <p class="info-value">{{ auth()->user()->persona->direccion }}</p>

                                </div>
                            </div>
                            <div>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Cerrar"></button>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editProfileModalLabel">Editar Perfil</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('personas.update', auth()->user()->persona->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre"
                                value="{{ auth()->user()->persona->nombre }}">
                        </div>
                        <div class="mb-3">
                            <label for="apellido" class="form-label">Apellido</label>
                            <input type="text" class="form-control" id="apellido" name="apellido"
                                value="{{ auth()->user()->persona->apellido }}">
                        </div>
                        <div class="mb-3">
                            <label for="dni" class="form-label">DNI</label>
                            <input type="text" class="form-control" id="dni" name="dni"
                                value="{{ auth()->user()->persona->dni }}">
                        </div>
                        <div class="mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="number" class="form-control" id="telefono" name="telefono"
                                value="{{ auth()->user()->persona->telefono }}">
                        </div>
                        <div class="mb-3">
                            <label for="direccion" class="form-label">Dirección</label>
                            <input type="text" class="form-control" id="direccion" name="direccion"
                                value="{{ auth()->user()->persona->direccion }}">
                        </div>
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <div class="container mt-5">
        <div class="card shadow-lg border-0 rounded-3 animate__animated animate__fadeIn">
            <div class="card-header bg-success text-white text-center fs-4 fw-bold rounded-top-3">
                📂 Lista de Tareas
            </div>
            <div class="card-body">

                <table id="proyectosTable" class="table table-striped table-hover table-bordered align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>Nombre de Usuario</th>
                            <th>Título Tarea</th>
                            <th>Estado</th>
                            <th>Editar</th>
                            <th>Eliminar</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($tareas as $tar)
                            <tr>
                                <td>{{ auth()->user()->persona->nombre }} {{ auth()->user()->persona->apellido }}</td>
                                <td>{{ $tar->titulo }}</td>
                                <td>{{ $tar->estado }}</td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                        data-bs-target="#editarModal{{ $tar->id }}">
                                        ✏️ Editar tarea
                                    </button>
                                </td>
                                <td class="text-center">
                                    <form action="{{ url('/tareas', $tar->id) }}" method="post" class="d-inline eliminar-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-outline-danger eliminar-btn">
                                            🗑️ Eliminar
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot class="table-light text-center">
                        <tr>
                            <th>Nombre de Usuario</th>
                            <th>Título Tarea</th>
                            <th>Estado</th>
                            <th>Editar</th>
                            <th>Eliminar</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="text-center mt-4">
            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#crearProyectoModal">
                ➕ Nuevo Proyecto
            </button>
        </div>
    </div>

    {{-- 🔽 Los modales van fuera de la tabla --}}
    @foreach ($tareas as $tar)
        <div class="modal fade" id="editarModal{{ $tar->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-3">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">✏️ Editar Proyecto</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ url('/tareas', $tar->id) }}" method="POST" class="p-3">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label">Título del Proyecto</label>
                                <input type="text" name="titulo" value="{{ $tar->titulo }}" class="form-control border-primary"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Descripción</label>
                                <input type="text" name="estado" value="{{ $tar->estado }}" class="form-control border-primary"
                                    required>
                            </div>
                            <div class="d-flex justify-content-between mt-4">
                                <button type="submit" class="btn btn-primary">
                                    💾 Guardar Cambios
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach


    <!-- Modal Crear Proyecto -->
    <div class="modal fade" id="crearProyectoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-3">

                <!-- Encabezado -->
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">➕ Crear Proyecto</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <!-- Cuerpo -->
                <div class="modal-body">

                    <form action="{{ url('/tareas') }}" method="POST" class="p-3">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Título del Proyecto</label>
                            <input type="text" name="titulo" class="form-control border-primary" required>
                        </div>
                        <div class="mb-3">
                            <label for="large-select" class="form-label">Indique el Proyecto</label>
                            <select class="form-control" name="proyecto_id" id="">
                                @foreach ($proyect as $p)
                                    <option value="{{ $p->id }}">{{ $p->titulo }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="large-select" class="form-label">indique el estado</label>

                            <select name="estado" id="" class="form-control">
                                <option value="Completada">Completada</option>
                                <option value="Pendiente">Pendiente</option>
                                <option value="En Progreso">En Progreso</option>
                            </select>

                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <button type="submit" class="btn btn-primary">
                                💾 Guardar Proyecto
                            </button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.eliminar-btn').forEach((btn) => {
            btn.addEventListener('click', function (e) {
                let form = this.closest('form');
                Swal.fire({
                    title: '¿Está seguro que deseas eliminar?',
                    text: "No podrá revertir esta acción",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar',
                    reverseButtons: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                })
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@endsection