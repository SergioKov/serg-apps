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
        //aki no uso parámetros. solo consulto datos.
        //meteré algun codigo aki luego, pero lo dejo por si acaso...

    } 

}



include($niveles_para_subir . 'includes/connect_db.php');


//echo_json_x($datos, 'datos');
//echo_json_x($words_input);
//echo_json_x($modo);



//Consula todos los taquillas no eliminados 
$sql_init = "SELECT 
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
                        
            WHERE t.is_deleted = 0
            ORDER BY t.id_taquilla, t.nombre, t.comentario
";
$stmt = $conn->prepare($sql_init);
//$stmt->bind_param();//aki no hace falta por no haber '?'; //ejemplo: $stmt->bind_param("i", $id_taquilla);
$stmt->execute();
$result = $stmt->get_result();


//hacer test en HOSTALIA
/*
if (!$result) {
    die("Error en la consulta: " . $conn->error);
}else{
	echo "Filas encontradas: " . $result->num_rows;
	die("<p>ok en la consulta</p>");
}
*/






//================================================================================//
// start - Consultar todas las líneas de los pedidos vinculados a una taquilla
//================================================================================//
{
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
        error_log('Error al preparar consulta de pedidos en taquillas: ' . $conn->error);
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







if($result->num_rows > 0){   
    
    $result_data = [
        'success' => true,//AUNQUE NO TIENE DATOS , PONGO TRUE PARA QUE ENTRE EN EL BLOQUE
        'valorData' => 'hay_datos',
        'totalRows' => $result->num_rows,
        'arr_data' => []
    ];

    //recorrer los registros de taquillas encontrados
    while ($row = $result->fetch_assoc()) {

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

            'arr_pedidos' => $arr_pedidos_por_taquilla[$row['id_taquilla']] ?? [],

            'valorData' => 'hay_datos'
        ];

        $result_data['arr_data'][] = $data;
    }
    
}else{
    
    $result_data = [
        'success' => false,//AUNQUE NO TIENE DATOS , PONGO TRUE PARA QUE ENTRE EN EL BLOQUE
        'valorData' => 'no_tiene_datos'
    ];

}

//Cierro conexion con bd
$conn->close();

// Enviar respuesta al taquilla en formato JSON
header('Content-Type: application/json; charset=utf-8');
echo json_encode($result_data,JSON_UNESCAPED_UNICODE);

?>
