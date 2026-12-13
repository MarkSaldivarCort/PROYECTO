<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Acceso al sistema | Recursos Humanos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --guinda: #6F1D46;
            --guinda-oscuro: #531333;
            --gris: #636569;
            --fondo: #F4F4F5;
            --blanco: #FFFFFF;
            --texto: #292929;
            --borde: #E1E1E3;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            color: var(--texto);
            background: var(--fondo);
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
        }

        /* PANEL INSTITUCIONAL */

        .institutional-panel {
            width: 48%;
            min-height: 100vh;
            background: var(--guinda-oscuro);
            color: var(--blanco);
            padding: 55px 8%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .institutional-panel::after {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            border: 1px solid rgba(255,255,255,.10);
            border-radius: 50%;
            right: -180px;
            bottom: -150px;
            pointer-events: none;
        }

        .institutional-panel::before {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 50%;
            right: -110px;
            bottom: -80px;
            pointer-events: none;
        }

        .institutional-brand {
            position: relative;
            z-index: 1;
        }

        .brand-label {
            font-size: .78rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(255,255,255,.75);
            margin-bottom: 12px;
        }

        .brand-title {
            font-size: 1.15rem;
            font-weight: 600;
            letter-spacing: .4px;
            margin: 0;
        }

        .institutional-content {
            position: relative;
            z-index: 1;
            max-width: 490px;
            margin: 65px 0;
        }

        .institutional-content .eyebrow {
            font-size: .75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #D9B8C8;
            margin-bottom: 18px;
        }

        .institutional-content h1 {
            font-size: clamp(2rem, 3.5vw, 3.1rem);
            line-height: 1.15;
            font-weight: 600;
            margin-bottom: 22px;
        }

        .institutional-content p {
            color: rgba(255,255,255,.78);
            line-height: 1.8;
            font-size: .98rem;
            max-width: 420px;
        }

        .security-detail {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-top: 38px;
            padding-top: 25px;
            border-top: 1px solid rgba(255,255,255,.18);
        }

        .security-detail i {
            font-size: 1.35rem;
            color: #E2C6D3;
        }

        .security-detail strong {
            display: block;
            font-size: .9rem;
            margin-bottom: 4px;
        }

        .security-detail span {
            display: block;
            font-size: .8rem;
            color: rgba(255,255,255,.68);
            line-height: 1.5;
        }

        .institutional-footer {
            position: relative;
            z-index: 1;
            color: rgba(255,255,255,.62);
            font-size: .75rem;
        }

        /* PANEL DE ACCESO */

        .form-panel {
            width: 52%;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 45px 30px;
            background: var(--fondo);
        }

        .login-container {
            width: 100%;
            max-width: 410px;
        }

        .form-heading {
            margin-bottom: 35px;
        }

        .form-heading .section-label {
            color: var(--guinda);
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .form-heading h2 {
            font-size: 1.9rem;
            font-weight: 650;
            margin-bottom: 10px;
            color: #292929;
        }

        .form-heading p {
            color: var(--gris);
            font-size: .9rem;
            margin: 0;
            line-height: 1.6;
        }

        .form-label {
            font-size: .86rem;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .input-group {
            border: 1px solid var(--borde);
            border-radius: 6px;
            background: var(--blanco);
            overflow: hidden;
        }

        .input-group-text {
            background: var(--blanco);
            border: none;
            color: var(--gris);
            padding-left: 14px;
        }

        .form-control {
            border: none;
            padding: 13px 12px;
            font-size: .9rem;
            box-shadow: none !important;
        }

        .input-group:focus-within {
            border-color: var(--guinda);
            box-shadow: 0 0 0 3px rgba(111,29,70,.09);
        }

        .form-control:focus {
            border: none;
        }

        .form-control::placeholder {
            color: #A1A1A1;
        }

        .btn-login {
            width: 100%;
            background: var(--guinda);
            border: 1px solid var(--guinda);
            color: var(--blanco);
            border-radius: 6px;
            padding: 13px;
            font-size: .9rem;
            font-weight: 600;
            transition: background .2s ease;
        }

        .btn-login:hover {
            background: var(--guinda-oscuro);
            border-color: var(--guinda-oscuro);
            color: var(--blanco);
        }

        .access-notice {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-top: 25px;
            padding: 13px 14px;
            background: #ECEBED;
            border-left: 3px solid var(--guinda);
            color: var(--gris);
            font-size: .76rem;
            line-height: 1.5;
        }

        .access-notice i {
            color: var(--guinda);
            font-size: 1rem;
        }

        .form-footer {
            margin-top: 48px;
            text-align: center;
            color: #888;
            font-size: .75rem;
        }

        .alert {
            font-size: .85rem;
            border-radius: 6px;
        }

        @media (max-width: 850px) {
            .institutional-panel {
                width: 42%;
                padding: 40px 5%;
            }

            .form-panel {
                width: 58%;
            }

            .institutional-content h1 {
                font-size: 2rem;
            }
        }

        @media (max-width: 650px) {
            .login-wrapper {
                flex-direction: column;
            }

            .institutional-panel {
                width: 100%;
                min-height: auto;
                padding: 28px 25px;
            }

            .institutional-content {
                margin: 35px 0;
            }

            .institutional-content h1 {
                font-size: 1.8rem;
            }

            .institutional-content p {
                font-size: .88rem;
            }

            .security-detail {
                margin-top: 22px;
            }

            .institutional-footer {
                display: none;
            }

            .form-panel {
                width: 100%;
                min-height: auto;
                flex: 1;
                padding: 45px 25px;
            }

            .form-heading h2 {
                font-size: 1.65rem;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <!-- IDENTIDAD DEL SISTEMA -->
    <section class="institutional-panel">

        <div class="institutional-brand">
            <p class="brand-title">
                Recursos Humanos | DLP
            </p>
        </div>

        <div class="institutional-content">

            <div class="eyebrow">
                Gestión y seguridad de la información
            </div>

            <h1>
                Protección de la información de Recursos Humanos
            </h1>

            <p>
                Plataforma de supervisión y protección de datos personales
                y laborales, orientada al control de acceso, registro de
                actividades y detección de posibles incidentes de seguridad.
            </p>

            <div class="security-detail">
                <i class="bi bi-shield-lock"></i>

                <div>
                    <strong>Acceso controlado</strong>
                    <span>
                        El ingreso está limitado a usuarios autorizados
                        de la plataforma.
                    </span>
                </div>
            </div>

        </div>

        <div class="institutional-footer">
            Sistema de monitoreo y protección de información
        </div>

    </section>

    <!-- FORMULARIO DE ACCESO -->
    <main class="form-panel">

        <div class="login-container">

            <div class="form-heading">
                <div class="section-label">Acceso al sistema</div>
                <h2>Iniciar sesión</h2>
                <p>
                    Ingresa tus credenciales para acceder a la plataforma.
                </p>
            </div>

            @if(session('success'))
                <div class="alert alert-success" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ url('/login') }}">
                @csrf

                <div class="mb-4">
                    <label for="nombre_de_usuario" class="form-label">
                        Nombre de usuario
                    </label>

                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-person"></i>
                        </span>

                        <input
                            type="text"
                            id="nombre_de_usuario"
                            name="nombre_de_usuario"
                            class="form-control"
                            placeholder="Ingresa tu nombre de usuario"
                            value="{{ old('nombre_de_usuario') }}"
                            autocomplete="username"
                            required
                            autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">
                        Contraseña
                    </label>

                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            placeholder="Ingresa tu contraseña"
                            autocomplete="current-password"
                            required>
                    </div>
                </div>

                <button type="submit" class="btn btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Iniciar sesión
                </button>

            </form>

            <div class="access-notice">
                <i class="bi bi-info-circle"></i>
                <span>
                    El acceso a esta plataforma es exclusivo para
                    usuarios registrados y autorizados.
                </span>
            </div>

            <div class="form-footer">
                Recursos Humanos · Sistema DLP
            </div>

        </div>

    </main>

</div>

</body>
</html>
