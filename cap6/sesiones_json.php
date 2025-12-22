<?php
function comprobar_sesion(int $timeout = 900): bool {
    session_start();

    // Si no hay usuario, la sesión no es válida
    if (!isset($_SESSION['usuario'])) {
        return false;
    }

    $ahora = time();

    // Si ha pasado el tiempo de inactividad, la sesión expira
    if (isset($_SESSION['ultima_actividad']) &&
        ($ahora - $_SESSION['ultima_actividad']) > $timeout) {
        return false;
    }

    // Se actualiza la última actividad
    $_SESSION['ultima_actividad'] = $ahora;
    return true;
}
