<?php

require __DIR__ . '/../app/controllers/autoloader.php';

use Ospina\EasySQL\EasySQL;

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true) ?: [];

$limpiar = function ($valor, int $max) {
    $valor = trim(preg_replace('/\s+/', ' ', strip_tags((string) $valor)));
    return mb_substr($valor, 0, $max);
};

$consentimiento = $limpiar($input['consentimiento'] ?? '', 5);
$nombreCompleto = $limpiar($input['nombre_completo'] ?? '', 200);
$cedula         = preg_replace('/[^0-9]/', '', (string) ($input['cedula'] ?? ''));
$correo         = strtolower($limpiar($input['correo'] ?? '', 150));
$celular        = preg_replace('/[^0-9+]/', '', (string) ($input['celular'] ?? ''));
$tipo           = $limpiar($input['tipo'] ?? '', 20);
$programa       = $limpiar($input['programa'] ?? '', 200);

$errores = [];
if ($consentimiento !== 'Sí') $errores[] = 'Debes autorizar el tratamiento de datos.';
if ($nombreCompleto === '') $errores[] = 'El nombre completo es obligatorio.';
if (strlen($cedula) < 5 || strlen($cedula) > 15) $errores[] = 'La cédula no es válida.';
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) $errores[] = 'El correo electrónico no es válido.';
if (strlen(ltrim($celular, '+')) < 7 || strlen($celular) > 15) $errores[] = 'El celular no es válido.';
if (!in_array($tipo, ['Egresado', 'Invitado'], true)) $errores[] = 'Indica si eres egresado o invitado.';
if ($tipo === 'Egresado' && $programa === '') $errores[] = 'Escribe el programa del que eres egresado.';
if ($tipo !== 'Egresado') $programa = '';

if ($errores) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => implode(' ', $errores)]);
    exit;
}

try {
    $anioActivo = obtenerAnioEncuentroActivo();
    $db = new EasySQL('encuesta_graduados', getenv('ENVIRONMENT'));

    $db->makeQuery("
        CREATE TABLE IF NOT EXISTS registro_rifa (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            cedula VARCHAR(20) NOT NULL,
            nombre_completo VARCHAR(200) NOT NULL,
            correo VARCHAR(150) NOT NULL,
            celular VARCHAR(20) NOT NULL,
            tipo ENUM('Egresado', 'Invitado') NOT NULL,
            programa VARCHAR(200) NULL,
            encuentro_anio SMALLINT UNSIGNED NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY uq_registro_rifa_cedula_anio (cedula, encuentro_anio)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $cedulaSafe   = addslashes($cedula);
    $nombreSafe   = addslashes($nombreCompleto);
    $correoSafe   = addslashes($correo);
    $celularSafe  = addslashes($celular);
    $tipoSafe     = addslashes($tipo);
    $programaSql  = $programa === '' ? 'NULL' : "'" . addslashes($programa) . "'";
    $anio         = (int) $anioActivo;

    // Una sola participación por cédula y año: si ya estaba, se actualizan los datos.
    $db->makeQuery("
        INSERT INTO registro_rifa
            (cedula, nombre_completo, correo, celular, tipo, programa, encuentro_anio, created_at, updated_at)
        VALUES
            ('$cedulaSafe', '$nombreSafe', '$correoSafe', '$celularSafe', '$tipoSafe', $programaSql, $anio, NOW(), NOW())
        ON DUPLICATE KEY UPDATE
            nombre_completo = VALUES(nombre_completo),
            correo = VALUES(correo),
            celular = VALUES(celular),
            tipo = VALUES(tipo),
            programa = VALUES(programa),
            updated_at = NOW()
    ");

    echo json_encode(['success' => true, 'message' => 'Quedaste registrado en la rifa.']);
} catch (Throwable $e) {
    error_log('[save-registrorifa] ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'No fue posible guardar el registro. Intenta de nuevo.']);
}
exit;
