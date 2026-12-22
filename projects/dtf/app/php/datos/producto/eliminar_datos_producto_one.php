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
// $id_producto = $datos['id_producto'];//aki no hace falta $conn->real_escape_string(...) ya que uso consultas preparadas
$id_producto = filter_var(
    $datos['id_producto'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$id_producto || $id_producto <= 0) {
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
                    id_producto, 
                    nombre, 
                    cantidad_min, 
                    descripcion, 
                    precio_compra,
                    precio_venta,
                    created_at, 
                    updated_at                    
                FROM productos 
                WHERE id_producto = ?
                LIMIT 1
                FOR UPDATE
    ";
    $stmt = $conn->prepare($sql_init);
    if (!$stmt) {
        throw new Exception(
            'Error al preparar la consulta del almacén: ' . $conn->error
        );
    }
    $stmt->bind_param("i", $id_producto);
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

        $id_producto_bd = (int) $row['id_producto'];

        $total_registros_bon = 0;//bonos
        $total_registros_tar = 0;//tarifas

        // -------------------------------------------------------
        // 4.3. Comprobar bonos asociados
        // -------------------------------------------------------
        if(TRUE){//siempre hago la comprobacion de bonos
            $sql_bon = "SELECT COUNT(*) AS total_registros
                        FROM bonos
                        WHERE id_producto = ?
            ";
            $stmt_bon = $conn->prepare($sql_bon);
            if (!$stmt_bon) {
                throw new Exception(
                    'Error al preparar la consulta de bonos: ' . $conn->error
                );
            }
            $stmt_bon->bind_param("i", $id_producto_bd);
            if (!$stmt_bon->execute()) {
                throw new Exception(
                    'Error al consultar bonos: ' . $stmt_bon->error
                );
            }
            $row_bon = $stmt_bon->get_result()->fetch_assoc();
            $total_registros_bon = (int) $row_bon['total_registros'];
            $stmt_bon->close();
        }


        // -------------------------------------------------------
        // 4.4. Comprobar tarifas asociadas
        // -------------------------------------------------------
        if(TRUE){//siempre hago la comprobacion de tarifas
            $sql_tar = "SELECT COUNT(*) AS total_registros
                        FROM tarifas
                        WHERE id_producto = ?
            ";
            $stmt_tar = $conn->prepare($sql_tar);
            if (!$stmt_tar) {
                throw new Exception(
                    'Error al preparar la consulta de tarifas: ' . $conn->error
                );
            }
            $stmt_tar->bind_param("i", $id_producto_bd);
            if (!$stmt_tar->execute()) {
                throw new Exception(
                    'Error al consultar tarifas: ' . $stmt_tar->error
                );
            }
            $row_tar = $stmt_tar->get_result()->fetch_assoc();
            $total_registros_tar = (int) $row_tar['total_registros'];
            $stmt_tar->close();
        }


        //calculo total de todos los registros que impiden la eliminación
        $total_registros = $total_registros_bon + $total_registros_tar;


        // -------------------------------------------------------
        // 4.4. Decidir si se permite eliminar
        // -------------------------------------------------------
        if ($total_registros > 0) {
            // No permitir eliminar el producto, porque tiene registros en otras tablas
            
            $conn->rollback();
            $transaccion_iniciada = false;            

            if($total_registros === 1){//un registro
                $frase_start = '<p>No se puede eliminar el producto porque tiene un registro relacionado.</p>';
                $frase_end = '<p>Elimina primero ese registro.</p>';
            }else {//varios registros
                $frase_start = '<p>No se puede eliminar el producto porque tiene varios registros relacionados.</p>';
                $frase_end = '<p>Elimina primero esos registros.</p>';
            }

            $frase = '';

            if($total_registros_bon > 0){
                $frase .= '<p><span>Bonos: </span> <b>' . $total_registros_bon . '</b></p>';
            }
            if($total_registros_tar > 0){
                $frase .= '<p><span>Tarifas: </span> <b>' . $total_registros_tar . '</b></p>';
            }

            //$http_code = 409;//Conflicto: no se puede eliminar un cliente con movimientos 
            //$http_code es correcto. pero lo comento para mostrar aviso por JS

            $respuesta = [
                'success' => false,
                'valorData' => 'tiene registros en otras tablas',
                'error' => $frase_start
                    . '<div class="d_frase">' . $frase . '</div>'
                    . $frase_end,
                'total_registros_bon' => $total_registros_bon,
                'total_registros_tar' => $total_registros_tar
            ];

        } else {
            
            // permitir eliminar el almacén

            // ---------------------------------------------------
            // 4.5. Eliminar producto
            // ---------------------------------------------------
            $sql_delete = "DELETE FROM 
                                productos 
                            WHERE id_producto = ?
            ";
            $stmt_delete = $conn->prepare($sql_delete);
            if (!$stmt_delete) {
                throw new Exception(
                    'Error al preparar DELETE: ' . $conn->error
                );
            }
            $stmt_delete->bind_param("i", $id_producto_bd);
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

                'id_producto' => $row['id_producto'],
                'nombre' => $row['nombre'],
                'cantidad_min' => $row['cantidad_min'],
                'descripcion' => $row['descripcion'],
                'precio_compra' => $row['precio_compra'],
                'precio_venta' => $row['precio_venta'],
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