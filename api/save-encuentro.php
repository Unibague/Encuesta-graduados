<?php

require __DIR__ . '/../app/controllers/autoloader.php';

use Ospina\EasySQL\EasySQL;

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => true, 'message' => 'Método no permitido']);
    exit;
}

$raw = file_get_contents('php://input');
$input = json_decode($raw, true);

if (!$input) {
    http_response_code(400);
    echo json_encode(['error' => true, 'message' => 'Datos inválidos']);
    exit;
}

/* =========================
 * SANITIZAR
 * ========================= */
$nombres        = trim(strip_tags($input['nombres']        ?? ''));
$apellidos      = trim(strip_tags($input['apellidos']      ?? ''));
$identificacion = trim(preg_replace('/[^0-9]/', '', $input['identificacion'] ?? ''));
$celular        = preg_replace('/[^0-9]/', '', $input['celular'] ?? '');
if (strlen($celular) === 12 && substr($celular, 0, 2) === '57') {
    $celular = substr($celular, 2);
}
$correoRaw      = trim($input['correo'] ?? '');
$correo         = filter_var($correoRaw, FILTER_VALIDATE_EMAIL) ? $correoRaw : '';
$asistencia     = in_array($input['asistencia'] ?? '', ['si', 'no'], true) ? $input['asistencia'] : '';
$acompanantesRaw = (int)($input['acompanantes'] ?? -1);
$acompanantes   = in_array($acompanantesRaw, [0, 1, 2], true) ? $acompanantesRaw : -1;

/* =========================
 * VALIDAR
 * ========================= */
if (!$nombres || !$apellidos || !$identificacion || !$celular || !$correo || !$asistencia || $acompanantes === -1) {
    http_response_code(422);
    echo json_encode(['error' => true, 'message' => 'Todos los campos son obligatorios']);
    exit;
}

/* =========================
 * DB
 * ========================= */
$anioActivo = obtenerAnioEncuentroActivo();

$db = new EasySQL('encuesta_graduados', getenv('ENVIRONMENT'));

