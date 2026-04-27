<!DOCTYPE html>
<html lang="es" class="vh-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" href="{{ asset('icons/iconN.png') }}" type="image/x-icon">
    <title>Sistema Nexa-Money</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
   <!--  <style>
        /* Fondo degradado */
        .container-fluid {
            background: linear-gradient(to right, #191520, #2b213b, #30625B);
        }
    </style> -->
</head>
<body class="vh-100">
    <div class="container-fluid h-100">
        <div class="row h-100">

            <div class="col-md-4 d-none d-md-block p-0" style="position: relative;">
                <img src="{{ asset('images/erpuno.png') }}" class="img-fluid" style="width: 450px; height: 616px;" alt="Image">
                <img src="{{ asset('images/logosi.png') }}" alt="Logo Nexa Blanco" style="position: absolute; bottom: 10px; left: 50%; transform: translateX(-50%); width: 100px; height: auto;">
            </div>

            <div class="col-md-8 col-sm-12 d-flex flex-column justify-content-center align-items-center custom-background" style="margin-top: -100px;">
                <h3 class="header-text" style="color: white; width: 220px; text-align: center; font-weight: 100">Sistema Integrado de Gestión de </h3>
                <h2><span class="bold-text" style="font-weight: 700; color: white;">Inventario</span></h2>
                <div class="card">
                    <div class="card-body" style="height: 340px;text-align: center; width: 300px; background-color: #D4D9DB;">
                        <img style="height: 60px;" src="{{ asset('images/logosi.png') }}" alt="">
                        <h5 style="margin-top: 10px;" class="card-title text-center">Bienvenido</h5>
                        <form method="POST" action="#">
                            {{ csrf_field() }}
                            <div class="form-group row mx-auto">
                                {{-- <label for="login" class="col-sm-4 col-form-label text-md-right">
                                    {{ __('Username or Email') }}
                                </label> --}}
                                <div class="input-group" style="width: 250px;">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-user"></i></span>
                                    </div>
                                    <input id="login" type="text"
                                        class="form-control{{ $errors->has('username') || $errors->has('email') ? ' is-invalid' : '' }}"
                                        name="login" value="{{ old('username') ?: old('email') }}" placeholder="Usuario" required autofocus>
                                </div>
                            </div>
                            <div class="form-group row mx-auto">
                                {{-- <label for="password" class="col-md-4 col-form-label text-md-right">{{ __('Password') }}</label> --}}
                                <div class="input-group" style="width: 250px;">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    </div>
                                    <input id="password" type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" placeholder="Contraseña" required>
                                </div>
                            </div>     
                            <div class="form-group custom-control custom-checkbox mx-auto">
                                <input type="checkbox" class="custom-control-input" id="remember_me" name="remember">
                                <label class="custom-control-label" for="remember_me" style="color: #007E70;">Recordar Contraseña</label>
                            </div>
                            {{-- <div class="form-group">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    </div>
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Contraseña" required autocomplete="current-password">
                                </div>
                            </div> --}}
                            <button style="margin-bottom: 10px;" type="submit" class="btn btn-primary btn-block btn-large">Ingresar</button>
                            <button type="margin-bottom: 10px;" class="btn btn-create">Crear Usuario</button>
                            @if ($errors->has('username') || $errors->has('email')||$errors->has('password'))
                                <span class="invalid-feedback">
                                    <strong>Usuario o Contraseña incorrecto</strong>
                                </span>
                            @endif
                        </form>
                
                        {{-- <div class="remember">
                            <div class="first">
                                @if (Route::has('password.request'))
                                <a class="underline text-sm text-gray-600 hover:text-gray-900" href="#">
                                <!-- <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('password.request') }}"> -->
                                    {{ __('¿Olvidó una contraseña?') }}
                                </a>
                                @endif
                            </div>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
