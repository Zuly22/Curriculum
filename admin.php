<?php
include 'db.php';
include 'functions.php';

if (isset($_POST['eliminar_portafolio'])) {
    $id = $_POST['eliminar_id'];
    $nombre = $_POST['archivo_nombre'];
    $ruta = "uploads/" . $nombre;

   
    if (file_exists($ruta)) {
        unlink($ruta);
    }

    $conn->query("DELETE FROM portafolio WHERE id = $id");

    echo "<p>Archivo eliminado correctamente.</p>";
}


if (isset($_POST['guardar_cv'])) {
    $nombre = $_POST['nombre'];
    $titulo = $_POST['titulo'];
    $perfil = $_POST['perfil'];
    $experiencia = $_POST['experiencia'];
    $formacion = $_POST['formacion'];
    $conocimientos = $_POST['conocimientos'];
    $idiomas = $_POST['idiomas'];
    $info_adicional = $_POST['info_adicional'];
    $contacto = $_POST['contacto'];
    $color = $_POST['color'];

    $cv = obtenerCV($conn);
    $foto = $cv['foto']; 

 
    $foto_subida = guardarFoto("foto");
    if ($foto_subida) {
        $foto = $foto_subida;
    }

    $conn->query("UPDATE cv SET 
        nombre='$nombre', titulo='$titulo', perfil='$perfil',
        experiencia='$experiencia', formacion='$formacion',
        conocimientos='$conocimientos', idiomas='$idiomas',
        contacto='$contacto', info_adicional='$info_adicional',
        foto='$foto' WHERE id=1");

    $conn->query("UPDATE configuracion SET valor = '$color' WHERE nombre = 'color_principal'");
    header('Location: index.php');
    exit();
}

if (isset($_POST['subir_portafolio']) && isset($_FILES['archivo'])) {
    $nombreArchivo = basename($_FILES['archivo']['name']);
    $rutaDestino = "uploads/" . $nombreArchivo;
    if (move_uploaded_file($_FILES['archivo']['tmp_name'], $rutaDestino)) {
        $conn->query("INSERT INTO portafolio (archivo) VALUES ('$nombreArchivo')");
        echo "<p>Archivo subido correctamente.</p>";
    } else {
        echo "<p>Error al subir el archivo.</p>";
    }
}

$foto_subida = guardarFoto("foto");
if ($foto_subida) {
    $foto = $foto_subida;
}

$cv = obtenerCV($conn);
$color = obtenerColor($conn);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrar Currículum</title>
     <link rel="stylesheet" href="admin.css">
</head>
<body>
     <div class="admin-container">
    <h1>Panel de Administración</h1>
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="guardar_cv" value="1">
        <label>Nombre:</label><br>
        <input type="text" name="nombre" value="<?= $cv['nombre'] ?>"><br><br>

        <label>Título:</label><br>
        <input type="text" name="titulo" value="<?= $cv['titulo'] ?>"><br><br>

        <label>Perfil:</label><br>
        <textarea name="perfil" rows="4" cols="50"><?= $cv['perfil'] ?></textarea><br><br>

        <label>Experiencia:</label><br>
        <textarea name="experiencia" rows="4" cols="50"><?= $cv['experiencia'] ?></textarea><br><br>

        <label>Formación:</label><br>
        <textarea name="formacion" rows="4" cols="50"><?= $cv['formacion'] ?></textarea><br><br>

        <label>Conocimientos:</label><br>
        <textarea name="conocimientos" rows="4" cols="50"><?= $cv['conocimientos'] ?></textarea><br><br>

        <label>Idiomas:</label><br>
        <textarea name="idiomas" rows="2" cols="50"><?= $cv['idiomas'] ?></textarea><br><br>

        <label>Información Adicional:</label><br>
        <textarea name="info_adicional" rows="3" cols="50"><?= $cv['info_adicional'] ?></textarea><br><br>

        <label>Contacto:</label><br>
        <textarea name="contacto" rows="4" cols="50"><?= $cv['contacto'] ?></textarea><br><br>

        <label>Foto (selecciona una imagen):</label><br>
        <input type="file" name="foto"><br><br>
  
        <label>Color principal:</label><br>
        <input type="color" name="color" value="<?= $color ?>"><br><br>

        <button type="submit">Guardar Cambios</button>
    </form>

    <hr>
 
    <h2>Agregar archivo al Portafolio</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="file" name="archivo" required>
        <button type="submit" name="subir_portafolio">Subir archivo</button>
    </form>

  
    <h2>Archivos del Portafolio</h2>
    <ul>
        <?php foreach (obtenerPortafolio($conn) as $archivo): ?>
            <li>
                <a href="uploads/<?= $archivo['archivo'] ?>" target="_blank"><?= $archivo['archivo'] ?></a>
                <form method="post" action="admin.php" style="display:inline;">
                    <input type="hidden" name="eliminar_id" value="<?= $archivo['id'] ?>">
                    <input type="hidden" name="archivo_nombre" value="<?= $archivo['archivo'] ?>">
                    <button type="submit" name="eliminar_portafolio">Eliminar</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
 </div>
</body>
</html>

