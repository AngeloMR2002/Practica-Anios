<?php
$inicio = 2000;
$fin = 2100;
$bisiestos = [];

for ($anio = $inicio; $anio <= $fin; $anio++) {
    if (($anio % 4 === 0 && $anio % 100 !== 0) || ($anio % 400 === 0)) {
        $bisiestos[] = $anio;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Años bisiestos (2000 - 2100)</title>
</head>
<body>
  <h1>Años bisiestos del <?= $inicio ?> al <?= $fin ?></h1>
  <p><strong>Total encontrados:</strong> <?= count($bisiestos) ?></p>
  <ul>
    <?php foreach ($bisiestos as $anio): ?>
      <li><?= $anio ?></li>
    <?php endforeach; ?>
  </ul>
</body>
</html>