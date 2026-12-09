<?php
require __DIR__ . '/../app/controllers/autoloader.php';

use Ospina\EasySQL\EasySQL;

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache');

/*
 * Participantes de la ruleta: graduados que asistieron al Encuentro del año
 * activo, es decir, quienes completaron la encuesta de registro en el evento
 * (registrograduados). Antes se leia la columna "¿Asistió?" del Google Sheet,
 * que se marcaba justamente al guardar esa encuesta.
 */
try {
    $db         = new EasySQL('encuesta_graduados', getenv('ENVIRONMENT'));
    $anioActivo = obtenerAnioEncuentroActivo();

    $result = $db->makeQuery("
        SELECT name, last_name
        FROM form_answers
        WHERE is_deleted = 0
          AND JSON_UNQUOTE(JSON_EXTRACT(answers, '$._survey_type')) = 'registrograduados'
          AND COALESCE(NULLIF(JSON_UNQUOTE(JSON_EXTRACT(answers, '$._encuentro_anio')), ''), '$anioActivo') = '$anioActivo'
        ORDER BY created_at ASC
    ");

    $participantes = [];
    while ($row = $result->fetch_assoc()) {
        $nombre = trim(preg_replace('/\s+/', ' ', $row['name'] . ' ' . $row['last_name']));
        if ($nombre !== '') {
            $participantes[] = $nombre;
        }
    }

    echo json_encode(['participantes' => array_values(array_unique($participantes))], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log('[participantes-encuentro] Error consultando BD: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['participantes' => [], 'error' => 'No fue posible consultar los participantes.']);
}
