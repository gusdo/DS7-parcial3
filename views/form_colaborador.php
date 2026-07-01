<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Colaborador</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #74b9ff, #a29bfe);
            margin:0;
            padding:0;
        }

        .container{
            width: 450px;
            margin: 50px auto;
            background: white;
            padding: 25px 30px;
            border-radius: 15px;
            box-shadow: 0px 10px 25px rgba(0,0,0,0.2);
        }

        h2{
            text-align:center;
            margin-bottom:20px;
            color:#2d3436;
        }

        label{
            font-size: 13px;
            font-weight: bold;
            color:#636e72;
        }

        input, select{
            width: 100%;
            padding: 10px;
            margin-top:5px;
            margin-bottom:15px;
            border:1px solid #dfe6e9;
            border-radius:8px;
            outline:none;
            transition: 0.3s;
        }

        input:focus, select:focus{
            border-color:#6c5ce7;
            box-shadow:0px 0px 5px rgba(108,92,231,0.4);
        }

        button{
            width:100%;
            padding:12px;
            background:#6c5ce7;
            border:none;
            color:white;
            font-weight:bold;
            border-radius:8px;
            cursor:pointer;
            transition:0.3s;
        }

        button:hover{
            background:#5a4bd6;
        }

        .row{
            display:flex;
            gap:10px;
        }

        .row input{
            width:100%;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>👤 Registro de Colaborador</h2>

    <form method="POST" action="../../index.php">

        <label>Identidad</label>
        <input name="identidad" placeholder="Ej: 8-123-456">

        <div class="row">
            <div>
                <label>Nombre</label>
                <input name="nombre" placeholder="Nombre">
            </div>

            <div>
                <label>Apellido</label>
                <input name="apellido" placeholder="Apellido">
            </div>
        </div>

        <label>Edad</label>
        <input name="edad" type="number" placeholder="Edad">

        <label>Sexo</label>
        <select name="sexo">
            <option value="">Seleccione</option>
            <option value="1">Hombre</option>
            <option value="2">Mujer</option>
        </select>

        <label>Tipo de Sangre</label>
        <select name="sangre">
            <option value="">Seleccione</option>
            <option value="1">O+</option>
            <option value="2">O-</option>
        </select>

        <label>Nacionalidad</label>
        <input name="nacionalidad" placeholder="Nacionalidad">

        <label>Ruta</label>
        <select name="ruta">
            <option value="1">Panamá Este</option>
            <option value="2">Panamá Oeste</option>
            <option value="3">Panamá Norte</option>
        </select>

        <label>Correo</label>
        <input name="correo" type="email" placeholder="correo@ejemplo.com">

        <label>Celular</label>
        <input name="celular" placeholder="Ej: 61234567">

        <button type="submit">💾 Guardar Colaborador</button>

    </form>

</div>

</body>
</html>