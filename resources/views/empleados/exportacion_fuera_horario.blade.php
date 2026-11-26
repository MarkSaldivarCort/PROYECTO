@extends('layouts.app')
@section('content')
<div class="container-fluid px-lg-4 py-5">

    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                {{-- Encabezado --}}
                <div class="p-4 text-white text-center"
                     style="background: linear-gradient(135deg, #6F1D46, #531333);">

                    <div class="mb-3">
                        <i class="bi bi-clock-history"
                           style="font-size: 3.5rem;"></i>
                    </div>

                    <h3 class="fw-bold mb-1">
                        Exportación fuera de horario
                    </h3>

                    <p class="mb-0 opacity-75">
                        Sistema de Gestión y Protección de Datos
                    </p>

                </div>

                {{-- Contenido --}}
                <div class="card-body p-4 p-md-5 text-center">

                    <div class="mb-4">
                        <span class="badge rounded-pill px-3 py-2"
                              style="background-color: #FCE8EC; color: #9B1C31;">
                            <i class="bi bi-shield-lock-fill me-1"></i>
                            EXPORTACIÓN RESTRINGIDA
                        </span>
                    </div>

                    <h4 class="fw-bold mb-3"
                        style="color: #531333;">
                        No es posible realizar esta exportación
                    </h4>

                    <p class="text-secondary mb-4">
                        La solicitud de exportación de información de empleados
                        ha sido rechazada porque se realizó fuera del horario
                        laboral autorizado.
                    </p>

                    {{-- Horario permitido --}}
                    <div class="rounded-3 p-4 mb-4 text-start"
                         style="background-color: #F4F4F5;">

                        <h6 class="fw-bold mb-3"
                            style="color: #531333;">
                            <i class="bi bi-calendar-week me-2"></i>
                            Horario autorizado para exportaciones
                        </h6>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary">
                                Días permitidos
                            </span>
                            <strong>Lunes a viernes</strong>
                        </div>

                        <div class="d-flex justify-content-between">
                            <span class="text-secondary">
                                Horario permitido
                            </span>
                            <strong>08:00 a 19:00 horas</strong>
                        </div>

                    </div>

                    {{-- Información adicional --}}
                    <div class="alert mb-4 text-start"
                         style="background-color: #FFF8E7;
                                border-color: #F0D99A;
                                color: #765A16;">

                        <i class="bi bi-info-circle-fill me-2"></i>

                        Esta restricción forma parte de las medidas de
                        protección de información del área de Recursos Humanos.
                        Las solicitudes realizadas fuera del horario autorizado
                        son rechazadas automáticamente.

                    </div>

                    <p class="text-secondary small mb-4">
                        Si necesitas realizar esta operación, inténtalo
                        nuevamente dentro del horario laboral establecido.
                    </p>

                    <a href="{{ route('dashboard') }}"
                       class="btn btn-lg text-white px-4 rounded-3"
                       style="background-color: #6F1D46;">

                        <i class="bi bi-arrow-left me-2"></i>
                        Regresar a empleados

                    </a>

                </div>

                {{-- Pie --}}
                <div class="text-center py-3 border-top"
                     style="background-color: #FAFAFA;">

                    <small class="text-secondary">
                        RR. HH. | DLP — Gestión y Protección de Datos
                    </small>

                </div>

            </div>

        </div>
    </div>

</div>

@endsection
