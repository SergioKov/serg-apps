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
    }
}



include($niveles_para_subir . 'includes/connect_db.php');

//aquí no hace falta $conn->real_escape_string() porque uso consulta preparada con bind_param()
$words_input = $datos['words_input'];
$modo = $datos['modo'];
$buscar_en = $datos['buscar_en'];
$filtro = $datos['filtro'] ?? [];

//echo_json_x($datos, 'datos');
//echo_json_x($words_input);
//echo_json_x($modo);


$params = [];
$types  = "";
$arr_campos = [];

switch ($buscar_en) {
    case '1'://Todos los campos por defecto disponibles (rápido)
    default:
        //'m.movimiento_search' -> campo optimizado para busquedas con indice fulltext //aki no hace falta
        $arr_campos = ['m.id_movimiento', 'c.nombre', 'con.nombre', 'c.telefono', 'm.titulo', 'm.comentario', 'm.importe'];
        break;

    case '2'://Todos los campos disponibles (lento)
        $arr_campos = ['m.id_movimiento', 'c.nombre', 'con.nombre', 'c.telefono', 'm.titulo', 'm.comentario', 'm.fecha_movimiento', 'm.metodo_pago', 'm.importe'];
        break;
    
    case '3'://Todos los campos de texto disponibles
        $arr_campos = ['m.titulo', 'm.comentario'];
        break;

    case '4'://Todos los campos de números disponibles
        $arr_campos = ['m.id_movimiento', 'm.fecha_movimiento', 'm.metodo_pago', 'm.importe'];
        break;

    case '5'://Sólo el identificador de movimiento
        $arr_campos = ['m.id_movimiento'];
        break;

    case '6'://Sólo el titulo
        $arr_campos = ['m.titulo'];
        break;

    case '7'://Sólo el comentario
        $arr_campos = ['m.comentario'];
        break;
}


//=======================================================================================//
// start - construir $where con $filtro
//=======================================================================================//
$campos_permitidos = [
    'id_movimiento'         => 'm.id_movimiento',
    'tipo_movimiento'       => 'm.tipo_movimiento',
    'id_concepto'           => 'm.id_concepto',
    'id_cliente'            => 'm.id_cliente',
    'id_pedido'             => 'm.id_pedido',
    
    'nombre'                => 'c.nombre',
    'telefono'              => 'c.telefono',
    
    'concepto_nombre'       => 'con.nombre',

    'fecha_movimiento'      => 'm.fecha_movimiento',
    'importe'               => 'm.importe',
    'metodo_pago'           => 'm.metodo_pago',
    'titulo'                => 'm.titulo',
    'comentario'            => 'm.comentario',
    'confirmado'            => 'm.confirmado',
    'is_deleted'            => 'm.is_deleted',
];

$filtro_validado = [];

foreach ($filtro as $campo => $valor) {
    if (isset($campos_permitidos[$campo])) {
        $filtro_validado[$campos_permitidos[$campo]] = $valor;
    }
}

// Buscar "Jesús Pedro" en varios campos
// si words_input es vacio -> se evita construccion de where y where es ''
// si hay filtro -> se construye el where con sus campos a filtrar
$where = buildWhere($modo, $words_input, $arr_campos, $params, $types, $filtro_validado);
//=======================================================================================//
// end - construir $where con $filtro
//=======================================================================================//


//test modos de where
$sql_init = "SELECT 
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
            
            WHERE $where
            ORDER BY m.fecha_movimiento DESC, m.id_concepto, m.tipo_movimiento, m.metodo_pago, m.titulo, m.comentario
";


// Si quieres ver la consulta “final” (sólo para debug, no ejecutar así en producción):
// reconstruir consulta final para debug
$finalSQL = $sql_init;
foreach ($params as $p) {
    $safe = "'" . $p . "'";
    $pos = strpos($finalSQL, "?");
    if ($pos !== false) {
        $finalSQL = substr_replace($finalSQL, $safe, $pos, 1);
    }
}
//debug_log_x($finalSQL, 'finalSQL');//para ver la consulta preparada para debuguear
//echo_json_x($finalSQL, 'finalSQL');//para ver la consulta preparada para debuguear


$stmt = $conn->prepare($sql_init);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
//echo_json_x($sql_init, 'sql');
//debug_log_x($sql_init, 'sql');



//hacer test en HOSTALIA
/*
if (!$result) {
    die("Error en la consulta: " . $conn->error);
}else{
	echo "Filas encontradas: " . $result->num_rows;
	die("<p>ok en la consulta</p>");
}
*/



if($result->num_rows > 0){   
    
    $result_data = [
        'success' => true,//AUNQUE NO TIENE DATOS , PONGO TRUE PARA QUE ENTRE EN EL BLOQUE
        'valorData' => 'hay_datos',
            'info' => '$ finalSQL:' . $finalSQL,//ocultar en PROD
        'totalRows' => $result->num_rows,
        'arr_data' => []
    ];

    //recorrer los registros de canciones encontrados
    while ($row = $result->fetch_assoc()) {

        $id_movimiento_bd = $row['id_movimiento'];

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

// Enviar respuesta al movimiento en formato JSON
header('Content-Type: application/json; charset=utf-8');
echo json_encode($result_data,JSON_UNESCAPED_UNICODE);

?>
