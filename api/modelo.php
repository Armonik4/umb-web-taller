<?php
require_once 'db.php';

// CREATE
function crearTarea($titulo) {
  global $pdo;
  $titulo_seguro = htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8');
  $stmt = $pdo->prepare("INSERT INTO tareas (titulo) VALUES (:titulo) RETURNING id, titulo, completada");
  $stmt->execute([':titulo' => $titulo_seguro]);
  return $stmt->fetch(); // devuelve la fila creada
}

// READ
function obtenerTareas() {
  global $pdo;
  $stmt = $pdo->query("SELECT id, titulo, completada FROM tareas ORDER BY id DESC");
  return $stmt->fetchAll();
}

// UPDATE
function actualizarTarea($id, $titulo, $completada) {
  global $pdo;
  $titulo_seguro = htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8');
  $stmt = $pdo->prepare("
    UPDATE tareas
       SET titulo = :titulo, completada = :completada
     WHERE id = :id
  RETURNING id, titulo, completada");
  $stmt->execute([
    ':titulo' => $titulo_seguro,
    ':completada' => $completada ? 1 : 0,
    ':id' => (int)$id
  ]);
  return $stmt->fetch(); // devuelve la fila actualizada
}

// DELETE
function eliminarTarea($id) {
  global $pdo;
  $stmt = $pdo->prepare("DELETE FROM tareas WHERE id = :id");
  $stmt->execute([':id' => (int)$id]);
  return ['eliminado' => true];
}