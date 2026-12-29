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


// ===============================================================
// 3. VALIDAR ID
// ===============================================================
// $id_cliente = $datos['id_cliente'];//aki no hace falta $conn->real_escape_string(...) ya que uso consultas preparadas
$id_cliente = filter_var(
    $datos['id_cliente'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$id_cliente || $id_cliente <= 0) {
    $respuesta = [
        'success' => false,
        'error' => 'El ID del registro no es válido.',
        'dic_code' => 'd251'
    ];
    responderJSON($respuesta, 400);//400 - Datos recibidos incorrectos 
}
// ===============================================================
// end - 3. VALIDAR ID
// ===============================================================


$id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : null ;
$id_user_logged = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : null ;
//echo_json_x($datos, 'datos');


// ===============================================================
// 4. EJECUTAR CONSULTA
// ===============================================================
$http_code = 200;//respuesta correcta por defecto. luego se reasigna si hay errores.


try {

    //Consultar el registro por su id 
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
            WHERE c.id_cliente = ?
    ";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception(
            'Error al preparar la consulta del registro: ' . $conn->error
        );
    }
    $stmt->bind_param(
        "i",
        $id_cliente
    );
    if (!$stmt->execute()) {
        throw new Exception(
            'Error al buscar el registro: ' . $stmt->error
        );
    }
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    if($row){   
        //echo_json_x($row, 'row']);

        //=======================================================================
        // start - Calcular saldos de metros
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
                            AND p.id_cliente = ?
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

                        ORDER BY mb.nombre
            ";
            $stmt_sm = $conn->prepare($sql_sm);
            if (!$stmt_sm) {
                throw new Exception('Error al preparar consulta: ' . $conn->error);
            }
            $stmt_sm->bind_param("i", $id_cliente);
            if (!$stmt_sm->execute()) {
                throw new Exception('Error al ejecutar consulta: ' . $stmt_sm->error);
            }
            $result_sm = $stmt_sm->get_result();
            
            // Preparar el array único de líneas de saldo metros del cliente
            $arr_saldo_metros = [];

            while ($item = $result_sm->fetch_assoc()) {

                $arr_saldo_metros[] = [
                    'id_cliente'             => $item['id_cliente'], 
                    'id_producto'            => $item['id_producto'], 
                    'nombre'                 => $item['nombre'], 
                    'total_metros_bono'      => (float) $item['total_metros_bono'], 
                    'total_metros_producto'  => (float) $item['total_metros_producto'], 
                    'saldo_metros'           => (float) $item['saldo_metros']
                ];
            }

            $stmt_sm->close();
        }
        //=======================================================================
        // end - Calcular saldos de metros
        //=======================================================================



        //====================================================================//
        // start - Consultar las líneas precios_fijos del cliente
        //====================================================================//
        if(TRUE){//hago este bloque. lo pongo asi para poder minimizar
            $sql_pf = "SELECT
                            pf.id_precio_fijo,
                            pf.id_cliente,
                            pf.id_producto,
                            p.nombre AS producto_nombre,
                            pf.precio_fijo,
                            pf.comentario
                        FROM precios_fijos pf
                        LEFT JOIN productos p ON p.id_producto = pf.id_producto
                        WHERE id_cliente = ?
                        ORDER BY id_producto DESC
            ";
            $stmt_pf = $conn->prepare($sql_pf);
            if (!$stmt_pf) {
                throw new Exception(
                    'Error al preparar la consulta de precios en precios_fijos: ' . $conn->error
                );
            }
            $stmt_pf->bind_param("i", $id_cliente);
            $stmt_pf->execute();
            $result_pf = $stmt_pf->get_result();

            // Preparar el array único de líneas de precios_fijos de cliente
            $arr_precios_fijos = [];

            while ($item = $result_pf->fetch_assoc()) {

                $arr_precios_fijos[] = [
                    'id_precio_fijo'     => $item['id_precio_fijo'],
                    'id_cliente'         => $item['id_cliente'],
                    'id_producto'        => $item['id_producto'],
                    'producto_nombre'    => $item['producto_nombre'],
                    'precio_fijo'        => (float) $item['precio_fijo'],
                    'comentario'         => $item['comentario'],
                ];
            }
            $stmt_pf->close();
        }
        //====================================================================//
        // end - Consultar las líneas precios_fijos del cliente
        //====================================================================//

    
        $respuesta  = [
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

            //array de saldos de metros
            'arr_saldo_metros' => $arr_saldo_metros,
    
            'created_at' => $row['created_at'],
            'updated_at' => $row['updated_at'],

            // Líneas de precios_fijos del cliente
            'arr_precios_fijos' => $arr_precios_fijos,
        
            'valorData' => 'hay_datos'
        ];
    
    }else{
        
        $respuesta  = [
            'success' => true,//AUNQUE NO TIENE DATOS, PONGO TRUE PARA QUE ENTRE EN EL BLOQUE
            'valorData' => 'no_tiene_datos'
        ];
    
    }

} catch (Throwable $e) {

    writeLog('Error al consultar el registro: ' . $e->getMessage(), 'ERROR');

    //$http_code = 500;//Error inesperado de PHP o SQL
    //$http_code es correcto. pero lo comento para mostrar aviso por JS	

    $respuesta = [
        'success' => false,
        'error' => 'No se ha podido consultar el registro.',
        'conn_error' => 'consulta este error en los logs de tu app'
    ];

} finally {

    // ===============================================================
    // 5. CERRAR CONEXIÓN Y DEVOLVER RESPUESTA
    // ===============================================================
    $conn->close();

}


// ===============================================================
// 6. DEVOLVER RESPUESTA
// ===============================================================
// Enviar respuesta en formato JSON
responderJSON($respuesta, $http_code);

?>