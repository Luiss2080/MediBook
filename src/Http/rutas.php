<?php
declare(strict_types=1);

use MediBook\Http\AjustesController;
use MediBook\Http\ApiController;
use MediBook\Http\AuthController;
use MediBook\Http\EsperaController;
use MediBook\Http\InicioController;
use MediBook\Http\PanelController;
use MediBook\Http\LegalController;
use MediBook\Http\PublicoController;
use MediBook\Http\ReportesController;
use MediBook\Http\ReservarController;
use MediBook\Http\SalaController;

/** @var MediBook\Core\Router $router */
// Web pública
$router->get('/', [PublicoController::class, 'inicio']);
$router->get('/turno', [PublicoController::class, 'turno']);
foreach (['privacidad', 'terminos', 'cookies'] as $legal) {
    $router->get('/' . $legal, [LegalController::class, 'ver']);
}
$router->get('/api/horarios', [ApiController::class, 'horarios']);
$router->get('/api/buscar', [ApiController::class, 'buscar']);
$router->get('/api/chequeo', [ApiController::class, 'chequeo']);

// Acceso
$router->get('/ingresar', [AuthController::class, 'formIngreso']);
$router->post('/ingresar', [AuthController::class, 'ingresar']);
$router->get('/registro', [AuthController::class, 'formRegistro']);
$router->post('/registro', [AuthController::class, 'registrar']);
$router->post('/salir', [AuthController::class, 'salir'], []);

// Panel: páginas propias (antes de las genéricas)
$todos = [];
$router->get('/panel', [InicioController::class, 'resumen'], $todos);
$router->get('/panel/reservar', [ReservarController::class, 'formulario'], ['admin', 'recepcion', 'paciente']);
$router->post('/panel/reservar', [ReservarController::class, 'guardar'], ['admin', 'recepcion', 'paciente']);
$router->get('/panel/sala', [SalaController::class, 'tablero'], ['admin', 'recepcion', 'doctor']);
$router->get('/panel/reportes', [ReportesController::class, 'ver'], ['admin']);
$router->get('/panel/reportes/exportar', [ReportesController::class, 'exportar'], ['admin']);
$router->get('/panel/ajustes', [AjustesController::class, 'ver'], ['admin']);
$router->post('/panel/ajustes', [AjustesController::class, 'guardar'], ['admin']);
$router->post('/panel/notificaciones/leer', [PanelController::class, 'leerAvisos'], $todos);

// Panel: módulos genéricos
$router->get('/panel/{modulo}', [PanelController::class, 'lista'], $todos);
$router->get('/panel/{modulo}/exportar', [PanelController::class, 'exportar'], $todos);
$router->post('/panel/{modulo}/guardar', [PanelController::class, 'guardar'], $todos);
$router->post('/panel/citas/{id}/estado', [PanelController::class, 'estado'], $todos);
$router->post('/panel/citas/{id}/espera', [EsperaController::class, 'alternar'], ['paciente']);
$router->post('/panel/cobros/{id}/pagar', [PanelController::class, 'pagar'], $todos);
$router->post('/panel/{modulo}/{id}/borrar', [PanelController::class, 'borrar'], $todos);
