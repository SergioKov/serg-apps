<?php
//=====================================================================================//
// FUNCTIONS - START
//=====================================================================================//
//exit("fichero [functions.php] conectado correctamente");


function debug($variable, $name_var = null){
    if($name_var != null) echo"<h3>$name_var: </h3>";
    echo"<pre>";
    var_dump($variable);
    echo"</pre>";
}


function debug_x($variable, $name_var = null){
    if($name_var != null) echo"<h3>$name_var: </h3>";
    echo"<pre>";
    var_dump($variable);
    echo"</pre>";
    exit;
}

function debug_log_x($variable, $name_var = null){
    if($name_var != null) echo"$name_var:" . PHP_EOL;
    var_dump($variable);
    exit;
}

function debug_r($variable, $name_var = null){
    if($name_var != null) echo"<h3>$name_var: </h3>";
    echo"<pre>";
    print_r($variable);
    echo"</pre>";
}

function debug_r_x($variable, $name_var = null){
    if($name_var != null) echo"<h3>$name_var: </h3>";
    echo"<pre>";
    print_r($variable);
    echo"</pre>";
    exit;
}

function echo_json($variable, $name_var = null){
    if($name_var != null){
        echo json_encode([
            $name_var => $variable
        ], JSON_UNESCAPED_UNICODE);    
    }else{
        echo json_encode([
            'variable' => $variable
        ], JSON_UNESCAPED_UNICODE);
    }    
    exit;
}

function echo_json_x($variable, $name_var = null){//con exit;
    if($name_var != null){
        echo json_encode([
            $name_var => $variable,
            'funcion' => 'echo_json_x()',
            'hago_exit' => true
        ], JSON_UNESCAPED_UNICODE);    
    }else{
        echo json_encode([
            'variable' => $variable,
            'funcion' => 'echo_json_x()',
            'hago_exit' => true
        ], JSON_UNESCAPED_UNICODE);
    }    
    exit;
}

function isValidJson(string $jsonString): bool {
    // Decodificar sin convertir a array
    json_decode($jsonString);
    return (json_last_error() === JSON_ERROR_NONE);
}

function cleanControlChars(string $jsonString): string {
    // elimina todos los caracteres de control excepto \n, \r y \t
    return preg_replace('/[^\P{C}\n\r\t]+/u', '', $jsonString);
}

function escapeControlChars(string $jsonString): string {
    // Escapa todos los caracteres de control de ASCII (0-31) excepto \n, \r, \t
    return preg_replace_callback('/[\x00-\x1F]/', function($matches) {
        $char = $matches[0];
        switch ($char) {
            case "\n": return "\\n";
            case "\r": return "\\r";
            case "\t": return "\\t";
            default:
                return sprintf("\\u%04x", ord($char));
        }
    }, $jsonString);
}


function escapeNewlines(string $jsonString): string {
    // reemplaza saltos de línea que no estén escapados
    // Solo reemplaza saltos de línea que no están escapados.
    // Mantiene intactos los \\n correctos.
    return preg_replace('/(?<!\\\\)\n/', '\\\\n', $jsonString);
}

function jsonErrorMessage(string $jsonString): string {
    json_decode($jsonString);
    $error = json_last_error();

    switch ($error) {
        case JSON_ERROR_NONE:
            return 'OK';
        case JSON_ERROR_DEPTH:
            return 'Excedida la profundidad máxima de la pila';
        case JSON_ERROR_STATE_MISMATCH:
            return 'Desajuste de modos o underflow';
        case JSON_ERROR_CTRL_CHAR:
            return 'Error de carácter de control';
        case JSON_ERROR_SYNTAX:
            return 'Error de sintaxis';
        case JSON_ERROR_UTF8:
            return 'Caracteres UTF-8 malformados';
        default:
            return 'Error desconocido (código ' . $error . ')';
    }
}


