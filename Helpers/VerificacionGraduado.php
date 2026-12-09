<?php

require_once __DIR__ . '/SigaGraduado.php';
require_once __DIR__ . '/EndpointAlternoGraduado.php';
require_once __DIR__ . '/ListaManualGraduados.php';

/**
 * Verificacion de graduados/egresados para la actualizacion de datos, con los
 * mismos niveles del registro al Encuentro, en orden:
 *   1. SIGA (graduado/egresado)
 *   2. Endpoint alterno (ver_graduados_bd.php)
 *   3. Lista manual de la actualizacion (tabla graduados_habilitados, tipo
 *      actualizacion), que el administrador llena desde /graduados_habilitados.php.
 * y se detiene en la primera fuente que reconozca el documento.
 */
function verificarElegibilidadGraduado(string $cedula): object
{
    $siga = consultarElegibilidadGraduadoSiga($cedula);
    if ($siga->eligible) {
        return (object) [
            'available' => true,
            'eligible' => true,
            'graduated' => $siga->graduated,
            'status' => 'graduado',
            'data' => $siga->data,
        ];
    }

    $alterno = consultarGraduadoEndpointAlterno($cedula);
    if ($alterno->eligible) {
        return (object) [
            'available' => true,
            'eligible' => true,
            'graduated' => false,
            'status' => 'alterno',
            'data' => $alterno->data,
        ];
    }

    $lista = consultarListaManualGraduados($cedula, 'actualizacion');
    if ($lista->eligible) {
        return (object) [
            'available' => true,
            'eligible' => true,
            'graduated' => false,
            'status' => 'lista_manual',
            'data' => $lista->data,
        ];
    }

    return (object) [
        'available' => $siga->available || $alterno->available || $lista->available,
        'eligible' => false,
        'graduated' => false,
        'status' => 'no_encontrado',
        'data' => [],
    ];
}
