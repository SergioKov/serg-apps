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
                c.id_cliente, 
                c.nombre, 
                c.telefono, 
                c.codigo_cliente,
                c.email,
                c.direccion,
                c.comentario, 

                c.taquilla,
                c.descuento,

                (
                    SELECT COALESCE(SUM(m.importe), 0)
                    FROM movimientos m
                    WHERE m.id_cliente = c.id_cliente
                    AND m.tipo_movimiento = 'ingreso'
                    AND m.confirmado = 1
                )
                -
                (
                    SELECT COALESCE(SUM(p.total), 0)
                    FROM pedidos p
                    WHERE p.id_cliente = c.id_cliente
                    AND p.is_deleted = 0
                ) AS saldo,

                c.created_at, 
                c.updated_at
                
            FROM clientes c
            WHERE c.is_deleted = 0
            ORDER BY c.id_cliente DESC, c.nombre, c.telefono, c.comentario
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

        // Calcular saldos de metros aquí!!!
        // EJECUTAR LA CONSULTA DE SALDOS DE METROS UNA SOLA VEZ PARA TODOS LOS CLIENTES, 
        // ANTES DEL WHILE QUE RECORRE LOS CLIENTES.
        // NO EJECUTAR ESA CONSULTA DENTRO DEL WHILE, PORQUE ESTARÍA HACIENDO UNA CONSULTA ADICIONAL POR CADA CLIENTE.
        // ESO PUEDE PERJUDICAR EL RENDIMIENTO CUANDO TENGA MUCHOS CLIENTES.


        //=======================================================================
        // start - Calcular saldos de metros de todos los clientes
        //=======================================================================
        if(TRUE){//hago este bloque. pongo TRUE para poder minimizar 
            //'_sm' => 'saldo metros'        
            $sql_sm = "SELECT
                            mb.id_cliente,
                            mb.id_producto,
                            mb.nombre,
                            mb.total_metros_bono,

                            COALESCE(SUM(mp.metros_consumidos), 0) AS total_metros_producto,

                            mb.total_metros_bono -
                            COALESCE(SUM(mp.metros_consumidos), 0) AS saldo_metros

                        FROM (
                            -- BONOS COMPRADOS
                            SELECT
                                p.id_cliente,
                                b.id_producto,
                                pr.nombre,
                                p.fecha_pedido AS fecha_compra,
                                p.id_pedido AS id_pedido_compra,

                                SUM(
                                    pi.calc_cantidad_metros +
                                    pi.calc_cantidad_metros_bonificada
                                ) AS total_metros_bono

                            FROM pedidos p

                            INNER JOIN pedido_items pi
                                ON pi.id_pedido = p.id_pedido

                            INNER JOIN bonos b
                                ON b.id_bono = pi.id_bono

                            INNER JOIN productos pr
                                ON pr.id_producto = b.id_producto

                            WHERE p.is_deleted = 0
                            AND pi.tipo_item = 'bono'

                            GROUP BY
                                p.id_cliente,
                                b.id_producto,
                                pr.nombre,
                                p.fecha_pedido,
                                p.id_pedido
                        ) mb

                        LEFT JOIN (
                            -- CONSUMOS DE PRODUCTOS POR PEDIDO
                            SELECT
                                pc.id_cliente,
                                consumo.id_producto,
                                pc.fecha_pedido,
                                pc.id_pedido,

                                SUM(consumo.calc_cantidad_metros) AS metros_consumidos

                            FROM pedidos pc

                            INNER JOIN pedido_items consumo
                                ON consumo.id_pedido = pc.id_pedido

                            WHERE pc.is_deleted = 0
                            AND consumo.tipo_item = 'producto'

                            GROUP BY
                                pc.id_cliente,
                                consumo.id_producto,
                                pc.fecha_pedido,
                                pc.id_pedido
                        ) mp

                            ON mp.id_cliente = mb.id_cliente
                        AND mp.id_producto = mb.id_producto

                        -- Solo pedidos posteriores a la compra del bono
                        AND (
                                mp.fecha_pedido > mb.fecha_compra
                                OR (
                                    mp.fecha_pedido = mb.fecha_compra
                                    AND mp.id_pedido > mb.id_pedido_compra
                                )
                        )

                        GROUP BY
                            mb.id_cliente,
                            mb.id_producto,
                            mb.nombre,
                            mb.total_metros_bono,
                            mb.fecha_compra,
                            mb.id_pedido_compra

                        HAVING saldo_metros > 0

                        ORDER BY
                            mb.id_cliente,
                            mb.nombre
            ";
            $stmt_sm = $conn->prepare($sql_sm);
            if (!$stmt_sm) {
                throw new Exception(
                    'Error al preparar consulta de saldos de metros: ' . $conn->error
                );
            }
            if (!$stmt_sm->execute()) {
                throw new Exception(
                    'Error al ejecutar consulta de saldos de metros: ' . $stmt_sm->error
                );
            }
            $result_sm = $stmt_sm->get_result();
        
            // Array de saldos agrupados por cliente
            $arr_saldo_metros_por_cliente = [];
        
            while ($item = $result_sm->fetch_assoc()) {
        
                $id_cliente_item = $item['id_cliente'];        
        
                $arr_saldo_metros_por_cliente[$id_cliente_item][] = [
                    'id_cliente'            => $item['id_cliente'],
                    'id_producto'           => $item['id_producto'],
                    'nombre'                => $item['nombre'],
                    'total_metros_bono'     => (float) $item['total_metros_bono'],
                    'total_metros_producto' => (float) $item['total_metros_producto'],
                    'saldo_metros'          => (float) $item['saldo_metros']
                ];
            }

            $stmt_sm->close();
        }        
        // ===============================================================
        // end - Calcular saldos de metros de todos los clientes
        // ===============================================================



        //================================================================================//
        // start - Consultar todas las líneas de movimientos de los pedidos no eliminados
        //================================================================================//
        if(TRUE){//hago este bloque. lo pongo asi para poder minimizar
            $sql_pf = "SELECT
                            pf.id_precio_fijo,
                            pf.id_cliente,
                            pf.id_producto,
                            p.nombre AS producto_nombre,
                            pf.precio_fijo,
                            pf.comentario
                        FROM precios_fijos pf
                        INNER JOIN clientes c ON c.id_cliente = pf.id_cliente
                        INNER JOIN productos p ON p.id_producto = pf.id_producto
                        WHERE c.is_deleted = 0
                        ORDER BY pf.id_cliente, pf.id_precio_fijo
            ";
            $stmt_pf = $conn->prepare($sql_pf);
            if (!$stmt_pf) {
                writeLog('Error al preparar la consulta de precios_fijos en clientes: ' . $conn->error, 'ERROR');
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'error' => 'No se pudieron consultar las líneas de los precios fijos.'
                ], JSON_UNESCAPED_UNICODE);
                $conn->close();
                exit;
            }
            $stmt_pf->execute();
            $result_pf = $stmt_pf->get_result();

            // Agrupar las líneas por pedido
            $arr_precios_fijos_por_cliente = [];

            while ($item = $result_pf->fetch_assoc()) {

                $id_cliente_pf = $item['id_cliente'];

                // Añadir la línea al array único del pedido
                $arr_precios_fijos_por_cliente[$id_cliente_pf][] = [
                    'id_precio_fijo'       => $item['id_precio_fijo'],
                    'id_cliente'           => $item['id_cliente'],
                    'id_producto'          => $item['id_producto'],
                    'producto_nombre'      => $item['producto_nombre'],
                    'precio_fijo'          => (float) $item['precio_fijo'],
                    'comentario'           => $item['comentario'],
                ];
            }
            $stmt_pf->close();
        }
        //================================================================================//
        // end - Consultar todas las líneas de movimientos de los pedidos no eliminados
        //================================================================================//        


    
        //recorrer los registros de clientes encontrados
        while ($row = $result->fetch_assoc()) {

            $id_cliente_row = $row['id_cliente'];//se usa en array abajo
    
            $data = [
                'success' => true,

                'id_cliente' => $row['id_cliente'],
                'nombre' => $row['nombre'],
                'telefono' => $row['telefono'],
                'codigo_cliente' => $row['codigo_cliente'],
                'email' => $row['email'],
                'direccion' => $row['direccion'],
                'comentario' => $row['comentario'],
    
                'taquilla' => $row['taquilla'],
                'descuento' => $row['descuento'],
                'saldo' => $row['saldo'],    
        
                'created_at' => $row['created_at'],
                'updated_at' => $row['updated_at'],
                
                // arrays
                'arr_saldo_metros' => $arr_saldo_metros_por_cliente[$id_cliente_row] ?? [],
                'arr_precios_fijos' => $arr_precios_fijos_por_cliente[$id_cliente_row] ?? [],
    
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
