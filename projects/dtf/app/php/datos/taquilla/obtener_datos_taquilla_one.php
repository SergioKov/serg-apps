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
        $id_taquilla = $datos['id_taquilla'];
    } 

}

$id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : null ;



include($niveles_para_subir . 'includes/connect_db.php');

//Consula el taquillas por su id 
$sql = "SELECT
            t.id_taquilla, 
            t.id_almacen, 
            
            p.id_cliente, 
            
            c.nombre AS cliente_nombre,
            c.telefono AS cliente_telefono,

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
$stmt->bind_param(
    "i",
    $id_taquilla
);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();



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
            throw new Exception('Error al preparar consulta de pedidos en la taquilla: ' . $conn->error);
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



    $data = [
        'success' => true,

        'id_taquilla' => $row['id_taquilla'],
        'id_almacen' => $row['id_almacen'],
        'id_cliente' => $row['id_cliente'],

        'cliente_nombre' => $row['cliente_nombre'],
        'cliente_telefono' => $row['cliente_telefono'],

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
    
    $data = [
        'success' => true,//AUNQUE NO TIENE DATOS , PONGO TRUE PARA QUE ENTRE EN EL BLOQUE
        'valorData' => 'no_tiene_datos'
    ];

}

//Cierro conexion con bd
$conn->close();

// Enviar respuesta al taquilla en formato JSON
header('Content-Type: application/json; charset=utf-8');
echo json_encode($data,JSON_UNESCAPED_UNICODE);

?>