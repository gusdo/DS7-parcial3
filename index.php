<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Principal</title>

    <style>
        body{
            font-family: Arial;
            background: #f4f6f9;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .container{
            background:white;
            padding:40px;
            border-radius:12px;
            box-shadow:0px 5px 20px rgba(0,0,0,0.1);
            text-align:center;
            width:350px;
        }

        h1{
            margin-bottom:25px;
            color:#333;
        }

        a{
            display:block;
            padding:12px;
            margin:10px 0;
            text-decoration:none;
            color:white;
            border-radius:8px;
            font-weight:bold;
        }

        .btn1{ background:#3498db; }
        .btn2{ background:#2ecc71; }
        .btn3{ background:#e67e22; }

        a:hover{
            opacity:0.85;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>📌 Sistema Colaboradores</h1>

    <a class="btn1" href="views/form_colaborador.php">
        ➕ Registrar Colaborador
    </a>

    <a class="btn2" href="views/form_perfil_laboral.php">
        💼 Perfil Laboral
    </a>

    <a class="btn3" href="views/reporte.php">
        📊 Reporte General
    </a>

</div>

</body>
</html>