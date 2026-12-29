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


// ======================================================
// Validar campos obligatorios
// ======================================================
$campo_obligatorio = 'nombre';
if (!isset($datos[$campo_obligatorio]) || trim((string)$datos[$campo_obligatorio]) === '') {
    $respuesta = [
        'success' => false,
        'error' => 'El campo ' . $campo_obligatorio . ' es obligatorio.',
        'dic_code' => 'd301'
    ];
    responderJSON($respuesta, 400);//400 - Datos recibidos incorrectos
}
// ======================================================
// end - Validar campos obligatorios
// ======================================================


/*
// NO SÉ SI NECESITO ESTE CÓDIGO. LO DEJO PARA AVERIGUAR LUEGO!!!
// Recuperar los valores
// if(isset($_SESSION['username']) && isset($_SESSION['id_user']) ) {//antes
if( !empty($_SESSION['id_user']) && !empty($_SESSION['username'])) {//para pruebas, quitar en prod
    //$id_user_logged = $_SESSION['id_user'];
    //$username_logged = $_SESSION['username'];
    $id_user_logged = 1;
    $username_logged = 'demo_user';
    //echo json_encode(['mensaje' => 'sesion username_logged: ' . $username_logged ]);        
} else {
    $id_user_logged = 5;
    $username_logged = 'user_test_no_borrar';
    //echo json_encode(['mensaje' => $username_logged]);
    //writeLog("No existe sessión. Para insertar datos hay que loguearse antes. Solicitud incorrecta.");

    $respuesta = [
        'success' => false,
        'error' => 'No existe sesión. Para insertar datos hay que iniciar sesión.',
        'dic_code' => 'd245'
    ];
    responderJSON($respuesta, 401);//401 - Usuario no autenticado
}
//echo_json_x($id_user_logged, 'id_user_logged');
*/


// ======================================================
// Comprobar si existe una sesión autenticada
// ======================================================
if( empty($_SESSION['id_user']) || empty($_SESSION['username']) ) {
    $respuesta = [
        'success' => false,
        'error' => 'No existe una sesión activa. Para realizar esta operación debes iniciar sesión.',
        'dic_code' => 'd245'
    ];
    responderJSON($respuesta, 401);//401 - Usuario no autenticado
}
// ======================================================
// end - Comprobar si existe una sesión autenticada
// ======================================================



// Obtener datos del usuario autenticado
$id_user_logged = (int) $_SESSION['id_user'];
$username_logged = $_SESSION['username'];
//echo_json_x($id_user_logged, 'id_user_logged');
//echo_json_x($username_logged, 'username_logged');


$transaccion_iniciada = false;
$http_code = 200;


