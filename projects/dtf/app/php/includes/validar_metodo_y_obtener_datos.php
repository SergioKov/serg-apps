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
//si los datos SÍ VIENEN desde el metodo permitido
//es lo mismo que => if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'GET'){
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener datos del cuerpo de la solicitud (en formato JSON)
    $jsonString = file_get_contents('php://input');//saco datos del cuerpo de la solicitud.
    
    // Decodificar JSON
    $datos = json_decode($jsonString, true);
    // debug_log_x($jsonString, 'jsonString');
    // echo_json_x($datos, 'datos');

    // Comprobar errores de decodificación y estructura
    if (!is_array($datos) || json_last_error() !== JSON_ERROR_NONE) {
        $respuesta = [
            'success' => false,
            'valorData' => 'no_tiene_datos',
            'error' => 'Los datos recibidos no son válidos.',
            'dic_code' => 'd251'
        ];
        responderJSON($respuesta, 400);//400 - Datos recibidos incorrectos 
    }
} else {
    $datos = $_GET;
}
// ===============================================================
// end - 2. OBTENER DATOS
// ===============================================================

?>