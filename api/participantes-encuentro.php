<?php
require __DIR__ . '/../app/controllers/autoloader.php';

use Ospina\EasySQL\EasySQL;

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache');

/*
 * Participantes de la ruleta: personas (egresados o invitados) que se
 * inscribieron en el formulario de la rifa (registrorifa.php) para el año
 * activo del Encuentro. Reemplaza la conexión anterior con el Excel.
 */
try {
    $db         = new EasySQL('encuesta_graduados', getenv('ENVIRONMENT'));
    $anioActivo = (int) obtenerAnioEncuentroActivo();

    $tabla = $db->makeQuery("SHOW TABLES LIKE 'registro_rifa'")->fetch_assoc();
    if (!$tabla) {
        echo json_encode(['participantes' => []]);
        exit;
    }

    $result = $db->makeQuery("
        SELECT nombre_completo
        FROM registro_rifa
        WHERE encuentro_anio = $anioActivo
        ORDER BY created_at ASC
    ");

    // Una fila por cédula (clave única), así que no se agrupan por nombre:
    // dos personas distintas con el mismo nombre participan ambas.
    $participantes = [];
    while ($row = $result->fetch_assoc()) {
        $nombre = trim(preg_replace('/\s+/', ' ', $row['nombre_completo']));
        if ($nombre !== '') {
            $participantes[] = $nombre;
        }
    }

    echo json_encode(['participantes' => $participantes], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log('[participantes-encuentro] Error consultando BD: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['participantes' => [], 'error' => 'No fue posible consultar los participantes.']);
}
