@extends('layouts.app')
@section('title', 'Gestión de usuarios')
@section('content')
    <div class="container-fluid px-0">

        {{-- Encabezado --}}
        <div class="mb-4">
            <h2 class="fw-bold mb-1">
                Gestión de usuarios
            </h2>

            <p class="text-muted mb-0">
                Administración de las cuentas registradas en el sistema.
            </p>
        </div>

        {{-- Mensajes --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm">
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show shadow-sm">
                <i class="bi bi-exclamation-triangle me-2"></i>
                {{ $errors->first() }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Tabla de usuarios --}}
        <div class="card border-0 shadow-sm">

            <div class="card-header text-white py-3" style="background-color: #6F1D46;">

                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-people me-2"></i>
                    Usuarios registrados
                </h5>

            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead>
                            <tr style="background-color: #6F1D46; color: white;">
                                <th>ID</th>
                                <th>Nombre completo</th>
                                <th>Nombre de usuario</th>
                                <th>Correo electrónico</th>
                                <th>Teléfono</th>
                                <th>Tipo de usuario</th>
                                <th>Estado</th>
                                <th style="min-width: 230px;">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($usuarios as $u)

                                <tr>

                                    <td class="text-muted">
                                        {{ $u->id }}
                                    </td>

                                    <td class="fw-semibold text-nowrap">
                                        {{ $u->empleado?->nombres ?? 'No disponible' }}
                                        {{ $u->empleado?->apellidos ?? '' }}
                                    </td>

                                    <td>
                                        {{ $u->nombre_de_usuario }}
                                    </td>

                                    <td>
                                        {{ $u->empleado?->email ?? 'No disponible' }}
                                    </td>

                                    <td>
                                        {{ $u->empleado?->telefono ?? 'No disponible' }}
                                    </td>

                                    <td>

                                        @if($u->tipo_usuario === 'admin')

                                            <span class="badge bg-danger">
                                                Administrador
                                            </span>

                                        @elseif($u->tipo_usuario === 'colaborador')

                                            <span class="badge bg-info text-dark">
                                                Colaborador
                                            </span>

                                        @elseif(in_array($u->tipo_usuario, ['analista_rrhh', 'Analista de RRHH']))

                                            <span class="badge text-white" style="background-color: #6F1D46;">
                                                Analista de RRHH
                                            </span>

                                        @else

                                            <span class="badge bg-secondary">
                                                {{ $u->tipo_usuario }}
                                            </span>

                                        @endif

                                    </td>

                                    <td>
                                        @if($u->bloqueado)
                                            <span class="badge bg-danger">Bloqueado</span>
                                        @else
                                            <span class="badge bg-success">Activo</span>
                                        @endif
                                    </td>


                                    <td>
                                        {{-- Cambiar roles: únicamente administradores --}}
                                        @if(auth()->user()->tipo_usuario === 'admin')

                                            <form action="{{ route('usuarios.actualizarRol', $u->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')

                                                <label class="form-label small fw-semibold">
                                                    Cambiar tipo de usuario
                                                </label>

                                                <select name="tipo_usuario"
                                                        class="form-select form-select-sm mb-2 selector-rol"
                                                        required>

                                                    <option value="admin" {{ $u->tipo_usuario === 'admin' ? 'selected' : '' }}>
                                                        Administrador
                                                    </option>

                                                    <option value="colaborador" {{ $u->tipo_usuario === 'colaborador' ? 'selected' : '' }}>
                                                        Colaborador
                                                    </option>

                                                    <option value="analista_rrhh" {{ in_array($u->tipo_usuario, ['analista_rrhh', 'Analista de RRHH']) ? 'selected' : '' }}>
                                                        Analista de RRHH
                                                    </option>
                                                </select>

                                                <div class="confirmacion-password" style="display: none;">
                                                    <input type="password"
                                                            name="password"
                                                            class="form-control form-control-sm mb-2"
                                                            placeholder="Contraseña de administrador"
                                                            autocomplete="current-password">

                                                    <small class="text-muted d-block mb-2">
                                                        Confirma tu contraseña para autorizar el cambio de rol.
                                                    </small>
                                                </div>

                                                <button type="submit"
                                                        class="btn btn-sm text-white w-100"
                                                        style="background-color: #6F1D46;">
                                                    <i class="bi bi-save me-1"></i>
                                                    Guardar cambios
                                                </button>
                                            </form>

                                        @endif

                                        {{-- Permisos para bloquear y desbloquear --}}
                                        @php
                                            $rolActual = auth()->user()->tipo_usuario;

                                            $puedeBloquear =
                                                $u->id !== auth()->id() &&
                                                (
                                                    in_array($u->tipo_usuario, ['analista_rrhh', 'Analista de RRHH']) ||
                                                    (
                                                        $rolActual === 'admin' &&
                                                        $u->tipo_usuario === 'colaborador'
                                                    )
                                                );
                                        @endphp


                                        @if($puedeBloquear)

                                            <form action="{{ route('usuarios.actualizarBloqueo', $u->id) }}"
                                                  method="POST"
                                                  class="mt-2 formulario-bloqueo">

                                                @csrf
                                                @method('PATCH')

                                                <input type="hidden"
                                                       name="bloqueado"
                                                       value="{{ $u->bloqueado ? 0 : 1 }}">

                                                {{-- Botón inicial --}}
                                                @if($u->bloqueado)
                                                    <button type="button"
                                                            class="btn btn-sm btn-outline-success w-100 btn-mostrar-password">
                                                        <i class="bi bi-unlock me-1"></i>
                                                        Desbloquear acceso
                                                    </button>
                                                @else
                                                    <button type="button"
                                                            class="btn btn-sm btn-outline-danger w-100 btn-mostrar-password">
                                                        <i class="bi bi-lock me-1"></i>
                                                        Bloquear acceso
                                                    </button>
                                                @endif

                                                {{-- Confirmación de contraseña --}}
                                                <div class="campo-password mt-2" style="display: none;">

                                                    <input type="password"
                                                           name="password"
                                                           class="form-control form-control-sm mb-2"
                                                           placeholder="Ingresa tu contraseña"
                                                           autocomplete="current-password"
                                                           required>

                                                    <button type="submit"
                                                            class="btn btn-sm text-white w-100"
                                                            style="background-color: #6F1D46;">
                                                        <i class="bi bi-check-circle me-1"></i>
                                                        Confirmar operación
                                                    </button>

                                                    <button type="button"
                                                            class="btn btn-sm btn-outline-secondary w-100 mt-1 btn-cancelar-password">
                                                        Cancelar
                                                    </button>

                                                </div>

                                            </form>

                                        @endif

                                    </td>


                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="text-center py-5">

                                        <i class="bi bi-people fs-2 text-muted d-block mb-2"></i>

                                        <span class="text-muted">
                                            No hay usuarios registrados.
                                        </span>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

            {{-- Paginación --}}
            <div class="card-body">
                <div class="d-flex justify-content-center">
                    {{ $usuarios->links() }}
                </div>
            </div>

        </div>

    </div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        // Confirmación de contraseña para cambiar roles.
        document.querySelectorAll('.selector-rol').forEach(function (select) {

            select.addEventListener('change', function () {

                const formulario = select.closest('form');

                const contenedor = formulario.querySelector(
                    '.confirmacion-password'
                );

                const password = contenedor.querySelector(
                    'input[name="password"]'
                );

                contenedor.style.display = 'block';
                password.required = true;

            });

        });


        // Confirmación de contraseña para bloquear y desbloquear.
        document.querySelectorAll('.formulario-bloqueo').forEach(function (form) {

            const botonMostrar = form.querySelector('.btn-mostrar-password');
            const campoPassword = form.querySelector('.campo-password');
            const inputPassword = form.querySelector('input[name="password"]');
            const botonCancelar = form.querySelector('.btn-cancelar-password');

            // Mostrar contraseña.
            botonMostrar.addEventListener('click', function () {

                botonMostrar.style.display = 'none';
                campoPassword.style.display = 'block';

                inputPassword.focus();

            });

            // Cancelar operación.
            botonCancelar.addEventListener('click', function () {

                campoPassword.style.display = 'none';
                botonMostrar.style.display = 'block';

                inputPassword.value = '';

            });

        });

    });
</script>

@endsection