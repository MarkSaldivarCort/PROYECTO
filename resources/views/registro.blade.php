<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Registro de usuarios | RR. HH. - DLP</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --guinda: #6F1D46;
            --guinda-dark: #531333;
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
            margin: 0;
            min-height: 100vh;
            background: var(--fondo);
            color: var(--texto);
            font-family: "Segoe UI", Arial, sans-serif;
        }

        /* ENCABEZADO UNIFICADO */

        .top-header {
            min-height: 88px;
            background: white;
            border-bottom: 1px solid var(--borde);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 6%;
            gap: 20px;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .institution {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .institution-mark {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--guinda);
            color: white;
            border-radius: 5px;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .institution-name {
            font-size: .78rem;
            font-weight: 700;
            letter-spacing: .5px;
            line-height: 1.3;
        }

        .institution-name small {
            display: block;
            font-size: .67rem;
            font-weight: 400;
            color: var(--gris);
            letter-spacing: .3px;
        }

        .header-divider {
            height: 38px;
            width: 1px;
            background: var(--borde);
        }

        .header-title h1 {
            font-size: 1.25rem;
            font-weight: 650;
            margin: 0 0 4px;
        }

        .header-title p {
            color: var(--gris);
            font-size: .77rem;
            margin: 0;
        }

        .header-link {
            color: var(--gris);
            text-decoration: none;
            font-size: .84rem;
            white-space: nowrap;
        }

        .header-link:hover {
            color: var(--guinda);
        }

        /* CONTENIDO PRINCIPAL */

        .main-layout {
            max-width: 1420px;
            margin: 0 auto;
            padding: 30px 6%;
            display: grid;
            grid-template-columns: minmax(0, 1fr) 290px;
            gap: 40px;
            align-items: start;
        }

        /* SECCIONES DEL FORMULARIO */

        .form-section {
            background: white;
            padding: 30px 35px;
            border: 1px solid var(--borde);
            border-radius: 7px;
            margin-bottom: 22px;
        }

        .section-heading {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 27px;
        }

        .section-number {
            width: 35px;
            height: 35px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #F1E7EC;
            color: var(--guinda);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: .88rem;
        }

        .section-heading h2 {
            font-size: 1.02rem;
            font-weight: 650;
            margin: 0 0 5px;
        }

        .section-heading p {
            color: var(--gris);
            font-size: .79rem;
            margin: 0;
        }

        /* CAMPOS */

        .form-label {
            font-size: .84rem;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-control {
            height: 45px;
            border: 1px solid var(--borde);
            border-radius: 5px;
            font-size: .87rem;
            padding: 10px 13px;
        }

        .form-control:focus {
            border-color: var(--guinda);
            box-shadow: 0 0 0 3px rgba(111,29,70,.10);
        }

        .form-text {
            font-size: .73rem;
            color: var(--gris);
            margin-top: 7px;
        }

        .field-error {
            display: block;
            color: #B02A37;
            font-size: .78rem;
            margin-top: 5px;
        }

        .password-note {
            background: #F8F5F7;
            border-left: 3px solid var(--guinda);
            padding: 12px 15px;
            color: var(--gris);
            font-size: .77rem;
            line-height: 1.5;
            margin-top: 5px;
        }

        /* PANEL INFORMATIVO */

        .side-information {
            padding-top: 4px;
        }

        .side-title {
            font-size: .77rem;
            font-weight: 700;
            color: var(--gris);
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 18px;
        }

        .information-item {
            display: flex;
            gap: 13px;
            padding: 17px 0;
            border-bottom: 1px solid var(--borde);
        }

        .information-icon {
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            background: #EEE7EB;
            color: var(--guinda);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 5px;
        }

        .information-item h3 {
            font-size: .83rem;
            font-weight: 650;
            margin: 0 0 5px;
        }

        .information-item p {
            color: var(--gris);
            font-size: .76rem;
            line-height: 1.55;
            margin: 0;
        }

        .security-note {
            margin-top: 25px;
            padding: 17px;
            background: #ECEDEF;
            border-radius: 5px;
        }

        .security-note strong {
            display: block;
            font-size: .82rem;
            margin-bottom: 7px;
        }

        .security-note p {
            font-size: .76rem;
            color: var(--gris);
            line-height: 1.55;
            margin: 0;
        }

        /* BOTÓN */

        .form-actions {
            display: flex;
            justify-content: flex-end;
            padding: 8px 0 25px;
        }

        .btn-register {
            background: var(--guinda);
            color: white;
            border: none;
            border-radius: 5px;
            padding: 12px 27px;
            font-size: .87rem;
            font-weight: 600;
        }

        .btn-register:hover {
            background: var(--guinda-dark);
            color: white;
        }

        /* PIE DE PÁGINA */

        .page-footer {
            border-top: 1px solid var(--borde);
            padding: 19px 6%;
            background: white;
            display: flex;
            justify-content: space-between;
            color: var(--gris);
            font-size: .73rem;
        }

        /* TABLET */

        @media (max-width: 900px) {
            .main-layout {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .side-information {
                display: grid;
                grid-template-columns: 1fr 1fr;
                column-gap: 25px;
            }

            .side-title,
            .security-note {
                grid-column: 1 / -1;
            }
        }

        /* MÓVIL */

        @media (max-width: 576px) {
            .top-header {
                padding: 16px 20px;
                align-items: flex-start;
            }

            .header-left {
                gap: 10px;
            }

            .header-divider {
                display: none;
            }

            .header-title h1 {
                font-size: 1rem;
            }

            .header-title p {
                font-size: .7rem;
            }

            .institution-name {
                font-size: .7rem;
            }

            .institution-name small {
                font-size: .6rem;
            }

            .header-link {
                font-size: .75rem;
            }

            .main-layout {
                padding: 20px 15px;
            }

            .form-section {
                padding: 23px 18px;
            }

            .side-information {
                display: block;
            }

            .form-actions {
                justify-content: stretch;
            }

            .btn-register {
                width: 100%;
            }

            .page-footer {
                padding: 17px 20px;
                flex-direction: column;
                gap: 7px;
            }
        }
    </style>
</head>

<body>

    <!-- ENCABEZADO INSTITUCIONAL -->
    <header class="top-header">

        <div class="header-left">

            <div class="institution">

                <div class="institution-mark">
                    <i class="bi bi-shield-lock"></i>
                </div>

                <div class="institution-name">
                    GESTIÓN DE PERSONAL
                    <small>SISTEMA DE MONITOREO DLP</small>
                </div>

            </div>

            <div class="header-divider"></div>

            <div class="header-title">
                <h1>Registro de usuario</h1>
                <p>
                    Alta de acceso a la plataforma de gestión y protección de información.
                </p>
            </div>

        </div>

    </header>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="main-layout">

        <div>

            <form method="POST" action="{{ url('/registro') }}">

                @csrf

                <!-- SECCIÓN 1: IDENTIFICACIÓN -->
                <section class="form-section">

                    <div class="section-heading">

                        <div class="section-number">01</div>

                        <div>
                            <h2>Datos de identificación</h2>

                            <p>
                                Proporciona los datos asociados a tu registro como empleado.
                            </p>
                        </div>

                    </div>

                    <div class="mb-3">

                        <label for="correo" class="form-label">
                            Correo empresarial
                        </label>

                        <input
                            type="email"
                            id="correo"
                            name="correo_electronico"
                            class="form-control"
                            maxlength="150"
                            autocomplete="email"
                            placeholder="nombre@empresa.com"
                            value="{{ $errors->has('correo_electronico') ? '' : old('correo_electronico') }}"
                            required>

                        <div class="form-text">
                            Debe coincidir con el correo registrado en Recursos Humanos.
                        </div>

                        @error('correo_electronico')
                            <span class="field-error">{{ $message }}</span>
                        @enderror

                    </div>

                    <div class="mb-1">

                        <label for="nom_usuario" class="form-label">
                            Nombre de usuario
                        </label>

                        <input
                            type="text"
                            id="nom_usuario"
                            name="nombre_de_usuario"
                            class="form-control"
                            maxlength="15"
                            autocomplete="username"
                            placeholder="Ingresa un nombre de usuario"
                            value="{{ old('nombre_de_usuario') }}"
                            required>

                        @error('nombre_de_usuario')
                            <span class="field-error">{{ $message }}</span>
                        @enderror

                    </div>

                </section>

                <!-- SECCIÓN 2: CREDENCIALES -->
                <section class="form-section">

                    <div class="section-heading">

                        <div class="section-number">02</div>

                        <div>
                            <h2>Configuración de credenciales</h2>

                            <p>
                                Define la contraseña que utilizarás para acceder al sistema.
                            </p>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label for="password" class="form-label">
                                Contraseña
                            </label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control"
                                minlength="8"
                                autocomplete="new-password"
                                placeholder="Mínimo 8 caracteres"
                                required>

                            @error('password')
                                <span class="field-error">{{ $message }}</span>
                            @enderror

                        </div>

                        <div class="col-md-6 mb-3">

                            <label for="passw_confirmacion" class="form-label">
                                Confirmar contraseña
                            </label>

                            <input
                                type="password"
                                id="passw_confirmacion"
                                name="password_confirmation"
                                class="form-control"
                                minlength="8"
                                autocomplete="new-password"
                                placeholder="Repite tu contraseña"
                                required>

                        </div>

                    </div>

                    <div class="password-note">
                        <i class="bi bi-shield-check me-1"></i>
                        Utiliza una contraseña personal y evita compartir tus credenciales
                        con otras personas.
                    </div>

                </section>

                <!-- ACCIÓN DE REGISTRO -->
                <div class="form-actions">

                    <button type="submit" class="btn btn-register">
                        <i class="bi bi-person-check me-2"></i>
                        Crear cuenta
                    </button>

                </div>

            </form>

        </div>

        <!-- INFORMACIÓN COMPLEMENTARIA -->
        <aside class="side-information">

            <div class="side-title">
                Información para el registro
            </div>

            <div class="information-item">

                <div class="information-icon">
                    <i class="bi bi-person-check"></i>
                </div>

                <div>
                    <h3>Empleado activo</h3>

                    <p>
                        Solo pueden registrarse empleados activos que todavía
                        no tengan una cuenta.
                    </p>
                </div>

            </div>

            <div class="information-item">

                <div class="information-icon">
                    <i class="bi bi-envelope-check"></i>
                </div>

                <div>
                    <h3>Correo registrado</h3>

                    <p>
                        El correo debe coincidir con la información almacenada
                        en Recursos Humanos.
                    </p>
                </div>

            </div>

            <div class="information-item">

                <div class="information-icon">
                    <i class="bi bi-key"></i>
                </div>

                <div>
                    <h3>Credenciales personales</h3>

                    <p>
                        El nombre de usuario y la contraseña serán utilizados
                        para iniciar sesión.
                    </p>
                </div>

            </div>

            <div class="information-item">

                <div class="information-icon">
                    <i class="bi bi-patch-check"></i>
                </div>

                <div>
                    <h3>Verificación de correo</h3>

                    <p>
                        Después del registro, deberás confirmar tu dirección
                        de correo electrónico.
                    </p>
                </div>

            </div>

            <div class="security-note">

                <strong>
                    <i class="bi bi-shield-lock me-1"></i>
                    Protección de datos
                </strong>

                <p>
                    El acceso a la plataforma está sujeto a los mecanismos
                    de autenticación y seguridad establecidos por el sistema.
                </p>

            </div>

        </aside>

    </main>

    <!-- PIE DE PÁGINA -->
    <footer class="page-footer">

        <span>
            Sistema de monitoreo y protección de información
        </span>

        <span>
            Gestión de Recursos Humanos · DLP
        </span>

    </footer>

</body>
</html>
