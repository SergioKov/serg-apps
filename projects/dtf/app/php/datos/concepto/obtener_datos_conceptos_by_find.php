<?php
$niveles_para_subir = '../../';

include($niveles_para_subir . 'includes/config.php');
session_start();//importante para ver al usuario logueado
include($niveles_para_subir . 'functions.php');
include($niveles_para_subir . 'includes/connect_db.php');
include($niveles_para_subir . 'includes/validar_metodo_y_obtener_datos.php');


//HACER PRUEBAS...
if(FALSE){
    $respuesta = [
        'HACIENDO_PRUEBAS' => 'DESCOMENTAR EN PROD',
        'success' => false,
        'valorCampo' => 'no_tiene_datos',
        'error' => 'No hay todos los parametros necesarios.',
        'dic_code' => 'd251'
    ];
    responderJSON($respuesta);
}


// ===========================================================
// start - 1. Declarar datos recibidos
// ===========================================================
//aquí no hace falta $conn->real_escape_string() porque uso consulta preparada con bind_param()
$words_input = $datos['words_input'];
$modo = $datos['modo'];
$buscar_en = $datos['buscar_en'];
$filtro = $datos['filtro'] ?? [];

$params = [];
$types  = "";
$arr_campos = [];
// ===========================================================
// end - 1. Declarar datos recibidos
// ===========================================================
//echo_json_x($datos, 'datos');


switch ($buscar_en) {
    case '1'://Todos los campos por defecto disponibles (rápido)
    default:
        //'c.concepto_search' -> campo optimizado para busquedas con indice fulltext 
        $arr_campos = ['c.id_concepto', 'c.tipo_concepto', 'c.tipo_uso', 'c.nombre', 'c.comentario'];
        break;

    case '2'://Todos los campos disponibles (lento)
        $arr_campos = ['c.id_concepto', 'c.tipo_concepto', 'c.tipo_uso', 'c.nombre', 'c.comentario', ];
        break;
    
    case '3'://Todos los campos de texto disponibles
        $arr_campos = ['c.nombre', 'c.comentario'];
        break;

    case '4'://Todos los campos de números disponibles
        $arr_campos = ['c.id_concepto'];
        break;

    case '5'://Sólo el identificador de concepto
        $arr_campos = ['c.id_concepto'];
        break;

    case '6'://Sólo el nombre
        $arr_campos = ['c.nombre'];
        break;

    case '7'://Sólo el comentario
        $arr_campos = ['c.comentario'];
        break;
}


//=======================================================================================//
// start - construir $where con $filtro
//=======================================================================================//
$campos_permitidos = [
    'id_concepto'           => 'c.id_concepto',
    'id_concepto_padre'     => 'c.id_concepto_padre',
    'tipo_concepto'         => 'c.tipo_concepto',
    'tipo_uso'              => 'c.tipo_uso',
    'nombre'                => 'c.nombre',
    'comentario'            => 'c.comentario',
    'orden'                 => 'c.orden',
    'activo'                => 'c.activo',
    'is_deleted'            => 'c.is_deleted',
];

$filtro_validado = [];

foreach ($filtro as $campo => $valor) {
    if (isset($campos_permitidos[$campo])) {
        $filtro_validado[$campos_permitidos[$campo]] = $valor;
    }
}

// Buscar "Jesús Pedro" en varios campos
// si words_input es vacio -> se evita construccion de where y where es ''
// si hay filtro -> se construye el where con sus campos a filtrar
$where = buildWhere($modo, $words_input, $arr_campos, $params, $types, $filtro_validado);

// Si no hay búsqueda ni filtros, evitar WHERE vacío
if ($where === '') {
    $where = '1=1';
}
//=======================================================================================//
// end - construir $where con $filtro
//=======================================================================================//



// ===============================================================
// 4. EJECUTAR CONSULTA
// ===============================================================
$http_code = 200;//respuesta correcta por defecto. luego se reasigna si hay errores.


