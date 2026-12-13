<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido | Gestión de Personal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --guinda: #6F1D46;
            --guinda-oscuro: #531333;
            --gris: #636569;
            --fondo: #F5F3F4;
            --blanco: #FFFFFF;
            --texto: #302A2D;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", Arial, sans-serif;
            color: var(--texto);
            background: var(--fondo);
        }

        /* ENCABEZADO */

        .navbar-custom {
            min-height: 82px;
            padding: 0 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: white;
            border-bottom: 1px solid #e9e5e7;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 46px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            background: var(--guinda);
            border-radius: 10px;
            font-size: 22px;
        }

        .brand-name {
            font-size: 15px;
            font-weight: 750;
            letter-spacing: .7px;
            color: var(--guinda-oscuro);
        }

        .brand-description {
            display: block;
            color: #777176;
            font-size: 11px;
            margin-top: 2px;
        }

        .topbar-label {
            font-size: 12px;
            color: var(--gris);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .topbar-label i {
            color: var(--guinda);
            font-size: 15px;
        }

        /* CONTENIDO PRINCIPAL */

        .main-container {
            max-width: 1250px;
            margin: 0 auto;
            padding: 65px 35px 75px;
        }

        .hero {
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            align-items: center;
            gap: 65px;
        }

        .hero-content {
            padding: 25px 0;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--guinda);
            background: #f0e4ea;
            padding: 9px 14px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 25px;
        }

        .eyebrow i {
            font-size: 14px;
        }

        .hero h1 {
            font-size: clamp(36px, 4.2vw, 54px);
            line-height: 1.15;
            letter-spacing: -1.7px;
            font-weight: 750;
            color: #30272C;
            margin-bottom: 23px;
        }

        .hero h1 span {
            color: var(--guinda);
        }

        .hero-description {
            max-width: 530px;
            color: #696369;
            font-size: 15px;
            line-height: 1.9;
            margin-bottom: 32px;
        }

        /* ELEMENTOS INFORMATIVOS */

        .features {
            display: flex;
            flex-wrap: wrap;
            gap: 23px;
            margin-top: 35px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 12px;
            color: #5e575c;
            font-weight: 600;
        }

        .feature i {
            color: var(--guinda);
            font-size: 17px;
        }

        /* PANEL DE ACCESO */

        .access-panel {
            position: relative;
            background: white;
            border: 1px solid #e9e3e6;
            border-radius: 13px;
            padding: 37px;
            box-shadow: 0 17px 45px rgba(65, 30, 47, .08);
            overflow: hidden;
        }

        .access-panel::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            height: 5px;
            width: 100%;
            background: var(--guinda);
        }

        .access-heading {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 25px;
        }

        .access-heading-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: #f4eaf0;
            color: var(--guinda);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .access-heading h2 {
            font-size: 20px;
            font-weight: 700;
            margin: 0 0 4px;
        }

        .access-heading p {
            font-size: 12px;
            color: #858087;
            margin: 0;
        }

        .access-divider {
            border: 0;
            border-top: 1px solid #eee9ec;
            margin: 24px 0;
        }

        .access-label {
            font-size: 12px;
            color: #777078;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .access-button {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            padding: 16px 18px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 650;
            transition: all .2s ease;
        }

        .access-panel form {
            width: 100%;
        }

        .access-panel form button {
            font-family: inherit;
            cursor: pointer;
            text-align: left;
        }

        .access-button span {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .access-button i {
            font-size: 18px;
        }

        .button-register {
            background: var(--guinda);
            color: white;
            border: 1px solid var(--guinda);
        }

        .button-register:hover {
            background: var(--guinda-oscuro);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 7px 16px rgba(83, 19, 51, .18);
        }

        .button-login {
            margin-top: 12px;
            color: var(--guinda);
            background: white;
            border: 1px solid #d8c6cf;
        }

        .button-login:hover {
            background: #f8f2f5;
            color: var(--guinda-oscuro);
            border-color: var(--guinda);
        }

        .access-note {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            padding: 15px;
            background: #f7f5f6;
            border-radius: 6px;
            margin-top: 25px;
        }

        .access-note i {
            color: var(--guinda);
            font-size: 16px;
            margin-top: 1px;
        }

        .access-note p {
            color: #777078;
            font-size: 11px;
            line-height: 1.6;
            margin: 0;
        }

        /* BLOQUE DECORATIVO */

        .visual-block {
            margin-top: 48px;
            background: var(--guinda-oscuro);
            border-radius: 12px;
            min-height: 145px;
            padding: 27px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            overflow: hidden;
            position: relative;
        }

        .visual-block::after {
            content: "";
            position: absolute;
            width: 230px;
            height: 230px;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 50%;
            right: 13%;
            top: -110px;
        }

        .visual-text {
            position: relative;
            z-index: 1;
            color: white;
        }

        .visual-text small {
            color: #d8b7c7;
            font-size: 10px;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .visual-text h3 {
            font-size: 19px;
            font-weight: 600;
            margin: 8px 0 0;
        }

        .visual-icon {
            position: relative;
            z-index: 1;
            width: 76px;
            height: 76px;
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #f0dfe7;
            font-size: 34px;
        }

        /* PIE DE PÁGINA */

        footer {
            background: white;
            border-top: 1px solid #e9e5e7;
            padding: 22px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #817a80;
            font-size: 11px;
        }

        footer strong {
            color: var(--guinda);
            font-weight: 650;
        }

        @media (max-width: 850px) {
            .hero {
                grid-template-columns: 1fr;
                gap: 35px;
            }

            .main-container {
                padding-top: 40px;
            }

            .hero-content {
                padding-bottom: 0;
            }

            .access-panel {
                max-width: 560px;
                width: 100%;
                margin: 0 auto;
            }
        }

        @media (max-width: 550px) {
            .navbar-custom {
                padding: 0 20px;
            }

            .topbar-label {
                display: none;
            }

            .main-container {
                padding: 30px 18px 45px;
            }

            .hero h1 {
                font-size: 37px;
            }

            .access-panel {
                padding: 28px 22px;
            }

            .features {
                gap: 15px;
                flex-direction: column;
            }

            .visual-block {
                padding: 23px;
            }

            .visual-text h3 {
                font-size: 16px;
            }

            .visual-icon {
                width: 55px;
                height: 55px;
                font-size: 25px;
            }

            footer {
                gap: 8px;
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <header class="navbar-custom">
        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-people-fill"></i>
            </div>

            <div>
                <div class="brand-name">GESTIÓN DE PERSONAL</div>
                <span class="brand-description">
                    Administración y control de Recursos Humanos
                </span>
            </div>
        </div>

        <div class="topbar-label">
            <i class="bi bi-shield-check"></i>
            Plataforma de uso interno
        </div>
    </header>

    <main class="main-container">

        <section class="hero">

            <div class="hero-content">

                <div class="eyebrow">
                    <i class="bi bi-person-workspace"></i>
                    Administración de Recursos Humanos
                </div>

                <h1>
                    Organiza tu equipo.
                    <span>Protege su información.</span>
                </h1>

                <p class="hero-description">
                    Administra la información de los empleados desde un solo lugar.
                    Consulta datos del personal, da seguimiento a sus actividades
                    y mantén un mejor control sobre el acceso a la información.
                </p>

                <div class="features">
                    <div class="feature">
                        <i class="bi bi-person-lines-fill"></i>
                        Información del personal
                    </div>

                    <div class="feature">
                        <i class="bi bi-clipboard-check"></i>
                        Control de actividades
                    </div>

                    <div class="feature">
                        <i class="bi bi-shield-lock"></i>
                        Protección de datos
                    </div>
                </div>

            </div>

            <div class="access-panel">

                <div class="access-heading">
                    <div class="access-heading-icon">
                        <i class="bi bi-door-open"></i>
                    </div>

                    <div>
                        <h2>Comienza aquí</h2>
                        <p>Accede a la plataforma o crea una cuenta.</p>
                    </div>
                </div>

                <hr class="access-divider">

                <div class="access-label">
                    Selecciona cómo deseas continuar
                </div>

                @guest

                    {{-- Opciones para visitantes --}}
                    <a href="{{ route('registro') }}" class="access-button button-register">

                        <span>
                            <i class="bi bi-person-plus"></i>
                            Registrarse
                        </span>

                        <i class="bi bi-arrow-right"></i>
                    </a>

                    <a href="{{ route('login') }}" class="access-button button-login">

                        <span>
                            <i class="bi bi-box-arrow-in-right"></i>
                            Iniciar sesión
                        </span>

                        <i class="bi bi-arrow-right"></i>
                    </a>

                @endguest

                @auth

                    {{-- Opciones para usuarios autenticados --}}
                    <a href="{{ route('dashboard') }}" class="access-button button-register">

                        <span>
                            <i class="bi bi-speedometer2"></i>
                            Ir al panel
                        </span>

                        <i class="bi bi-arrow-right"></i>
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="access-button button-login">

                            <span>
                                <i class="bi bi-box-arrow-right"></i>
                                Cerrar sesión
                            </span>

                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </form>

                @endauth

                <div class="access-note">
                    <i class="bi bi-info-circle"></i>

                    <p>
                        El acceso a las diferentes funciones depende del tipo
                        de cuenta y de los permisos asignados por el administrador.
                    </p>
                </div>

            </div>

        </section>

        <section class="visual-block">
            <div class="visual-text">
                <small>Recursos Humanos</small>
                <h3>La información de tu equipo, organizada y protegida.</h3>
            </div>

            <div class="visual-icon">
                <i class="bi bi-person-badge"></i>
            </div>
        </section>

    </main>

    <footer>
        <span>© {{ date('Y') }} <strong>Gestión de Personal</strong></span>
        <span>Sistema de administración y protección de información</span>
    </footer>

</body>

</html>