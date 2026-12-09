<?php

/**
 * API de las listas de graduados habilitados (actualizacion / encuentro),
 * usada por la vista interactiva de /graduados_habilitados.php y
 * /encuentro_habilitados.php. Solo para administradores autenticados.
 *
 *   GET  ?tipo=&search=&page=            -> listado paginado
 *   POST {action:'check',  tipo, cedulas} -> cuales ya estan en la lista
 *   POST {action:'add',    tipo, items:[{cedula, nombre}]}
 *   POST {action:'rename', tipo, id, nombre}
 *   POST {action:'delete', tipo, id}
 */

require __DIR__ . '/../app/controllers/autoloader.php';
require_once __DIR__ . '/../Helpers/ListaManualGraduados.php';

use Ospina\EasySQL\EasySQL;

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if (!auth()) {
    responderHabilitados(['success' => false, 'message' => 'Tu sesión expiró. Vuelve a iniciar sesión.'], 401);
}

try {
    $db = new EasySQL('encuesta_graduados', getenv('ENVIRONMENT'));
    crearTablaGraduadosHabilitados($db);

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        listarHabilitados($db, normalizarTipoListaHabilitados((string) ($_GET['tipo'] ?? '')));
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        responderHabilitados(['success' => false, 'message' => 'Método no permitido'], 405);
    }

    $input = json_decode(file_get_contents('php://input'), true) ?: [];
    $tipo = normalizarTipoListaHabilitados((string) ($input['tipo'] ?? ''));

    switch ($input['action'] ?? '') {
        case 'check':
            $cedulas = array_values(array_filter(array_map(
                static fn ($c) => preg_replace('/\D+/', '', (string) $c),
                array_slice((array) ($input['cedulas'] ?? []), 0, 1000)
            )));
            $existentes = [];
            if ($cedulas) {
                $lista = "'" . implode("','", $cedulas) . "'";
                $rows = $db->makeQuery("SELECT cedula FROM graduados_habilitados
                    WHERE tipo = '$tipo' AND cedula IN ($lista)")->fetch_all(MYSQLI_ASSOC);
                $existentes = array_column($rows, 'cedula');
            }
            responderHabilitados(['success' => true, 'existentes' => $existentes]);

        case 'add':
            $usuario = addslashes((string) (user()->username ?? ''));
            $resultados = [];
            foreach (array_slice((array) ($input['items'] ?? []), 0, 1000) as $item) {
                $cedula = preg_replace('/\D+/', '', (string) ($item['cedula'] ?? ''));
                if (strlen($cedula) < 6 || strlen($cedula) > 15) {
                    $resultados[] = ['cedula' => $cedula, 'estado' => 'invalida'];
                    continue;
                }
                $nombre = trim(strip_tags((string) ($item['nombre'] ?? '')));
                $nombreSql = $nombre !== '' ? "'" . addslashes(mb_substr($nombre, 0, 255)) . "'" : 'NULL';

                $db->makeQuery("INSERT IGNORE INTO graduados_habilitados (cedula, tipo, nombre, agregado_por)
                    VALUES ('$cedula', '$tipo', $nombreSql, '$usuario')");
                $insertada = (int) ($db->makeQuery('SELECT ROW_COUNT() AS n')->fetch_assoc()['n'] ?? 0) > 0;

                $resultados[] = ['cedula' => $cedula, 'estado' => $insertada ? 'agregada' : 'repetida'];
            }
            responderHabilitados(['success' => true, 'resultados' => $resultados, 'total' => contarHabilitados($db, $tipo)]);

        case 'rename':
            $id = (int) ($input['id'] ?? 0);
            $nombre = trim(strip_tags((string) ($input['nombre'] ?? '')));
            $nombreSql = $nombre !== '' ? "'" . addslashes(mb_substr($nombre, 0, 255)) . "'" : 'NULL';
            $db->makeQuery("UPDATE graduados_habilitados SET nombre = $nombreSql
                WHERE id = $id AND tipo = '$tipo' LIMIT 1");
            responderHabilitados(['success' => true, 'nombre' => $nombre]);

        case 'delete':
            $id = (int) ($input['id'] ?? 0);
            $db->makeQuery("DELETE FROM graduados_habilitados WHERE id = $id AND tipo = '$tipo' LIMIT 1");
            responderHabilitados(['success' => true, 'total' => contarHabilitados($db, $tipo)]);
    }

    responderHabilitados(['success' => false, 'message' => 'Acción no válida'], 422);
} catch (Throwable $e) {
    error_log('[api graduados-habilitados] ' . $e->getMessage());
    responderHabilitados(['success' => false, 'message' => 'Ocurrió un error en el servidor. Intenta de nuevo.'], 500);
}

function listarHabilitados(EasySQL $db, string $tipo): never
{
    $limit = 25;
    $page = max((int) ($_GET['page'] ?? 1), 1);
    $search = trim((string) ($_GET['search'] ?? ''));

    $where = "tipo = '$tipo'";
    if ($search !== '') {
        $s = addslashes($search);
        $where .= " AND (cedula LIKE '%$s%' OR nombre LIKE '%$s%' OR agregado_por LIKE '%$s%')";
    }

    $filtrados = (int) ($db->makeQuery("SELECT COUNT(*) AS n FROM graduados_habilitados WHERE $where")
        ->fetch_assoc()['n'] ?? 0);
    $totalPages = max((int) ceil($filtrados / $limit), 1);
    $page = min($page, $totalPages);
    $offset = ($page - 1) * $limit;

    $registros = $db->makeQuery("
        SELECT id, cedula, nombre, agregado_por, created_at
        FROM graduados_habilitados
        WHERE $where
        ORDER BY created_at DESC, id DESC
        LIMIT $limit OFFSET $offset
    ")->fetch_all(MYSQLI_ASSOC);

    responderHabilitados([
        'success' => true,
        'registros' => $registros,
        'filtrados' => $filtrados,
        'total' => contarHabilitados($db, $tipo),
        'page' => $page,
        'totalPages' => $totalPages,
    ]);
}

function contarHabilitados(EasySQL $db, string $tipo): int
{
    return (int) ($db->makeQuery("SELECT COUNT(*) AS n FROM graduados_habilitados WHERE tipo = '$tipo'")
        ->fetch_assoc()['n'] ?? 0);
}

function responderHabilitados(array $data, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
