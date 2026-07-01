<?php
$data = $data ?? [];
?>

<style>
body{
    font-family: Arial, sans-serif;
    background:#f4f6f9;
    margin:0;
    padding:20px;
}

.container{
    max-width:1200px;
    margin:auto;
}

h2{
    text-align:center;
    margin-bottom:20px;
    color:#2d3436;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    box-shadow:0px 5px 15px rgba(0,0,0,0.1);
    border-radius:10px;
    overflow:hidden;
}

th{
    background:#2d3436;
    color:white;
    padding:12px;
    text-align:left;
    font-size:14px;
}

td{
    padding:10px;
    border-bottom:1px solid #ecf0f1;
    font-size:13px;
}

tr:hover{
    background:#f1f2f6;
}

.badge-valid{
    background:#2ecc71;
    color:white;
    padding:5px 10px;
    border-radius:6px;
    font-size:12px;
}

.badge-invalid{
    background:#e74c3c;
    color:white;
    padding:5px 10px;
    border-radius:6px;
    font-size:12px;
}

.actions{
    margin-top:15px;
    text-align:right;
}

.btn{
    display:inline-block;
    padding:10px 15px;
    background:#0984e3;
    color:white;
    text-decoration:none;
    border-radius:8px;
    font-weight:bold;
}

.btn:hover{
    background:#0866c2;
}
</style>

<div class="container">

<h2>📊 Reporte de Colaboradores</h2>

<table>

<tr>
    <th>ID</th>
    <th>Identidad</th>
    <th>Nombre</th>
    <th>Apellido</th>
    <th>Salario</th>
    <th>Fecha Inicio</th>
    <th>Fecha Fin</th>
    <th>Estado Firma</th>
</tr>

<?php foreach ($data as $row): ?>

<?php
$hash_calculado = hash('sha256',
    $row['salario'].$row['id'].$row['fecha_inicio']
);

$valido = ($hash_calculado === $row['firma']);
?>

<tr style="background-color: <?= $valido ? '#eafaf1' : '#fdecea' ?>">

    <td><?= $row['id'] ?></td>
    <td><?= $row['identidad'] ?></td>
    <td><?= $row['nombre'] ?></td>
    <td><?= $row['apellido'] ?></td>
    <td>$<?= number_format($row['salario'], 2) ?></td>
    <td><?= $row['fecha_inicio'] ?></td>
    <td><?= $row['fecha_fin'] ?? '-' ?></td>

    <td>
        <?= $valido 
            ? '<span class="badge-valid">🟢 VÁLIDO</span>' 
            : '<span class="badge-invalid">🔴 ALTERADO</span>' 
        ?>
    </td>

</tr>

<?php endforeach; ?>

</table>

<div class="actions">
    <a class="btn" href="../controllers/ReporteController.php?export=excel">
        ⬇ Exportar a Excel
    </a>
</div>

</div>