/* Crear tabla si no existe */
$db->makeQuery("
    CREATE TABLE IF NOT EXISTS encuentro_2026 (
        id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        identificacion  VARCHAR(30)  NOT NULL,
        nombres         VARCHAR(100) NOT NULL,
        apellidos       VARCHAR(100) NOT NULL,
        celular         VARCHAR(30)  NOT NULL,
        correo          VARCHAR(150) NOT NULL,
        asistencia      ENUM('si','no') NOT NULL DEFAULT 'si',
        acompanantes    TINYINT     NOT NULL DEFAULT 0,
        encuentro_anio  SMALLINT UNSIGNED NOT NULL DEFAULT 2026,
        created_at      DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at      DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_iden (identificacion)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");

/* Compatibilidad con instalaciones donde la tabla se creó antes de agregar
   el año del encuentro. */
$yearColumn = $db->makeQuery("SHOW COLUMNS FROM encuentro_2026 LIKE 'encuentro_anio'")->fetch_assoc();
if (!$yearColumn) {
    $db->makeQuery("ALTER TABLE encuentro_2026
        ADD COLUMN encuentro_anio SMALLINT UNSIGNED NOT NULL DEFAULT 2026 AFTER acompanantes");
}

$now    = date('Y-m-d H:i:s');
$idSafe = addslashes($identificacion);

/* ¿Ya se registró con esta cédula? */
$existente = $db->makeQuery("
    SELECT id, asistencia FROM encuentro_2026
    WHERE identificacion = '$idSafe'
    LIMIT 1
")->fetch_assoc();

$mismaRespuesta = $existente && $existente['asistencia'] === $asistencia;

if ($existente) {
    $db->makeQuery("
        UPDATE encuentro_2026 SET
            nombres      = '" . addslashes($nombres)    . "',
            apellidos    = '" . addslashes($apellidos)  . "',
            celular      = '" . addslashes($celular)    . "',
            correo       = '" . addslashes($correo)     . "',
            asistencia   = '" . addslashes($asistencia) . "',
            acompanantes = $acompanantes,
            encuentro_anio = $anioActivo,
            updated_at   = '$now'
        WHERE id = {$existente['id']}
    ");
} else {
    $db->makeQuery("
        INSERT INTO encuentro_2026
            (identificacion, nombres, apellidos, celular, correo, asistencia, acompanantes, encuentro_anio, created_at, updated_at)
        VALUES (
            '$idSafe',
            '" . addslashes($nombres)    . "',
            '" . addslashes($apellidos)  . "',
            '" . addslashes($celular)    . "',
            '" . addslashes($correo)     . "',
            '" . addslashes($asistencia) . "',
            $acompanantes,
            $anioActivo,
            '$now', '$now'
        )
    ");
}

/* =========================
 * DATOS ACTUALES (SIGA en vivo, con form_answers como respaldo)
 * ========================= */
$datosActuales = [];

try {
    $datosActuales = consultarSiga($identificacion);
} catch (Throwable $e) {
    encuentroLog('Error consultando SIGA para prefill: ' . $e->getMessage(), 'WARNING');
}

if (!array_filter($datosActuales)) {
    $row = $db->makeQuery("
        SELECT
            name, last_name, email,
            mobile_phone, alternative_mobile_phone,
            city, address
        FROM form_answers
        WHERE identification_number = '$idSafe'
        LIMIT 1
    ")->fetch_assoc();

    if ($row) {
        $datosActuales = $row;
    }
}

/* Se informa que la misma respuesta ya estaba registrada para que el
   formulario muestre el aviso. */
if ($mismaRespuesta) {
    http_response_code(409);
    echo json_encode([
        'error'   => true,
        'message' => $asistencia === 'si'
            ? 'Ya estás registrado para el Encuentro de Graduados 2026. Si necesitas actualizar tus datos de contacto, contacta al correo graduados@unibague.edu.co.'
            : 'Ya habías indicado que no podrás asistir. Si cambiaste de opinión, marca "Sí, asistiré" para registrarte.',
    ]);
    exit;
}

echo json_encode([
    'success'        => true,
    'message'        => 'Registro exitoso',
    'datos_actuales' => $datosActuales,
]);
exit;

/* =========================
 * FUNCTIONS
 * ========================= */

function consultarSiga(string $identificacion): array
{
    $endpoint = 'https://academia.unibague.edu.co/atlante/grad_dat_siga.php';

    $curl = new \Ospina\CurlCobain\CurlCobain($endpoint);
    $curl->setQueryParamsAsArray([
        'consulta'  => 'Consultar',
        'documento' => $identificacion,
        'dia'       => 'N.A',
        'mes'       => 'N.A',
        'token'     => md5($identificacion) . getenv('SECURE_TOKEN'),
    ]);

    $response = trim((string) $curl->makeRequest());

    encuentroLog('Respuesta grad_dat_siga documento ' . $identificacion . ' | body=' .
        substr(str_replace(["\r", "\n"], ['\\r', '\\n'], $response), 0, 1200));

    if ($response === '') {
        return [];
    }

    $start = strpos($response, '{');
    $end   = strrpos($response, '}');
    if ($start === false || $end === false || $end < $start) {
        return [];
    }

    $decoded = json_decode(substr($response, $start, $end - $start + 1), true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
        return [];
    }

    if (isset($decoded['data']) && is_array($decoded['data'])) {
        $decoded = $decoded['data'];
    }

    return [
        'name'                     => $decoded['Nombres']                       ?? '',
        'last_name'                => $decoded['Apellidos']                     ?? '',
        'email'                    => $decoded['Correo']                        ?? '',
        'mobile_phone'             => $decoded['Telefono de contacto']          ?? '',
        'alternative_mobile_phone' => $decoded['Telefono alterno']              ?? '',
        'city'                     => $decoded['Ciudad residencia']             ?? '',
        'address'                  => $decoded['Direccion de correspondencia']  ?? '',
    ];
}

function encuentroLog(string $message, string $level = 'INFO'): void
{
    $line   = '[' . date('Y-m-d H:i:s') . "][{$level}] {$message}" . PHP_EOL;
    $logDir = dirname(__DIR__) . '/logs';

    if (!is_dir($logDir)) mkdir($logDir, 0777, true);

    file_put_contents($logDir . '/encuentro.log', $line, FILE_APPEND);
}
