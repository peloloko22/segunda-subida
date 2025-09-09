@extends('layout.esquema')

@section('contenido')



    <body>
            <x-card> {{ auth()->user()->persona->nombre }}</x-card>



        <div class="d-flex justify-content-end">
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-primary bg-gradient m-3 shadow-lg">Cerrar Sesión</button>
            </form>
        </div>

        <h2 class="text-center">Bienvenido Estudiante</h2>
        <div class="profile-header">

            <img src="{{ asset('storage/' . auth()->user()->persona->avatar) }}" width="250" alt=""
                class="rounded-circle shadow-lg">
            <h2 class="mt-2">Hola ! {{ auth()->user()->name }}</h2>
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



        <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel"
            aria-hidden="true">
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

        <h1 class="text-center font-weight-bold"> Proyectos del Usuario</h1>

        <div class="container mt-5">
            <div class="card shadow-lg border-0 rounded-3 animate__animated animate__fadeIn">
                <div class="card-header bg-primary text-white text-center fs-4 fw-bold rounded-top-3">
                    📂 Lista de Proyectos
                </div>
                <div class="card-body">
                    <table id="proyectosTable" class="table table-striped table-hover table-bordered align-middle">
                        <thead class="table-primary text-center">
                            <tr>
                                <th>Nombre de Usuario</th>
                                <th>Titulo Proyecto</th>
                                <th>Descripcion de Proyecto</th>
                                <th>Editar</th>
                                <th>Eliminar</th>
                                <th>Tareas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (auth()->user()->proyectoUser as $proyecto)
                                <tr>
                                    <td>{{ auth()->user()->persona->nombre }} {{ auth()->user()->persona->apellido }}</td>
                                    <td>{{ $proyecto->titulo }}</td>
                                    <td>{{ $proyecto->descripcion }}</td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                            data-bs-target="#editarModal{{ $proyecto->id }}">
                                            ✏️ Editar Proyecto
                                        </button>
                                    </td>
                                    <td class="text-center">
                                        <form action="{{ route('proyectos.destroy', $proyecto->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">
                                                🗑 Eliminar
                                            </button>
                                        </form>
                                    </td>
                                    <td class="text-center">
                                        <a class="btn btn-sm btn-outline-success" href="{{ url('/tareas', $proyecto->id) }}">
                                            📋 Ver Tareas
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light text-center">
                            <tr>
                                <th>Nombre de Usuario</th>
                                <th>Titulo Proyecto</th>
                                <th>Descripcion de Proyecto</th>
                                <th>Editar</th>
                                <th>Eliminar</th>
                                <th>Tareas</th>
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

                        <form action="{{ route('proyectos.store') }}" method="POST" class="p-3">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Título del Proyecto</label>
                                <input type="text" name="titulo" class="form-control  @error('titulo') is_invalid
                                @enderror">
                                @error('titulo')
                                    <div class="invalid-feeddback"> {{ $message }}</div>
                                @enderror
                            </div>


                            <div class="mb-3">
                                <label class="form-label">Descripción</label>
                                <input type="text" name="descripcion" class="form-control border-primary" required>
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

        @foreach (auth()->user()->proyectoUser as $proyecto)
            <!-- Modal -->
            <div class="modal fade" id="editarModal{{ $proyecto->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg rounded-3">

                        <!-- Encabezado -->
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">✏️ Editar Proyecto</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <!-- Cuerpo -->
                        <div class="modal-body">
                            <form action="{{ route('proyectos.update', $proyecto->id) }}" method="POST" class="p-3">
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <label class="form-label">Título del Proyecto</label>
                                    <input type="text" name="titulo" value="{{ $proyecto->titulo }}"
                                        class="form-control border-primary " required>

                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Descripción</label>
                                    <input type="text" name="descripcion" value="{{ $proyecto->descripcion }}"
                                        class="form-control border-primary" required>
                                </div>
                                <div class="d-flex justify-content-between mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        💾 Guardar Cambios
                                    </button>
                                    <button type="button" class="btn btn-success">
                                        ➕ Crear Tarea
                                    </button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        @endforeach



@endsection