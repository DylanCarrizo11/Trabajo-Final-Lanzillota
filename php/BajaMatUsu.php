<?php
include("conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $numMateria    = trim($_POST['numMateria']);
    $nombreMateria = trim($_POST['nombreMateria']);
    $tipoDoc       = trim($_POST['tipoDoc']);
    $nroDoc        = trim($_POST['nroDoc']);
    $nombre        = trim($_POST['nombre']);
    $apellido      = trim($_POST['apellido']);
    $anioDivision  = trim($_POST['anioDivision']);

    if (
        empty($numMateria) && empty($nroDoc)
    ) {
        $mensaje = "Debe ingresar al menos N° de materia o N° de documento.";
    } else {

        // Verif materia
        $resultadoMat = !empty($numMateria)
            ? mysqli_query($conexion, "SELECT id FROM materias WHERE id='$numMateria'")
            : false;

        // Verif usuario
        $resultadoUsu = !empty($nroDoc)
            ? mysqli_query($conexion, "SELECT usuario FROM usuarios WHERE usuario='$nroDoc'")
            : false;

        $existeMateria = $resultadoMat && mysqli_num_rows($resultadoMat) > 0;
        $existeUsuario = $resultadoUsu && mysqli_num_rows($resultadoUsu) > 0;

        if (!$existeMateria && !$existeUsuario) {

            $mensaje = "No existe la materia o el usuario.";

        } else {

            // Registrar acción previa
            $mat = $existeMateria ? "'$numMateria'" : "NULL";
            $doc = $existeUsuario ? "'$nroDoc'" : "NULL";

            mysqli_query($conexion, "
                INSERT INTO acciones (tipo, materia_id, usuario_doc)
                VALUES ('baja', $mat, $doc)
            ");

            // Eliminar acciones relacionadas
            if ($existeMateria) {
                mysqli_query($conexion, "DELETE FROM acciones WHERE materia_id='$numMateria'");
            }

            if ($existeUsuario) {
                mysqli_query($conexion, "DELETE FROM acciones WHERE usuario_doc='$nroDoc'");
            }

            // Eliminar registros principales
            if ($existeMateria) {
                mysqli_query($conexion, "DELETE FROM materias WHERE id='$numMateria'");
            }

            if ($existeUsuario) {
                mysqli_query($conexion, "DELETE FROM usuarios WHERE usuario='$nroDoc'");
            }

            $mensaje = "Baja realizada correctamente.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Baja de Materia y Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body class="d-flex flex-column min-vh-100">

<?php include("navbar.php"); ?>

<div class="flex-grow-1 d-flex align-items-center justify-content-center p-4 fade-slide">

<div class="p-4 rounded shadow-lg bg-white main-card" style="max-width:800px; width:100%;">

<h2 class="text-center text-danger mb-4">Baja de Materia y Usuario</h2>

<?php if (!empty($mensaje)) { ?>
    <div class="alert alert-warning fade-slide"><?= $mensaje ?></div>
<?php } ?>

<form method="POST" class="fade-slide">

<h5 class="fw-bold mb-2">Datos de la materia</h5>
<div class="row">
    <div class="col-md-6 mb-3">
        <label>Número de Materia</label>
        <input type="text" name="numMateria" class="form-control" maxlength="3">
    </div>

    <div class="col-md-6 mb-3">
        <label>Nombre Materia</label>
        <input type="text" name="nombreMateria" class="form-control" maxlength="50">
    </div>
</div>

<hr>

<h5 class="fw-bold mb-2">Datos del usuario</h5>
<div class="row">
    <div class="col-md-4 mb-3">
        <label>Tipo doc</label>
        <select name="tipoDoc" class="form-control">
            <option>DNI</option>
            <option>LC</option>
            <option>LE</option>
        </select>
    </div>

    <div class="col-md-8 mb-3">
        <label>Número doc</label>
        <input type="text" name="nroDoc" class="form-control" maxlength="10">
    </div>

    <div class="col-md-6 mb-3">
        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control">
    </div>

    <div class="col-md-6 mb-3">
        <label>Apellido</label>
        <input type="text" name="apellido" class="form-control">
    </div>

    <div class="col-12 mb-3">
        <label>Año - División</label>
        <input type="text" name="anioDivision" class="form-control">
    </div>
</div>

<div class="d-flex justify-content-between mt-4">
    <button type="submit" class="btn btn-danger">Dar de Baja</button>
    <button type="reset" class="btn btn-secondary">Borrar</button>
</div>

</form>
</div>
</div>
</body>
</html>