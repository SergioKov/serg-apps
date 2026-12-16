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
// $id_taquilla = $datos['id_taquilla'];//aki no hace falta $conn->real_escape_string(...) ya que uso consultas preparadas
$id_taquilla = filter_var(
    $datos['id_taquilla'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$id_taquilla || $id_taquilla <= 0) {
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
        WHERE t.id_taquilla = ?
    ";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception(
            'Error al preparar la consulta del registro: ' . $conn->error
        );
    }
    $stmt->bind_param(
        "i",
        $id_taquilla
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

        //====================================================================//
        // start - Consultar las líneas de pedidos de una taquilla
        //====================================================================//
        if(TRUE){//hago este bloque. lo pongo asi para poder minimizar

            $sql_ped = "SELECT
                    p.id_pedido,
                    p.id_taquilla,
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

                WHERE p.id_taquilla = ?
                    AND p.is_deleted = 0

                ORDER BY p.fecha_pedido ASC
            ";
            $stmt_ped = $conn->prepare($sql_ped);
            if (!$stmt_ped) {
                throw new Exception('Error al preparar la consulta de pedidos en la taquilla: ' . $conn->error);
            }
            $stmt_ped->bind_param("i", $id_taquilla);
            $stmt_ped->execute();
            $result_ped = $stmt_ped->get_result();

            $arr_pedidos = [];

            while ($item = $result_ped->fetch_assoc()) {

                $arr_pedidos[] = [
                    'id_pedido'    => $item['id_pedido'],
                    'id_taquilla'  => $item['id_taquilla'],
                    'fecha_pedido' => $item['fecha_pedido'],
                    'total'        => (float) $item['total'],
                    'total_pagado' => (float) $item['total_pagado']
                ];
            }
            $stmt_ped->close();
        }
        //====================================================================//
        // end - Consultar las líneas de pedidos de una taquilla
        //====================================================================//

        $respuesta = [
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

            'arr_pedidos' => $arr_pedidos,
        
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