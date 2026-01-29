<?php
function comprobar_sesion(int $timeout = .5) {
session_start();

if (!isset($_SESSION['usuario'])) {
return false;
}
$ahora = time();

if (isset($_SESSION['ultima_actividad']) && ($ahora -$_SESSION['ultima_actividad']) > $timeout) {
return false;
}

$_SESSION['ultima_actividad'] = $ahora;
return true;
}
