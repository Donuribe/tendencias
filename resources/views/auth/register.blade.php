@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="height: 90vh;">

    <div class="col-md-5">
        <div class="card shadow-lg border-0 rounded-4">

            <div class="card-body p-4">

                <!-- Título -->
                <div class="text-center mb-4">
                    <h3 class="fw-bold">📝 Crear Cuenta</h3>
                    <p class="text-muted">Regístrate para continuar</p>
                </div>

                <!-- Formulario -->
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Nombre -->
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="name" class="form-control rounded-3" required autofocus>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label">Correo</label>
                        <input type="email" name="email" class="form-control rounded-3" required>
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="password" class="form-control rounded-3" required>
                    </div>

                    <!-- Confirmar Password -->
                    <div class="mb-3">
                        <label class="form-label">Confirmar Contraseña</label>
                        <input type="password" name="password_confirmation" class="form-control rounded-3" required>
                    </div>

                    <!-- Botón -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success rounded-3">
                            Registrarse
                        </button>
                    </div>

                </form>

                <!-- Enlace -->
                <div class="text-center mt-3">
                    <p class="mb-0">
                        ¿Ya tienes cuenta?
                        <a href="{{ route('login') }}" class="text-decoration-none fw-bold">
                            Inicia sesión
                        </a>
                    </p>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
