<!DOCTYPE html>
<html>
<head>
    <title>Colaboradores</title>
    <style>
        body { font-family: Arial; background:#f2f2f2; }
        form { width: 400px; margin: auto; background:white; padding:20px; border-radius:10px; }
        input, select { width:100%; padding:8px; margin:5px 0; }
        button { background:green; color:white; padding:10px; width:100%; }
    </style>
</head>
<body>

<h2 style="text-align:center;">Registro de Colaborador</h2>

<form method="POST" action="../../index.php">

    <input name="identidad" placeholder="Identidad">
    <input name="nombre" placeholder="Nombre">
    <input name="apellido" placeholder="Apellido">
    <input name="edad" type="number" placeholder="Edad">

    <select name="sexo">
        <option value="1">Hombre</option>
        <option value="2">Mujer</option>
    </select>

    <select name="sangre">
        <option value="1">O+</option>
        <option value="2">O-</option>
    </select>

    <input name="nacionalidad" placeholder="Nacionalidad">

    <select name="ruta">
        <option value="1">Panamá Este</option>
        <option value="2">Panamá Oeste</option>
        <option value="3">Panamá Norte</option>
    </select>

    <input name="correo" placeholder="Correo">
    <input name="celular" placeholder="Celular">

    <button type="submit">Guardar</button>

</form>

</body>
</html>