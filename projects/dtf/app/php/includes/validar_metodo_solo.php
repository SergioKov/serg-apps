<?php

// ===============================================================
// 1. VALIDAR MÉTODO
// ===============================================================
//si los datos NO VIENEN desde el metodo permitido
if (!in_array($_SERVER['REQUEST_METHOD'], $arr_metodos, true)) {
    $respuesta = [
        'success' => false,
        'error' => 'Método de solicitud no permitido.',
        'dic_code' => 'd250'
    ];
    responderJSON($respuesta, 405);//405 - método no permitido.
}
// ===============================================================
// end - VALIDAR MÉTODO
// ===============================================================


// ===============================================================
// 2. OBTENER DATOS
// ===============================================================
// EN FICHEROS COMO 'obtener_datos_conceptos_all.php' U OTROS
// NO NECESITO OBTENER DATOS DESDE JS YA QUE MUESTRO TODOS LOS DATOS
// POR ENDE NO NECESITO OBTENER DATOS EN ESTE TROZO DE CÓDIGO. 
// ===============================================================
// end - 2. OBTENER DATOS
// ===============================================================

?>