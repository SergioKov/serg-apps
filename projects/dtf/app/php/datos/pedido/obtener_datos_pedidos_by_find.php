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

//BÚSQUEDA POR PALABRAS
$words_input = $datos['words_input'];
$modo = $datos['modo'];
$buscar_en = $datos['buscar_en'];

// Filtro anterior: se mantiene compatible con buildWhere() actual.
$filtro = $datos['filtro'] ?? [];
if (!is_array($filtro)) {
    $filtro = [];
}

//NEW----------------------------------------------------------
// FILTROS MÚLTIPLES
$arr_id_almacen = $datos['arr_id_almacen'] ?? [];
$arr_id_cliente = $datos['arr_id_cliente'] ?? [];
$arr_canal_venta = $datos['arr_canal_venta'] ?? [];
$arr_iva_incluido = $datos['arr_iva_incluido'] ?? [];
$arr_id_taquilla = $datos['arr_id_taquilla'] ?? [];
$arr_estado_pedido = $datos['arr_estado_pedido'] ?? [];
$arr_tipo_pago = $datos['arr_tipo_pago'] ?? [];
$arr_estado_pago = $datos['arr_estado_pago'] ?? [];
$arr_canal_aviso = $datos['arr_canal_aviso'] ?? [];

// Fechas e importes: '' significa que el filtro no está activo.
$fecha_desde = trim((string)($datos['fecha_desde'] ?? ''));
$fecha_hasta = trim((string)($datos['fecha_hasta'] ?? ''));
$total_desde = $datos['total_desde'] ?? '';
$total_hasta = $datos['total_hasta'] ?? '';
$total_metros_desde = $datos['total_metros_desde'] ?? '';
$total_metros_hasta = $datos['total_metros_hasta'] ?? '';
//END - NEW------------------------------------------------------


//============================================================
//start - Normalizar usando las funciones globales de functions.php.
//============================================================
// Arrays
$arr_id_almacen = normalizarArrayIds($arr_id_almacen);
$arr_id_cliente = normalizarArrayIds($arr_id_cliente);
$arr_id_taquilla = normalizarArrayIds($arr_id_taquilla);

// Los siguientes arrays pueden contener textos o números.
// Se normalizan como arrays escalares sin valores vacíos.
$arr_iva_incluido = normalizarValores($arr_iva_incluido);
$arr_canal_venta = normalizarValores($arr_canal_venta);
$arr_estado_pedido = normalizarValores($arr_estado_pedido);
$arr_tipo_pago = normalizarValores($arr_tipo_pago);
$arr_estado_pago = normalizarValores($arr_estado_pago);
$arr_canal_aviso = normalizarValores($arr_canal_aviso);

// Decimales
// La función global devuelve '' cuando el valor está vacío o no es numérico.
$total_desde = normalizarDecimal($total_desde);
$total_hasta = normalizarDecimal($total_hasta);
$total_metros_desde = normalizarDecimal($total_metros_desde);
$total_metros_hasta = normalizarDecimal($total_metros_hasta);

//fechas
$fecha_desde = validarFecha($fecha_desde);
$fecha_hasta = validarFecha($fecha_hasta);
//============================================================
//end - Normalizar usando las funciones globales de functions.php.
//============================================================



$params = [];
$types  = "";
$arr_campos = [];
// ===========================================================
// end - 1. Declarar datos recibidos
// ===========================================================
//echo_json_x($datos, 'datos');




//=============================================================
//start - formar filtro segun parametros
//=============================================================
// ALMACENES
if (!empty($arr_id_almacen)) {
    $filtro[] = [
        'campo' => 'p.id_almacen',
        'operador' => 'IN',
        'valor' => $arr_id_almacen
    ];
}

// CLIENTES
if (!empty($arr_id_cliente)) {
    $filtro[] = [
        'campo' => 'p.id_cliente',
        'operador' => 'IN',
        'valor' => $arr_id_cliente
    ];
}