function interpolateQuery($query, $params) {//$params es un array
    // Dividir la consulta en partes utilizando '?' como delimitador
    $parts = explode('?', $query);
    $final_query = '';
    
    // Iterar sobre las partes y los parámetros
    for ($i = 0; $i < count($parts); $i++) {
        $final_query .= $parts[$i];
        
        // Añadir el valor del parámetro si existe
        if (isset($params[$i])) {
            $value = $params[$i];
            
            // Determinar el tipo de dato y formatear adecuadamente
            if (is_int($value) || is_float($value)) {
                $final_query .= $value;
            } elseif (is_null($value)) {
                $final_query .= 'NULL';
            } else {
                // Escapar caracteres especiales para cadenas
                $escaped = addslashes($value);
                $final_query .= "'" . $escaped . "'";
            }
        }
    }
    
    return $final_query;
}

function prepararQuery($conn, $query, $arr_params, $sign = '?') {
    //echo "<hr><p> START --- function: prepararQuery() </p><hr>";
    //$conn => es necesario para $conn->real_escape_string($value)
    //$query => es la consulta sql 
    //$arr_params => es un array de parámetros
    //$sign => por defecto es '?' pero al introducir json pongo signo especial. Ej.: '__[(&)]__' //no usar '<' ni '>'
    //si en arr_params algun valor es null, meterlo directamente sin usar '?'
    //si la consulta $query no tiene '?' pasar $arr_params vacio => [] o no USAR ESTA FUNCION YA QUE NO HACE NADA

    // Dividir la consulta en partes utilizando '?' como delimitador
    $arr_parts = explode($sign, $query);
    $final_query = '';
    
    //debug($sign, 'sign');
    //debug($query, 'query');
    //debug($arr_params, 'arr_params');
    //debug($arr_parts, 'arr_parts');
    //debug(count($arr_parts), 'count(arr_parts)');
    //echo "<hr><p> START --- FOR </p><hr>";

    if(count($arr_parts) > 1){//SI AL MENOS HAY UN '?' AL DIVIDIR STRING RETORNA 2 VALORES EN arr_parts

        // Iterar sobre las partes y los parámetros
        for ($i = 0; $i < count($arr_parts); $i++) {        
            $final_query .= $arr_parts[$i];

            //debug($arr_parts[$i],"$ arr_parts[$i]");
            //debug($final_query, "$ final_query [$i] antes");
            
            // Añadir el valor del parámetro si existe
            if (isset($arr_params[$i]) ) {
                $value = $arr_params[$i];

                //debug($arr_params[$i], "$ arr_params[$i]");
                //debug($value, 'value');
                
                // Determinar el tipo de dato y formatear adecuadamente
                if (is_int($value) || is_float($value)) {
                    $final_query .= $value;
                    //echo " $ value es INT o FLOAT";
                } elseif (is_bool($value)) {
                    $final_query .= ($value) ? 1 : 0 ;
                    //echo " $ value es BOOL";
                } elseif (is_null($value)) {
                    //aki no entra nunca ya que si $arr_params[$i] = NULL la comprobación isset(NULL) retorna false y no entra aki. 
                    //pero lo dejo aki con esta explicación
                    $final_query .= 'NULL';
                    //echo " $ value [$value] es NULL";
                } else {
                    // Escapar caracteres especiales para cadenas
                    $value_escaped = $conn->real_escape_string($value);
                    $final_query .= "'" . $value_escaped . "'";
                    //echo " $ value [$value] es STRING";
                }
            }

            //debug($final_query, "$ final_query [$i] después ");
            //echo "<hr>";
        }
        //echo "<hr><p> END --- FOR </p><hr>";
        //echo "<hr><p> END --- function: prepararQuery() </p><hr>";

        return $final_query;

    }else{

        //echo "<hr><h3> NO HAY '?' EN LA CONSULTA. LA RETORNO TAL CUAL</h3>";
        return $query;
    }    
}



