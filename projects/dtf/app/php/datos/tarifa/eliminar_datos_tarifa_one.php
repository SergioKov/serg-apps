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
// $id_tarifa = $datos['id_tarifa'];//aki no hace falta $conn->real_escape_string(...) ya que uso consultas preparadas
$id_tarifa = filter_var(
    $datos['id_tarifa'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$id_tarifa || $id_tarifa <= 0) {
    $respuesta = [
        'success' => false,
        'error' => 'El ID del pedido no es válido.',
        'dic_code' => 'd251'
    ];
    responderJSON($respuesta, 400);//400 - Datos recibidos incorrectos 
}
// ===============================================================
// end - 3. VALIDAR ID
// ===============================================================


$id_user_logged = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : null ;
//echo_json_x($datos, 'datos');


/*
//luego añadire comprobacion de permisos de usuario para eliminar conceptos
//por ahora lo comento...!
if (
    empty($_SESSION['id_user']) ||
    !isset($_SESSION['email']) ||
    $_SESSION['email'] !== 'sergiokovalchuk@gmail.com'
) {
    $respuesta = [
        'success' => false,
        'valorData' => '80.no_tiene_permisos',
        'error' => 'El usuario no tiene permisos para eliminar conceptos.',
        'dic_code' => 'd...'
    ];
    responderJSON($respuesta, 403);
}
*/



// ===============================================================
// 4. ELIMINAR BONO
// ===============================================================
$transaccion_iniciada = false;
$http_code = 200;//respuesta correcta por defecto. luego se reasigna si hay errores.


try {

    $conn->begin_transaction();
    $transaccion_iniciada = true;

    // -----------------------------------------------------------
    // 4.1. Buscar y bloquear el almacen
    // -----------------------------------------------------------
    $sql_init = "SELECT 
                    id_tarifa, 
                    nombre, 
                    descripcion, 
                    cantidad_desde,
                    cantidad_hasta,
                    precio,
                    created_at, 
                    updated_at
                    
                FROM tarifas 
                WHERE id_tarifa = ?
                LIMIT 1
                FOR UPDATE
    ";
    $stmt = $conn->prepare($sql_init);
    if (!$stmt) {
        throw new Exception(
            'Error al preparar la consulta del almacén: ' . $conn->error
        );
    }
    $stmt->bind_param("i", $id_tarifa);
    if (!$stmt->execute()) {
        throw new Exception(
            'Error al buscar el almacén: ' . $stmt->error
        );
    }
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    //debug_log_x($row, 'row');
    //echo_json_x($sql_init, 'sql');


    if (!$row) {//no existe el registro

        $conn->rollback();
        $transaccion_iniciada = false;

        //$http_code = 404;//Concepto no encontrado
        //$http_code es correcto. pero lo comento para mostrar aviso por JS

        $respuesta = [
            'success' => false,
            'valorData' => 'no_tiene_datos',
            'error' => 'El bono no existe.'
        ];

    } else {//existe el registro

        $id_tarifa_bd = (int) $row['id_tarifa'];

        // ---------------------------------------------------
        // 4.5. Eliminar bono
        // ---------------------------------------------------
        $sql_delete = "DELETE FROM 
                            tarifas 
                        WHERE id_tarifa = ?
        ";
        $stmt_delete = $conn->prepare($sql_delete);
        if (!$stmt_delete) {
            throw new Exception(
                'Error al preparar DELETE: ' . $conn->error
            );
        }
        $stmt_delete->bind_param("i", $id_tarifa_bd);
        if (!$stmt_delete->execute()) {
            throw new Exception(
                'Error al eliminar el registro: ' . $stmt_delete->error
            );
        }
        $filas_eliminadas = $stmt_delete->affected_rows;
        $stmt_delete->close();
        if ($filas_eliminadas !== 1) {
            throw new Exception(
                'No se ha podido confirmar la eliminación del registro.'
            );
        }

        // Confirmar transacción
        $conn->commit();
        $transaccion_iniciada = false;

        $respuesta = [
            'success' => true,
            'valorData' => 'registro_eliminado',
            'mensaje' => 'El registro se ha eliminado con éxito.',

            'id_tarifa' => $row['id_tarifa'],
            'nombre' => $row['nombre'],
            'descripcion' => $row['descripcion'],
            'cantidad_desde' => $row['cantidad_desde'],
            'cantidad_hasta' => $row['cantidad_hasta'],
            'precio' => $row['precio'],
            'created_at' => $row['created_at'],
            'updated_at' => $row['updated_at'],

            'fecha_hora' => date('Y-m-d H:i:s')
        ];

    }

} catch (Throwable $e) {

    if ($transaccion_iniciada) {
        $conn->rollback();
    }

    $error_text = 'Error al eliminar el registro. Los datos se mantienen intactos.';
    writeLog($error_text . ' [' . $e->getMessage() . ']','ERROR');//error solo en log para verlo yo

    //$http_code = 500;//Error inesperado de PHP o SQL
    //$http_code es correcto. pero lo comento para mostrar aviso por JS

    $respuesta = [
        'success' => false,
        'error' => $error_text,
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