// TAQUILLAS
if (!empty($arr_id_taquilla)) {
    $filtro[] = [
        'campo' => 'p.id_taquilla',
        'operador' => 'IN',
        'valor' => $arr_id_taquilla
    ];
}

// IVA_INCLUIDO
if (!empty($arr_iva_incluido)) {
    $filtro[] = [
        'campo' => 'p.iva_incluido',
        'operador' => 'IN',
        'valor' => $arr_iva_incluido
    ];
}

// CANAL_VENTA
if (!empty($arr_canal_venta)) {
    $filtro[] = [
        'campo' => 'p.canal_venta',
        'operador' => 'IN',
        'valor' => $arr_canal_venta
    ];
}

// ESTADO_PEDIDO
if (!empty($arr_estado_pedido)) {
    $filtro[] = [
        'campo' => 'p.estado_pedido',
        'operador' => 'IN',
        'valor' => $arr_estado_pedido
    ];
}

// TIPO_PAGO
if (!empty($arr_tipo_pago)) {
    $filtro[] = [
        'campo' => 'p.tipo_pago',
        'operador' => 'IN',
        'valor' => $arr_tipo_pago
    ];
}

// ESTADO_PAGO
if (!empty($arr_estado_pago)) {
    $filtro[] = [
        'campo' => 'p.estado_pago',
        'operador' => 'IN',
        'valor' => $arr_estado_pago
    ];
}

// CANAL_AVISO
if (!empty($arr_canal_aviso)) {
    $filtro[] = [
        'campo' => 'p.canal_aviso',
        'operador' => 'IN',
        'valor' => $arr_canal_aviso
    ];
}

// TOTAL DESDE
if ($total_desde !== '') {
    $filtro[] = [
        'campo' => 'p.total',
        'operador' => '>=',
        'valor' => $total_desde
    ];
}

// TOTAL HASTA
if ($total_hasta !== '') {
    $filtro[] = [
        'campo' => 'p.total',
        'operador' => '<=',
        'valor' => $total_hasta
    ];
}

// TOTAL METROS DESDE
if ($total_metros_desde !== '') {
    $filtro[] = [
        'campo' => 'p.total_metros',
        'operador' => '>=',
        'valor' => $total_metros_desde
    ];
}

// TOTAL METROS HASTA
if ($total_metros_hasta !== '') {
    $filtro[] = [
        'campo' => 'p.total_metros',
        'operador' => '<=',
        'valor' => $total_metros_hasta
    ];
}

// FECHA DESDE
if ($fecha_desde !== '') {
    $filtro[] = [
        'campo' => 'p.fecha_pedido',
        'operador' => '>=',
        'valor' => $fecha_desde
    ];
}

// FECHA HASTA
if ($fecha_hasta !== '') {//sumo un dia y uso '<' en vez de '=<'
    $filtro[] = [
        'campo' => 'p.fecha_pedido',
        'operador' => '<',
        'valor' => (new DateTime($fecha_hasta))
            ->modify('+1 day')
            ->format('Y-m-d') . ' 00:00:00'
    ];
}
//=============================================================
//start - formar filtro segun parametros
//=============================================================


switch ($buscar_en) {
    case '1'://Todos los campos por defecto disponibles (rápido)
    default:
        //'p.pedido_search' -> campo optimizado para busquedas con indice fulltext //aki no hace falta
        $arr_campos = ['p.id_pedido', 'p.id_cliente', 'c.nombre', 'a.nombre', 't.nombre', 'c.telefono', 'p.canal_venta' ,'p.canal_aviso', 'p.estado_pedido', 'p.tipo_pago', 'p.estado_pago', 'p.subtotal', 'p.total', 'p.titulo', 'p.comentario'];
        break;

    case '2'://Todos los campos disponibles (lento)
        $arr_campos = ['p.id_pedido', 'p.id_cliente', 'c.nombre', 'a.nombre', 't.nombre', 'c.telefono', 'p.fecha_pedido', 'p.canal_venta' ,'p.canal_aviso', 'p.estado_pedido', 'p.tipo_pago', 'p.estado_pago', 'p.subtotal', 'p.iva_total', 'p.total', 'p.titulo', 'p.comentario'];
        break;
    
    case '3'://Todos los campos de texto disponibles
        $arr_campos = ['c.nombre', 'a.nombre', 't.nombre', 'p.canal_venta' ,'p.canal_aviso', 'p.estado_pedido', 'p.tipo_pago', 'p.estado_pago', 'p.titulo', 'p.comentario'];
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
    'id_cliente'          => 'p.id_cliente',
    'id_taquilla'         => 'p.id_taquilla',

    'nombre'              => 'c.nombre',
    'telefono'            => 'c.telefono',
    
    'a_nombre'            => 'a.nombre',
    't_nombre'            => 't.nombre',

    'fecha_pedido'        => 'p.fecha_pedido',
    'titulo'              => 'p.titulo',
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
    'total_metros'        => 'p.total_metros',
    'has_envio'           => 'p.has_envio',
    'is_deleted'          => 'p.is_deleted',
];