function buildWhere(
    $modo, 
    $texto, //es $words_input
    $campos = ["array de campos"], 
    &$params = [], 
    &$types = "",
    $filtro = []//filtro simple y extendido
) {
    
    $where = "";
    $texto = trim($texto);

    // --------------------------------
    // 1. Construir búsqueda por texto
    // --------------------------------
    if ($texto !== '') {

        switch ($modo) {

            // 1) Palabras PARCIALES, cualquier orden
            default:
            case 1:
                $palabras = preg_split('/\s+/', $texto);
                $ands = [];
                foreach ($palabras as $palabra) {
                    $ors = [];
                    foreach ($campos as $campo) {
                        $ors[] = "$campo LIKE ?";
                        $params[] = "%" . $palabra . "%";
                        $types .= "s";
                    }
                    $ands[] = "(" . implode(" OR ", $ors) . ")";
                }
                $where .= implode(" AND ", $ands);
                break;


            // 2) Palabras EXACTAS, cualquier orden
            case 2:
            $palabras = preg_split('/\s+/', $texto);
            $ands = [];
            foreach ($palabras as $palabra) {
                $ors = [];
                foreach ($campos as $campo) {
                    $ors[] = "$campo REGEXP ?";
                    $params[] = "[[:<:]]" . $palabra . "[[:>:]]";
                    $types .= "s";
                }
                $ands[] = "(" . implode(" OR ", $ors) . ")";
            }
            $where .= implode(" AND ", $ands);
            break;
            

            // 3) Coincidir al menos una palabra PARCIAL, cualquier orden
            case 3:
                $palabras = preg_split('/\s+/', $texto, -1, PREG_SPLIT_NO_EMPTY);
                $orsGlobal = [];

                foreach ($palabras as $palabra) {
                    $orsCampos = [];

                    foreach ($campos as $campo) {
                        $orsCampos[] = "$campo LIKE ?";
                        $params[] = "%" . $palabra . "%";
                        $types .= "s";
                    }

                    // Cada palabra puede aparecer parcialmente en cualquiera de los campos
                    $orsGlobal[] = "(" . implode(" OR ", $orsCampos) . ")";
                }

                // Basta con que una de las palabras aparezca parcialmente
                $where .= "(" . implode(" OR ", $orsGlobal) . ")";
                break;


            // 4) Coincidir al menos una palabra EXACTA, cualquier orden
            case 4:
                $palabras = preg_split('/\s+/', $texto, -1, PREG_SPLIT_NO_EMPTY);
                $orsGlobal = [];

                foreach ($palabras as $palabra) {
                    $orsCampos = [];
                    foreach ($campos as $campo) {
                        $orsCampos[] = "$campo REGEXP ?";
                        $params[] = "[[:<:]]" . $palabra . "[[:>:]]";
                        $types .= "s";
                    }
                    // Cada palabra puede aparecer en cualquiera de los campos
                    $orsGlobal[] = "(" . implode(" OR ", $orsCampos) . ")";
                }

                // Con OR global: basta con que una de las palabras esté
                $where .= "(" . implode(" OR ", $orsGlobal) . ")";
                break;


            // 5) Palabras PARCIALES, respetando orden
            case 5:
                $palabras = preg_split('/\s+/', $texto, -1, PREG_SPLIT_NO_EMPTY);

                // Cada palabra puede ser parte de otra palabra, pero debe respetarse el orden
                $pattern = implode('.*', array_map('preg_quote', $palabras));

                $ors = [];

                foreach ($campos as $campo) {
                    $ors[] = "$campo REGEXP ?";
                    $params[] = $pattern;
                    $types .= "s";
                }

                $where .= "(" . implode(" OR ", $ors) . ")";
                break;


            // 6) Palabras EXACTAS, respetando orden
            case 6:
                $palabras = preg_split('/\s+/', $texto, -1, PREG_SPLIT_NO_EMPTY);

                //expresión regular que exige que las palabras aparezcan en el orden indicado y como palabras completas.
                $pattern = implode(
                    '.*',
                    array_map(
                        fn($palabra) => '[[:<:]]' . preg_quote($palabra) . '[[:>:]]',
                        $palabras
                    )
                );

                $ors = [];

                foreach ($campos as $campo) {
                    $ors[] = "$campo REGEXP ?";
                    $params[] = $pattern;
                    $types .= "s";
                }

                $where .= "(" . implode(" OR ", $ors) . ")";
                break;
                
                
            // 7) Frase EXACTA
            case 7:
                $ors = [];
                foreach ($campos as $campo) {
                    $ors[] = "$campo LIKE ?";
                    $params[] = "%" . $texto . "%";
                    $types .= "s";
                }
                $where .= "(" . implode(" OR ", $ors) . ")";
                break;

        }

    }



    // --------------------------------
    // 2. Añadir filtros adicionales - new
    // --------------------------------
    if (!empty($filtro)) {

        foreach ($filtro as $campo => $config) {

            // Nuevo formato: lista de condiciones como desde objFilterParamsPedido en JS
            if (is_array($config) && isset($config['campo'])) {

                $campo = $config['campo'];
                $operador = $config['operador'] ?? '=';
                $valor = $config['valor'] ?? null;

            } else {

                // Formato antiguo: campo => valor
                $operador = '=';

                if (is_array($config) && isset($config['operador'])) {
                    $operador = $config['operador'];
                    $valor = $config['valor'] ?? null;
                } else {
                    $valor = $config;
                }
            }


            // IN: varios valores
            if ($operador === 'IN') {

                if (!is_array($valor) || empty($valor)) {
                    continue;
                }

                $placeholders = implode(',', array_fill(0, count($valor), '?'));

                $where .= ($where ? " AND " : "")
                        . "$campo IN ($placeholders)";

                foreach ($valor as $v) {
                    $params[] = $v;
                    $types .= is_int($v) ? "i" : (is_float($v) ? "d" : "s");
                }

                continue;
            }


            // Operadores permitidos
            if (!in_array($operador, ['=', '!=', '>', '<', '>=', '<='], true)) {
                continue;
            }


            // NULL
            if ($valor === null) {
                $where .= ($where ? " AND " : "") . "$campo IS NULL";
                continue;
            }


            // Ignorar valores vacíos
            if ($valor === '') {
                continue;
            }


            $where .= ($where ? " AND " : "") . "$campo $operador ?";

            $params[] = $valor;

            $types .= is_int($valor) ? "i" : (is_float($valor) ? "d" : "s");
        }
    }


    return $where;
}


