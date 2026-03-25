@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="height: 90vh;">

    <div class="col-md-5">
        <div class="card shadow-lg border-0 rounded-4 text-center">

            <div class="card-body p-4">

                <!-- Icono -->
                <div class="mb-3">
                    <h1>📧</h1>
                </div>

                <!-- Título -->
                <h3 class="fw-bold">Verifica tu correo</h3>
                <p class="text-muted">
                    Te hemos enviado un enlace de verificación a tu email.
                </p>

                <!-- Mensaje si ya envió -->
                @if (session('status') == 'verification-link-sent')
                    <div class="alert alert-success">
                        Se envió un nuevo enlace de verificación.
                    </div>
                @endif

                <!-- Botón reenviar -->
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary rounded-3">
                            Reenviar correo
                        </button>
                    </div>
                </form>

                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger rounded-3">
                        Cerrar sesión
                    </button>
                </form>

            </div>
        </div>
    </div>

</div>
@endsection
