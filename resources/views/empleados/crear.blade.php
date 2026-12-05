@extends('layouts.app')

@section('title', 'Registrar empleado')

@section('content')

<div class="container-fluid px-0">

    {{-- Encabezado --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h2 class="fw-bold mb-1">Registrar empleado</h2>
            <p class="text-muted mb-0">
                Ingresa la información personal y laboral del nuevo empleado.
            </p>
        </div>

        <a href="{{ route('dashboard') }}"
           class="btn btn-outline-secondary mt-3 mt-md-0">
            <i class="bi bi-arrow-left me-1"></i>
            Volver al panel
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            Revisa los campos señalados. No se pudo registrar el empleado.
        </div>
    @endif

    <form method="POST" action="{{ route('empleados.store') }}">
        @csrf

        {{-- Datos personales --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0" style="color: #6F1D46;">
                    <i class="bi bi-person-vcard me-2"></i>
                    Datos personales
                </h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nombres *</label>
                        <input type="text" name="nombres"
                               class="form-control @error('nombres') is-invalid @enderror"
                               maxlength="100" required
                               value="{{ old('nombres') }}">
                        @error('nombres')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Apellidos *</label>
                        <input type="text" name="apellidos"
                               class="form-control @error('apellidos') is-invalid @enderror"
                               maxlength="120" required
                               value="{{ old('apellidos') }}">
                        @error('apellidos')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">RFC *</label>
                        <input type="text" name="rfc"
                               class="form-control text-uppercase @error('rfc') is-invalid @enderror"
                               maxlength="13" minlength="12"
                               style="text-transform: uppercase;"
                               required value="{{ old('rfc') }}">
                        @error('rfc')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">CURP *</label>
                        <input type="text" name="curp"
                               class="form-control text-uppercase @error('curp') is-invalid @enderror"
                               maxlength="18" minlength="18"
                               style="text-transform: uppercase;"
                               required value="{{ old('curp') }}">
                        @error('curp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">NSS *</label>
                        <input type="text" name="nss"
                               class="form-control @error('nss') is-invalid @enderror"
                               maxlength="11" minlength="11"
                               inputmode="numeric" required
                               value="{{ old('nss') }}">
                        @error('nss')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- Datos laborales --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0" style="color: #6F1D46;">
                    <i class="bi bi-briefcase me-2"></i>
                    Información laboral
                </h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Puesto *</label>
                        <input type="text" name="puesto"
                               class="form-control @error('puesto') is-invalid @enderror"
                               maxlength="100" required
                               value="{{ old('puesto') }}">
                        @error('puesto')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Departamento *</label>
                        <input type="text" name="departamento"
                               class="form-control @error('departamento') is-invalid @enderror"
                               maxlength="100" required
                               value="{{ old('departamento') }}">
                        @error('departamento')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Salario *</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" name="salario"
                                   class="form-control @error('salario') is-invalid @enderror"
                                   min="0" max="9999999999.99"
                                   step="0.01" required
                                   value="{{ old('salario', '0.00') }}">
                            @error('salario')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Fecha de ingreso *</label>
                        <input type="date" name="fecha_ingreso"
                               class="form-control @error('fecha_ingreso') is-invalid @enderror"
                               required
                               value="{{ old('fecha_ingreso', now()->toDateString()) }}">
                        @error('fecha_ingreso')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Estatus *</label>
                        <select name="estatus"
                                class="form-select @error('estatus') is-invalid @enderror"
                                required>
                            <option value="activo"
                                {{ old('estatus', 'activo') === 'activo' ? 'selected' : '' }}>
                                Activo
                            </option>
                            <option value="inactivo"
                                {{ old('estatus') === 'inactivo' ? 'selected' : '' }}>
                                Inactivo
                            </option>
                        </select>
                        @error('estatus')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Fecha de baja</label>
                        <input type="date" name="fecha_baja"
                               class="form-control @error('fecha_baja') is-invalid @enderror"
                               value="{{ old('fecha_baja') }}">
                        @error('fecha_baja')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            Campo opcional.
                        </small>
                    </div>

                </div>
            </div>
        </div>

        {{-- Datos de contacto --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0" style="color: #6F1D46;">
                    <i class="bi bi-envelope me-2"></i>
                    Datos de contacto
                </h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Correo electrónico empresarial *
                        </label>
                        <input type="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               maxlength="150" required
                               value="{{ old('email') }}">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            Este correo podrá utilizarse posteriormente para crear la cuenta del empleado.
                        </small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Teléfono</label>
                        <input type="tel" name="telefono"
                               class="form-control @error('telefono') is-invalid @enderror"
                               maxlength="20"
                               value="{{ old('telefono') }}">
                        @error('telefono')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- Acciones --}}
        <div class="d-flex justify-content-end gap-2 mb-4">

            <a href="{{ route('dashboard') }}"
               class="btn btn-outline-secondary">
                Cancelar
            </a>

            <button type="submit"
                    class="btn text-white"
                    style="background-color: #6F1D46;">
                <i class="bi bi-person-check-fill me-1"></i>
                Guardar empleado
            </button>

        </div>

    </form>

</div>

@endsection
