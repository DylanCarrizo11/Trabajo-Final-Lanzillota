<?php
include("conexion.php");

$mensaje = "";
$datosEncontrados = false;

/* valores que llenan el formulario */
$formData = [
    'numMateria' => '',
    'nombreMateria' => '',
    'tipoDoc' => '',
    'nroDoc' => '',
    'nombre' => '',
    'apellido' => '',
    'anioDivision' => ''
];

/* guardaremos los identificadores originales después del Buscar */
$originalMateria = '';
$originalUsuario = '';

/* BUSCAR DATOS */
if (isset($_POST['buscar'])) {

    $numMateria = trim($_POST['numMateria']);
    $nroDoc = trim($_POST['nroDoc']);

    $consultaMateria = mysqli_query($conexion, "SELECT * FROM materias WHERE id='$numMateria'");
    $consultaUsuario = mysqli_query($conexion, "SELECT * FROM usuarios WHERE usuario='$nroDoc'");

    if (mysqli_num_rows($consultaMateria) == 0 && mysqli_num_rows($consultaUsuario) == 0) {
        $mensaje = "No se encontró ni materia ni usuario.";
    } elseif (mysqli_num_rows($consultaMateria) == 0) {
        $mensaje = "Materia no encontrada.";
    } elseif (mysqli_num_rows($consultaUsuario) == 0) {
        $mensaje = "Usuario no encontrado.";
    } else {

        $materia = mysqli_fetch_assoc($consultaMateria);
        $usuario = mysqli_fetch_assoc($consultaUsuario);

        $formData = [
            'numMateria' => $materia['id'],
            'nombreMateria' => $materia['nombre'],
            'tipoDoc' => $usuario['tipoDoc'],
            'nroDoc' => $usuario['usuario'],
            'nombre' => $usuario['nombre'],
            'apellido' => $usuario['apellido'],
            'anioDivision' => $usuario['division']
        ];

        $originalMateria = $materia['id'];
        $originalUsuario  = $usuario['usuario'];

        $datosEncontrados = true;
    }
}


