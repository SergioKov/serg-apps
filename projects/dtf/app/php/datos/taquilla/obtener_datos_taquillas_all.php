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
                t.id_taquilla, 
                t.id_almacen,
                
                p.id_cliente,

                c.nombre AS cliente_nombre,
                c.telefono AS cliente_telefono,
                c.codigo_cliente AS codigo_cliente,

                t.nombre, 
                t.comentario, 

                t.codigo_taquilla,
                t.codigo_apertura_old,
                t.codigo_apertura,
                t.estado_taquilla,

                t.created_at, 
                t.updated_at
                
            FROM taquillas t
            LEFT JOIN (
                SELECT
                    id_taquilla,
                    id_cliente
                FROM pedidos
                WHERE is_deleted = 0
                GROUP BY id_taquilla, id_cliente
            ) p ON p.id_taquilla = t.id_taquilla
            LEFT JOIN clientes c ON c.id_cliente = p.id_cliente
            WHERE t.is_deleted = 0
            ORDER BY t.id_taquilla, t.nombre, t.comentario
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



    //================================================================================//
    // start - Consultar todas las líneas de los pedidos vinculados a una taquilla
    //================================================================================//
    if(TRUE){//aki siempre true!
        $sql_ped = "SELECT
                        p.id_pedido,
                        p.id_taquilla,
                        p.id_cliente,
                        p.fecha_pedido,
                        p.total,

                        COALESCE(m.total_pagado, 0) AS total_pagado

                    FROM pedidos p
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
                    ORDER BY p.id_pedido, p.fecha_pedido
        ";
        $stmt_ped = $conn->prepare($sql_ped);
        if (!$stmt_ped) {
            error_log('Error al preparar la consulta de pedidos en taquillas: ' . $conn->error);
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'error' => 'No se pudieron consultar los pedidos en taquillas.'
            ], JSON_UNESCAPED_UNICODE);
            $conn->close();
            exit;
        }
        $stmt_ped->execute();
        $result_ped = $stmt_ped->get_result();

        // Agrupar pedidos por taquilla
        $arr_pedidos_por_taquilla = [];

        while ($item = $result_ped->fetch_assoc()) {

            $id_taquilla_ped = $item['id_taquilla'];

            // Añadir la línea al array único de la taquilla
            $arr_pedidos_por_taquilla[$id_taquilla_ped][] = [
                'id_pedido'      => $item['id_pedido'],
                'id_taquilla'    => $item['id_taquilla'],
                'id_cliente'     => $item['id_cliente'],
                'fecha_pedido'   => $item['fecha_pedido'],
                'total'          => (float) $item['total'],
                'total_pagado'   => (float) $item['total_pagado'],
            ];
        }
        $stmt_ped->close();
    }
    //================================================================================//
    // end - Consultar todas las líneas de los pedidos vinculados a una taquilla
    //================================================================================//


    if($totalRows > 0){   
    
        $respuesta = [
            'success' => true,//aki sí hay datos
            'valorData' => 'hay_datos',
            'totalRows' => $totalRows,
            'arr_data' => []
        ];
    
        //recorrer los registros de conceptos encontrados
        while ($row = $result->fetch_assoc()) {
    
            $data = [
                'success' => true,

                'id_taquilla' => $row['id_taquilla'],
                'id_almacen' => $row['id_almacen'],
                'id_cliente' => $row['id_cliente'],
    
                //cliente
                'cliente_nombre' => $row['cliente_nombre'],
                'cliente_telefono' => $row['cliente_telefono'],
                'codigo_cliente' => $row['codigo_cliente'],

                //taquilla
                'nombre' => $row['nombre'],
                'comentario' => $row['comentario'],
                
                'codigo_taquilla' => $row['codigo_taquilla'],
                'codigo_apertura_old' => $row['codigo_apertura_old'],
                'codigo_apertura' => $row['codigo_apertura'],
                'estado_taquilla' => $row['estado_taquilla'],
        
                'created_at' => $row['created_at'],
                'updated_at' => $row['updated_at'],
    
                'arr_pedidos' => $arr_pedidos_por_taquilla[$row['id_taquilla']] ?? [],
    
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
