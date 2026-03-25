@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">

        <!-- Bienvenida -->
        <div class="col-md-12 mb-4">
            <div class="card shadow rounded-4 border-0">
                <div class="card-body text-center">
                    <h2 class="fw-bold">👋 Bienvenido, {{ auth()->user()->name }}</h2>
                    <p class="text-muted">Panel principal del sistema</p>
                </div>
            </div>
        </div>

        
</div>
@endsection
