<?php
// redireccion.php?next=http://malicioso.com
$url = $_GET['next'];
header("Location: $url");
exit;
?>