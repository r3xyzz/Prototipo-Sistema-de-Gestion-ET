<?php
function setMensaje($texto, $tipo = 'success') {
    $_SESSION['mensaje'] = $texto;
    $_SESSION['mensaje_tipo'] = $tipo;
}

function formatoMoneda($valor) {
    return '$' . number_format((float)$valor, 0, ',', '.');
}

function formatoNumero($valor) {
    return number_format((float)$valor, 2, ',', '.');
}
