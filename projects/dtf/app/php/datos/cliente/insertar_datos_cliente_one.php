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
$campo_obligatorio = 'telefono';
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
    $id_cliente = $datos['id_cliente'];
    $nombre = $datos['nombre'];
    // $telefono = $datos['telefono'];//antes
    // $email = $datos['email'];//antes
    $telefono = ($datos['telefono'] === '') ? null : $datos['telefono'];//si viene vacio => null
    $codigo_cliente = ($datos['codigo_cliente'] === '') ? null : $datos['codigo_cliente'];//si viene vacio => null
    $email = ($datos['email'] === '') ? null : $datos['email'];//si viene vacio => null
    $direccion = $datos['direccion'];
    $comentario = $datos['comentario'];
    $taquilla = ($datos['taquilla'] === '') ? null : $datos['taquilla'];//si viene vacio => null
    $descuento = ($datos['descuento'] === '') ? null : $datos['descuento'];//si viene vacio => null

    $arr_precios_fijos = $datos['arr_precios_fijos'] ?? [];//si no existe -> asigno array vacío
    
    //variables de busqueda
    $cliente_search = normalizeSearchText($nombre ?? '');
    
    if($telefono){
        $cliente_search .= ' __|__ ' . normalizeSearchText($telefono ?? '');
    }
    if($comentario){
        $cliente_search .= ' __|__ ' . normalizeSearchText($comentario ?? '');
    }

    //IMPORTANTE! Normalizar Windows/Mac/Linux (debe estar con bind_param())
    $nombre = str_replace(["\r\n", "\r"], "\n", $nombre);
    $direccion = str_replace(["\r\n", "\r"], "\n", $direccion);    
    $comentario = str_replace(["\r\n", "\r"], "\n", $comentario);
    // ===========================================================
    // end - 1. Normalizar datos recibidos
    // ===========================================================


    //debug_log_x($data, 'data');
    //echo_json_x($data, 'data');

    // Obtener la fecha y hora actual
    $fechaHoraActual = date("Y-m-d H:i:s");
    
    //verificación de datos
    $existe_telefono_o_email = false;//por defecto
    $existe_codigo_cliente = false;//por defecto
    $frase_codigo_cliente = '';//por defecto. si hay frase se reasinará
    $mensaje_aviso = '';



    // ===========================================================
    // 2. Iniciar transacción
    // ===========================================================
    $conn->begin_transaction();
    $transaccion_iniciada = true;


    // ===========================================================
    // 3. Buscar y bloquear el registro existente
    // ===========================================================
    $sql_prep = "SELECT 
                    id_cliente 
                FROM clientes 
                WHERE id_cliente = ? 
                LIMIT 1 
                FOR UPDATE
    ";
    $stmt = $conn->prepare($sql_prep);
    if (!$stmt) {
        throw new Exception(
            'Error al preparar la consulta del registro: ' . $conn->error
        );
    }
    $stmt->bind_param("i", $id_cliente);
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
        $hay_id_cliente_en_tabla = true;
        $stored_id_cliente = (int) $row["id_cliente"];
    } else {
        $hay_id_cliente_en_tabla = false;
        $stored_id_cliente = null;
    }
    //echo_json_x($hay_id_cliente_en_tabla, 'hay_id_cliente_en_tabla');


    //===============================================================//
    // start - UPSERT
    //===============================================================//
    $action_tipo = ($hay_id_cliente_en_tabla)
        ? 'is_update_cliente' 
        : 'is_insert_cliente';

    $id_cliente_upsert = ($hay_id_cliente_en_tabla)
        ? $id_cliente
        : null;


    //===================================================================================
    //start - busco si existe ya el cliente con los datos duplicados
    //===================================================================================
    if ($telefono !== null || $email !== null || $codigo_cliente !== null) {
        
        $condiciones = [];
        $params = [];
        $types = '';
    
        // Comprobar teléfono
        if ($telefono !== null) {
            $condiciones[] = "telefono = ?";
            $params[] = $telefono;
            $types .= 's';
        }

        // Comprobar código de cliente
        if ($codigo_cliente !== null) {
            $condiciones[] = "codigo_cliente = ?";
            $params[] = $codigo_cliente;
            $types .= 's';
        }

        // Comprobar email
        if ($email !== null) {
            $condiciones[] = "email = ?";
            $params[] = $email;
            $types .= 's';
        }

        //consulta para sacar datos duplicados
        $sql_prep = "SELECT
                        id_cliente,
                        nombre,
                        telefono,
                        codigo_cliente,
                        email
                    FROM clientes
                    WHERE (" . implode(' OR ', $condiciones) . ")
        ";
        // Si estamos editando, excluimos al propio cliente
        if ($hay_id_cliente_en_tabla) {
            $sql_prep .= " AND id_cliente <> ?";
            $params[] = $id_cliente;
            $types .= 'i';
        }    
        

        // ===========================================================
        // start - ver la consulta “final” (sólo para debug, no ejecutar así en producción):
        // ===========================================================
        $finalSQL = '';//por defecto, para no modificar la variable $respuesta
        if(TRUE){//para debuguear -> TRUE, para no debuguear y producción -> FALSE 
            $finalSQL = $sql_prep;
            foreach ($params as $p) {
                $safe = "'" . $p . "'";
                $pos = strpos($finalSQL, "?");
                if ($pos !== false) {
                    $finalSQL = substr_replace($finalSQL, $safe, $pos, 1);
                }
            }
            //IMPORTANTE! Normalizar Windows/Mac/Linux (debe estar con bind_param())
            //quito todos los saltos de línea para que se vea bien en la consola JS o en debug_log_x()
            $finalSQL = str_replace(["\r\n", "\r", "\n"], "", $finalSQL);
        }
        // ===========================================================
        // end - ver la consulta “final” (sólo para debug, no ejecutar así en producción):
        // ===========================================================
        //debug_log_x($finalSQL, 'finalSQL');//para ver la consulta preparada para debuguear
        //echo_json_x($finalSQL, 'finalSQL');//para ver la consulta preparada para debuguear


        $stmt = $conn->prepare($sql_prep);    
        if (!$stmt) {
            throw new Exception(
                'Error al preparar la consulta de búsqueda de teléfono, email y código: ' . $conn->error
            );
        }    
        // Si parametros de búsqueda o filtros no es vacío, construyo parameters
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }    
        if (!$stmt->execute()) {
            throw new Exception(
                'Error al ejecutar la consulta de búsqueda de teléfono, email y código: ' . $stmt->error
            );
        }    
        $result = $stmt->get_result();

        // Inicializar variables
        $existe_telefono_o_email = false;
        $existe_codigo_cliente = false;

        $frase_telefono_email = '';
        $frase_codigo_cliente = '';

        // Recorrer todos los clientes encontrados
        while ($row = $result->fetch_assoc()) {

            $frase = '';

            // Teléfono duplicado
            if (
                $telefono !== null &&
                $row['telefono'] !== null &&
                $row['telefono'] === $telefono
            ) {
                $existe_telefono_o_email = true;
                $frase .= '<p>Teléfono: <b>' . $row['telefono'] . '</b></p>';
            }

            // Email duplicado
            if (
                $email !== null &&
                $row['email'] !== null &&
                $row['email'] === $email
            ) {
                $existe_telefono_o_email = true;
                $frase .= '<p>Email: <b>' . $row['email'] . '</b></p>';
            }

            // Código de cliente duplicado
            if (
                $codigo_cliente !== null &&
                $row['codigo_cliente'] !== null &&
                (string)$row['codigo_cliente'] === (string)$codigo_cliente
            ) {
                $existe_codigo_cliente = true;

                $frase_codigo_cliente .=
                    '<p><span>'
                        . '<span class="da_id">' . $row['id_cliente'] . '</span> &nbsp;'
                        . '<span>' . htmlspecialchars($row['nombre']) . '</span>'
                    . '</span>'
                    . ' <b>' . $row['codigo_cliente'] . '</b></p>';
            }

            // Acumular datos de teléfono y email duplicados
            if ($frase !== '') {

                $frase_telefono_email .=
                    '<p>Ya existe el cliente <b>'
                    . $row['nombre'] . ' (id: ' . $row['id_cliente']
                    . ')</b> con estos datos:</p>'
                    . '<div class="d_frase">' . $frase . '</div>';
            }

        }//end while

        // Aviso por código de cliente duplicado
        if ($existe_codigo_cliente) {

            $mensaje_aviso =
                '<p>Existen estos clientes con el código de cliente '
                . '<b>' . htmlspecialchars($codigo_cliente) . '</b>:</p>'

                . '<div class="d_frase">'
                . $frase_codigo_cliente
                . '</div>'

                . '<h3>¡Ten cuidado!</h3>'
                . '<p>Puedes confundir clientes con el mismo código de cliente. '
                . 'Fíjate bien en su teléfono, que es único y no podrá repetirse.</p>';
        }

        $stmt->close();

        // Bloquear si existe teléfono o email duplicado
        if ($existe_telefono_o_email) {

            $respuesta = [
                'success' => false,
                'error' =>
                    $frase_telefono_email
                    . '<h3>¡Recuerda!</h3>'
                    . '<p>Teléfono y email deben ser únicos. '
                    . '<br>Verifica estos datos.</p>',
                'dic_code' => 'd245'
            ];

            responderJSON($respuesta);
        }

        // Aviso por código de cliente duplicado
        if ($existe_codigo_cliente) {
            //$mensaje_aviso = $frase_codigo_cliente;
        }
    }    
    //===================================================================================
    //end - si es un nuevo cliente, busco si existe ya el cliente con el telefono introducido
    //===================================================================================


    //consulta UPSERT
    $sql2_upsert = "INSERT INTO clientes
                    (
                        id_cliente,
                    
                        nombre,
                        cliente_search,

                        telefono,
                        codigo_cliente,
                        email,
                    
                        direccion,
                        comentario,
                        taquilla,
                        descuento,
                                        
                        created_at
                    )        
                    VALUES
                    (
                        ?,
                    
                        ?, ?, 
                        
                        ?, ?, ?,
                    
                        ?, ?, ?, ?,
                    
                        NOW()
                    )
                    
                    ON DUPLICATE KEY UPDATE
                    
                        nombre = VALUES(nombre),
                        cliente_search = VALUES(cliente_search),
                    
                        telefono = VALUES(telefono),
                        codigo_cliente = VALUES(codigo_cliente),
                        email = VALUES(email),

                        direccion = VALUES(direccion),
                        comentario = VALUES(comentario),
                        taquilla = VALUES(taquilla),
                        descuento = VALUES(descuento),
                                        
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
        "issssssssi",
    
        $id_cliente_upsert,
    
        $nombre,
        $cliente_search,

        $telefono,
        $codigo_cliente,
        $email,
    
        $direccion,
        $comentario,
        $taquilla,
        $descuento
    );
    if (!$stmt->execute()) {
        throw new Exception(
            'Error UPSERT: ' . $stmt->error
        );
    }

    // Guardar ID generado antes de ejecutar otras consultas
    $id_cliente_insertado = (int) $conn->insert_id;//importante! si se inserta tendrá id de insert, lo guardo en esta variable ya que con otras consultas (si hay) $conn->insert_id se modifica y no es el valor correcto para mi!!!
    $stmt->close();
    //===============================================================//
    // end - UPSERT
    //===============================================================//


    // Obtener el ID definitivo del cliente
    $id_cliente_val = $hay_id_cliente_en_tabla
        ? $stored_id_cliente
        : $id_cliente_insertado;


    //===============================================================//
    // START - INSERTAR PRECIOS FIJOS DEL CLIENTE EN PRECIOS_FIJOS
    //===============================================================//
    //SIEMPRE EJECUTAR ESTE BLOQUE! incluso cuando arr_precios_fijos viene vacio!
    //Si $arr_precios_fijos está vacío:
    // - No se ejecutará ningún UPDATE.
    // - No se ejecutará ningún INSERT.
    // - Se eliminarán todos los precios_fijos anteriores del cliente.
    if(TRUE){
        // 1. Obtener los IDs de los precios_fijos existentes del cliente
        $sql_existentes = "SELECT id_precio_fijo
                            FROM precios_fijos
                            WHERE id_cliente = ?
        ";
        $stmt_existentes = $conn->prepare($sql_existentes);
        if (!$stmt_existentes) {
            throw new Exception(
                'Error al preparar la consulta de precios_fijos existentes del cliente: ' . $conn->error
            );
        }
        $stmt_existentes->bind_param("i", $id_cliente_val);
        if (!$stmt_existentes->execute()) {
            throw new Exception(
                'Error al ejecutar la consulta de precios_fijos existentes del cliente: ' . $stmt_existentes->error
            );
        }
        $result_existentes = $stmt_existentes->get_result();

        $arr_precios_fijos_existentes = [];

        while ($row = $result_existentes->fetch_assoc()) {
            $arr_precios_fijos_existentes[(int)$row['id_precio_fijo']] = true;
        }
        $stmt_existentes->close();




        // 2. Preparar consulta UPDATE
        $sql_update = "UPDATE precios_fijos 
                        SET
                            id_cliente = ?,
                            id_producto = ?,
                            precio_fijo = ?,
                            comentario = ?,
                            updated_at = NOW()
                        WHERE id_precio_fijo = ?
                            AND id_cliente = ?
        ";
        $stmt_update = $conn->prepare($sql_update);
        if (!$stmt_update) {
            throw new Exception(
                'Error al preparar la consulta de actualizar precios_fijos del cliente: ' . $conn->error
            );
        }

        // 3. Preparar consulta INSERT
        $sql_insert = "INSERT INTO precios_fijos
                        (
                            id_cliente,
                            id_producto,
                            precio_fijo,
                            comentario,
                            created_at
                        )
                        VALUES (?, ?, ?, ?, NOW())
        ";
        $stmt_insert = $conn->prepare($sql_insert);
        if (!$stmt_insert) {
            throw new Exception(
                'Error al preparar la consulta de insertar precios_fijos del cliente: ' . $conn->error
            );
        }

        $arr_ids_precios_fijos_recibidos = [];

        foreach ($arr_precios_fijos as $item) {

            $id_precio_fijo = (int)($item['id_precio_fijo'] ?? 0);

            $id_producto = (int)($item['id_producto'] ?? 0);
            $precio_fijo = (float)($item['precio_fijo'] ?? 0);
            $comentario = $item['comentario'] ?? '';

            // Normalizar saltos de línea
            $comentario = str_replace(["\r\n", "\r"], "\n", $comentario);

            // 5. Si tiene ID, actualizar el precio_fijo
            if ($id_precio_fijo > 0) {

                // Si no pertenece al cliente, ignorar este elemento y no lanzar exepción ya que rompería la ejecusión de consulta
                if (!isset($arr_precios_fijos_existentes[$id_precio_fijo])) {
                    continue;
                }

                // Evitar IDs duplicados en el array recibido
                if (isset($arr_ids_precios_fijos_recibidos[$id_precio_fijo])) {
                    continue;
                }

                $stmt_update->bind_param(
                    "iidsii",
                    $id_cliente_val,
                    $id_producto,
                    $precio_fijo,
                    $comentario,
                    $id_precio_fijo,
                    $id_cliente_val
                );

                if (!$stmt_update->execute()) {
                    throw new Exception(
                        'Error al ejecutar la actualización de precios_fijos del cliente: ' . $stmt_update->error
                    );
                }

                $arr_ids_precios_fijos_recibidos[$id_precio_fijo] = true;

            } else {

                // 6. Si no tiene ID, insertar un nuevo movimiento
                $stmt_insert->bind_param(
                    "iids",
                    $id_cliente_val,
                    $id_producto,
                    $precio_fijo,
                    $comentario
                );

                if (!$stmt_insert->execute()) {
                    throw new Exception(
                        'Error al ejecutar la insersión de precios_fijos del cliente: ' . $stmt_insert->error
                    );

                }

                // MySQL genera automáticamente el nuevo ID
            }
        }

        $stmt_update->close();
        $stmt_insert->close();

        // 7. Eliminar los precios_fijos que ya no vienen en el array
        $sql_delete = "DELETE FROM precios_fijos
                        WHERE id_precio_fijo = ?
                        AND id_cliente = ?
        ";
        $stmt_delete = $conn->prepare($sql_delete);

        if (!$stmt_delete) {
            throw new Exception(
                'Error al preparar la consulta de eliminar el registro de precios_fijos del cliente: ' . $conn->error
            );
        }

        foreach ($arr_precios_fijos_existentes as $id_precio_fijo => $valor) {

            if (!isset($arr_ids_precios_fijos_recibidos[$id_precio_fijo])) {

                $stmt_delete->bind_param(
                    "ii",
                    $id_precio_fijo,
                    $id_cliente_val
                );

                if (!$stmt_delete->execute()) {
                    throw new Exception(
                        'Error al ejecutar la eliminación del registro de precios_fijos del cliente: ' . $stmt_delete->error
                    );
                }
            }
        }
        $stmt_delete->close();
    }
    //===============================================================//
    // END - INSERTAR precios_fijos DEL CLIENTE EN precios_fijos
    //===============================================================//



    // ===========================================================
    // 6. Preparar respuesta
    // ===========================================================
    if($hay_id_cliente_en_tabla){//si es update, id_cliente ya lo tengo
        $action_val = 'is_update';
        $mensaje_val = 'Datos actualizados correctamente.';
    }else{//es insert
        $action_val = 'is_insert';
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
        'id_cliente' => $id_cliente_val,
        'action' => $action_val,
        'action_tipo' => $action_tipo,
        'mensaje' => $mensaje_val,
        'mensaje_aviso' => $mensaje_aviso
    ];

} catch (Throwable $e) {

    // Deshacer todas las operaciones
    if ($transaccion_iniciada) {
        $conn->rollback();//deshacer operaciones
        $transaccion_iniciada = false;
    }

    if($hay_id_cliente_en_tabla){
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
