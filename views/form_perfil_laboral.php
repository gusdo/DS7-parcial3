<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfil Laboral</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #74b9ff, #55efc4);
            margin:0;
            padding:0;
        }

        .container{
            width: 500px;
            margin: 50px auto;
            background: white;
            padding: 25px 30px;
            border-radius: 15px;
            box-shadow: 0px 10px 25px rgba(0,0,0,0.2);
        }

        h2{
            text-align:center;
            color:#2d3436;
            margin-bottom:20px;
        }

        label{
            font-size: 13px;
            font-weight: bold;
            color:#636e72;
        }

        input, select{
            width:100%;
            padding:10px;
            margin-top:5px;
            margin-bottom:15px;
            border:1px solid #dfe6e9;
            border-radius:8px;
            outline:none;
            transition:0.3s;
        }

        input:focus, select:focus{
            border-color:#00b894;
            box-shadow:0px 0px 5px rgba(0,184,148,0.4);
        }

        button{
            width:100%;
            padding:12px;
            background:#00b894;
            border:none;
            color:white;
            font-weight:bold;
            border-radius:8px;
            cursor:pointer;
            transition:0.3s;
        }

        button:hover{
            background:#019875;
        }

        .row{
            display:flex;
            gap:10px;
        }

        .row div{
            width:100%;
        }

        .badge{
            display:inline-block;
            padding:4px 8px;
            font-size:12px;
            border-radius:5px;
            background:#dfe6e9;
            margin-bottom:10px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>💼 Perfil Laboral</h2>

    <form method="POST" action="../../index.php?perfil=1">

        <label>ID Colaborador</label>
        <input name="colaborador_id" placeholder="Ej: 1023">

        <label>Salario</label>
        <input name="salario" placeholder="Ej: 800.00">

        <div class="row">

            <div>
                <label>Fecha Inicio</label>
                <input type="date" name="fecha_inicio">
            </div>

            <div>
                <label>Fecha Fin</label>
                <input type="date" name="fecha_fin">
            </div>

        </div>

        <label>Ocupación</label>
        <select name="ocupacion_id">
            <option value="">Seleccione ocupación</option>
            <option value="1">Abogado</option>
            <option value="2">Ingeniero</option>
        </select>

        <label>Tipo de Empleado</label>
        <select name="tipo_empleado_id">
            <option value="">Seleccione tipo</option>
            <option value="7">Permanente</option>
            <option value="1">Eventual</option>
        </select>

        <label>Motivo de Baja</label>
        <select name="motivo_baja">
            <option value="">Activo (sin baja)</option>
            <option value="2">Renuncia</option>
            <option value="6">Fin de contrato</option>
        </select>

        <button type="submit">💾 Guardar Perfil Laboral</button>

    </form>

</div>

</body>
</html>