function normalizarArrayIds($valor) {

    if (!is_array($valor)) {
        return [];
    }

    $resultado = [];

    foreach ($valor as $id) {
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if ($id !== false && $id > 0) {
            $resultado[] = $id;
        }
    }

    return array_values(array_unique($resultado));
}


function normalizarDecimal($valor) {

    if ($valor === '' || $valor === null) {
        return '';
    }

    if (!is_numeric($valor)) {
        return '';
    }

    return (float)$valor;
}

// Los siguientes arrays pueden contener textos o números.
// Se normalizan como arrays escalares sin valores vacíos.
function normalizarValores($valor) {
    
    if (!is_array($valor)) {
        return [];
    }

    $resultado = [];
    foreach ($valor as $item) {
        if (is_string($item) || is_int($item) || is_float($item)) {
            if ($item !== '') {
                $resultado[] = $item;
            }
        }
    }

    return array_values(array_unique($resultado, SORT_REGULAR));
}


// Validar fechas con formato YYYY-MM-DD o '2026-12-25 18:20:59'
function validarFecha($fecha) {

    if ($fecha === '') {
        return '';
    }

    foreach (['!Y-m-d', '!Y-m-d H:i:s'] as $formato) {

        $objFecha = DateTime::createFromFormat($formato, $fecha);
        $errores = DateTime::getLastErrors();

        if (
            $objFecha &&
            ($errores === false || ($errores['warning_count'] === 0 && $errores['error_count'] === 0)) &&
            $objFecha->format(ltrim($formato, '!')) === $fecha
        ) {
            return $fecha;
        }
    }

    return '';
}

function convertirFecha($fecha, $separador = '/') {
    $partes = explode('-', $fecha);// de formato sql '2025-08-03' a '03/08/2025' o '03.08.2025'
    return $partes[2] . $separador . $partes[1] . $separador . $partes[0];
}


function ordenarResultByArray($result, $arr_lista_ids){
    // Paso 1: Crear un índice rápido id_song → datos
    $map = [];
    foreach ($result as $row) {
        $map[$row['id_song']] = $row;
    }

    // Paso 2: Construir nuevo array en el orden de $arr_lista_ids
    $ordered = [];
    foreach ($arr_lista_ids as $id) {
        if (isset($map[$id])) {
            $ordered[] = $map[$id];
        }
    }

    return $ordered;

    // Resultado ordenado
    //print_r($ordered);
}


