<?php
function comprobar_sesion($timeout = 900) {
    session_start();
    
    // Si no hay usuario, no hay sesión válida
    if (!isset($_SESSION['usuario'])) {
        return false;
    }

    $ahora = time();

    // Si existe marca de actividad y ha expirado -> cerrar sesión
    // 900 segundos = 15 minutos de inactividad
    if (isset($_SESSION['ultima_actividad']) && ($ahora - $_SESSION['ultima_actividad']) > $timeout) {
        session_destroy();
        return false;
    }

    // Actualiza la última actividad
    $_SESSION['ultima_actividad'] = $ahora;
    return true;
}
