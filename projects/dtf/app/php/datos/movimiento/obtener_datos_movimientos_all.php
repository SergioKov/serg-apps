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
                m.id_movimiento, 
                m.id_concepto, 
                m.id_cliente, 
                m.id_pedido, 

                c.nombre,
                c.telefono,
                c.codigo_cliente,
                
                m.tipo_movimiento,

                con.nombre as concepto_nombre, 
                
                m.fecha_movimiento,
                m.importe,
                m.metodo_pago,

                m.titulo,
                m.comentario, 
                m.confirmado,

                m.created_at, 
                m.updated_at
                
            FROM movimientos m
            LEFT JOIN clientes c ON c.id_cliente = m.id_cliente
            LEFT JOIN conceptos con ON con.id_concepto = m.id_concepto
            WHERE m.is_deleted = 0
            ORDER BY m.fecha_movimiento DESC, m.id_concepto, m.tipo_movimiento, m.metodo_pago, m.titulo, m.comentario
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
    
        //recorrer los registros de conceptos encontrados
        while ($row = $result->fetch_assoc()) {
    
            $data = [
                'success' => true,

                'id_movimiento' => $row['id_movimiento'],
                'id_concepto' => $row['id_concepto'],
                'id_cliente' => $row['id_cliente'],
                'id_pedido' => $row['id_pedido'],
                
                //cliente
                'nombre' => $row['nombre'],
                'telefono' => $row['telefono'],
                'codigo_cliente' => $row['codigo_cliente'],            
        
                'tipo_movimiento' => $row['tipo_movimiento'],
    
                //concepto
                'concepto_nombre' => $row['concepto_nombre'],
        
                'fecha_movimiento' => $row['fecha_movimiento'],
                'importe' => $row['importe'],
                'metodo_pago' => $row['metodo_pago'],
        
                'titulo' => $row['titulo'],
                'comentario' => $row['comentario'],
                'confirmado' => $row['confirmado'],
        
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
