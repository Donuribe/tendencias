@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="height: 90vh;">

    <div class="col-md-5">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-4 text-center">

                <h2 class="fw-bold mb-3">🔒 Nueva contraseña</h2>
                <p class="text-muted">
                    Ingresa tu nueva contraseña
                </p>

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf

                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <div class="mb-3 text-start">
                        <label class="form-label">Correo</label>
                        <input type="email" name="email" class="form-control rounded-3" required>
                    </div>

                    <div class="mb-3 text-start">
                        <label class="form-label">Nueva contraseña</label>
                        <input type="password" name="password" class="form-control rounded-3" required>
                    </div>

                    <div class="mb-3 text-start">
                        <label class="form-label">Confirmar contraseña</label>
                        <input type="password" name="password_confirmation" class="form-control rounded-3" required>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-success rounded-3">
                            Restablecer contraseña
                        </button>
                    </div>
                </form>

                <a href="{{ route('login') }}" class="text-decoration-none mt-3 d-block">
                    ← Volver al login
                </a>

            </div>
        </div>
    </div>

</div>
@endsection
