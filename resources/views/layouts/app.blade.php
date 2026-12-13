<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Panel de gestión') | RR.HH.</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --ipn-guinda: #6F1D46;
            --ipn-guinda-oscuro: #531333;
            --ipn-gris: #636569;
            --ipn-fondo: #F4F4F5;
            --ipn-blanco: #FFFFFF;
            --ipn-texto: #292929;
            --ipn-borde: #E1E1E3;
        }

        body {
            background-color: var(--ipn-fondo);
            color: var(--ipn-texto);
            font-family: "Segoe UI", Arial, sans-serif;
        }

        /* Barra de navegación */
        .main-navbar {
            background-color: var(--ipn-guinda);
            padding: 12px 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--ipn-blanco);
            font-weight: 600;
            font-size: 1.05rem;
        }

        .navbar-brand:hover {
            color: var(--ipn-blanco);
        }

        .brand-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border: 1px solid rgba(255, 255, 255, .35);
            border-radius: 8px;
            font-size: 1.35rem;
        }

        .brand-subtitle {
            display: block;
            font-size: .62rem;
            letter-spacing: 1px;
            font-weight: 400;
            opacity: .8;
        }

        .main-navbar .nav-link {
            color: rgba(255, 255, 255, .82);
            padding: 10px 12px;
            border-radius: 5px;
            font-size: .9rem;
            transition: background-color .2s;
        }

        .main-navbar .nav-link:hover,
        .main-navbar .nav-link.active {
            color: var(--ipn-blanco);
            background-color: rgba(255, 255, 255, .15);
        }

        .main-navbar .nav-link i {
            margin-right: 5px;
        }

        /* Información del usuario */
        .user-info {
            color: var(--ipn-blanco);
            padding: 5px 12px;
            border-left: 1px solid rgba(255, 255, 255, .3);
        }

        .user-name {
            font-size: .85rem;
            font-weight: 600;
        }

        .user-role {
            font-size: .75rem;
            opacity: .8;
            margin-left: 23px;
        }

        /* Botón de cerrar sesión */
        .logout-button {
            background-color: transparent;
            border: 1px solid rgba(255, 255, 255, .65);
            color: var(--ipn-blanco);
            padding: 8px 13px;
            border-radius: 5px;
            font-size: .85rem;
            transition: all .2s;
        }

        .logout-button:hover {
            background-color: var(--ipn-blanco);
            color: var(--ipn-guinda);
        }

        /* Contenido */
        .page-container {
            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
            padding: 28px 24px;
        }

        @media (max-width: 991px) {
            .user-info {
                border-left: none;
                padding: 12px 0;
            }

            .page-container {
                padding: 20px 15px;
            }

            .logout-button {
                margin-top: 8px;
            }
        }

        /* Notificaciones DLP */
        .notification-button {
            position: relative;
            background: transparent;
            border: 1px solid rgba(255, 255, 255, .55);
            color: white;
            width: 42px;
            height: 42px;
            border-radius: 6px;
            font-size: 1.2rem;
        }

        .notification-button:hover {
            background: rgba(255, 255, 255, .15);
            color: white;
        }

        .notification-badge {
            position: absolute;
            top: -7px;
            right: -7px;
            font-size: .65rem;
        }

        .notification-menu {
            width: 360px;
            max-width: 90vw;
            max-height: 420px;
            overflow-y: auto;
        }

        .notification-item {
            white-space: normal;
            border-bottom: 1px solid #eee;
            padding: 12px 15px;
        }

        .notification-item:hover {
            background-color: #f8f4f6;
        }

        .notification-signature {
            color: var(--ipn-guinda);
            font-weight: 600;
            font-size: .88rem;
        }

        .notification-details {
            color: #777;
            font-size: .76rem;
        }

        .notification-toast-container {
            z-index: 1090;
        }
    </style>
</head>

