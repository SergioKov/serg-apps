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
        //'p.pedido_search' -> campo optimizado para busquedas con indice fulltext //aki no hace falta
        $arr_campos = ['p.id_pedido', 'p.id_cliente', 'c.nombre', 'c.telefono', 'p.canal_venta' ,'p.canal_aviso', 'p.estado_pedido', 'p.tipo_pago', 'p.estado_pago', 'p.subtotal', 'p.total', 'p.comentario'];
        break;

    case '2'://Todos los campos disponibles (lento)
        $arr_campos = ['p.id_pedido', 'p.id_cliente', 'c.nombre', 'c.telefono', 'p.fecha_pedido', 'p.canal_venta' ,'p.canal_aviso', 'p.estado_pedido', 'p.tipo_pago', 'p.estado_pago', 'p.subtotal', 'p.iva_total', 'p.total', 'p.comentario'];
        break;
    
    case '3'://Todos los campos de texto disponibles
        $arr_campos = ['c.nombre', 'p.canal_venta' ,'p.canal_aviso', 'p.estado_pedido', 'p.tipo_pago', 'p.estado_pago', 'p.comentario'];
        break;

    case '4'://Todos los campos de números disponibles
        $arr_campos = ['p.id_pedido', 'p.id_cliente', 'c.telefono', 'p.subtotal', 'p.iva_total', 'p.total'];
        break;

    case '5'://Sólo el identificador de pedido
        $arr_campos = ['p.id_pedido'];
        break;

    case '6'://Sólo el nombre del cliente
        $arr_campos = ['c.nombre'];
        break;

    case '7'://Sólo el teléfono del cliente
        $arr_campos = ['c.telefono'];
        break;
}


//=======================================================================================//
// start - construir $where con $filtro
//=======================================================================================//
$campos_permitidos = [
    'id_pedido'           => 'p.id_pedido',
    'id_almacen'          => 'p.id_almacen',
    'id_taquilla'         => 'p.id_taquilla',

    'nombre'              => 'c.nombre',
    'telefono'            => 'c.telefono',

    'fecha_pedido'        => 'p.fecha_pedido',
    'comentario'          => 'p.comentario',
    'canal_venta'         => 'p.canal_venta',
    'estado_pedido'       => 'p.estado_pedido',
    'tipo_pago'           => 'p.tipo_pago',
    'estado_pago'         => 'p.estado_pago',
    'canal_aviso'         => 'p.canal_aviso',
    'subtotal'            => 'p.subtotal',
    'iva_incluido'        => 'p.iva_incluido',
    'iva_total'           => 'p.iva_total',
    'total'               => 'p.total',
    'is_deleted'          => 'p.is_deleted',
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
                p.id_pedido,
                p.id_almacen, 
                p.id_cliente, 
                p.id_taquilla,

                a.nombre AS a_nombre,

                c.nombre,
                c.telefono,
                c.codigo_cliente,

                t.nombre AS t_nombre,
                t.estado_taquilla,
                t.codigo_apertura,

                p.fecha_pedido, 
                p.canal_venta, 
                p.canal_aviso, 

                p.estado_pedido,

                p.tipo_pago,
                p.estado_pago,

                p.subtotal,
                p.iva_incluido,
                p.iva_total,
                p.total,

                COALESCE(m.total_pagado, 0) AS total_pagado,

                p.comentario,

                p.created_at, 
                p.updated_at
                
            FROM pedidos p
            LEFT JOIN almacenes a ON a.id_almacen = p.id_almacen
            LEFT JOIN clientes c ON c.id_cliente = p.id_cliente
            LEFT JOIN taquillas t ON t.id_taquilla = p.id_taquilla
            LEFT JOIN (
                SELECT
                    id_pedido,
                    SUM(importe) AS total_pagado
                FROM movimientos
                WHERE tipo_movimiento = 'ingreso'
                  AND confirmado = 1
                  AND id_pedido IS NOT NULL
                GROUP BY id_pedido
            ) m ON m.id_pedido = p.id_pedido 
            WHERE $where
            ORDER BY p.fecha_pedido DESC, p.id_almacen, p.id_cliente, p.canal_venta, p.comentario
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
    $stmt->bind_param($types, ...$params);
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

                'id_pedido' => $row['id_pedido'],
                'id_almacen' => $row['id_almacen'],
                'id_cliente' => $row['id_cliente'],
                'id_taquilla' => $row['id_taquilla'],
    
                //almacen
                'a_nombre' => $row['a_nombre'],
                
                //cliente
                'nombre' => $row['nombre'],
                'telefono' => $row['telefono'],
                'codigo_cliente' => $row['codigo_cliente'],
                
                //taquilla
                't_nombre' => $row['t_nombre'],
                'estado_taquilla' => $row['estado_taquilla'],
                'codigo_apertura' => $row['codigo_apertura'],
        
                'fecha_pedido' => $row['fecha_pedido'],
                'canal_venta' => $row['canal_venta'],
                'canal_aviso' => $row['canal_aviso'],
        
                'estado_pedido' => $row['estado_pedido'],
    
                'tipo_pago' => $row['tipo_pago'],
                'estado_pago' => $row['estado_pago'],
                
                'subtotal' => $row['subtotal'],
                'iva_incluido' => $row['iva_incluido'],
                'iva_total' => $row['iva_total'],
                'total' => $row['total'],
                'total_pagado' => $row['total_pagado'],
        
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
        'error' => 'No se ha podido consultar los registros.'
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
