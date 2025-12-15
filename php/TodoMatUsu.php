<?php
include("conexion.php");

/** CONSULTA LISTADO ACTUAL **/
$consulta = "
SELECT 
    m.id AS materia_id,
    m.nombre AS materia_nombre,
    m.docente,
    u.tipoDoc,
    u.usuario,
    u.nombre AS usuario_nombre,
    u.apellido,
    u.division
FROM materias m
JOIN usuarios u ON u.division = m.curso
ORDER BY m.id
";

$resultado = mysqli_query($conexion, $consulta);
?>

<!DOCTYPE html>
<html>
<head>
<title>Listado Actual</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../css/styles.css">
</head>
<body>

<?php include("navbar.php"); ?>


<div class="d-flex justify-content-center align-items-center fade-up" style="min-height:100vh;">

  
  <div class="p-4 rounded shadow-lg main-card" style="max-width:1000px;background:white">

    <h2 class="text-center text-danger">Listado Actual de Materias y Usuarios</h2>

    <div class="table-responsive mt-4">

      <table class="table table-bordered table-hover">
        <thead class="table-danger text-center">
          <tr>
              <th>N° Materia</th>
              <th>Nombre Materia</th>
              <th>Tipo Doc</th>
              <th>N° Doc</th>
              <th>Nombre</th>
              <th>Apellido</th>
              <th>Año - División</th>
          </tr>
        </thead>

        <tbody>

        <?php while ($fila = mysqli_fetch_assoc($resultado)) { ?>
        <tr>
            <td><?= $fila['materia_id'] ?></td>
            <td><?= $fila['materia_nombre'] ?></td>
            <td><?= $fila['tipoDoc'] ?></td>
            <td><?= $fila['usuario'] ?></td>
            <td><?= $fila['usuario_nombre'] ?></td>
            <td><?= $fila['apellido'] ?></td>
            <td><?= $fila['division'] ?></td>
        </tr>
        <?php } ?>

        </tbody>
      </table>

    </div>

  </div>
</div>

</body>
</html>
