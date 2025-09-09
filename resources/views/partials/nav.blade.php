
    @foreach (auth()->user()->proyectoUser as $proyecto)
        @foreach (auth()->user()->tareaUser as $tarea)
            @if ($proyecto->id == $tarea->proyecto_id)
                <h1>Tareas de {{ $proyecto->titulo }}</h1>

            @endif

        @endforeach
    @endforeach


    <table id="proyectosTable" class="table table-striped table-hover table-bordered align-middle">
        <thead class="table-primary text-center">
            <tr>
                <th>Nombre de Usuario</th>
                <th>Titulo Tarea</th>
                <th>Estado</th>
                <th>Editar</th>
                <th>Eliminar</th>
                <th>Tareas</th>
            </tr>
        </thead>

        <tbody>
            @foreach (auth()->user()->tareaUser as $proyecto)
                <tr>
                    <td>{{ auth()->user()->persona->nombre }}</td>
                    <td>{{ $proyecto->titulo }}</td>
                    <td>{{ $proyecto->estado }}</td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                            data-bs-target="#editarModal{{ $proyecto->id }}">
                            ✏️ Editar tarea
                        </button>
                    </td>
                    <td class="text-center">
                        <form action="{{ route('tareas.destroy', $proyecto->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">
                                🗑 Eliminar
                            </button>
                        </form>
                    </td>

                </tr>
            @endforeach
        </tbody>
        <tfoot class="table-light text-center">
            <tr>
                <th>Nombre de Usuario</th>
                <th>Titulo Tarea<textarea name="" id=""></textarea></th>
                <th>Estado</th>
                <th>Editar</th>
                <th>Eliminar</th>

            </tr>
        </tfoot>
    </table>