<?php

require_once __DIR__ . '/app/controllers/autoloader.php';
require_once __DIR__ . '/Helpers/ListaManualGraduados.php';

use eftec\bladeone\BladeOne;

verifyIsAuthenticated();

// encuentro_habilitados.php incluye este archivo con $tipoLista = 'encuentro'.
// La vista carga y modifica los datos por medio de /api/graduados-habilitados.php.
$tipoLista = normalizarTipoListaHabilitados($tipoLista ?? 'actualizacion');
$esEncuentro = $tipoLista === 'encuentro';

$blade = new BladeOne(__DIR__ . '/views', __DIR__ . '/cache', BladeOne::MODE_AUTO);

echo $blade->run('graduados_habilitados', [
    'tipo'        => $tipoLista,
    'titulo'      => $esEncuentro ? 'Habilitar Encuentro de graduados' : 'Habilitar graduados',
    'descripcion' => $esEncuentro
        ? 'Las cédulas de esta lista pueden registrarse al Encuentro de graduados aunque no aparezcan en SIGA.'
        : 'Las cédulas de esta lista pueden responder la encuesta de actualización de datos aunque no aparezcan en SIGA.',
]);
