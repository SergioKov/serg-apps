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
$campo_obligatorio = 'id_cliente';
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
    $id_pedido = $datos['id_pedido'];
    $id_almacen = ($datos['id_almacen'] === '') ? null : $datos['id_almacen'];//si viene vacio => null;
    $id_cliente = $datos['id_cliente'];
    $id_taquilla = ($datos['id_taquilla'] === '') ? null : $datos['id_taquilla'];//si viene vacio => null
    $fecha_pedido = $datos['fecha_pedido'];
    $canal_venta = $datos['canal_venta'];
    $canal_aviso = $datos['canal_aviso'];
    $tipo_pago = $datos['tipo_pago'];
    $titulo = $datos['titulo'];
    $comentario = $datos['comentario'];
    $estado_pedido = $datos['estado_pedido'];
    $estado_pago = $datos['estado_pago'];

    //datos métricos
    $metros_producto = ($datos['metros_producto'] === '') ? null : (float) $datos['metros_producto'];//si viene vacio => null
    $metros_bono = ($datos['metros_bono'] === '') ? null : (float) $datos['metros_bono'];//si viene vacio => null
    $metros_bono_bonificados = ($datos['metros_bono_bonificados'] === '') ? null : (float) $datos['metros_bono_bonificados'];//si viene vacio => null
    $total_metros = ($datos['total_metros'] === '') ? null : (float) $datos['total_metros'];//si viene vacio => null

    //datos económicos
    $subtotal = ($datos['subtotal'] === '') ? null : (float) $datos['subtotal'];//si viene vacio => null
    $iva_incluido = ($datos['iva_incluido'] === '') ? 0 : $datos['iva_incluido'];//si viene vacio => 0
    $iva_total = ($datos['iva_total'] === '') ? null : (float) $datos['iva_total'];//si viene vacio => null
    $total = ($datos['total'] === '') ? null : (float) $datos['total'];//si viene vacio => null
    
    $has_envio = ($datos['has_envio'] === '') ? 0 : $datos['has_envio'];//si viene vacio => 0

    $arr_items = $datos['arr_items'] ?? [];//si no existe -> asigno array vacío
    $arr_pagos = $datos['arr_pagos'] ?? [];//si no existe -> asigno array vacío
    
    //===========================================================//
    // start - Validar el array plano de artículos recibido
    //===========================================================//
    if (!is_array($arr_items)) {
        $respuesta = [
            'success' => false,
            'error' => 'El array arr_items no es válido.',
            'dic_code' => 'd235'
        ];
        responderJSON($respuesta, 400);//400 - Datos recibidos incorrectos
    }

    $tipos_validos = ['producto', 'bono', 'servicio'];

    foreach ($arr_items as $indice => $item) {
        if (!is_array($item)) {
            $respuesta = [
                'success' => false,
                'error' => "El artículo en la posición $indice no es válido.",
                'dic_code' => 'd235'
            ];
            responderJSON($respuesta, 400);//400 - Datos recibidos incorrectos
        }

        if (!isset($item['tipo_item']) || !in_array($item['tipo_item'], $tipos_validos, true) ) {
            $respuesta = [
                'success' => false,
                'error' => "El tipo_item del artículo en la posición $indice no es válido.",
                'dic_code' => 'd235'
            ];
            responderJSON($respuesta, 400);//400 - Datos recibidos incorrectos
        }
    }
    //===========================================================//
    // end - Validar el array plano de artículos recibido
    //===========================================================//

    //IMPORTANTE! Normalizar Windows/Mac/Linux (debe estar con bind_param())
    $titulo = str_replace(["\r\n", "\r"], "\n", $titulo);
    $comentario = str_replace(["\r\n", "\r"], "\n", $comentario);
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
                    p.id_pedido, 
                    p.id_cliente,
                    p.id_taquilla
                FROM pedidos p
                LEFT JOIN clientes c ON p.id_cliente = c.id_cliente 
                WHERE p.id_pedido = ? 
                LIMIT 1 
                FOR UPDATE
    ";
    $stmt = $conn->prepare($sql_prep);
    if (!$stmt) {
        throw new Exception(
            'Error al preparar la consulta del registro: ' . $conn->error
        );
    }
    $stmt->bind_param("i", $id_pedido);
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
        $hay_id_pedido_en_tabla = true;
        $stored_id_pedido = (int) $row["id_pedido"];
        $stored_id_cliente = (int) $row["id_cliente"];
        $stored_id_taquilla = (int) $row["id_taquilla"];
    } else {
        $hay_id_pedido_en_tabla = false;
        $stored_id_pedido = null;
        $stored_id_cliente = null;
        $stored_id_taquilla = null;
    }
    //echo_json_x($hay_id_pedido_en_tabla, 'hay_id_pedido_en_tabla');



    //=========================================================================================
    // start - Verificar cliente
    //=========================================================================================
    if($id_cliente){
        //busco si existe cliente indicado
        $sql_cliente = "SELECT     
                        id_cliente,
                        nombre
                        FROM clientes 
                        WHERE id_cliente = ?
        ";
        $stmt = $conn->prepare($sql_cliente);
        if (!$stmt) {
            throw new Exception(
                'Error al preparar la consulta de cliente: ' . $conn->error
            );
        }
        $stmt->bind_param("i", $id_cliente);
        $stmt->execute();
        if (!$stmt->execute()) {
            throw new Exception(
                'Error al ejecutar la consulta de cliente: ' . $stmt->error
            );
        }
        $result_cliente = $stmt->get_result();
        $row_cliente = $result_cliente->fetch_assoc();
        $stmt->close();

        if($row_cliente){            
            $hay_cliente = true;
        }else{
            $hay_cliente = false;
        }

        if($hay_cliente == false){            
            $respuesta = [
                'success' => false,
                'error' => 'No existe el cliente indicado. Selecciona al cliente que existe por favor.',
                'conn_error' => $conn->error
            ];
            responderJSON($respuesta);
        }
    }
    //=========================================================================================
    // end - Verificar cliente
    //=========================================================================================




    //solo reviso si la nueva taquilla es distinta a la taquilla de la bd.
    //es decir, si se asigna nueva taquilla y no se guardan los mismos datos al editar pedido
    //=========================================================================================
    // start - Comprobar taquilla
    //=========================================================================================
    if($id_taquilla && ($id_taquilla != $stored_id_taquilla || $id_cliente != $stored_id_cliente) ){
        
        //busco si la taquilla está libre para poder ocuparse
        $sql_taq = "SELECT     
                        id_taquilla,
                        id_cliente,
                        nombre,
                        estado_taquilla
                        FROM taquillas 
                        WHERE id_taquilla = ? 
                        AND (
                            estado_taquilla = 'libre' 
                            OR 
                            (estado_taquilla = 'ocupado' AND id_cliente = ? )
                        )
        ";
        $stmt = $conn->prepare($sql_taq);
        if (!$stmt) {
            throw new Exception(
                'Error al preparar la consulta de si hay taquilla libre en taquillas: ' . $conn->error
            );
        }
        $stmt->bind_param(
            "ii", 
            $id_taquilla,
            $id_cliente
        );
        if (!$stmt->execute()) {
            throw new Exception(
                'Error al ejecutar la consulta de si hay taquilla libre en taquillas: ' . $stmt->error
            );
        }
        $result_taq = $stmt->get_result();
        $row_taq = $result_taq->fetch_assoc();
        $stmt->close();

        if($row_taq){
            $hay_taquilla_libre = true;
        }else{
            $hay_taquilla_libre = false;
        }

        if($hay_taquilla_libre == false){
            $respuesta = [
                'success' => false,
                'error' => 'La taquilla indicada está ocupada por otro cliente. Selecciona otra taquilla por favor.',
                'conn_error' => $conn->error
            ];
            responderJSON($respuesta);
        }
    }
    //=========================================================================================
    // end - Comprobar taquilla
    //=========================================================================================



    //===============================================================//
    // start - UPSERT
    //===============================================================//
    $action_tipo = ($hay_id_pedido_en_tabla)
        ? 'is_update_pedido' 
        : 'is_insert_pedido';

    $id_pedido_upsert = ($hay_id_pedido_en_tabla)
        ? $id_pedido
        : null;

    //echo_json_x($id_pedido_upsert,'id_pedido_upsert');

    //consulta UPSERT
    $sql2_upsert = "INSERT INTO pedidos
                    (
                        id_pedido,
                        id_almacen,
                        id_cliente,
                        id_taquilla,
                    
                        fecha_pedido,
                        canal_venta,
                        canal_aviso,
                        titulo,
                        comentario,

                        estado_pedido,

                        tipo_pago,
                        estado_pago,

                        metros_producto,
                        metros_bono,
                        metros_bono_bonificados,
                        total_metros,
                    
                        subtotal,
                        iva_incluido,
                        iva_total,
                        total,

                        has_envio,
                    
                        created_at
                    )        
                    VALUES
                    (
                        ?, ?, ?, ?,
                        ?, ?, ?, ?, ?,
                        ?, 
                        ?, ?,
                        ?, ?, ?, ?,
                        ?, ?, ?, ?,
                        ?,
                        NOW()
                    )
                    
                    ON DUPLICATE KEY UPDATE
                    
                        id_almacen = VALUES(id_almacen),
                        id_cliente = VALUES(id_cliente),
                        id_taquilla = VALUES(id_taquilla),

                        fecha_pedido = VALUES(fecha_pedido),
                        canal_venta = VALUES(canal_venta),
                        canal_aviso = VALUES(canal_aviso),
                        titulo = VALUES(titulo), 
                        comentario = VALUES(comentario), 
                    
                        estado_pedido = VALUES(estado_pedido),

                        tipo_pago = VALUES(tipo_pago),
                        estado_pago = VALUES(estado_pago),

                        metros_producto = VALUES(metros_producto),
                        metros_bono = VALUES(metros_bono),
                        metros_bono_bonificados = VALUES(metros_bono_bonificados),
                        total_metros = VALUES(total_metros),

                        subtotal = VALUES(subtotal),
                        iva_incluido = VALUES(iva_incluido),
                        iva_total = VALUES(iva_total),
                        total = VALUES(total),
                        
                        has_envio = VALUES(has_envio),
                    
                        updated_at = NOW()
    ";
    //mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);//para ver el error exacto
    $stmt = $conn->prepare($sql2_upsert);
    //debug_log_x($stmt, 'stmt');
    if (!$stmt) {
        throw new Exception(
            'Error al preparar la consulta: ' . $conn->error
        );
    }
    $stmt->bind_param(
        "iiiissssssssdddddiddi",
    
        $id_pedido_upsert,
        $id_almacen,
        $id_cliente,
        $id_taquilla,
    
        $fecha_pedido,
        $canal_venta,
        $canal_aviso,
        $titulo, 
        $comentario, 
        
        $estado_pedido,

        $tipo_pago,
        $estado_pago,

        $metros_producto,
        $metros_bono,
        $metros_bono_bonificados,
        $total_metros,

        $subtotal,
        $iva_incluido,
        $iva_total,
        $total,
        $has_envio
    );
    if (!$stmt->execute()) {
        throw new Exception(
            'Error al guardar la cabecera del pedido: ' . $stmt->error
        );
    }
    
    // Guardar ID generado antes de ejecutar otras consultas
    $id_pedido_insertado = (int) $conn->insert_id;//importante! si se inserta tendrá id de insert, lo guardo en esta variable ya que con otras consultas (si hay) $conn->insert_id se modifica y no es el valor correcto para mi!!!
    $stmt->close();
    //===============================================================//
    // end - UPSERT
    //===============================================================//


    // Obtener el ID definitivo del pedido
    $id_pedido_val = $hay_id_pedido_en_tabla
        ? $stored_id_pedido
        : $id_pedido_insertado;


    //===============================================================//
    // START - INSERTAR ITEMS DEL PEDIDO - VERSIÓN OLD OK
    //===============================================================//
    //NO EJECUTAR ESTE BLOQUE. ES CORRECTO PERO VERSIÓN NUEVA ES MEJOR. DEJO EL BLOQUE COMO EJEMPLO!
    if(FALSE){
        // 1. Si es una actualización, eliminar las líneas anteriores
        // para sustituirlas por las líneas recibidas
        if ($hay_id_pedido_en_tabla) {
            $sql_delete = "DELETE FROM pedido_items
                            WHERE id_pedido = ?
            ";
            $stmt_delete = $conn->prepare($sql_delete);
            if (!$stmt_delete) {
                throw new Exception(
                    'Error al preparar la consulta de eliminar en pedido_items: ' . $conn->error
                );
            }    
            $stmt_delete->bind_param("i", $id_pedido_val);
            $result_delete = $stmt_delete->execute();
            if (!$result_delete) {
                throw new Exception(
                    'Error al ejecutar la consulta de eliminar en pedido_items: ' . $conn->error
                );
            }
            $stmt_delete->close();
        }


        // 2. Preparar INSERT de las líneas
        $sql_item = "INSERT INTO pedido_items 
            (
                id_pedido,

                tipo_item,
                
                id_producto,
                id_bono,
                id_servicio,

                nombre,            
                cantidad,
                precio,
                importe,
                
                created_at
            ) 
            VALUES 
            (
                ?, 
                ?, 
                ?, ?, ?,
                ?, ?, ?, ?, 
                NOW()
            )
        ";
        $stmt_item = $conn->prepare($sql_item);
        if (!$stmt_item) {
            throw new Exception(
                'Error al preparar la consulta de pedido_items: ' . $conn->error
            );
        }
        
        // 3. Obtener el array plano de artículos recibido
        //$arr_items = $datos['arr_items'] ?? [];//aki no hace falta esta linea ya que lo tengo de arriba (linea 141)

        // 4. Recorrer todos los artículos
        foreach ($arr_items as $item) {

            $tipo_item = $item['tipo_item'];

            $id_producto = null;
            $id_bono = null;
            $id_servicio = null;

            $id_item = (int) ($item['id'] ?? 0);

            $nombre = $item['nombre'] ?? '';
            $cantidad = (float) ($item['cantidad'] ?? 0);
            $precio = (float) ($item['precio'] ?? 0);
            $importe = (float) ($item['importe'] ?? 0);

            // Asignar el ID según el tipo de item
            switch ($tipo_item) {
                case 'producto':
                    $id_producto = $id_item;
                    break;

                case 'bono':
                    $id_bono = $id_item;
                    break;

                case 'servicio':
                    $id_servicio = $id_item;
                    break;
            }

            // Insertar la línea
            $stmt_item->bind_param(
                "isiiisddd",
                $id_pedido_val,
                $tipo_item,
                $id_producto,
                $id_bono,
                $id_servicio,
                $nombre,
                $cantidad,
                $precio,
                $importe
            );

            if (!$stmt_item->execute()) {
                throw new Exception(
                    'Error al guardar el item del pedido ' . $nombre . ': ' . $stmt_item->error
                );
            }
        }
        $stmt_item->close();
    }
    //===============================================================//
    // END - INSERTAR ITEMS DEL PEDIDO - VERSIÓN OLD OK
    //===============================================================//



    //===============================================================//
    // START - SINCRONIZAR ITEMS DEL PEDIDO - VERSIÓN NEW
    //===============================================================//
    //SIEMPRE EJECUTAR ESTE BLOQUE! incluso cuando arr_items viene vacio!
    //Si $arr_items está vacío:
    // - No se ejecutará ningún UPDATE.
    // - No se ejecutará ningún INSERT.
    // - Se eliminarán todos los artículos anteriores del pedido.
    if(TRUE){

        // 1. Obtener los IDs de los items que ya existen en BD
        $sql_existentes = "SELECT id_pedido_item
                            FROM pedido_items
                            WHERE id_pedido = ?
        ";
        $stmt_existentes = $conn->prepare($sql_existentes);
        if (!$stmt_existentes) {
            throw new Exception(
                'Error al preparar la consulta de pedido_items existentes del pedido: ' . $conn->error
            );
        }
        $stmt_existentes->bind_param("i", $id_pedido_val);
        if (!$stmt_existentes->execute()) {
            throw new Exception(
                'Error al ejecutar la consulta de pedido_items existentes del pedido: ' . $stmt_existentes->error
            );
        }
        $result_existentes = $stmt_existentes->get_result();

        $arr_items_existentes = [];

        while ($row = $result_existentes->fetch_assoc()) {
            $arr_items_existentes[(int)$row['id_pedido_item']] = true;//asi formo array: [15 => true,16 => true,18 => true] para comprobar luego la existencia de id 
        }
        $stmt_existentes->close();

        // 2. Preparar consulta UPDATE
        $sql_update = "UPDATE pedido_items 
                        SET
                            tipo_item = ?,
                            id_producto = ?,
                            id_bono = ?,
                            id_servicio = ?,
                            nombre = ?,

                            tipo_servicio = ?,
                            
                            cantidad_metros = ?,
                            cantidad_metros_bonificada = ?,
                            calc_cantidad_metros = ?,
                            calc_cantidad_metros_bonificada = ?,

                            cantidad = ?,
                            precio = ?,
                            importe = ?
                        WHERE id_pedido_item = ?
                            AND id_pedido = ?
        ";
        $stmt_update = $conn->prepare($sql_update);
        if (!$stmt_update) {
            throw new Exception(
                'Error al preparar la consulta de actualizar pedido_items del pedido: ' . $conn->error
            );
        }


        // 3. Preparar consulta INSERT
        $sql_insert = "INSERT INTO pedido_items
                        (
                            id_pedido,
                            tipo_item,
                            id_producto,
                            id_bono,
                            id_servicio,
                            nombre,

                            tipo_servicio,

                            cantidad_metros,
                            cantidad_metros_bonificada,
                            calc_cantidad_metros,
                            calc_cantidad_metros_bonificada,

                            cantidad,
                            precio,
                            importe,

                            created_at
                        )
                        VALUES (
                            ?, ?, ?, ?, ?, ?,
                            ?, 
                            ?, ?, ?, ?,  
                            ?, ?, ?, 
                            NOW()
                        )
        ";
        $stmt_insert = $conn->prepare($sql_insert);
        if (!$stmt_insert) {
            throw new Exception(
                'Error al preparar la consulta de insertar pedido_items del pedido: ' . $conn->error
            );
        }

        // 4. Recorrer los items recibidos
        //$arr_items = $datos['arr_items'] ?? [];//aki no hace falta esta linea ya que lo tengo de arriba (linea 141)

        // Aquí guardaremos los IDs que llegan desde JS
        $arr_ids_items_recibidos = [];

        foreach ($arr_items as $item) {

            $id_pedido_item = (int)($item['id_pedido_item'] ?? 0);
            $tipo_item = $item['tipo_item'] ?? '';
            $id_item = (int)($item['id'] ?? 0);

            $id_producto = null;
            $id_bono = null;
            $id_servicio = null;

            $nombre = $item['nombre'] ?? '';
            $cantidad = (float)($item['cantidad'] ?? 0);
            $precio = (float)($item['precio'] ?? 0);
            $importe = (float)($item['importe'] ?? 0);
            
            $tipo_servicio = $item['tipo_servicio'] ?? '';
            
            $cantidad_metros = (float)($item['cantidad_metros'] ?? 0);
            $cantidad_metros_bonificada = (float)($item['cantidad_metros_bonificada'] ?? 0);
            $calc_cantidad_metros = (float)($item['calc_cantidad_metros'] ?? 0);
            $calc_cantidad_metros_bonificada = (float)($item['calc_cantidad_metros_bonificada'] ?? 0);

            // Asignar el ID según el tipo de item
            switch ($tipo_item) {
                case 'producto':
                    $id_producto = $id_item;
                    break;

                case 'bono':
                    $id_bono = $id_item;
                    break;

                case 'servicio':
                    $id_servicio = $id_item;
                    break;

                default:
                    throw new Exception('Tipo de item no válido.');
            }


            // Si tiene ID, comprobar que pertenece al pedido
            if ($id_pedido_item > 0) {

                // Si no pertenece al pedido, ignorar este elemento y no lanzar exepción ya que rompería la ejecusión de consulta
                if (!isset($arr_items_existentes[$id_pedido_item])) {
                    continue;
                }

                // Evitar IDs duplicados
                if (isset($arr_ids_items_recibidos[$id_pedido_item])) {
                    continue;
                }

                // UPDATE del item existente
                $stmt_update->bind_param(
                    "siiissdddddddii",
                    $tipo_item,
                    $id_producto,
                    $id_bono,
                    $id_servicio,
                    $nombre,

                    $tipo_servicio,

                    $cantidad_metros,
                    $cantidad_metros_bonificada,
                    $calc_cantidad_metros,
                    $calc_cantidad_metros_bonificada,

                    $cantidad,
                    $precio,
                    $importe,
                    $id_pedido_item,
                    $id_pedido_val
                );

                if (!$stmt_update->execute()) {
                    throw new Exception(
                        'Error al ejecutar la actualización de pedido_items del pedido: ' . $stmt_update->error
                    );
                }

                $arr_ids_items_recibidos[$id_pedido_item] = true;

            } else {

                // INSERT de un item nuevo
                $stmt_insert->bind_param(
                    "isiiissddddddd",
                    $id_pedido_val,
                    $tipo_item,
                    $id_producto,
                    $id_bono,
                    $id_servicio,
                    $nombre,

                    $tipo_servicio,

                    $cantidad_metros,
                    $cantidad_metros_bonificada,
                    $calc_cantidad_metros,
                    $calc_cantidad_metros_bonificada,

                    $cantidad,
                    $precio,
                    $importe
                );

                if (!$stmt_insert->execute()) {
                    throw new Exception(
                        'Error al ejecutar la insersión de pedido_items del pedido: ' . $stmt_insert->error
                    );
                }
            }

        }

        $stmt_update->close();
        $stmt_insert->close();

        // 7. Eliminar los items que ya no vienen en el array
        $sql_delete = "DELETE FROM pedido_items
                        WHERE id_pedido_item = ?
                        AND id_pedido = ?
        ";
        $stmt_delete = $conn->prepare($sql_delete);

        if (!$stmt_delete) {
            throw new Exception(
                'Error al preparar la consulta de eliminar el registro de pedido_items del pedido: ' . $conn->error
            );
        }

        foreach ($arr_items_existentes as $id_pedido_item => $valor) {

            if (!isset($arr_ids_items_recibidos[$id_pedido_item])) {

                $stmt_delete->bind_param(
                    "ii",
                    $id_pedido_item,
                    $id_pedido_val
                );

                if (!$stmt_delete->execute()) {
                    throw new Exception(
                        'Error al ejecutar la eliminación del registro de pedido_items del pedido: ' . $stmt_delete->error
                    );
                }
            }
        }
        $stmt_delete->close();
    }
    //===============================================================//
    // END - SINCRONIZAR ITEMS DEL PEDIDO - VERSIÓN NEW
    //===============================================================//
    


    //===============================================================//
    // START - INSERTAR PAGOS DEL PEDIDO EN MOVIMIENTOS - VERSIÓN OLD OK
    //===============================================================//
    //NO EJECUTAR ESTE BLOQUE. ES CORRECTO PERO VERSIÓN NUEVA ES MEJOR. DEJO EL BLOQUE COMO EJEMPLO!
    if(FALSE){

        // 1. Si es una actualización, eliminar las líneas anteriores
        // para sustituirlas por las líneas recibidas
        if ($hay_id_pedido_en_tabla) {
            $sql_delete_mov = "DELETE FROM movimientos
                            WHERE id_pedido = ?
            ";
            $stmt_delete_mov = $conn->prepare($sql_delete_mov);
            if (!$stmt_delete_mov) {
                throw new Exception(
                    'Error al preparar la consulta de eliminar movimientos del pedido: ' . $conn->error
                );
            }    
            $stmt_delete_mov->bind_param("i", $id_pedido_val);
            $result_delete_mov = $stmt_delete_mov->execute();
            if (!$result_delete_mov) {
                throw new Exception(
                    'Error al ejecutar la consulta de eliminar movimientos del pedido: ' . $conn->error
                );
            }
            $stmt_delete_mov->close();
        }

        //busco concepto con pago_pedido
        //busco si hay registro en la tabla a donde insertar array
        $sql_prep_con = "SELECT id_concepto 
            FROM conceptos 
            WHERE tipo_uso = 'pago_pedido' 
        ";
        $stmt_con = $conn->prepare($sql_prep_con);
        if (!$stmt_con) {
            throw new Exception($conn->error);
        }
        $stmt_con->execute();
        $result_con = $stmt_con->get_result();
        $row_con = $result_con->fetch_assoc();
        $id_concepto_pago_pedido = $row_con['id_concepto'] ?? null;
        $stmt_con->close();

        // 2. Preparar INSERT de las líneas
        $sql_mov = "INSERT INTO movimientos 
            (
                id_concepto,
                id_cliente,
                id_pedido,

                tipo_movimiento,
                fecha_movimiento,

                importe,
                metodo_pago,
                titulo,
                comentario,                
                confirmado,

                created_at
            ) 
            VALUES 
            (
                ?, ?, ?,
                ?,
                ?, 
                ?, ?, ?, ?,
                ?,
                NOW()
            )
        ";
        $stmt_mov = $conn->prepare($sql_mov);
        if (!$stmt_mov) {
            throw new Exception(
                'Error al preparar la consulta de pagos en movimientos: ' . $conn->error
            );
        }
        
        // 3. Obtener el array plano de artículos recibido
        //$arr_pagos = $datos['arr_pagos'] ?? [];//aki no hace falta esta linea ya que lo tengo de arriba (linea 142)

        // 4. Recorrer todos los artículos
        foreach ($arr_pagos as $item) {

            //$id_concepto = $id_concepto_pago_pedido;//es 27
            //$id_cliente;//es el mismo cliente
            //$id_pedido_val;//es el mismo id_pedido_val
            
            $tipo_movimiento = 'ingreso';//aki siempre ingreso ya que es pago de pedido
            $fecha_movimiento = $item['fecha_movimiento'] ?? '';

            $importe = (float) ($item['importe'] ?? 0);
            $metodo_pago = $item['metodo_pago'] ?? '';
            $titulo = $item['titulo'] ?? '';
            $comentario = $item['comentario'] ?? '';
            $confirmado = 1;//aki siempre 1

            //IMPORTANTE! Normalizar Windows/Mac/Linux (debe estar con bind_param())
            $titulo = str_replace(["\r\n", "\r"], "\n", $titulo);
            $comentario = str_replace(["\r\n", "\r"], "\n", $comentario);

            // Insertar la línea
            $stmt_mov->bind_param(
                "iiissdsssi",
                
                $id_concepto_pago_pedido,
                $id_cliente,
                $id_pedido_val,

                $tipo_movimiento,
                $fecha_movimiento,

                $importe,
                $metodo_pago,
                $titulo,
                $comentario,
                $confirmado
            );
            if (!$stmt_mov->execute()) {
                throw new Exception(
                    'Error al guardar el movimiento con importe ' . $importe . ': ' . $stmt_mov->error
                );
            }
        }
        $stmt_mov->close();
    }
    //===============================================================//
    // END - INSERTAR PAGOS DEL PEDIDO EN MOVIMIENTOS - VERSIÓN OLD OK
    //===============================================================//



    //===============================================================//
    // START - INSERTAR PAGOS DEL PEDIDO EN MOVIMIENTOS - VERSIÓN NEW
    //===============================================================//
    //SIEMPRE EJECUTAR ESTE BLOQUE! incluso cuando arr_items viene vacio!
    //Si $arr_pagos está vacío:
    // - No se ejecutará ningún UPDATE.
    // - No se ejecutará ningún INSERT.
    // - Se eliminarán todos los pagos anteriores del pedido.
    if(TRUE){
        // 1. Obtener los IDs de los movimientos existentes del pedido
        $sql_existentes = "SELECT id_movimiento
                            FROM movimientos
                            WHERE id_pedido = ?
        ";
        $stmt_existentes = $conn->prepare($sql_existentes);
        if (!$stmt_existentes) {
            throw new Exception(
                'Error al preparar la consulta de movimientos existentes del pedido: ' . $conn->error
            );
        }
        $stmt_existentes->bind_param("i", $id_pedido_val);
        if (!$stmt_existentes->execute()) {
            throw new Exception(
                'Error al ejecutar la consulta de movimientos existentes del pedido: ' . $stmt_existentes->error
            );
        }
        $result_existentes = $stmt_existentes->get_result();

        $arr_movimientos_existentes = [];

        while ($row = $result_existentes->fetch_assoc()) {
            $arr_movimientos_existentes[(int)$row['id_movimiento']] = true;
        }
        $stmt_existentes->close();

        
        //busco concepto con pago_pedido
        //busco si hay registro en la tabla a donde insertar array
        $sql_prep_con = "SELECT id_concepto 
                        FROM conceptos 
                        WHERE tipo_uso = 'pago_pedido' 
        ";
        $stmt_con = $conn->prepare($sql_prep_con);
        if (!$stmt_con) {
            throw new Exception($conn->error);
        }
        $stmt_con->execute();
        $result_con = $stmt_con->get_result();
        $row_con = $result_con->fetch_assoc();
        $id_concepto_pago_pedido = $row_con['id_concepto'] ?? null;
        $stmt_con->close();


        // 2. Preparar consulta UPDATE
        $sql_update = "UPDATE movimientos SET
                            id_concepto = ?,
                            id_cliente = ?,
                            tipo_movimiento = ?,
                            fecha_movimiento = ?,
                            importe = ?,
                            metodo_pago = ?,
                            titulo = ?,
                            comentario = ?,
                            confirmado = ?
                        WHERE id_movimiento = ?
                            AND id_pedido = ?
        ";
        $stmt_update = $conn->prepare($sql_update);
        if (!$stmt_update) {
            throw new Exception(
                'Error al preparar la consulta de actualizar movimientos del pedido: ' . $conn->error
            );
        }

        // 3. Preparar consulta INSERT
        $sql_insert = "INSERT INTO movimientos
                        (
                            id_concepto,
                            id_cliente,
                            id_pedido,
                            tipo_movimiento,
                            fecha_movimiento,
                            importe,
                            metodo_pago,
                            titulo,
                            comentario,
                            confirmado,
                            created_at
                        )
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ";
        $stmt_insert = $conn->prepare($sql_insert);
        if (!$stmt_insert) {
            throw new Exception(
                'Error al preparar la consulta de insertar movimientos del pedido: ' . $conn->error
            );
        }

        $arr_ids_movimientos_recibidos = [];

        foreach ($arr_pagos as $item) {

            $id_movimiento = (int)($item['id_movimiento'] ?? 0);

            $tipo_movimiento = 'ingreso';
            $fecha_movimiento = str_replace(
                'T',
                ' ',
                $item['fecha_movimiento'] ?? ''
            );

            $importe = (float)($item['importe'] ?? 0);
            $metodo_pago = $item['metodo_pago'] ?? '';
            $titulo = $item['titulo'] ?? '';
            $comentario = $item['comentario'] ?? '';

            $confirmado = 1;

            // Normalizar saltos de línea
            $titulo = str_replace(["\r\n", "\r"], "\n", $titulo);
            $comentario = str_replace(["\r\n", "\r"], "\n", $comentario);

            // 5. Si tiene ID, actualizar el movimiento
            if ($id_movimiento > 0) {

                // Si no pertenece al pedido, ignorar este elemento y no lanzar exepción ya que rompería la ejecusión de consulta
                if (!isset($arr_movimientos_existentes[$id_movimiento])) {
                    continue;
                }

                // Evitar IDs duplicados en el array recibido
                if (isset($arr_ids_movimientos_recibidos[$id_movimiento])) {
                    continue;
                }

                $stmt_update->bind_param(
                    "iissdsssiii",
                    $id_concepto_pago_pedido,
                    $id_cliente,
                    $tipo_movimiento,
                    $fecha_movimiento,
                    $importe,
                    $metodo_pago,
                    $titulo,
                    $comentario,
                    $confirmado,
                    $id_movimiento,
                    $id_pedido_val
                );

                if (!$stmt_update->execute()) {
                    throw new Exception(
                        'Error al ejecutar la actualización de movimientos del pedido: ' . $stmt_update->error
                    );
                }

                $arr_ids_movimientos_recibidos[$id_movimiento] = true;

            } else {

                // 6. Si no tiene ID, insertar un nuevo movimiento
                $stmt_insert->bind_param(
                    "iiissdsssi",
                    $id_concepto_pago_pedido,
                    $id_cliente,
                    $id_pedido_val,
                    $tipo_movimiento,
                    $fecha_movimiento,
                    $importe,
                    $metodo_pago,
                    $titulo,
                    $comentario,
                    $confirmado
                );

                if (!$stmt_insert->execute()) {
                    throw new Exception(
                        'Error al ejecutar la insersión de movimientos del pedido: ' . $stmt_insert->error
                    );
                }

                // MySQL genera automáticamente el nuevo ID
            }
        }

        $stmt_update->close();
        $stmt_insert->close();

        // 7. Eliminar los movimientos que ya no vienen en el array
        $sql_delete = "DELETE FROM movimientos
                        WHERE id_movimiento = ?
                        AND id_pedido = ?
        ";
        $stmt_delete = $conn->prepare($sql_delete);

        if (!$stmt_delete) {
            throw new Exception(
                'Error al preparar la consulta de eliminar el registro de movimientos del pedido: ' . $conn->error
            );
        }

        foreach ($arr_movimientos_existentes as $id_movimiento => $valor) {

            if (!isset($arr_ids_movimientos_recibidos[$id_movimiento])) {

                $stmt_delete->bind_param(
                    "ii",
                    $id_movimiento,
                    $id_pedido_val
                );

                if (!$stmt_delete->execute()) {
                    throw new Exception(
                        'Error al ejecutar la eliminación del registro de movimientos del pedido: ' . $stmt_delete->error
                    );
                }
            }
        }
        $stmt_delete->close();
    }
    //===============================================================//
    // END - INSERTAR PAGOS DEL PEDIDO EN MOVIMIENTOS - VERSIÓN NEW
    //===============================================================//


    
    //===============================================================//
    // start - Gestionar cambios de taquilla
    //===============================================================//
    if ($id_taquilla != $stored_id_taquilla) {

        // Si hay una nueva taquilla, marcarla como ocupada
        if ($id_taquilla) {
            $sql = "UPDATE 
                        taquillas
                    SET 
                        estado_taquilla = 'ocupado',
                        id_cliente = ?
                    WHERE id_taquilla = ?
            ";
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                throw new Exception(
                    'Error al preparar la actualización de la nueva taquilla: '
                    . $conn->error
                );
            }
            $stmt->bind_param(
                "ii", 
                $id_cliente,
                $id_taquilla
            );
            if (!$stmt->execute()) {
                throw new Exception(
                    'Error al marcar la nueva taquilla como ocupada: '
                    . $stmt->error
                );
            }
            $stmt->close();
        }

        // Si existía una taquilla anterior, liberarla
        if ($stored_id_taquilla) {
            $sql = "UPDATE 
                        taquillas
                    SET 
                        estado_taquilla = 'libre',
                        id_cliente = NULL
                    WHERE id_taquilla = ?
            ";
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                throw new Exception(
                    'Error al preparar la liberación de la taquilla anterior: '
                    . $conn->error
                );
            }
            $stmt->bind_param("i", $stored_id_taquilla);
            if (!$stmt->execute()) {
                throw new Exception(
                    'Error al liberar la taquilla anterior: '
                    . $stmt->error
                );
            }
            $stmt->close();
        }
    }
    //===============================================================//
    // end - Gestionar cambios de taquilla
    //===============================================================//


    // ===========================================================
    // 6. Preparar respuesta
    // ===========================================================
    if($hay_id_pedido_en_tabla){//si es update, id_pedido ya lo tengo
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
        'id_pedido' => $id_pedido_val,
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

    if($hay_id_pedido_en_tabla){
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