try {

    // ===========================================================
    // 1. Normalizar datos recibidos
    // ===========================================================
    //ya que uso consulta preparada (prepared statements + bind_param()), no hay que usar $conn->real_escape_string()
    $id_producto = $datos['id_producto'];
    $nombre = $datos['nombre'];
    $cantidad_min = $datos['cantidad_min'];
    $descripcion = $datos['descripcion'];
    $precio_compra = ($datos['precio_compra'] === '') ? null : $datos['precio_compra'];//si viene vacio => null
    $precio_venta = ($datos['precio_venta'] === '') ? null : $datos['precio_venta'];//si viene vacio => null
    
    //variables de busqueda
    $producto_search = normalizeSearchText($nombre ?? '');
    
    if($descripcion){
        $producto_search .= ' __|__ ' . normalizeSearchText($descripcion ?? '');
    }

    //IMPORTANTE! Normalizar Windows/Mac/Linux (debe estar con bind_param())
    $nombre = str_replace(["\r\n", "\r"], "\n", $nombre);
    $descripcion = str_replace(["\r\n", "\r"], "\n", $descripcion);    
    // ===========================================================
    // end - 1. Normalizar datos recibidos
    // ===========================================================


    //debug_log_x($data, 'data');
    //echo_json_x($data, 'data');

    // Obtener la fecha y hora actual
    $fechaHoraActual = date("Y-m-d H:i:s");


    // ===========================================================
    // 2. Iniciar transacción
    // ===========================================================
    $conn->begin_transaction();
    $transaccion_iniciada = true;


    // ===========================================================
    // 3. Buscar y bloquear el registro existente
    // ===========================================================
    $sql_prep = "SELECT 
                    id_producto 
                FROM productos 
                WHERE id_producto = ?   
                LIMIT 1 
                FOR UPDATE
    ";
    $stmt = $conn->prepare($sql_prep);
    if (!$stmt) {
        throw new Exception(
            'Error al preparar la consulta del registro: ' . $conn->error
        );
    }
    $stmt->bind_param("i", $id_producto);
    if (!$stmt->execute()) {
        throw new Exception(
            'Error al buscar el registro: ' . $stmt->error
        );
    }
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    //debug_log_x($row, 'row');

    if($row) {
        $hay_id_producto_en_tabla = true;
        $stored_id_producto = (int) $row["id_producto"];;
    } else {
        $hay_id_producto_en_tabla = false;
        $stored_id_producto = null;
    }
    //echo_json_x($hay_id_producto_en_tabla, 'hay_id_producto_en_tabla');





    //===============================================================//
    // start - UPSERT
    //===============================================================//
    $action_tipo = ($hay_id_producto_en_tabla)
        ? 'is_update_producto' 
        : 'is_insert_producto';

    $id_producto_upsert = ($hay_id_producto_en_tabla)
        ? $id_producto
        : null;

    //consulta UPSERT
    $sql2_upsert = "INSERT INTO productos
                    (
                        id_producto,
                    
                        nombre,
                        cantidad_min,
                        producto_search,
                        descripcion,
                    
                        precio_compra,
                        precio_venta,
                    
                        created_at
                    )        
                    VALUES
                    (
                        ?,
                    
                        ?, ?, ?, ?,
                        
                        ?, ?, 
                    
                        NOW()
                    )
                    
                    ON DUPLICATE KEY UPDATE
                    
                        nombre = VALUES(nombre),
                        cantidad_min = VALUES(cantidad_min),
                        producto_search = VALUES(producto_search),
                        descripcion = VALUES(descripcion),                    
                    
                        precio_compra = VALUES(precio_compra),
                        precio_venta = VALUES(precio_venta),
                    
                        updated_at = NOW()
    ";
    //mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);//para ver el error exacto
    $stmt = $conn->prepare($sql2_upsert);
    if (!$stmt) {
        throw new Exception(
            'Error al preparar UPSERT: ' . $conn->error
        );
    }
    $stmt->bind_param(
        "isdssdd",
    
        $id_producto_upsert,
    
        $nombre,
        $cantidad_min,
        $producto_search,
        $descripcion,
    
        $precio_compra,
        $precio_venta
    );
    if (!$stmt->execute()) {
        throw new Exception(
            'Error UPSERT: ' . $stmt->error
        );
    }

    // Guardar ID generado antes de ejecutar otras consultas
    $id_producto_insertado = (int) $conn->insert_id;//importante! si se inserta tendrá id de insert, lo guardo en esta variable ya que con otras consultas (si hay) $conn->insert_id se modifica y no es el valor correcto para mi!!!
    $stmt->close();
    //===============================================================//
    // end - UPSERT
    //===============================================================//


    // ===========================================================
    // 6. Preparar respuesta
    // ===========================================================
    if($hay_id_producto_en_tabla){//si es update, id_producto ya lo tengo
        $action_val = 'is_update';
        $id_producto_val = (int) $stored_id_producto;
        $mensaje_val = 'Datos actualizados correctamente.';
    }else{//es insert
        $action_val = 'is_insert';
        $id_producto_val = (int) $id_producto_insertado;//es id insertado del producto nuevo de esta $conn
        $mensaje_val = 'Datos insertados correctamente.';
    }
    // ===========================================================
    // end - 6. Preparar respuesta
    // ===========================================================

    //si no hay errores y se ha guradado upsert correctamente
    //sigo adelante...
    //si hay errores, salto a catch()


    // Todas las operaciones se han completado correctamente
    // ===========================================================
    // 7. Confirmar transacción
    // ===========================================================
    $conn->commit();
    $transaccion_iniciada = false;

    $respuesta = [
        'success' => true,
        'id_producto' => $id_producto_val,
        'action' => $action_val,
        'action_tipo' => $action_tipo,
        'mensaje' => $mensaje_val
    ];

} catch (Throwable $e) {

    // Deshacer todas las operaciones
    if ($transaccion_iniciada) {
        $conn->rollback();//deshacer operaciones
        $transaccion_iniciada = false;
    }

    if($hay_id_producto_en_tabla){
        $error_text = 'Error al actualizar los datos. El registro permanece sin cambios.';
    }else{
        $error_text = 'Error al insertar los datos. El registro no se ha guardado.';
    }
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
    // 8. CERRAR CONEXIÓN Y DEVOLVER RESPUESTA
    // ===============================================================
    $conn->close();

}


// ===============================================================
// 9. DEVOLVER RESPUESTA
// ===============================================================
// Enviar respuesta en formato JSON
responderJSON($respuesta, $http_code);

?>