function get_client_ip_short(): ?string {
    $keys = ['HTTP_CF_CONNECTING_IP','HTTP_X_REAL_IP','HTTP_X_FORWARDED_FOR','HTTP_CLIENT_IP','REMOTE_ADDR'];
    foreach ($keys as $k) {
        if (empty($_SERVER[$k])) continue;
        foreach (explode(',', $_SERVER[$k]) as $ip) {
            $ip = trim(preg_replace('/^::ffff:/i', '', $ip));
            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) return $ip;
        }
    }
    foreach ($keys as $k) {
        if (empty($_SERVER[$k])) continue;
        foreach (explode(',', $_SERVER[$k]) as $ip) {
            $ip = trim(preg_replace('/^::ffff:/i', '', $ip));
            if (filter_var($ip, FILTER_VALIDATE_IP)) return $ip;
        }
    }
    return null;
}
/* uso */
//echo get_client_ip_short() ?? 'IP no encontrada';


/*
    Esta versión normalizeSearchText():
    funciona con intl (intl debe habilitarse en el hosting)
    necesita Normalizer
    respeta cirílico y letras especiales

    ✔ ñ intacta
    ✔ ü intacta
    ✔ й, ї, є, ґ intactas
    ✔ apóstrofe ucraniano correcto
    ✔ acentos latinos fuera
    ✔ puntuación fuera
*/
function normalizeSearchText(string $text): string {
    // 1) minúsculas Unicode
    $text = mb_strtolower($text, 'UTF-8');

    // 2) normalizar Unicode (NFD)
    $text = Normalizer::normalize($text, Normalizer::FORM_D);

    // 3) eliminar diacríticos SOLO de letras latinas
    //    equivalente a: (?<=\p{Script=Latin})\p{Mn}+
    $text = preg_replace(
        '/(?<=\p{Latin})\p{Mn}+/u',
        '',
        $text
    );

    // 4) recomponer Unicode (NFC)
    $text = Normalizer::normalize($text, Normalizer::FORM_C);

    // 5) proteger apóstrofe entre letras
    $text = preg_replace(
        '/(\p{L})\'(\p{L})/u',
        '$1§§§$2',
        $text
    );

    // 6) eliminar puntuación y símbolos
    $text = preg_replace(
        '/[^\p{L}\p{N}§ \-]+/u',//añado guión '-'
        ' ',
        $text
    );

    // 7) restaurar apóstrofe
    $text = str_replace('§§§', "'", $text);

    // 8) normalizar espacios
    $text = preg_replace('/\s+/u', ' ', $text);
    $text = trim($text);

    return $text;
}

/*
    Esta versión normalizeSearchTextNoIntl():
    funciona sin intl
    no necesita Normalizer
    respeta cirílico y letras especiales

    ❗ Limitaciones:
    no quita diacríticos latinos (áéíóú → no se convierten a aeiou)
    no elimina marcas Unicode complejas
*/
function normalizeSearchTextNoIntl(string $text): string {
    // 1) minúsculas
    $text = mb_strtolower($text, 'UTF-8');

    // 2) proteger apóstrofe entre letras
    $text = preg_replace('/(\p{L})\'(\p{L})/u', '$1§§§$2', $text);

    // 3) quitar puntuación / símbolos
    $text = preg_replace('/[^\p{L}\p{N}§ ]+/u', ' ', $text);

    // 4) restaurar apóstrofe
    $text = str_replace('§§§', "'", $text);

    // 5) normalizar espacios
    $text = preg_replace('/\s+/u', ' ', $text);
    $text = trim($text);

    return $text;
}


//func que se usa en debugQuery()
function reemplazarParametroSQL($value){

    if($value === null){
        return 'NULL';
    }

    if(is_numeric($value)){
        return $value;
    }

    return "'" . addslashes($value) . "'";
}



//SOLO para ver (DEBUG) la consulta con variables que se usan en bind_param()
function debugQuery($sql, $params = []) {

    foreach($params as $param){

        $sql = preg_replace( //funcion que busca '?' y reemplaza 
            '/\?/',                         // patrón regex: buscar el carácter literal '?'
            reemplazarParametroSQL($param), // valor que sustituirá el '?'. aki '?' => '425_portrait'
            $sql,                           // string SQL donde buscar los '?'. aki es la consulta que tiene los '?'
            1                               //significa: reemplazar SOLO el primer '?'
        );
    }

    return $sql;
}

