<?php
include 'db.php';
include 'functions.php';
$cv = obtenerCV($conn);
$color = obtenerColor($conn);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Currículum Vitae</title>
  <link rel="stylesheet" href="style.css">
  <style>
  :root {
    --main-color: <?= $color ?>;
  }
</style>
</head>
<body>
  <div class="cv-container">
  <div class="left-panel">
      <?php
$fotoMostrada = $cv['foto'] ? $cv['foto'] : 'foto.webp';
?>
<img src="uploads/<?= $fotoMostrada ?>" alt="Foto" class="profile-pic">
      <h1>
        <?= $cv['nombre'] ?><br>
      </h1>
      <div class="tag"><?= $cv['titulo'] ?></div>

      <div class="left-section-title">CONTACTO</div>
      <ul>
        <?php foreach (explode("\n", $cv['contacto']) as $line): ?>
          <li><?= $line ?></li>
        <?php endforeach; ?>
      </ul>

      <div class="left-section-title">INFORMACIÓN ADICIONAL</div>
      <ul>
        <?php foreach (explode("\n", $cv['info_adicional']) as $line): ?>
          <li><?= $line ?></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div class="right-panel">
      <div class="admin-button-container">
      <a href="admin.php" class="admin-button">Administrar</a>
    </div>
      <div class="section">
        <div class="section-title">Mi Perfil</div>
        <div class="section-content">
          <p><?= nl2br($cv['perfil']) ?></p>
        </div>
      </div>
      <div class="section">
        <div class="section-title">Experiencia</div>
        <div class="section-content">
          <p><?= nl2br($cv['experiencia']) ?></p>
        </div>
      </div>
      <div class="section">
        <div class="section-title">Formación Académica</div>
        <div class="section-content">
          <p><?= nl2br($cv['formacion']) ?></p>
        </div>
      </div>
      <div class="section">
        <div class="section-title">Conocimientos</div>
        <div class="section-content">
          <p><?= nl2br($cv['conocimientos']) ?></p>
        </div>
      </div>
      <div class="section">
        <div class="section-title">Idiomas</div>
        <div class="section-content">
          <p><?= nl2br($cv['idiomas']) ?></p>
        </div>
      </div>
      <div class="section">
        <div class="section-title">Portafolio</div>
        <div class="section-content">
          <ul>
            <?php foreach (obtenerPortafolio($conn) as $archivo): ?>
              <li><a href="uploads/<?= $archivo['archivo'] ?>" target="_blank"><?= $archivo['archivo'] ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