try {
    
    //consulata con $where formado antes
    $sql_init = "SELECT 
                    c.id_concepto,
                    c.id_concepto_padre,

                    c.tipo_concepto,
                    c.tipo_uso,
                    c.nombre, 
                    c.comentario, 

                    c.created_at, 
                    c.updated_at
                    
                FROM conceptos c
                
                WHERE $where
                ORDER BY c.id_concepto DESC, c.nombre, c.comentario
    ";


    // ===========================================================
    // start - ver la consulta “final” (sólo para debug, no ejecutar así en producción):
    // ===========================================================
    $finalSQL = '';//por defecto, para no modificar la variable $respuesta
    if(TRUE){//para debuguear -> TRUE, para no debuguear y producción -> FALSE 
        $finalSQL = $sql_init;
        foreach ($params as $p) {
            $safe = "'" . $p . "'";
            $pos = strpos($finalSQL, "?");
            if ($pos !== false) {
                $finalSQL = substr_replace($finalSQL, $safe, $pos, 1);
            }
        }
        //IMPORTANTE! Normalizar Windows/Mac/Linux (debe estar con bind_param())
        //quito todos los saltos de línea para que se vea bien en la consola JS o en debug_log_x()
        $finalSQL = str_replace(["\r\n", "\r", "\n"], "", $finalSQL);
    }
    // ===========================================================
    // end - ver la consulta “final” (sólo para debug, no ejecutar así en producción):
    // ===========================================================
    //debug_log_x($finalSQL, 'finalSQL');//para ver la consulta preparada para debuguear
    //echo_json_x($finalSQL, 'finalSQL');//para ver la consulta preparada para debuguear


    $stmt = $conn->prepare($sql_init);
    if (!$stmt) {
        throw new Exception(
            'Error al preparar la consulta: ' . $conn->error
        );
    }
    // Si parametros de búsqueda o filtros no es vacío, construyo parameters
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    if (!$stmt->execute()) {
        throw new Exception(
            'Error al ejecutar la consulta: ' . $stmt->error
        );
    }
    $result = $stmt->get_result();
    $totalRows = $result->num_rows;
    //echo_json_x($sql_init, 'sql');
    //debug_log_x($sql_init, 'sql');


    // ===========================================================
    // start - hacer test en HOSTALIA
    // ===========================================================
    if(FALSE){
        if (!$result) {
            die("Error en la consulta: " . $conn->error);
        }else{
            echo "Filas encontradas: " . $totalRows;
            die("<p>ok en la consulta</p>");
        }
    }
    // ===========================================================
    // end - hacer test en HOSTALIA
    // ===========================================================


    if($totalRows > 0){   
        
        $respuesta = [
            'success' => true,//aki sí hay datos
            'valorData' => 'hay_datos',
                'info' => '$ finalSQL:' . $finalSQL,//ocultar en PROD
            'totalRows' => $result->num_rows,
            'arr_data' => []
        ];

        //recorrer los registros encontrados
        while ($row = $result->fetch_assoc()) {

            $data = [
                'success' => true,

                'id_concepto' => $row['id_concepto'],
                'id_concepto_padre' => $row['id_concepto_padre'],
                
                'tipo_concepto' => $row['tipo_concepto'],
                'tipo_uso' => $row['tipo_uso'],
                'nombre' => $row['nombre'],
                'comentario' => $row['comentario'],
        
                'created_at' => $row['created_at'],
                'updated_at' => $row['updated_at'],

                'valorData' => 'hay_datos'
            ];

            $respuesta['arr_data'][] = $data;
        }
        
    }else{
        
        $respuesta = [
            'success' => false,
            'valorData' => 'no_tiene_datos',
            'totalRows' => 0
        ];

    }

    //cerrar la consulta preparada (prepared statement) después de utilizarla.
    $stmt->close();

} catch (Throwable $e) {

    writeLog('Error al consultar los registros con find: ' . $e->getMessage(), 'ERROR');

    //$http_code = 500;//Error inesperado de PHP o SQL
    //$http_code es correcto. pero lo comento para mostrar aviso por JS	

    $respuesta = [
        'success' => false,
        'error' => 'No se ha podido consultar los registros.',
        'conn_error' => 'consulta este error en los logs de tu app'
    ];

} finally {

    // ===============================================================
    // 5. CERRAR CONEXIÓN
    // ===============================================================
    $conn->close();

}


// ===============================================================
// 6. DEVOLVER RESPUESTA
// ===============================================================
// Enviar respuesta en formato JSON
responderJSON($respuesta, $http_code);

?>
