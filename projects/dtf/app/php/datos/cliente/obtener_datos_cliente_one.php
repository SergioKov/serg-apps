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
                c.precio_fijo_dtf,
                c.precio_fijo_uv,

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
            'precio_fijo_dtf' => $row['precio_fijo_dtf'],
            'precio_fijo_uv' => $row['precio_fijo_uv'],
            'saldo' => $row['saldo'],
    
            'created_at' => $row['created_at'],
            'updated_at' => $row['updated_at'],
        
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