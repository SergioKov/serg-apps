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

        //aquí no hace falta $conn->real_escape_string() porque uso consulta preparada con bind_param()
        $id_pedido = $datos['id_pedido'];
    } 

}

$id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : null ;



include($niveles_para_subir . 'includes/connect_db.php');

//Consula el pedidos por su id 
$sql = "SELECT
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
        
        WHERE p.id_pedido = ?
";
$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "i",
    $id_pedido
);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();


if($row){   
    //echo_json_x($row, 'row']);

    //====================================================================//
    // start - Consultar las líneas del pedido
    //====================================================================//
    if(TRUE){//hago este bloque. lo pongo asi para poder minimizar
        $sql_items = "SELECT
                        id_pedido_item,
                        tipo_item,
                        id_producto,
                        id_bono,
                        id_servicio,
                        nombre,
                        cantidad,
                        precio,
                        importe
                    FROM pedido_items
                    WHERE id_pedido = ?
                    ORDER BY id_pedido_item ASC
        ";
        $stmt_items = $conn->prepare($sql_items);
        if (!$stmt_items) {
            throw new Exception(
                'Error al preparar la consulta de pedido_items: ' . $conn->error
            );
        }
        $stmt_items->bind_param("i", $id_pedido);
        $stmt_items->execute();
        $result_items = $stmt_items->get_result();

        // Preparar el array único de líneas del pedido
        $arr_items = [];

        while ($item = $result_items->fetch_assoc()) {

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
                    continue 2;
            }

            $arr_items[] = [
                'tipo_item' => $item['tipo_item'],
                'id'            => $id_item,
                'nombre'        => $item['nombre'],
                'cantidad'      => (float) $item['cantidad'],
                'precio'        => (float) $item['precio'],
                'importe'       => (float) $item['importe']
            ];
        }
        $stmt_items->close();
    }
    //====================================================================//
    // end - Consultar las líneas del pedido
    //====================================================================//


    //====================================================================//
    // start - Consultar las líneas pagos del pedido
    //====================================================================//
    if(TRUE){//hago este bloque. lo pongo asi para poder minimizar
        $sql_mov = "SELECT
                        id_movimiento,
                        tipo_movimiento,
                        id_concepto,
                        id_cliente,
                        id_pedido,
                        fecha_movimiento,
                        importe,
                        metodo_pago,
                        titulo,
                        comentario,
                        confirmado
                    FROM movimientos
                    WHERE id_pedido = ?
                    ORDER BY fecha_movimiento ASC
        ";
        $stmt_mov = $conn->prepare($sql_mov);
        if (!$stmt_mov) {
            throw new Exception(
                'Error al preparar la consulta de pagos en movimientos: ' . $conn->error
            );
        }
        $stmt_mov->bind_param("i", $id_pedido);
        $stmt_mov->execute();
        $result_mov = $stmt_mov->get_result();

        // Preparar el array único de líneas de movimientos de pedido
        $arr_pagos = [];

        while ($item = $result_mov->fetch_assoc()) {

            $arr_pagos[] = [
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
    //====================================================================//
    // end - Consultar las líneas pagos del pedido
    //====================================================================//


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

        // Líneas de items del pedido
        'arr_items' => $arr_items,

        // Líneas de pagos del pedido
        'arr_pagos' => $arr_pagos,
    
        'valorData' => 'hay_datos'
    ];

}else{
    
    $data = [
        'success' => true,//AUNQUE NO TIENE DATOS , PONGO TRUE PARA QUE ENTRE EN EL BLOQUE
        'valorData' => 'no_tiene_datos'
    ];

}

//Cierro conexion con bd
$conn->close();

// Enviar respuesta al pedido en formato JSON
header('Content-Type: application/json; charset=utf-8');
echo json_encode($data,JSON_UNESCAPED_UNICODE);

?>