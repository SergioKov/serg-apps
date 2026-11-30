<?php
$niveles_para_subir = '../../';

include($niveles_para_subir . 'includes/config.php');
session_start();//importante para ver al usuario logueado
include($niveles_para_subir . 'functions.php');

/*
//HACER PRUEBAS...
echo json_encode([
    'HACIENDO_PRUEBAS' => 'DESCOMENTAR EN PROD',
    'success' => false,
    'valorCampo' => 'no_tiene_datos',
    'error' => 'No hay todos los parametros necesarios.',
    'dic_code' => 'd251'
],JSON_UNESCAPED_UNICODE);
exit;
*/





//si los datos SÍ VIENEN desde el metodo permitido
//es lo mismo que => if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'GET'){
if (in_array($_SERVER['REQUEST_METHOD'], $arr_metodos)){
    
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        // Obtener datos del cuerpo de la solicitud (en formato JSON)
        $inputJSON = file_get_contents('php://input');
        $datos = json_decode($inputJSON, true);
        //debug($inputJSON, 'inputJSON');
        //echo json_encode(['$datos' => $datos]);
        // Verificar que se decodificó correctamente

        if ($datos === null) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'valorData' => 'no_tiene_datos',
                'error' => 'No hay todos los parametros necesarios.',
                'dic_code' => 'd251'
            ],JSON_UNESCAPED_UNICODE);
            exit;
        }
    }
}



include($niveles_para_subir . 'includes/connect_db.php');

//aquí no hace falta $conn->real_escape_string() porque uso consulta preparada con bind_param()
$words_input = $datos['words_input'];
$modo = $datos['modo'];
$buscar_en = $datos['buscar_en'];
$filtro = $datos['filtro'] ?? [];

//echo_json_x($datos, 'datos');
//echo_json_x($words_input);
//echo_json_x($modo);


$params = [];
$types  = "";
$arr_campos = [];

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


//test modos de where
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


// Si quieres ver la consulta “final” (sólo para debug, no ejecutar así en producción):
// reconstruir consulta final para debug
$finalSQL = $sql_init;
foreach ($params as $p) {
    $safe = "'" . $p . "'";
    $pos = strpos($finalSQL, "?");
    if ($pos !== false) {
        $finalSQL = substr_replace($finalSQL, $safe, $pos, 1);
    }
}
//debug_log_x($finalSQL, 'finalSQL');//para ver la consulta preparada para debuguear
//echo_json_x($finalSQL, 'finalSQL');//para ver la consulta preparada para debuguear


$stmt = $conn->prepare($sql_init);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
//echo_json_x($sql_init, 'sql');
//debug_log_x($sql_init, 'sql');



//hacer test en HOSTALIA
/*
if (!$result) {
    die("Error en la consulta: " . $conn->error);
}else{
	echo "Filas encontradas: " . $result->num_rows;
	die("<p>ok en la consulta</p>");
}
*/



if($result->num_rows > 0){   
    
    $result_data = [
        'success' => true,//AUNQUE NO TIENE DATOS , PONGO TRUE PARA QUE ENTRE EN EL BLOQUE
        'valorData' => 'hay_datos',
            'info' => '$ finalSQL:' . $finalSQL,//ocultar en PROD
        'totalRows' => $result->num_rows,
        'arr_data' => []
    ];

    //recorrer los registros de canciones encontrados
    while ($row = $result->fetch_assoc()) {

        $id_pedido_bd = $row['id_pedido'];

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

        $result_data['arr_data'][] = $data;
    }
    
}else{
    
    $result_data = [
        'success' => false,//AUNQUE NO TIENE DATOS , PONGO TRUE PARA QUE ENTRE EN EL BLOQUE
            'info' => '$ finalSQL:' . $finalSQL,//ocultar en PROD
        'valorData' => 'no_tiene_datos'
    ];

}

//Cierro conexion con bd
$conn->close();

// Enviar respuesta al pedido en formato JSON
header('Content-Type: application/json; charset=utf-8');
echo json_encode($result_data,JSON_UNESCAPED_UNICODE);

?>