<body>

    @php
        $usuarioActual = Auth::user();

        $tipoUsuario = $usuarioActual?->tipo_usuario;

        $nombreRol = match ($tipoUsuario) {
            'admin' => 'Administrador',
            'analista_rrhh', 'Analista de RRHH' => 'Analista de RR. HH.',
            'colaborador' => 'Colaborador',
            default => $tipoUsuario,
        };
        $ultimoIdAlerta = $tipoUsuario === 'admin'
            ? (\App\Models\AlertaSuricata::max('id') ?? 0)
            : 0;
    @endphp

    <nav class="navbar navbar-expand-lg navbar-dark main-navbar">
        <div class="container-fluid px-lg-4">

            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <span class="brand-icon">
                    <i class="bi bi-shield-lock"></i>
                </span>

                <span>
                    RR. HH. | DLP
                    <span class="brand-subtitle">GESTIÓN Y PROTECCIÓN DE DATOS</span>
                </span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation"
                aria-controls="mainNavigation" aria-expanded="false" aria-label="Mostrar navegación">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavigation">

                <ul class="navbar-nav ms-lg-4 me-auto">

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard*') ? 'active' : '' }}"
                            href="{{ route('dashboard') }}">
                            <i class="bi bi-people"></i>
                            Empleados
                        </a>
                    </li>

                    @if($tipoUsuario === 'admin')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}"
                                href="{{ route('usuarios.index') }}">
                                <i class="bi bi-person-gear"></i>
                                Usuarios
                            </a>
                        </li>
                    @endif

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('desvinculaciones.*') ? 'active' : '' }}"
                            href="{{ route('desvinculaciones.index') }}">
                            <i class="bi bi-person-dash"></i>
                            Desvinculaciones
                        </a>
                    </li>

                    @if(in_array($tipoUsuario, ['admin', 'colaborador']))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('alertas') ? 'active' : '' }}"
                                href="{{ route('alertas') }}">
                                <i class="bi bi-shield-exclamation"></i>
                                Alertas DLP
                            </a>
                        </li>
                    @endif

                </ul>

                <div class="d-lg-flex align-items-center">

                    @if($tipoUsuario === 'admin')
                        <div class="dropdown me-lg-3 my-2 my-lg-0">

                            <button class="notification-button" type="button" id="notificationDropdown"
                                data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notificaciones de alertas">

                                <i class="bi bi-bell"></i>

                                <span id="notificationBadge" class="badge rounded-pill bg-danger notification-badge d-none">
                                    0
                                </span>
                            </button>

                            <div class="dropdown-menu dropdown-menu-end notification-menu p-0"
                                aria-labelledby="notificationDropdown">

                                <div class="px-3 py-3 border-bottom">
                                    <strong>Notificaciones DLP</strong>
                                    <div class="small text-muted">
                                        Nuevas alertas de Suricata
                                    </div>
                                </div>

                                <div id="notificationList">

                                    <div class="text-center text-muted small py-4">
                                        No hay notificaciones nuevas.
                                    </div>

                                </div>

                                <div class="border-top p-2 text-center">
                                    <a href="{{ route('alertas') }}" class="small text-decoration-none"
                                        style="color: #6F1D46;">
                                        Ver todas las alertas
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($usuarioActual)
                        <div class="user-info me-lg-3">
                            <div class="user-name">
                                <i class="bi bi-person-circle me-1"></i>
                                {{ $usuarioActual->empleado?->nombres }} {{ $usuarioActual->empleado?->apellidos }}
                            </div>

                            <div class="user-role">
                                {{ $nombreRol }}
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit" class="logout-button">
                            <i class="bi bi-box-arrow-right me-1"></i>
                            Cerrar sesión
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </nav>

    @if($tipoUsuario === 'admin')
        <div id="notificationToastContainer"
            class="toast-container position-fixed top-0 end-0 p-3 notification-toast-container">
        </div>
    @endif

    <div class="page-container">
        <main>
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @if($tipoUsuario === 'admin')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                let ultimoId = Number(@json($ultimoIdAlerta));
                let totalNuevas = 0;
                let consultando = false;

                const urlNotificaciones = @json(route('alertas.notificaciones'));
                const badge = document.getElementById('notificationBadge');
                const lista = document.getElementById('notificationList');
                const contenedorToast = document.getElementById('notificationToastContainer');

                function actualizarContador() {
                    badge.textContent = totalNuevas;
                    badge.classList.toggle('d-none', totalNuevas === 0);
                }

                function obtenerSeveridad(severity) {
                    return {
                        1: 'Crítica',
                        2: 'Alta',
                        3: 'Media'
                    }[Number(severity)] || 'No especificada';
                }

                function agregarNotificacion(alerta) {
                    const mensajeInicial = lista.querySelector('.text-center');

                    if (mensajeInicial) {
                        mensajeInicial.remove();
                    }

                    const enlace = document.createElement('a');
                    enlace.href = alerta.url;
                    enlace.className = 'dropdown-item notification-item';

                    const firma = document.createElement('div');
                    firma.className = 'notification-signature';
                    firma.textContent = alerta.signature;

                    const detalles = document.createElement('div');
                    detalles.className = 'notification-details mt-1';
                    detalles.textContent =
                        'SID: ' + alerta.sid +
                        ' | Severidad: ' + obtenerSeveridad(alerta.severity);

                    const fecha = document.createElement('div');
                    fecha.className = 'notification-details mt-1';
                    fecha.textContent = alerta.fecha_evento || 'Fecha no disponible';

                    enlace.append(firma, detalles, fecha);
                    lista.appendChild(enlace);

                    while (lista.children.length > 10) {
                        lista.removeChild(lista.firstElementChild);
                    }

                    mostrarAvisoEmergente(alerta);
                }

                function mostrarAvisoEmergente(alerta) {
                    const toast = document.createElement('div');
                    toast.className = 'toast mb-2';
                    toast.setAttribute('role', 'alert');
                    toast.setAttribute('aria-live', 'assertive');

                    const encabezado = document.createElement('div');
                    encabezado.className = 'toast-header';

                    const icono = document.createElement('i');
                    icono.className = 'bi bi-shield-exclamation text-danger me-2';

                    const titulo = document.createElement('strong');
                    titulo.className = 'me-auto';
                    titulo.textContent = 'Nueva alerta DLP';

                    const botonCerrar = document.createElement('button');
                    botonCerrar.type = 'button';
                    botonCerrar.className = 'btn-close';
                    botonCerrar.setAttribute('data-bs-dismiss', 'toast');
                    botonCerrar.setAttribute('aria-label', 'Cerrar');

                    encabezado.append(icono, titulo, botonCerrar);

                    const cuerpo = document.createElement('div');
                    cuerpo.className = 'toast-body';

                    const descripcion = document.createElement('p');
                    descripcion.className = 'mb-2';
                    descripcion.textContent = alerta.signature;

                    const enlace = document.createElement('a');
                    enlace.href = alerta.url;
                    enlace.className = 'btn btn-sm text-white';
                    enlace.style.backgroundColor = '#6F1D46';
                    enlace.textContent = 'Ver alerta';

                    cuerpo.append(descripcion, enlace);
                    toast.append(encabezado, cuerpo);
                    contenedorToast.appendChild(toast);

                    const instancia = new bootstrap.Toast(toast, {
                        autohide: true,
                        delay: 10000
                    });

                    toast.addEventListener('hidden.bs.toast', function () {
                        toast.remove();
                    });

                    instancia.show();
                }

                async function consultarNotificaciones() {
                    if (consultando) return;

                    consultando = true;

                    try {
                        const respuesta = await fetch(
                            urlNotificaciones + '?despues=' + ultimoId,
                            {
                                method: 'GET',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                credentials: 'same-origin'
                            }
                        );

                        if (!respuesta.ok) return;

                        const datos = await respuesta.json();

                        if (!Array.isArray(datos.notificaciones)) return;

                        datos.notificaciones.forEach(function (alerta) {
                            agregarNotificacion(alerta);
                            totalNuevas++;
                        });

                        ultimoId = Number(datos.ultimo_id) || ultimoId;
                        actualizarContador();

                    } catch (error) {
                        console.error('Error al consultar notificaciones:', error);
                    } finally {
                        consultando = false;
                    }
                }

                consultarNotificaciones();
                setInterval(consultarNotificaciones, 5000);
            });
        </script>
    @endif
</body>
</html>
