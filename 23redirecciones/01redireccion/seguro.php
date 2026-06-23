<?php
$destinosPermitidos = ['home.php', 'perfil.php'];
if (isset($_GET['next'])) {
    $destino = $_GET['next'];
} else {
    $destino = 'home.php';
}

if (in_array($destino, $destinosPermitidos)) {
    header("Location: $destino");
} else {
    header("Location: home.php");
}
exit;
?>

<!-- //como podemos protegernos de esto...? ->


