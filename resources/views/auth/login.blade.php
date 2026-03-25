@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="height: 90vh;">

    <div class="col-md-4">
        <div class="card shadow-lg border-0 rounded-4">

            <div class="card-body p-4">

                <!-- Título -->
                <div class="text-center mb-4">
                    <h3 class="fw-bold">🔐 Iniciar Sesión</h3>
                    <p class="text-muted">Accede a tu cuenta</p>
                </div>

                <!-- Formulario -->
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label">Correo</label>
                        <input type="email" name="email" class="form-control rounded-3" required autofocus>
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="password" class="form-control rounded-3" required>
                    </div>

                    <!-- Recordar -->
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" class="form-check-input">
                        <label class="form-check-label">Recordarme</label>
                    </div>

                    <!-- Botón -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary rounded-3">
                            Ingresar
                        </button>
                    </div>

                </form>

                <!-- Extra -->
                <div class="text-center mt-3">
                    <a href="{{ route('password.request') }}" class="text-decoration-none">
    ¿Olvidaste tu contraseña?</a>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
