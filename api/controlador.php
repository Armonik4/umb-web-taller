<?php
require_once 'modelo.php';

function manejarSolicitud() {
  // CORS
  header("Access-Control-Allow-Origin: *");
  header("Access-Control-Allow-Headers: *");
  header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
  if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit(); }

  $metodo = $_SERVER['REQUEST_METHOD'];

  try {
    switch ($metodo) {
      case 'GET':
        echo json_encode(obtenerTareas());
        break;

      case 'POST':
        $datos = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        if (!isset($datos['titulo'])) { http_response_code(400); echo json_encode(['error'=>'titulo requerido']); break; }
        $nueva = crearTarea($datos['titulo']);
        echo json_encode(['mensaje'=>'Tarea creada','data'=>$nueva]);
        break;

      case 'PUT':
        $datos = json_decode(file_get_contents('php://input'), true);
        if (!isset($datos['id']) || !isset($datos['titulo']) || !isset($datos['completada'])) {
          http_response_code(400); echo json_encode(['error'=>'id, titulo, completada requeridos']); break;
        }
        $act = actualizarTarea((int)$datos['id'], $datos['titulo'], (bool)$datos['completada']);
        echo json_encode(['mensaje'=>'Tarea actualizada','data'=>$act]);
        break;

      case 'DELETE':
        parse_str($_SERVER['QUERY_STRING'] ?? '', $qs);
        if (!isset($qs['id'])) { http_response_code(400); echo json_encode(['error'=>'id requerido']); break; }
        $del = eliminarTarea((int)$qs['id']);
        echo json_encode(['mensaje'=>'Tarea eliminada','data'=>$del]);
        break;

      default:
        http_response_code(405);
        echo json_encode(['mensaje' => 'Método no permitido']);
    }
  } catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error'=>'Error del servidor','detail'=>$e->getMessage()]);
  }
}