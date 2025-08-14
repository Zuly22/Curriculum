<?php
function obtenerCV($conn) {
    $sql = "SELECT * FROM cv WHERE id = 1";
    $result = $conn->query($sql);
    return $result->fetch_assoc();
}

function obtenerColor($conn) {
    $sql = "SELECT valor FROM configuracion WHERE nombre = 'color_principal'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    return $row ? $row['valor'] : '#00699e';
}

function obtenerPortafolio($conn) {
    $sql = "SELECT * FROM portafolio";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

function guardarFoto($campo, $directorio = "uploads") {
    if (isset($_FILES[$campo]) && $_FILES[$campo]['error'] === UPLOAD_ERR_OK) {
        $nombre = basename($_FILES[$campo]['name']);
        $ruta = $directorio . "/" . $nombre;
        if (move_uploaded_file($_FILES[$campo]['tmp_name'], $ruta)) {
            return $nombre; 
        }
    }
    return null; 
}

?>




