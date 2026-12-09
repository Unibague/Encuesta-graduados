<?php

use Ospina\EasySQL\EasySQL;

/**
 * Listas manuales de graduados habilitados (tabla graduados_habilitados).
 * El administrador agrega ahi a las personas que valida como graduados o
 * egresados pero que ni SIGA ni el endpoint alterno reconocen. Hay dos listas
 * independientes, segun la columna tipo:
 *   - actualizacion: encuesta de actualizacion de datos (/graduados_habilitados.php)
 *   - encuentro:     registro al Encuentro de graduados (/encuentro_habilitados.php)
 * Reemplazan las antiguas hojas de Google Sheets.
 */
const TIPOS_LISTA_HABILITADOS = ['actualizacion', 'encuentro'];

function consultarListaManualGraduados(string $identificationNumber, string $tipo): object
{
    try {
        $db = new EasySQL('encuesta_graduados', getenv('ENVIRONMENT'));
        crearTablaGraduadosHabilitados($db);

        $cedula = preg_replace('/\D+/', '', $identificationNumber);
        $tipo = normalizarTipoListaHabilitados($tipo);
        $row = $db->makeQuery("
            SELECT nombre FROM graduados_habilitados
            WHERE cedula = '$cedula' AND tipo = '$tipo'
            LIMIT 1
        ")->fetch_assoc();

        if (!$row) {
            return (object) ['available' => true, 'eligible' => false, 'data' => [], 'error' => ''];
        }

        return (object) [
            'available' => true,
            'eligible' => true,
            'data' => array_filter(['nombres' => trim((string) ($row['nombre'] ?? ''))]),
            'error' => '',
        ];
    } catch (Throwable $e) {
        error_log('[graduados_habilitados] Error consultando: ' . $e->getMessage());
        return (object) [
            'available' => false,
            'eligible' => false,
            'data' => [],
            'error' => $e->getMessage(),
        ];
    }
}

function normalizarTipoListaHabilitados(string $tipo): string
{
    return in_array($tipo, TIPOS_LISTA_HABILITADOS, true) ? $tipo : 'actualizacion';
}

function crearTablaGraduadosHabilitados(EasySQL $db): void
{
    $db->makeQuery("
        CREATE TABLE IF NOT EXISTS graduados_habilitados (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            cedula VARCHAR(15) NOT NULL,
            tipo ENUM('actualizacion','encuentro') NOT NULL DEFAULT 'actualizacion',
            nombre VARCHAR(255) NULL,
            agregado_por VARCHAR(100) NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uq_graduados_habilitados_cedula_tipo (cedula, tipo)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    // Compatibilidad con la primera version de la tabla, que tenia una sola
    // lista (sin columna tipo) y la cedula como clave unica.
    $columnaTipo = $db->makeQuery("SHOW COLUMNS FROM graduados_habilitados LIKE 'tipo'")->fetch_assoc();
    if (!$columnaTipo) {
        $db->makeQuery("ALTER TABLE graduados_habilitados
            ADD COLUMN tipo ENUM('actualizacion','encuentro') NOT NULL DEFAULT 'actualizacion' AFTER cedula,
            DROP INDEX uq_graduados_habilitados_cedula,
            ADD UNIQUE KEY uq_graduados_habilitados_cedula_tipo (cedula, tipo)");
    }
}
