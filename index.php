<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Identificador de Comentarios</title>

    <!-- ICONOS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;

            /* AQUI CAMBIAS TU IMAGEN */
            background-image:url('imajenes/fondo.jpg');

            background-size:cover;
            background-position:center;
            background-repeat:no-repeat;
            overflow:hidden;
        }

        /* OSCURECER EL FONDO */
        body::before{
            content:"";
            position:absolute;
            width:100%;
            height:100%;
            background:rgba(0,0,0,0.45);
        }

        .login-box{
            position:relative;
            width:400px;
            padding:40px;
            background:rgba(255,255,255,0.12);
            backdrop-filter: blur(10px);
            border-radius:20px;
            border:1px solid rgba(255,255,255,0.2);
            color:white;
            text-align:center;
            box-shadow:0 10px 30px rgba(0,0,0,0.4);
        }

        .login-box h1{
            margin-bottom:10px;
            font-size:34px;
            color:white;
        }

        .login-box p{
            margin-bottom:30px;
            color:#f1f1f1;
        }

        .input-box{
            position:relative;
            margin-bottom:25px;
        }

        .input-box input{
            width:100%;
            padding:15px 45px;
            border:none;
            outline:none;
            border-radius:10px;
            background:rgba(255,255,255,0.2);
            color:white;
            font-size:16px;
        }

        .input-box input::placeholder{
            color:#eee;
        }

        .input-box i{
            position:absolute;
            top:50%;
            transform:translateY(-50%);
            color:white;
            font-size:18px;
        }

        .input-box .fa-user{
            left:15px;
        }

        .input-box .fa-lock{
            left:15px;
        }

        .btn{
            width:100%;
            padding:15px;
            border:none;
            border-radius:10px;
            background:#0d6efd;
            color:white;
            font-size:17px;
            cursor:pointer;
            transition:0.3s;
            font-weight:bold;
            margin-top:10px;
        }

        .btn:hover{
            background:#084298;
        }

    </style>
</head>

<body>

    <div class="login-box">

        <h1>IDENTIFICADOR DE COMENTARIOS</h1>

        <p>Sistema de acceso turístico y hotelero</p>

        <form action="" method="POST">

            <div class="input-box">
                <i class="fa-solid fa-user"></i>
                <input type="text" name="usuario" placeholder="Usuario" required>
            </div>

            <div class="input-box">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password" placeholder="Contraseña" required>
            </div>

            <button type="submit" class="btn">
                Iniciar Sesión
            </button>

        </form>

        <!-- BOTON INGRESO LIBRE -->
        <a href="inicio.php">
            <button class="btn">
                Ingreso Libre
            </button>
        </a>

    </div>

</body>
</html>