$filtro_validado = [];

foreach ($filtro as $campo => $config) {

    // NUEVO FORMATO: lista de condiciones
    if (is_array($config) && isset($config['campo'])) {

        $campoSql = $config['campo'];

        // Comprobar que el campo SQL está autorizado
        if (in_array($campoSql, array_values($campos_permitidos), true)) {
            $filtro_validado[] = [
                'campo' => $campoSql,
                'operador' => $config['operador'] ?? '=',
                'valor' => $config['valor'] ?? null
            ];
        }

    } else {

        // FORMATO ANTIGUO: campo => valor
        if (isset($campos_permitidos[$campo])) {
            $filtro_validado[$campos_permitidos[$campo]] = $config;
        }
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

                p.metros_producto,
                p.metros_bono,
                p.metros_bono_bonificados,
                p.total_metros,                

                p.subtotal,
                p.iva_incluido,
                p.iva_total,
                p.total,
                
                p.has_envio,

                COALESCE(m.total_pagado, 0) AS total_pagado,

                p.titulo,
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
            ORDER BY p.fecha_pedido DESC, p.id_almacen, p.id_cliente, p.canal_venta, p.titulo, p.comentario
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
    //echo_json_x($types, 'types');
    //echo_json_x([$types,$params], 'types, params');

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



    //================================================================//
    // start - Consultar todas las líneas de los pedidos no eliminados
    //================================================================//
    if(TRUE){//hago este bloque. lo pongo asi para poder minimizar
        $sql_items = "SELECT
                        pi.id_pedido,
                        pi.id_pedido_item,
                        pi.tipo_item,
                        pi.id_producto,
                        pi.id_bono,
                        pi.id_servicio,
                        pi.nombre,
                        pi.cantidad_metros,
                        pi.cantidad_metros_bonificada,
                        pi.calc_cantidad_metros,
                        pi.calc_cantidad_metros_bonificada,
                        pi.cantidad,
                        pi.precio,
                        pi.importe
                    FROM pedido_items pi
                    INNER JOIN pedidos p ON p.id_pedido = pi.id_pedido
                    WHERE p.is_deleted = 0
                    ORDER BY pi.id_pedido, pi.id_pedido_item
        ";
        $stmt_items = $conn->prepare($sql_items);
        if (!$stmt_items) {
            error_log('Error al preparar la consulta de pedido_items: ' . $conn->error);
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'error' => 'No se pudieron consultar las líneas de los pedidos.'
            ], JSON_UNESCAPED_UNICODE);
            $conn->close();
            exit;
        }
        $stmt_items->execute();
        $result_items = $stmt_items->get_result();

        // Agrupar las líneas por pedido
        $arr_items_por_pedido = [];

        while ($item = $result_items->fetch_assoc()) {

            $id_pedido_item = $item['id_pedido'];

            // Obtener el ID según el tipo de item
            switch ($item['tipo_item']) {

                case 'producto':
                    $id_item = $item['id_producto'];
                    break;

                case 'bono':
                    $id_item = $item['id_bono'];
                    break;

                case 'servicio':
                    $id_item = $item['id_servicio'];
                    break;

                default:
                    // Ignorar tipos de artículo no reconocidos y pasar a la siguiente línea
                    continue 2;
            }

            // Añadir la línea al array único del pedido
            $arr_items_por_pedido[$id_pedido_item][] = [
                'id_pedido_item'                    => $item['id_pedido_item'],
                'tipo_item'                         => $item['tipo_item'],
                'id'                                => $id_item,
                'nombre'                            => $item['nombre'],
                'cantidad_metros'                   => (float) $item['cantidad_metros'],
                'cantidad_metros_bonificada'        => (float) $item['cantidad_metros_bonificada'],
                'calc_cantidad_metros'              => (float) $item['calc_cantidad_metros'],
                'calc_cantidad_metros_bonificada'   => (float) $item['calc_cantidad_metros_bonificada'],
                'cantidad'                          => (float) $item['cantidad'],
                'precio'                            => (float) $item['precio'],
                'importe'                           => (float) $item['importe']
            ];
        }
        $stmt_items->close();
    }
    //================================================================//
    // end - Consultar todas las líneas de los pedidos no eliminados
    //================================================================//



    //================================================================================//
    // start - Consultar todas las líneas de movimientos de los pedidos no eliminados
    //================================================================================//
    if(TRUE){//hago este bloque. lo pongo asi para poder minimizar
        $sql_mov = "SELECT
                        m.id_movimiento,
                        m.tipo_movimiento,
                        m.id_concepto,
                        m.id_cliente,
                        m.id_pedido,
                        m.fecha_movimiento,
                        m.importe,
                        m.metodo_pago,
                        m.titulo,
                        m.comentario,
                        m.confirmado
                    FROM movimientos m
                    INNER JOIN pedidos p ON p.id_pedido = m.id_pedido
                    WHERE p.is_deleted = 0
                    ORDER BY m.id_pedido, m.fecha_movimiento, m.id_movimiento
        ";
        $stmt_mov = $conn->prepare($sql_mov);
        if (!$stmt_mov) {
            error_log('Error al preparar la consulta de movimientos en pedidos: ' . $conn->error);
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'error' => 'No se pudieron consultar las líneas de los pedidos.'
            ], JSON_UNESCAPED_UNICODE);
            $conn->close();
            exit;
        }
        $stmt_mov->execute();
        $result_mov = $stmt_mov->get_result();

        // Agrupar las líneas por pedido
        $arr_pagos_por_pedido = [];

        while ($item = $result_mov->fetch_assoc()) {

            $id_pedido_mov = $item['id_pedido'];

            // Añadir la línea al array único del pedido
            $arr_pagos_por_pedido[$id_pedido_mov][] = [
                'id_movimiento'     => $item['id_movimiento'],
                'tipo_movimiento'   => $item['tipo_movimiento'],
                'id_concepto'       => $item['id_concepto'],
                'id_cliente'        => $item['id_cliente'],
                'id_pedido'         => $item['id_pedido'],
                'fecha_movimiento'  => $item['fecha_movimiento'],
                'importe'           => (float) $item['importe'],
                'metodo_pago'       => $item['metodo_pago'],
                'titulo'            => $item['titulo'],
                'comentario'        => $item['comentario'],
                'confirmado'        => $item['confirmado'],
            ];
        }
        $stmt_mov->close();
    }
    //================================================================================//
    // end - Consultar todas las líneas de movimientos de los pedidos no eliminados
    //================================================================================//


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
                
                //totales métricos
                'metros_producto' => $row['metros_producto'],
                'metros_bono' => $row['metros_bono'],
                'metros_bono_bonificados' => $row['metros_bono_bonificados'],
                'total_metros' => $row['total_metros'],

                //totales económicos                
                'subtotal' => $row['subtotal'],
                'iva_incluido' => $row['iva_incluido'],
                'iva_total' => $row['iva_total'],
                'total' => $row['total'],
                'total_pagado' => $row['total_pagado'],
                
                'has_envio' => $row['has_envio'],

                'titulo' => $row['titulo'],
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