/* MODIFICAR DATOS */
if (isset($_POST['modificar'])) {

    $numMateria    = trim($_POST['numMateria']);
    $nombreMateria = trim($_POST['nombreMateria']);
    $tipoDoc       = trim($_POST['tipoDoc']);
    $nroDoc        = trim($_POST['nroDoc']);
    $nombre        = trim($_POST['nombre']);
    $apellido      = trim($_POST['apellido']);
    $anioDivision  = trim($_POST['anioDivision']);

    $origMat = $_POST['origMat'] ?? '';
    $origUsu = $_POST['origUsu'] ?? '';

    if (empty($origMat) || empty($origUsu)) {
        $mensaje = "Debe primero buscar un registro.";
    } elseif (
        empty($numMateria) || empty($nombreMateria) || empty($tipoDoc) ||
        empty($nroDoc) || empty($nombre) || empty($apellido) || empty($anioDivision)
    ) {
        $mensaje = "Complete todos los campos.";
    } else {

        /* VALIDAR DUPLICADOS */
        $existeMat = mysqli_query($conexion, "SELECT id FROM materias WHERE id='$numMateria' AND id<>'$origMat'");
        $existeUsu = mysqli_query($conexion, "SELECT usuario FROM usuarios WHERE usuario='$nroDoc' AND usuario<>'$origUsu'");

        if (mysqli_num_rows($existeMat) > 0) {
            $mensaje = "Ya existe una materia con ese número.";
        }
        elseif (mysqli_num_rows($existeUsu) > 0) {
            $mensaje = "Ya existe un usuario con ese DNI.";
        }
        else {

            /* CONFIRMAR EXISTENCIA ORIGINAL */
            $chkMat = mysqli_query($conexion, "SELECT id FROM materias WHERE id='$origMat'");
            $chkUsu = mysqli_query($conexion, "SELECT usuario FROM usuarios WHERE usuario='$origUsu'");

            if (mysqli_num_rows($chkMat) == 0) {
                $mensaje = "La materia original ya no existe.";
            } elseif (mysqli_num_rows($chkUsu) == 0) {
                $mensaje = "El usuario original ya no existe.";
            } else {

                $docente = "Prof. " . $apellido;

                /* UPDATE MATERIA (CAMBIA ID) */
                mysqli_query($conexion, "
                    UPDATE materias
                    SET id = '$numMateria',
                        nombre = '$nombreMateria',
                        docente = '$docente',
                        curso = '$anioDivision'
                    WHERE id = '$origMat'
                ");

                /* UPDATE USUARIO (CAMBIA DNI) */
                mysqli_query($conexion, "
                    UPDATE usuarios
                    SET usuario = '$nroDoc',
                        nombre = '$nombre',
                        apellido = '$apellido',
                        tipoDoc = '$tipoDoc',
                        division = '$anioDivision'
                    WHERE usuario = '$origUsu'
                ");

                /* REGISTRAR MODIFICACIÓN CON NUEVOS VALORES */
                mysqli_query($conexion, "
                    INSERT INTO acciones (tipo, materia_id, usuario_doc)
                    VALUES ('modificación', '$numMateria', '$nroDoc')
                ");

                $mensaje = "Datos modificados correctamente.";

                /* RECARGAR DATOS ACTUALIZADOS */
                $consultaMateria = mysqli_query($conexion, "SELECT * FROM materias WHERE id='$numMateria'");
                $consultaUsuario = mysqli_query($conexion, "SELECT * FROM usuarios WHERE usuario='$nroDoc'");

                if (mysqli_num_rows($consultaMateria) && mysqli_num_rows($consultaUsuario)) {

                    $materia = mysqli_fetch_assoc($consultaMateria);
                    $usuario = mysqli_fetch_assoc($consultaUsuario);

                    $formData = [
                        'numMateria' => $materia['id'],
                        'nombreMateria' => $materia['nombre'],
                        'tipoDoc' => $usuario['tipoDoc'],
                        'nroDoc' => $usuario['usuario'],
                        'nombre' => $usuario['nombre'],
                        'apellido' => $usuario['apellido'],
                        'anioDivision' => $usuario['division']
                    ];

                    $datosEncontrados = true;
                    $originalMateria = $numMateria;
                    $originalUsuario  = $nroDoc;
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Modificar Materia y Usuario</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/styles.css">
</head>
<body>

<?php include("navbar.php"); ?>


<div class="d-flex justify-content-center align-items-center fade-up" style="min-height:100vh;">

  
  <div class="p-4 shadow rounded main-card" style="max-width:800px;background:white">

    <h2 class="text-center text-danger mb-3">Modificar Materia y Usuario</h2>

    <?php if ($mensaje != "") { ?>
      <div class="alert alert-info"><?php echo $mensaje ?></div>
    <?php } ?>

    <form method="POST">

      <h5>Datos de la materia</h5>

      <div class="row">
        <div class="col-md-6">
          <label>Nro Materia</label>
          <input type="text" name="numMateria" value="<?= htmlspecialchars($formData['numMateria']) ?>" class="form-control">
        </div>
        <div class="col-md-6">
          <label>Nombre Materia</label>
          <input type="text" name="nombreMateria" value="<?= htmlspecialchars($formData['nombreMateria']) ?>" class="form-control">
        </div>
      </div>

      <hr>

      <h5>Datos usuario</h5>

      <div class="row">
        <div class="col-md-4">
          <label>Tipo Doc</label>
          <select name="tipoDoc" class="form-control">
            <option <?= $formData['tipoDoc']==""?'selected':'' ?>>Seleccione</option>
            <option <?= $formData['tipoDoc']=="DNI"?'selected':'' ?>>DNI</option>
            <option <?= $formData['tipoDoc']=="LC"?'selected':'' ?>>LC</option>
            <option <?= $formData['tipoDoc']=="LE"?'selected':'' ?>>LE</option>
          </select>
        </div>

        <div class="col-md-8">
          <label>Nro Documento</label>
          <input type="text" name="nroDoc" value="<?= htmlspecialchars($formData['nroDoc']) ?>" class="form-control">
        </div>

        <div class="col-md-6">
          <label>Nombre</label>
          <input type="text" name="nombre" value="<?= htmlspecialchars($formData['nombre']) ?>" class="form-control">
        </div>

        <div class="col-md-6">
          <label>Apellido</label>
          <input type="text" name="apellido" value="<?= htmlspecialchars($formData['apellido']) ?>" class="form-control">
        </div>

        <div class="col-12">
          <label>División</label>
          <input type="text" name="anioDivision" value="<?= htmlspecialchars($formData['anioDivision']) ?>" class="form-control">
        </div>
      </div>

      <input type="hidden" name="origMat" value="<?= htmlspecialchars($originalMateria) ?>">
      <input type="hidden" name="origUsu" value="<?= htmlspecialchars($originalUsuario) ?>">

      <br>

      <div class="d-flex justify-content-between">
        <button type="submit" name="buscar" class="btn btn-outline-info">Buscar datos</button>
        <button type="submit" name="modificar" class="btn btn-danger">Modificar</button>
      </div>

    </form>

  </div>
</div>

</body>
</html>

