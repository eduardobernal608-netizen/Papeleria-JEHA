<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Crear cuenta | Papelería JEHA
    </title>


    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }


        body {
            font-family: Arial, sans-serif;

            background:
                linear-gradient(
                    135deg,
                    #eef3f7,
                    #f8fafc
                );

            min-height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 20px;
        }


        .contenedor {
            width: 100%;
            max-width: 470px;
        }


        .marca {
            text-align: center;
            margin-bottom: 20px;
        }


        .logo {
            width: 70px;
            height: 70px;

            background: #173b57;
            color: white;

            margin: auto;

            border-radius: 20px;

            display: flex;
            justify-content: center;
            align-items: center;

            font-size: 34px;
            font-weight: bold;

            margin-bottom: 12px;
        }


        .marca h1 {
            color: #173b57;
            font-size: 28px;
        }


        .marca p {
            color: #6b7280;
            margin-top: 5px;
        }


        .registro-card {
            background: white;

            padding: 35px;

            border-radius: 18px;

            box-shadow:
                0 10px 35px
                rgba(0, 0, 0, .10);
        }


        .registro-card h2 {
            text-align: center;

            color: #1f2937;

            margin-bottom: 7px;
        }


        .subtitulo {
            text-align: center;

            color: #6b7280;

            margin-bottom: 28px;
        }


        .campo {
            margin-bottom: 18px;
        }


        .campo label {
            display: block;

            margin-bottom: 7px;

            font-weight: bold;

            color: #374151;
        }


        .campo input {
            width: 100%;

            padding: 12px 14px;

            border:
                1px solid
                #d1d5db;

            border-radius: 9px;

            font-size: 15px;

            outline: none;

            transition: .2s;
        }


        .campo input:focus {
            border-color: #173b57;

            box-shadow:
                0 0 0 3px
                rgba(23, 59, 87, .10);
        }


        .btn-registro {
            width: 100%;

            padding: 13px;

            border: none;

            border-radius: 9px;

            background: #c8942f;

            color: white;

            font-size: 16px;
            font-weight: bold;

            cursor: pointer;

            transition: .2s;
        }


        .btn-registro:hover {
            background: #ae7c22;
        }


        .login {
            text-align: center;

            margin-top: 24px;

            color: #6b7280;
        }


        .login a {
            color: #173b57;

            font-weight: bold;

            text-decoration: none;
        }


        .login a:hover {
            text-decoration: underline;
        }


        .alerta {
            padding: 12px 14px;

            border-radius: 9px;

            margin-bottom: 20px;

            font-size: 14px;
        }


        .error {
            background: #fee2e2;

            color: #991b1b;

            border:
                1px solid
                #fecaca;
        }


        .error ul {
            margin-left: 20px;
        }


        .nota {
            background: #eff6ff;

            border:
                1px solid
                #dbeafe;

            color: #475569;

            padding: 12px;

            border-radius: 9px;

            font-size: 13px;

            margin-bottom: 20px;
        }

    </style>

</head>


<body>


<div class="contenedor">


    <div class="marca">

        <div class="logo">
            J
        </div>


        <h1>
            Papelería JEHA
        </h1>


        <p>
            Crea tu cuenta
        </p>

    </div>


    <div class="registro-card">


        <h2>
            Registrarse
        </h2>


        <div class="subtitulo">
            Completa tus datos para crear una cuenta
        </div>


        <div class="nota">

            Al registrarte tendrás acceso como cliente.
            El administrador podrá modificar tu rol
            posteriormente si es necesario.

        </div>


        @if(session('error'))

            <div class="alerta error">

                {{ session('error') }}

            </div>

        @endif


        @if($errors->any())

            <div class="alerta error">

                <ul>

                    @foreach(
                        $errors->all()
                        as $error
                    )

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif


        <form
            method="POST"
            action="{{ route('registro.guardar') }}"
        >

            @csrf


            <div class="campo">

                <label>
                    Nombre completo
                </label>


                <input
                    type="text"
                    name="nombre"
                    value="{{ old('nombre') }}"
                    placeholder="Escribe tu nombre"
                    autocomplete="name"
                    autocapitalize="none"

                    oninput="
                        this.value =
                        this.value.toLocaleLowerCase('es-MX');
                    "

                    style="
                        text-transform: lowercase;
                    "

                    required
                >

            </div>


            <div class="campo">

                <label>
                    Correo electrónico
                </label>


                <input
                    type="email"
                    name="correo"
                    value="{{ old('correo') }}"
                    placeholder="correo@ejemplo.com"
                    autocomplete="email"
                    autocapitalize="none"

                    oninput="
                        this.value =
                        this.value.toLocaleLowerCase('es-MX');
                    "

                    style="
                        text-transform: lowercase;
                    "

                    required
                >

            </div>


            <div class="campo">

                <label>
                    Contraseña
                </label>


                <input
                    type="password"
                    name="password"
                    placeholder="Mínimo 6 caracteres"
                    autocomplete="new-password"
                    required
                >

            </div>


            <div class="campo">

                <label>
                    Confirmar contraseña
                </label>


                <input
                    type="password"
                    name="password_confirmation"
                    placeholder="Repite tu contraseña"
                    autocomplete="new-password"
                    required
                >

            </div>


            <button
                type="submit"
                class="btn-registro"
            >

                Crear cuenta

            </button>

        </form>


        <div class="login">

            ¿Ya tienes una cuenta?

            <a href="{{ route('login') }}">

                Iniciar sesión

            </a>

        </div>


    </div>

</div>


</body>

</html>