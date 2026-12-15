<?php

// Descarga en Excel (CSV) de las personas inscritas en la rifa del año activo.
require __DIR__ . '/app/controllers/autoloader.php';

use Ospina\EasySQL\EasySQL;

verifyIsAuthenticated();

$anio = (int) obtenerAnioEncuentroActivo();
$db = new EasySQL('encuesta_graduados', getenv('ENVIRONMENT'));

$filas = [];
if ($db->makeQuery("SHOW TABLES LIKE 'registro_rifa'")->fetch_assoc()) {
    $result = $db->makeQuery("
        SELECT nombre_completo, cedula, correo, celular, tipo, programa, created_at
        FROM registro_rifa
        WHERE encuentro_anio = $anio
        ORDER BY created_at ASC
    ");
    while ($row = $result->fetch_assoc()) {
        $filas[] = $row;
    }
}

// Evita que Excel interprete como fórmula un valor que empiece por = + - @.
$seguro = static function ($valor): string {
    $valor = (string) $valor;
    return preg_match('/^[=+\-@\t\r]/', $valor) ? "'" . $valor : $valor;
};

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="inscritos-rifa-' . $anio . '.csv"');
header('Cache-Control: no-store, no-cache, must-revalidate');

$out = fopen('php://output', 'wb');
fwrite($out, "\xEF\xBB\xBF"); // BOM para que Excel muestre bien las tildes
fputcsv($out, ['Nombre completo', 'Cédula', 'Correo electrónico', 'Celular', 'Egresado / Invitado', 'Programa', 'Fecha de registro'], ';', '"', '\\');
foreach ($filas as $f) {
    fputcsv($out, array_map($seguro, [
        $f['nombre_completo'], $f['cedula'], $f['correo'], $f['celular'],
        $f['tipo'], $f['programa'] ?? '', $f['created_at'],
    ]), ';', '"', '\\');
}
fclose($out);
exit;
