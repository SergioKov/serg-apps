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
// 4. ELIMINAR TAQUILLA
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
                    id_taquilla, 
                    id_almacen,

                    nombre, 
                    comentario, 
                    codigo_taquilla,
                    codigo_apertura_old,
                    codigo_apertura,
                    estado_taquilla,
                    created_at, 
                    updated_at
                    
                FROM taquillas 
                WHERE id_taquilla = ?
                LIMIT 1
                FOR UPDATE
    ";
    $stmt = $conn->prepare($sql_init);
    if (!$stmt) {
        throw new Exception(
            'Error al preparar la consulta de la taquilla: ' . $conn->error
        );
    }
    $stmt->bind_param("i", $id_taquilla);
    if (!$stmt->execute()) {
        throw new Exception(
            'Error al buscar la taquilla: ' . $stmt->error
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
            'error' => 'La taquilla no existe.'
        ];

    } else {//existe el registro

        $id_taquilla_bd = (int) $row['id_taquilla'];

        $total_registros_ped = 0;

        // -------------------------------------------------------
        // 4.3. Comprobar pedidos asociados
        // -------------------------------------------------------
        if(TRUE){//siempre hago la comprobacion de pedidos
            $sql_ped = "SELECT COUNT(*) AS total_registros
                        FROM pedidos
                        WHERE id_taquilla = ?
            ";
            $stmt_ped = $conn->prepare($sql_ped);
            if (!$stmt_ped) {
                throw new Exception(
                    'Error al preparar la consulta de pedidos: ' . $conn->error
                );
            }
            $stmt_ped->bind_param("i", $id_taquilla_bd);
            if (!$stmt_ped->execute()) {
                throw new Exception(
                    'Error al consultar pedidos: ' . $stmt_ped->error
                );
            }
            $row_ped = $stmt_ped->get_result()->fetch_assoc();
            $total_registros_ped = (int) $row_ped['total_registros'];
            $stmt_ped->close();
        }


        //calculo total de todos los registros que impiden la eliminación
        $total_registros = $total_registros_ped;


        // -------------------------------------------------------
        // 4.4. Decidir si se permite eliminar
        // -------------------------------------------------------
        if ($total_registros > 0) {
            // No permitir eliminar la taquilla, porque tiene registros en otras tablas
            
            $conn->rollback();
            $transaccion_iniciada = false;            

            if($total_registros === 1){//un registro
                $frase_start = '<p>No se puede eliminar la taquilla porque tiene un registro relacionado.</p>';
                $frase_end = '<p>Elimina primero ese registro.</p>';
            }else {//varios registros
                $frase_start = '<p>No se puede eliminar la taquilla porque tiene varios registros relacionados.</p>';
                $frase_end = '<p>Elimina primero esos registros.</p>';
            }

            $frase = '';

            if($total_registros_ped > 0){
                $frase .= '<p><span>Pedidos: </span> <b>' . $total_registros_ped . '</b></p>';
            }

            //$http_code = 409;//Conflicto: no se puede eliminar un cliente con movimientos 
            //$http_code es correcto. pero lo comento para mostrar aviso por JS

            $respuesta = [
                'success' => false,
                'valorData' => 'tiene registros en otras tablas',
                'error' => $frase_start
                    . '<div class="d_frase">' . $frase . '</div>'
                    . $frase_end,
                'total_registros_ped' => $total_registros_ped
            ];

        } else {

            // permitir eliminar la taquilla

            // ---------------------------------------------------
            // 4.5. Eliminar taquilla
            // ---------------------------------------------------
            $sql_delete = "DELETE FROM 
                                taquillas 
                            WHERE id_taquilla = ?
            ";
            $stmt_delete = $conn->prepare($sql_delete);
            if (!$stmt_delete) {
                throw new Exception(
                    'Error al preparar DELETE: ' . $conn->error
                );
            }
            $stmt_delete->bind_param("i", $id_taquilla_bd);
            if (!$stmt_delete->execute()) {
                throw new Exception(
                    'Error al ejecutar DELETE: ' . $stmt_delete->error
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

                'id_taquilla' => $row['id_taquilla'],
                'id_almacen' => $row['id_almacen'],
                'nombre' => $row['nombre'],
                'comentario' => $row['comentario'],
                'codigo_taquilla' => $row['codigo_taquilla'],
                'codigo_apertura_old' => $row['codigo_apertura_old'],
                'codigo_apertura' => $row['codigo_apertura'],
                'estado_taquilla' => $row['estado_taquilla'],
                'created_at' => $row['created_at'],
                'updated_at' => $row['updated_at'],

                'fecha_hora' => date('Y-m-d H:i:s')
            ];
        }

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