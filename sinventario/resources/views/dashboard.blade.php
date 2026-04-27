@extends('layouts.app')

@section('page_title', 'Panel Principal')
@section('page_subtitle', 'Acceda a los módulos principales del sistema')

@section('content')
    <div class="card">
        <h2 style="margin-top:0;">Bienvenido al sistema</h2>
        <p style="color:#cbd5e1;">
            Hola, {{ auth()->user()->name }}. Desde este panel podrá ingresar a las distintas áreas del sistema.
        </p>

        <div class="grid" style="margin-top:20px;">
            <div class="stat">
                <h3>Total de usuarios</h3>
                <p>{{ $totalUsuarios }}</p>
            </div>

            <div class="stat">
                <h3>Usuarios activos</h3>
                <p>{{ $usuariosActivos }}</p>
            </div>

            <div class="stat">
                <h3>Usuarios inactivos</h3>
                <p>{{ $usuariosInactivos }}</p>
            </div>

            <div class="stat">
                <h3>Usuarios bloqueados</h3>
                <p>{{ $usuariosBloqueados }}</p>
            </div>
        </div>

        <div style="margin-top:30px;">
            <h3 style="margin-bottom:15px;">Accesos rápidos</h3>

            <div class="module-grid">
                @if(auth()->user()->rol === 'Administrador')
                    <div class="module-box">
                        <h3>Usuarios</h3>
                        <p>Módulo listo para gestionar usuarios del sistema.</p>
                        <a href="{{ route('usuarios.index') }}" class="btn btn-primary">Entrar</a>
                    </div>
                @endif

                @if(in_array(auth()->user()->rol, ['Administrador', 'Almacenero']))
                    <div class="module-box">
                        <h3>Técnicos</h3>
                        <p>Módulo para registrar y controlar el personal técnico.</p>
                        <a href="{{ route('tecnicos.index') }}" class="btn btn-success">Entrar</a>
                    </div>

                    <div class="module-box">
                        <h3>Categorías</h3>
                        <p>Módulo para clasificar materiales y organizar productos.</p>
                        <a href="{{ route('categorias.index') }}" class="btn btn-warning">Entrar</a>
                    </div>

                    <div class="module-box">
                        <h3>Productos</h3>
                        <p>Módulo para registrar materiales y controlar stock base del almacén.</p>
                        <a href="{{ route('productos.index') }}" class="btn btn-primary">Entrar</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection