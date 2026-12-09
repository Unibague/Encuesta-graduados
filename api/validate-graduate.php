<?php

require __DIR__ . '/../app/controllers/autoloader.php';
require_once __DIR__ . '/../Helpers/VerificacionGraduado.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metodo no permitido']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$cedula = trim(preg_replace('/\D+/', '', (string) ($input['cedula'] ?? '')));

if (strlen($cedula) < 6 || strlen($cedula) > 15) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Ingresa una cedula valida']);
    exit;
}

// Misma verificacion del Encuentro: SIGA -> endpoint alterno -> lista manual (tabla graduados_habilitados).
$result = verificarElegibilidadGraduado($cedula);
if (!$result->eligible && !$result->available) {
    http_response_code(503);
    echo json_encode([
        'success' => false,
        'message' => 'No fue posible consultar SIGA en este momento. Intenta nuevamente.',
    ]);
    exit;
}

echo json_encode([
    'success' => true,
    'eligible' => $result->eligible,
    'graduated' => $result->graduated,
    'data' => $result->data,
    'message' => $result->eligible
        ? 'Documento validado correctamente.'
        : 'No encontramos tu cédula como graduado o egresado de la Universidad de Ibagué. Si lo eres, escríbenos a graduados@unibague.edu.co y con gusto te habilitamos el acceso para actualizar tus datos.',
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