function writeLog($message, $level = 'INFO') {
    //return;//test
    
    // Definir la ruta al archivo
    //$log_directory = '../logs';//antes y mal
    $log_directory = __DIR__ . '/logs';//ok
    
    if($_SERVER['HTTP_HOST'] === 'serg-apps.com'){//HOSTALIA
        $logFile = $log_directory . '/app_prod.log';  // Define la ruta del archivo de log en Hostalia
    }else{//LOCALHOST
        $logFile = $log_directory . '/app_local.log';  // Define la ruta del archivo de log en Localhost
    }


    // Verificar si el directorio 'logs' existe, si no, crearlo
    if (!is_dir($log_directory)) {
        mkdir($log_directory, 0777, true); // Crear el directorio con permisos 0777
    }

    // Verificar si el archivo existe
    if (!file_exists($logFile)) {
        // Crear el archivo si no existe
        file_put_contents($logFile, "Archivo de log creado el " . date('Y-m-d H:i:s') . "\n");
        //echo "Archivo creado: " . $logFile;
    } else {
        //echo "El archivo ya existe: " . $logFile;
    }

    // Obtiene el archivo desde donde se llamó a la función usando debug_backtrace()
    $backtrace = debug_backtrace();
    $callingFile = isset($backtrace[0]['file']) ? $backtrace[0]['file'] : 'desconocido';
    $callingLine = isset($backtrace[0]['line']) ? $backtrace[0]['line'] : 'desconocido';

    if($callingFile !== 'desconocido'){
        if(strpos($callingFile, '/') !== false){
            $arr_callingFile = explode('/',$callingFile);
        }else{
            $arr_callingFile = explode('\\',$callingFile);
        }
        $callingfile_short = array_slice($arr_callingFile, -1)[0]; // Obtiene el último elemento
    }else{
        $callingfile_short = $callingFile;
    }    

    //Mensaje de log con fecha, nivel, mensaje, archivo y línea
    //ejemplo:
    //2026-12-03 15:27:58 [INFO] - texto_de_mensaje - Archivo: [test.php] - Línea: [14] - Ruta completa: [C:\xampp\htdocs\serg-apps\projects\dtf\app\php\datos\concepto\test.php] 
    $logMessage = date('Y-m-d H:i:s') 
        . " [$level] - $message" 
        . " - Archivo: [$callingfile_short]" 
        . " - Línea: [$callingLine]" 
        . " - Ruta completa: [$callingFile]";
    
    // Escribe el mensaje en el archivo de log
    $resultado = error_log($logMessage . PHP_EOL, 3, $logFile);

    if (!$resultado) {
        error_log(date('Y-m-d H:i:s') . ' No se pudo escribir en el archivo: ' . $logFile);
    }
}



/*
Lista de códigos HTTP más utilizados
---------------------------------------------------------------------
|                   Situación                                 Código|
---------------------------------------------------------------------
| Consulta realizada correctamente	                            200 |
---------------------------------------------------------------------
| Registro creado correctamente	                                201 |
---------------------------------------------------------------------
| Registro eliminado correctamente	                            200 |
---------------------------------------------------------------------
| Datos recibidos incorrectos                                   400 |
---------------------------------------------------------------------
| Usuario no autenticado	                                    401 |
---------------------------------------------------------------------
| Usuario sin permisos	                                        403 |
---------------------------------------------------------------------
| Concepto o pedido no encontrado                               404 |
---------------------------------------------------------------------
| Método HTTP no permitido	                                    405 |
---------------------------------------------------------------------
| Conflicto: no se puede eliminar un concepto con movimientos   409 |
---------------------------------------------------------------------
| Error de validación de campos	                                422 |
---------------------------------------------------------------------
| Error inesperado de PHP o SQL	                                500 |
---------------------------------------------------------------------
*/
function responderJSON($respuesta, $http_code = 200) {
    http_response_code($http_code);//aki se pone el código HTTP de respuesta
    header('Content-Type: application/json; charset=utf-8');//pongo header para no ponerlo en cada fichero
    
    echo json_encode($respuesta, JSON_UNESCAPED_UNICODE);
    exit;
}


//=====================================================================================//
// FUNCTIONS - END
//=====================================================================================//
?>