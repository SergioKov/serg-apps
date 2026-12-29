<?php
$niveles_para_subir = '../../';

include($niveles_para_subir . 'includes/config.php');
session_start();//importante para ver al usuario logueado
include($niveles_para_subir . 'functions.php');
include($niveles_para_subir . 'includes/connect_db.php');
include($niveles_para_subir . 'includes/validar_metodo_solo.php');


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


// ===============================================================
// 4. EJECUTAR CONSULTA
// ===============================================================
$http_code = 200;//respuesta correcta por defecto. luego se reasigna si hay errores.


try {

    //Consula todos los conceptos no eliminados 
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
            WHERE p.is_deleted = 0
            ORDER BY p.fecha_pedido DESC, p.id_almacen, p.id_cliente, p.canal_venta, p.titulo, p.comentario
    ";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception(
            'Error al preparar la consulta: ' . $conn->error
        );
    }
    //$stmt->bind_param();//aki no hace falta por no haber '?'; //ejemplo: $stmt->bind_param("i", $id_concepto);
    if (!$stmt->execute()) {
        throw new Exception(
            'Error al ejecutar la consulta: ' . $stmt->error
        );
    }
    $result = $stmt->get_result();
    $totalRows = $result->num_rows;


    // ===============================================================
    // start - hacer test en HOSTALIA
    // ===============================================================
    if(FALSE){
        if (!$result) {
            die("Error en la consulta: " . $conn->error);
        }else{
            echo "Filas encontradas: " . $totalRows;
            die("<p>ok en la consulta</p>");
        }
    }
    // ===============================================================
    // end - hacer test en HOSTALIA
    // ===============================================================    


    if($totalRows > 0){   
    
        $respuesta = [
            'success' => true,//aki sí hay datos
            'valorData' => 'hay_datos',
            'totalRows' => $totalRows,
            'arr_data' => []
        ];

        // Calcular pedido_items y movimientos aquí!!!
        // EJECUTAR LA CONSULTA DE pedido_items UNA SOLA VEZ PARA TODOS LOS PEDIDOS, 
        // ANTES DEL WHILE QUE RECORRE LOS pedidos.
        // NO EJECUTAR ESA CONSULTA DENTRO DEL WHILE, PORQUE ESTARÍA HACIENDO UNA CONSULTA ADICIONAL POR CADA PEDIDO.
        // ESO PUEDE PERJUDICAR EL RENDIMIENTO CUANDO TENGA MUCHOS PEDIDOS.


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
                writeLog('Error al preparar la consulta de movimientos en pedidos: ' . $conn->error, 'ERROR');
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

    
        //recorrer los registros de pedidos encontrados
        while ($row = $result->fetch_assoc()) {

            $id_pedido_row = $row['id_pedido'];//se usa en array abajo
    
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
                
                //arrays
                'arr_items' => $arr_items_por_pedido[$id_pedido_row] ?? [],    
                'arr_pagos' => $arr_pagos_por_pedido[$id_pedido_row] ?? [],    
    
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

    writeLog('Error al consultar los registros: ' . $e->getMessage(), 'ERROR');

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
