<?php
include("conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $numMateria    = $_POST['numMateria'];
    $nombreMateria = $_POST['nombreMateria'];
    $tipoDoc       = $_POST['tipoDoc'];
    $nroDoc        = $_POST['nroDoc'];
    $nombre        = $_POST['nombre'];
    $apellido      = $_POST['apellido'];
    $anioDivision  = $_POST['anioDivision'];

    /** VALIDACIONES **/
    if (
        empty($numMateria) || empty($nombreMateria) || empty($tipoDoc) ||
        empty($nroDoc) || empty($nombre) || empty($apellido) || empty($anioDivision)
    ) {
        $mensaje = "Complete todos los campos obligatorios.";
    } 
    elseif (!preg_match('/^\d{1,3}$/', $numMateria)) {
        $mensaje = "Número de materia inválido.";
    } 
    elseif (!preg_match('/^[A-Za-z\s]{1,50}$/', $nombreMateria)) {
        $mensaje = "Nombre de materia inválido.";
    } 
    elseif (!preg_match('/^\d{1,10}$/', $nroDoc)) {
        $mensaje = "Número de documento inválido.";
    } 
    else {

        /** VERIFICAR MATERIA **/
        $verificarMat = "SELECT id FROM materias WHERE id='$numMateria'";
        $resultadoMat = mysqli_query($conexion, $verificarMat);

        if (mysqli_num_rows($resultadoMat) > 0) {

            $mensaje = "Ese número de materia ya existe.";

        } else {

            $docente = "Prof. " . $apellido;

            /** INSERT MATERIA CON ID MANUAL **/
            $sqlMateria = "INSERT INTO materias (id, nombre, docente, curso)
                           VALUES ('$numMateria', '$nombreMateria', '$docente', '$anioDivision')";

            if (mysqli_query($conexion, $sqlMateria)) {

                /** VERIFICAR SI USUARIO EXISTE **/
                $verificarUsu = "SELECT usuario FROM usuarios WHERE usuario='$nroDoc'";
                $resultadoUsu = mysqli_query($conexion, $verificarUsu);

                if (mysqli_num_rows($resultadoUsu) == 0) {

                    /** INSERT USUARIO **/
                    $sqlUsuario = "INSERT INTO usuarios (tipoDoc, usuario, nombre, apellido, division, clave)
                                   VALUES ('$tipoDoc', '$nroDoc', '$nombre', '$apellido', '$anioDivision', '1234')";
                    mysqli_query($conexion, $sqlUsuario);
                }

                /** REGISTRO ACCIÓN (USAMOS EL ID REAL) **/
                $sqlAccion = "INSERT INTO acciones (tipo, materia_id, usuario_doc)
                              VALUES ('alta', '$numMateria', '$nroDoc')";
                mysqli_query($conexion, $sqlAccion);

                $mensaje = "Materia cargada correctamente y usuario verificado.";
            }
            else {
                $mensaje = "Error al guardar la materia: " . mysqli_error($conexion);
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alta de Materia y Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body class="d-flex flex-column min-vh-100 fade-slide">

    <?php include("navbar.php"); ?>

    <div class="flex-grow-1 d-flex align-items-center justify-content-center p-4 fade-slide">

        <div class="main-card p-5 shadow rounded bg-white fade-slide">

            <h2 class="text-center text-danger mb-4 fade-slide">Alta de Materia con Usuario</h2>

            <?php if (!empty($mensaje)) { ?>
                <div class="alert alert-info fade-slide"><?= $mensaje ?></div>
            <?php } ?>

            <form method="POST" class="fade-slide">

                <h5 class="mb-3">Datos de la materia</h5>

                <div class="row g-3">
                    <div class="col-md-6 fade-slide">
                        <label>Número de Materia</label>
                        <input type="text" name="numMateria" class="form-control" maxlength="3">
                    </div>

                    <div class="col-md-6 fade-slide">
                        <label>Nombre Materia</label>
                        <input type="text" name="nombreMateria" class="form-control" maxlength="50">
                    </div>
                </div>

                <hr>

                <h5 class="mb-3">Datos del usuario</h5>

                <div class="row g-3">

                    <div class="col-md-4 fade-slide">
                        <label>Tipo doc</label>
                        <select name="tipoDoc" class="form-control">
                            <option>DNI</option>
                            <option>LC</option>
                            <option>LE</option>
                        </select>
                    </div>

                    <div class="col-md-8 fade-slide">
                        <label>Número doc</label>
                        <input type="text" name="nroDoc" class="form-control" maxlength="10">
                    </div>

                    <div class="col-md-6 fade-slide">
                        <label>Nombre</label>
                        <input type="text" name="nombre" class="form-control">
                    </div>

                    <div class="col-md-6 fade-slide">
                        <label>Apellido</label>
                        <input type="text" name="apellido" class="form-control">
                    </div>

                    <div class="col-12 fade-slide">
                        <label>Año - División</label>
                        <input type="text" name="anioDivision" class="form-control">
                    </div>

                </div>

                <br>

                <div class="d-flex justify-content-between fade-slide">
                    <button type="submit" class="btn btn-danger px-4">Dar de Alta</button>
                    <button type="reset" class="btn btn-secondary px-4">Borrar</button>
                </div>

            </form>

        </div>
    </div>

</body>
</html>
